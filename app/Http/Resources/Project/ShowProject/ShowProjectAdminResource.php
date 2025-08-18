<?php

namespace App\Http\Resources\Project\ShowProject;

use App\Domain\Repositories\EvaluationRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ShowProjectAdminResource extends ShowProjectResource
{
    public function toArray(Request $request): array
    {
        $resource = parent::toArray($request);

        /** @var EvaluationRepository $evaluationRepository */
        $evaluationRepository = app(EvaluationRepository::class);

        $evaluationsFormatted = [];
        $criterion            = [];

        foreach ($this->evaluations as $evaluation) {
            $criterion[$evaluation->userCreated->uuid][$evaluation->criterion->id][] = [
                'criterion_id'          => $evaluation->criterion->id,
                'criterion_description' => $evaluation->criterion->description,
                'sub_criterion_id'      => $evaluation->subCriterion->id,
                'question'              => $evaluation->subCriterion->question,
                'score'                 => (float)$evaluation->score,
            ];
        }

        $criterion = collect($criterion);

        foreach ($this->evaluations as $evaluation) {
            $userUuids = Arr::map($evaluationsFormatted, function ($value) {
                return $value['uuid'];
            });

            if (!in_array($evaluation->userCreated->uuid, $userUuids)) {
                $evaluationsFormatted[] = [
                    'average'    => (float)$evaluationRepository->getAverageByUser($evaluation->userCreated->uuid, $this->uuid),
                    'uuid'       => $evaluation->userCreated->uuid,
                    'active'     => $evaluation->active,
                    'created_by' => $evaluation->userCreated->name,
                    'criterion'  => collect($criterion->get($evaluation->userCreated->uuid)),
                ];
            }
        }

        $resource['average']              = (float)$this->average_score;
        $resource['location']             = $this->location;
        $resource['evaluations_quantity'] = (int)$this->evaluations_quantity;
        $resource['evaluations']          = $evaluationsFormatted;

        return $resource;
    }
}