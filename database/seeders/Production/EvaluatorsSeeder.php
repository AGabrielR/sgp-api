<?php

namespace Database\Seeders\Production;

use App\Domain\Services\UserService;
use Database\Seeders\EvaluatorImport\EvaluatorImport;
use Illuminate\Database\Seeder;

class EvaluatorsSeeder extends Seeder
{
    public function run(): void
    {
        /** @var EvaluatorImport $evaluatorImport */
        $evaluatorImport = app(EvaluatorImport::class);
        /** @var UserService $userService */
        $userService = app(UserService::class);

        $evaluatorsToImport = $evaluatorImport->importFromFile();

        foreach ($evaluatorsToImport as $evaluator) {
            $user = $userService->import(
                $evaluator,
            );
            $userService->sendEmailWelcome($user);
        }
    }
}