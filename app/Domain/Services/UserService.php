<?php

namespace App\Domain\Services;

use App\Domain\Enum\RoleEnum;
use App\Domain\Repositories\KnowledgeAreaRepository;
use App\Domain\Repositories\UserRepository;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UserService
{
    public function __construct(
        private UserRepository          $userRepository,
        private KnowledgeAreaRepository $knowledgeAreaRepository,
    ) {}

    public function findForLogin(string $email, string $password): array
    {
        $auth = Auth::attempt([
            'email'    => $email,
            'password' => $password,
        ]);

        if (!$auth) {
            throw new UnauthorizedHttpException('', __('exception.auth.invalid_credentials'));
        }

        return [
            'token' => $auth,
            'type'  => 'Bearer',
        ];
    }

    public function import(array $attributes): User
    {
        $user = $this->userRepository
            ->importEvaluator(
                [
                    'name'     => $attributes['name'],
                    'email'    => $attributes['email'],
                    'password' => $attributes['password'],
                    'contact'  => $attributes['contact'],
                    'document' => $attributes['document'],
                ],
            );

        if (array_key_exists('knowledgeAreas', $attributes) && !empty($attributes['knowledgeAreas'])) {
            $this->knowledgeAreaRepository->syncForUser($attributes['knowledgeAreas'], $user->uuid);
        }

        if (!$this->userRepository->verifyUserHasRoleOnEvent($attributes['event_uuid'], $user->uuid)) {
            $this->userRepository->setUserRoleOnEvent(
                $attributes['event_uuid'],
                $user->uuid,
                RoleEnum::EVALUATOR,
            );
        }

        return $user;
    }
}
