<?php

namespace App\Domain\Services;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Domain\Enum\ProjectCategoryEnum;
use App\Domain\Repositories\EvaluationRepository;
use App\Domain\Repositories\ProjectRepository;
use App\Models\UserEvaluationStarted;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class EvaluationService
{
    public function __construct(
        private EvaluationRepository $evaluationRepository,
        private ProjectRepository    $projectRepository,
    ) {}

    public function createEvaluations(array $data): void
    {
        $userSession = getRedisSession();
        $eventUuid   = $userSession['event']['event_uuid'];
        $projectUuid = $data['project_uuid'];
        $evaluations = $data['evaluations'];

        $project = $this->projectRepository->findProjectByUuidAndEvent($projectUuid, $eventUuid);

        if (!$project) {
            throw new NotFoundHttpException(__('exception.project.not_found'));
        }

        if (App::isProduction()) {
            $validationCode = $data['validationCode'];

            $validationCodeVerify = generateValidationCode($project->project_code);
            if ($validationCode != $validationCodeVerify) {
                throw new UnauthorizedHttpException('', __('exception.project.validation_code_invalid'));
            }
        }

        $knowledgeAreas = Arr::map($userSession['knowledgeAreas'], function ($value) {
            return $value['id'];
        });

        if ($userSession['role']['is_evaluator'] && !in_array($project->knowledgeArea->id, $knowledgeAreas)) {
            throw new UnauthorizedHttpException('', __('exception.project.cannot_evaluate_area', [
                'knowledgeArea' => $project->knowledgeArea->description,
            ]));
        }

        if ($this->evaluationRepository->verifyUserEvaluatedProject($userSession['uuid'], $projectUuid)) {
            throw new UnauthorizedHttpException('', __('exception.evaluation.project_already_evaluated'));
        }

        $subCriteriaEvaluated = [];

        foreach ($evaluations as $evaluation) {
            $subCriterionId = $evaluation['sub_criterion_id'];
            if (in_array($subCriterionId, $subCriteriaEvaluated)) {
                throw new UnprocessableEntityHttpException(__('exception.evaluation.duplicated_sub_criterion', [
                    'sub_criterion' => EvaluationSubCriterionEnum::from($subCriterionId)->name()
                ]));
            }

            $subCriteriaEvaluated[] = $subCriterionId;

            if (EvaluationSubCriterionEnum::from($subCriterionId)->required()) {
                $subCriteriaRequired[] = $subCriterionId;
            }
        }

        $category = ProjectCategoryEnum::from($project->projectCategory->id);

        if ($subCriteriaRequired != EvaluationSubCriterionEnum::getRequiredIdsByCategory($category)) {
            $subCriteriaRequired = array_map(function ($value) {
                return EvaluationSubCriterionEnum::from($value)->name();
            }, $subCriteriaRequired);

            throw new UnprocessableEntityHttpException(__('exception.evaluation.required_sub_criterion', [
                'category'               => $project->projectCategory->description,
                'sub_criterion_required' => implode(', ', array_diff(EvaluationSubCriterionEnum::getRequiredNamesByCategory($category), $subCriteriaRequired)),
            ]));
        }

        $scores = [];

        foreach ($evaluations as $evaluation) {
            $subCriterionId   = $evaluation['sub_criterion_id'];
            $subCriterionEnum = EvaluationSubCriterionEnum::from($subCriterionId);
            $criterionId      = $subCriterionEnum->criterion()->value;

           $this->evaluationRepository->create([
               'criterion_id'     => $criterionId,
               'sub_criterion_id' => $subCriterionId,
               'project_uuid'     => $projectUuid,
               'score'            => $evaluation['score'],
               'active'           => $userSession['is_approved'],
           ]);


            if ($subCriterionEnum->required()) {
                $scores[$criterionId][] = [
                    $evaluation['score'],
                ];
            }
        }

        foreach ($scores as $criterion => $evaluationsFromCriterion) {
            $evaluationsFromCriterion = collect($evaluationsFromCriterion);
            $scores[$criterion]       = $evaluationsFromCriterion->avg('0');
        }

        if ($userSession['is_approved']) {
            $scores = collect($scores);

            $average = $scores->avg();

            $this->projectRepository->increaseAverage(
                $average,
                $projectUuid,
                $eventUuid
            );
        }

        UserEvaluationStarted::query()
            ->where('user_uuid', $userSession['uuid'])
            ->where('project_uuid', $projectUuid)
            ->delete();
    }

    public function changeEvaluationStatus(array $data): void
    {
        $userCreated = $data['created_uuid'];
        $projectUuid = $data['project_uuid'];

        $oldStatus = $this->evaluationRepository->findEvaluationStatus($userCreated, $projectUuid);

        if ($oldStatus === null) {
            throw new NotFoundHttpException(__('exception.evaluation.project_not_found_or_not_evaluated_by_user'));
        }

        $active = $this->evaluationRepository->changeEvaluationStatus($userCreated, $projectUuid, $oldStatus);

        $average = $this->evaluationRepository->getAverageByUser($userCreated, $projectUuid);

        if ($active) {
            $this->projectRepository->increaseAverage($average, $projectUuid, getRedisSession()['event']['event_uuid']);
            return;
        }

        $this->projectRepository->decreaseAverage($average, $projectUuid, getRedisSession()['event']['event_uuid']);
    }

    public function exportEvaluators(string $eventUuid = ''): array
    {
        if (!$eventUuid) {
            $eventUuid = getRedisSession()['event']['event_uuid'];
        }

        return $this->evaluationRepository
            ->listEvaluatorsToExport($eventUuid)
            ->toArray();
    }
}
