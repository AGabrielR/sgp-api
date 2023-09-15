<?php

namespace App\Domain\Services;

use App\Domain\Repositories\EvaluationRepository;

class EvaluationService
{
    public function __construct(
        private EvaluationRepository $evaluationRepository,
    ) {}
}