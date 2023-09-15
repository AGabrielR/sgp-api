<?php

namespace App\Domain\Repositories;

use App\Models\Evaluation;

class EvaluationRepository extends RepositoryAbstract
{
    protected $model = Evaluation::class;
}