<?php

namespace App\Http\Controllers;

use App\Domain\Services\UserService;
use App\Http\Requests\User\CreateEvaluatorRequest;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService,
    ) {}

    public function createEvaluator(CreateEvaluatorRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = $this->userService->import($data);

        return $this->buildSuccessResponse(__('message.user.evaluator_created'), $user);
    }
}