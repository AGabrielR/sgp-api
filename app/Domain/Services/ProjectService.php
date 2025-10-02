<?php

namespace App\Domain\Services;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use App\Domain\Enum\RoleEnum;
use App\Domain\Repositories\CriterionRepository;
use App\Domain\Repositories\EventRepository;
use App\Domain\Repositories\KnowledgeAreaRepository;
use App\Domain\Repositories\ProjectRepository;
use App\Domain\Repositories\UserRepository;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use App\Models\UserEvaluationStarted;

class ProjectService
{
    public function __construct(
        private ProjectRepository       $projectRepository,
        private EventRepository         $eventRepository,
        private UserRepository          $userRepository,
        private CriterionRepository     $criterionRepository,
        private KnowledgeAreaRepository $knowledgeAreaRepository,
    ) {}

    public function create(array $attributes): Project
    {
        $attributes['event_uuid'] = $attributes['event_uuid'] ?? getRedisSession()['event']['event_uuid'];

        $knowledgeArea = KnowledgeAreasEnum::tryFrom($attributes['knowledge_area_id']);

        if (!array_key_exists('project_code', $attributes)) {
            $lastInserted               = $this->knowledgeAreaRepository->getLastInserted($attributes['knowledge_area_id'], $attributes['event_uuid']) + 1;
            $attributes['project_code'] = $knowledgeArea->prefix() . '-' . $lastInserted;
            $this->knowledgeAreaRepository->incrementLastInserted($attributes['knowledge_area_id'], $attributes['event_uuid']);
        }

        if ($this->projectRepository->existsProjectByCodeAndEvent($attributes['project_code'], $attributes['event_uuid'])) {
            throw new UnprocessableEntityHttpException(__('exception.project.already_exists_code', [
                'code' => $attributes['project_code'],
            ]));
        }

        $advisorProfessor   = $attributes['advisor_professor'];
        $coAdvisorProfessor = $attributes['co_advisor_professor'];

        $advisorProfessorModel = $this->userRepository->findOneBy('email', $advisorProfessor['email']);

        if (!$advisorProfessorModel) {
            $firstName = explode(' ', $advisorProfessor['name'])[0];
            $firstName = sanitize($firstName);
            $year      = Carbon::now()->year;

            $advisorProfessorModel = $this->userRepository->create(
                [
                    'name'      => $advisorProfessor['name'],
                    'email'     => $advisorProfessor['email'],
                    'password'  => Hash::make($firstName . $year),
                    'role_uuid' => RoleEnum::EVALUATOR->uuid(),
                ],
            );

        }

        $coAdvisorProfessorModel = $this->userRepository->findOneBy('email', $coAdvisorProfessor['email']);

        if (!$coAdvisorProfessorModel) {
            $firstName = explode(' ', $coAdvisorProfessor['name'])[0];
            $firstName = sanitize($firstName);
            $year      = Carbon::now()->year;

            $coAdvisorProfessorModel = $this->userRepository->create(
                [
                    'name'      => $coAdvisorProfessor['name'],
                    'email'     => $coAdvisorProfessor['email'],
                    'password'  => Hash::make($firstName . $year),
                    'role_uuid' => RoleEnum::EVALUATOR->uuid(),
                ],
            );
        }

        $this->knowledgeAreaRepository->syncForUser(
            [$knowledgeArea?->value],
            $advisorProfessorModel->uuid,
        );

        if ($advisorProfessor != $coAdvisorProfessor) {
            $this->knowledgeAreaRepository->syncForUser(
                [$knowledgeArea?->value],
                $coAdvisorProfessorModel->uuid,
            );
        }

        return $this->projectRepository->create([
            'project_code'              => $attributes['project_code'],
            'title'                     => mb_strtoupper($attributes['title'], 'UTF-8'),
            'institution'               => $attributes['institution'] ?? '',
            'location'                  => $attributes['location'] ?? '',
            'advisor_professor_uuid'    => $advisorProfessorModel->uuid,
            'co_advisor_professor_uuid' => $coAdvisorProfessorModel->uuid,
            'students_name'             => $attributes['students_name'],
            'event_uuid'                => $attributes['event_uuid'],
            'knowledge_area_id'         => $attributes['knowledge_area_id'],
            'project_category_id'       => $attributes['project_category_id'],
            'project_teaching_level_id' => $attributes['project_teaching_level_id'],
        ]);
    }

    public function update(array $attributes): Project
    {
        $attributes['event_uuid'] = $attributes['event_uuid'] ?? getRedisSession()['event']['event_uuid'];

        $project = $this->projectRepository
            ->findProjectByUuidAndEvent($attributes['uuid'], $attributes['event_uuid']);

        $knowledgeArea = KnowledgeAreasEnum::tryFrom($attributes['knowledge_area_id']);

        if ($knowledgeArea !== $project->knowledge_area_id) {
            if (array_key_exists('project_code', $attributes) && $this->projectRepository->existsProjectByCodeAndEvent($attributes['project_code'], $attributes['event_uuid'])) {
                throw new UnprocessableEntityHttpException(__('exception.project.already_exists_code', [
                    'code' => $attributes['project_code'],
                ]));
            }

            if (!array_key_exists('project_code', $attributes)) {
                $lastInserted               = $this->knowledgeAreaRepository->getLastInserted($attributes['knowledge_area_id'], $attributes['event_uuid']) + 1;
                $attributes['project_code'] = $knowledgeArea->prefix() . '-' . $lastInserted;
                $this->knowledgeAreaRepository->incrementLastInserted($attributes['knowledge_area_id'], $attributes['event_uuid']);
            }
        } else {
            $attributes['project_code'] = $project->project_code;
        }

        $advisorProfessor   = $attributes['advisor_professor'];
        $coAdvisorProfessor = $attributes['co_advisor_professor'];

        $advisorProfessorModel = $this->userRepository->findOneBy('email', $advisorProfessor['email']);

        if (!$advisorProfessorModel) {
            $firstName = explode(' ', $advisorProfessor['name'])[0];
            $firstName = sanitize($firstName);
            $year      = Carbon::now()->year;

            $advisorProfessorModel = $this->userRepository->create(
                [
                    'name'      => $advisorProfessor['name'],
                    'email'     => $advisorProfessor['email'],
                    'password'  => Hash::make($firstName . $year),
                    'role_uuid' => RoleEnum::EVALUATOR->uuid(),
                ],
            );
        }

        $coAdvisorProfessorModel = $this->userRepository->findOneBy('email', $coAdvisorProfessor['email']);

        if (!$coAdvisorProfessorModel) {
            $firstName = explode(' ', $coAdvisorProfessor['name'])[0];
            $firstName = sanitize($firstName);
            $year      = Carbon::now()->year;

            $coAdvisorProfessorModel = $this->userRepository->create(
                [
                    'name'      => $coAdvisorProfessor['name'],
                    'email'     => $coAdvisorProfessor['email'],
                    'password'  => Hash::make($firstName . $year),
                    'role_uuid' => RoleEnum::EVALUATOR->uuid(),
                ],
            );
        }

        $this->knowledgeAreaRepository->syncForUser(
            [$knowledgeArea?->value],
            $advisorProfessorModel->uuid,
        );

        if ($advisorProfessor != $coAdvisorProfessor) {
            $this->knowledgeAreaRepository->syncForUser(
                [$knowledgeArea?->value],
                $coAdvisorProfessorModel->uuid,
            );
        }

        return $this->projectRepository->update($project, [
            'project_code'              => $attributes['project_code'],
            'title'                     => mb_strtoupper($attributes['title'], 'UTF-8'),
            'institution'               => $attributes['institution'] ?? '',
            'location'                  => $attributes['location'] ?? '',
            'advisor_professor_uuid'    => $advisorProfessorModel->uuid,
            'co_advisor_professor_uuid' => $coAdvisorProfessorModel->uuid,
            'students_name'             => $attributes['students_name'],
            'event_uuid'                => $attributes['event_uuid'],
            'knowledge_area_id'         => $attributes['knowledge_area_id'],
            'project_category_id'       => $attributes['project_category_id'],
            'project_teaching_level_id' => $attributes['project_teaching_level_id'],
        ]);
    }

    public function startProjectEvaluation(string $code, string $projectUuid): Collection
    {
        $userSession = getRedisSession();
        $eventUuid   = $userSession['event']['event_uuid'];
        $event       = $this->eventRepository->findOneBy('uuid', $eventUuid);

        $finalDate = Carbon::createFromFormat('Y-m-d H:i:s', $event->final_date, 'America/Manaus');

        if ($finalDate->isPast()) {
            throw new UnauthorizedHttpException('', __('exception.event.finished'));
        }

        $initialDate = Carbon::createFromFormat('Y-m-d H:i:s', $event->initial_date, 'America/Manaus');

        if ($initialDate->isFuture()) {
            throw new UnauthorizedHttpException('', __('exception.event.hasnt_start'));
        }

        $project = $this->projectRepository->findProjectByCodeUuidAndEvent($code, $projectUuid, $eventUuid);

        if (!$project) {
            throw new NotFoundHttpException(__('exception.project.not_found'));
        }

        $knowledgeAreas = Arr::map($userSession['knowledgeAreas'], function ($value) {
            return $value['id'];
        });

        if ($userSession['role']['is_evaluator'] && !in_array($project->knowledgeArea->id, $knowledgeAreas)) {
            throw new UnauthorizedHttpException('', __('exception.project.cannot_evaluate_area', [
                'knowledgeArea' => $project->knowledgeArea->description,
            ]));
        }
        UserEvaluationStarted::query()
            ->where('user_uuid', $userSession['uuid'])
            ->delete();

        UserEvaluationStarted::create([
            'user_uuid'    => $userSession['uuid'],
            'project_uuid' => $projectUuid,
        ]);

        return $this->criterionRepository->listQuestions($project->project_category_id, $eventUuid);
    }

    public function listEvaluationStarted(): Collection
    {
        $userSession = getRedisSession();

        $projectUuid = UserEvaluationStarted::query()
            ->where('user_uuid', $userSession['uuid'])
            ->get()
            ?->first()
            ?->project_uuid;

        if (!$projectUuid) {
            return UserEvaluationStarted::query()
                ->whereRaw('0')
                ->get();
        }

        $eventUuid      = null;
        
        if (array_key_exists('event', $userSession)) {
            $eventUuid  = $userSession['event']['event_uuid'];
        }

        $knowledgeAreas = $userSession['knowledgeAreas'];

        $knowledgeAreas = array_map(function ($value) {
            return $value['id'];
        }, $knowledgeAreas);

        return $this->projectRepository
            ->listForEvaluator(
                $userSession['uuid'],
                $knowledgeAreas,
                $eventUuid,
                $projectUuid
            );
    }

    public function list(?int $perPage = 15, ?int $page = 1): LengthAwarePaginator|Collection
    {
        $userSession    = getRedisSession();
        $eventUuid      = null;
        
        if (array_key_exists('event', $userSession)) {
            $eventUuid  = $userSession['event']['event_uuid'];
        }
        $knowledgeAreas = $userSession['knowledgeAreas'];

        $knowledgeAreas = array_map(function ($value) {
            return $value['id'];
        }, $knowledgeAreas);


        if ($userSession['role']['is_admin']) {
            return $this->projectRepository
                ->listForAdmins(
                    $eventUuid,
                )
                ->paginate($perPage, $page);
        }

        return $this->projectRepository
            ->listForEvaluator(
                $userSession['uuid'],
                $knowledgeAreas,
                $eventUuid,
            );
    }

    public function listForAdmin($eventUuid)
    {
        return $this->projectRepository
            ->listForAdmins(
                $eventUuid,
            );
    }

    public function show(string $projectUuid): ?Project
    {
        $userSession = getRedisSession();
        $eventUuid   = $userSession['event']['event_uuid'];
        $isAdmin     = $userSession['role']['is_admin'];

        $project = $this->projectRepository
            ->show(
                $projectUuid,
                $eventUuid,
                $isAdmin,
            )
            ->first();

        if (!$project) {
            throw new NotFoundHttpException(__('exception.project.not_found'));
        }

        return $project;
    }

    public function listBest()
    {
        $eventUuid = getRedisSession()['event']['event_uuid'];

        $projects = [];

        foreach (array_reverse(ProjectTeachingLevelEnum::cases()) as $teachingLevel) {
            $projects[] = [
                'title' => 'Premiações do ' . $teachingLevel->name(),
            ];
            foreach (KnowledgeAreasEnum::cases() as $knowledgeArea) {
                $projects[] = [
                    'title' => 'Área de conhecimento ' . $knowledgeArea->name(),
                ];

                $projects = array_merge($projects, $this->projectRepository
                    ->getBestProjectsByTeachingLevelAndKnowledgeArea(
                        $teachingLevel,
                        $eventUuid,
                        $knowledgeArea)
                    ->toArray());

                $projects[] = [];
            }
        }

        $projects[] = [
            'title' => 'Melhor Banner:',
        ];

        foreach (array_reverse(ProjectTeachingLevelEnum::cases()) as $teachingLevel) {
            $projects[] = [
                'title' => $teachingLevel->name(),
            ];

            $projects = array_merge($projects, $this->projectRepository
                ->getBestBySubCriterion(
                    $eventUuid,
                    $teachingLevel,
                    EvaluationSubCriterionEnum::BANNER,
                )
                ->toArray());

            $projects[] = [];
        }

        $projects[] = [];

        $projects[] = [
            'title' => 'Melhor Relatório de Trabalho:',
        ];

        foreach (array_reverse(ProjectTeachingLevelEnum::cases()) as $teachingLevel) {
            $projects[] = [
                'title' => $teachingLevel->name(),
            ];

            $projects = array_merge($projects, $this->projectRepository
                ->getBestBySubCriterion(
                    $eventUuid,
                    $teachingLevel,
                    EvaluationSubCriterionEnum::WORK_REPORT,
                )
                ->toArray());

            $projects[] = [];
        }
        $projects[] = [];

        $projects[] = [
            'title' => 'Melhor projeto nível médio/técnico:',
        ];

        $projects = array_merge($projects, $this->projectRepository
            ->getBestProjectsByTeachingLevel(
                ProjectTeachingLevelEnum::HIGH_SCHOOL,
                $eventUuid,
            )
            ->get()
            ->toArray());

        $projects[] = [];

        $projects[] = [
            'title' => 'Melhor projeto de nível fundamental:',
        ];

        $projects = array_merge($projects, $this->projectRepository
            ->getBestProjectsByTeachingLevel(
                ProjectTeachingLevelEnum::ELEMENTARY_SCHOOL,
                $eventUuid,
            )
            ->get()
            ->toArray());

        $projects[] = [];

        $projects[] = [
            'title' => 'Projeto de maior Impacto Socioambiental:',
        ];

        foreach (array_reverse(ProjectTeachingLevelEnum::cases()) as $teachingLevel) {
            $projects[] = [
                'title' => $teachingLevel->name(),
            ];

            $projects = array_merge($projects, $this->projectRepository
                ->getBestBySubCriterion(
                    $eventUuid,
                    $teachingLevel,
                    EvaluationSubCriterionEnum::AMBIENTAL_IMPACT,
                )
                ->toArray());

            $projects[] = [];
        }

        $projects[] = [];

        $projects[] = [
            'title' => 'Projeto de maior Inovação Tecnológica:',
        ];

        foreach (array_reverse(ProjectTeachingLevelEnum::cases()) as $teachingLevel) {
            $projects[] = [
                'title' => $teachingLevel->name(),
            ];

            $projects = array_merge($projects, $this->projectRepository
                ->getBestBySubCriterion(
                    $eventUuid,
                    $teachingLevel,
                    EvaluationSubCriterionEnum::TECHNOLOGICAL_INNOVATION,
                )
                ->toArray());

            $projects[] = [];
        }

        return $projects;
    }
}