<?php

namespace App\Domain\Services;

use App\Domain\Repositories\PasswordTokenRepository;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class PasswordTokenService
{
    public function __construct(
        private PasswordTokenRepository $passwordTokenRepository,
    ) {}

    public function validateToken(string $token, string $email)
    {
        $tokenModel = $this->passwordTokenRepository->validateToken($token, $email);

        if (!$tokenModel) {
            throw new UnauthorizedHttpException('', __('exception.token_password.not_exist'));
        }
    }
}