<?php

namespace App\Domain\Services;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\RoleEnum;
use App\Domain\Repositories\ProjectRepository;
use App\Domain\Repositories\UserRepository;
use App\Models\Project;
use Carbon\Carbon;
use Hash;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ProjectService
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private UserRepository    $userRepository,
    ) {}

    public function create(array $attributes): Project
    {
        $attributes['event_uuid'] = $attributes['event_uuid'] ?? getRedisSession()['event']['event_uuid'];

        if ($this->projectRepository->existsProjectByCodeAndEvent($attributes['project_code'], $attributes['event_uuid'])) {
            throw new UnprocessableEntityHttpException(__('exception.project.already_exists_code', [
                'code' => $attributes['project_code'],
            ]));
        }

        $advisorProfessor   = $attributes['advisor_professor'];
        $coAdvisorProfessor = $attributes['co_advisor_professor'];

        if (
            str_contains($advisorProfessor['email'], '.cx@ifms.edu.br')
            || str_contains($coAdvisorProfessor['email'], '.cx@ifms.edu.br')
        ) {
            throw new UnauthorizedHttpException('', __('exception.auth.no_permission'));
        }

        $advisorProfessorModel = $this->userRepository->findOneBy('email', $advisorProfessor['email']);

        if (!$advisorProfessorModel) {
            $firstName = explode(' ', $advisorProfessor['name'])[0];
            $firstName = sanitize($firstName);
            $year      = Carbon::now()->year;

            $advisorProfessorModel = $this->userRepository->create(
                [
                    'name'     => $advisorProfessor['name'],
                    'email'    => $advisorProfessor['email'],
                    'password' => Hash::make($firstName . $year),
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
                    'name'     => $coAdvisorProfessor['name'],
                    'email'    => $coAdvisorProfessor['email'],
                    'password' => Hash::make($firstName . $year),
                ],
            );
        }

        $knowledgeArea = KnowledgeAreasEnum::tryFrom($attributes['knowledge_area_id']);

        $this->userRepository->removeKnowledgeArea(
            $advisorProfessorModel->uuid,
            $knowledgeArea);

        if ($advisorProfessor != $coAdvisorProfessor) {
            $this->userRepository->removeKnowledgeArea(
                $coAdvisorProfessorModel->uuid,
                $knowledgeArea);
        }

        return $this->projectRepository->create([
            'project_code'              => $attributes['project_code'],
            'title'                     => strtoupper($attributes['title']),
            'institution'               => $attributes['institution'],
            'advisor_professor_uuid'    => $advisorProfessorModel->uuid,
            'co_advisor_professor_uuid' => $coAdvisorProfessorModel->uuid,
            'students_name'             => $attributes['students_name'],
            'event_uuid'                => $attributes['event_uuid'],
            'knowledge_area_id'         => $attributes['knowledge_area_id'],
            'project_category_id'       => $attributes['project_category_id'],
            'project_teaching_level_id' => $attributes['project_teaching_level_id'],
        ]);
    }
}