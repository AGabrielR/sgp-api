<?php

namespace App\Domain\Services;

use App\Domain\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UserService
{
    public function __construct(
        private UserRepository $userRepository,
    ){
    }

    public function findForLogin(string $email, string $password): array
    {
        $auth = Auth::attempt([
            'email' => $email,
            'password' => $password
        ]);

        if (!$auth) {
            throw new UnauthorizedHttpException('', __('exception.auth.invalid_credentials'));
        }

        return  [
            'token' => $auth,
            'type'  => 'Bearer',
        ];
    }
}
