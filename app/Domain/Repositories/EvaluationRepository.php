<?php

namespace App\Domain\Repositories;

use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Support\Facades\DB;

class EvaluationRepository extends RepositoryAbstract
{
    protected $model = Evaluation::class;

    public function verifyUserEvaluatedProject(string $userUuid, string $projectUuid): bool
    {
        return $this->createModel()
            ->where([
                'created_by' => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->groupBy('project_uuid')
            ->exists();
    }

    public function getEvaluationAverage($userUuid, $projectUuid)
    {
        return $this->createModel()
            ->select([
                DB::raw('AVG(`score`) as average'),
                ])
            ->where([
                'created_by' => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->groupBy(['project_uuid', 'created_by'])
            ->first()
            ->average;
    }

    public function listEvaluations(string $userUuid)
    {
        return Criterion::select([
                'criteria.*'
            ])
            ->with(['subCriteria.evaluations'])
            ->whereRelation('subCriteria.evaluations.userCreated', 'uuid', $userUuid)
            ->get();
    }
}