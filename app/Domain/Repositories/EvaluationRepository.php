<?php

namespace App\Domain\Repositories;

use App\Models\Evaluation;

class EvaluationRepository extends RepositoryAbstract
{
    protected $model = Evaluation::class;

    public function verifyUserEvaluatedProject($userUuid, $projectUuid): bool
    {
        return $this->createModel()
            ->where([
                'created_by' => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->groupBy('project_uuid')
            ->exists();
    }
}