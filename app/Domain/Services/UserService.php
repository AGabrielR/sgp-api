<?php

namespace App\Domain\Services;

use App\Domain\Repositories\EvaluationRepository;
use App\Domain\Repositories\KnowledgeAreaRepository;
use App\Domain\Repositories\PasswordTokenRepository;
use App\Domain\Repositories\UserRepository;
use App\Mail\GenerateTokenResetPasswordMail;
use App\Mail\WelcomeMail;
use App\Models\PasswordToken;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UserService
{
    public function __construct(
        private UserRepository          $userRepository,
        private EvaluationRepository    $evaluationRepository,
        private PasswordTokenRepository $passwordTokenRepository,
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

    public function verifyUserByUuid(string $uuid): ?User
    {
        $user = $this->userRepository->getUserDataByUuid($uuid);

        if (is_null($user)) {
            throw new NotFoundHttpException(__('exception.user.not_found'));
        }

        return $user;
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

        return $user;
    }

    public function editUserInfo(array $attributes): User
    {
        $user = $this->userRepository->findOneBy('uuid', $attributes['uuid']);

        if (!$user) {
            throw new NotFoundHttpException(__('exception.user.not_found'));
        }

        if ($attributes['change_password']) {
            $attributes['password']           = Hash::make(substr($user->document, 0, 4));
            $attributes['temporary_password'] = true;
        }

        $approvedChanged = ! $user->is_approved == $attributes['is_approved'];

        $user->fill($attributes)->save();

        if (array_key_exists('knowledge_areas', $attributes) && !empty($attributes['knowledge_areas'])) {
            $this->knowledgeAreaRepository->syncForUser($attributes['knowledge_areas'], $user->uuid);
        }

        $this->evaluationRepository
            ->changeUserApprove(
                $user->uuid,
                $approvedChanged,
                $user->is_approved
            );

        return $user->load(['knowledgeAreas']);
    }

    private function saveTokenResetPassword(User $user): PasswordToken
    {
        $tokenData = $this->passwordTokenRepository->findOneBy('email', $user->email);

        if ($tokenData) {
            throw new UnauthorizedHttpException('', __('exception.token_password.already_requested'));
        }

        $userPass = $this->userRepository->findOneBy('uuid', $user->uuid)->makeVisible(['password'])->password;

        $token = substr(md5($user->name . $userPass), 0, 5);

        return $this->passwordTokenRepository->create([
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    public function sendEmailResetPassword(User $user)
    {
        $tokenData = $this->saveTokenResetPassword($user);

        Mail::to($user->email)
            ->queue(new GenerateTokenResetPasswordMail($tokenData, $user));
    }

    public function sendEmailWelcome(User $user)
    {
        Mail::to($user->email)
            ->queue(new WelcomeMail($user));
    }

    public function changeUserPassword(string $userUuid, string $newPassword, bool $needsToBeTemporaryPass = false): User
    {
        $user = $this->userRepository->findOneBy('uuid', $userUuid);

        if (!$user) {
            throw new NotFoundHttpException(__('exception.user.not_found'));
        }

        if ($needsToBeTemporaryPass && !$user->temporary_password) {
            throw new UnauthorizedHttpException('', __('exception.user.dont_has_temporary_password'));
        }

        $user->fill([
            'password'           => Hash::make($newPassword),
            'temporary_password' => false,
        ])->save();

        if (!$needsToBeTemporaryPass) {
            $this->passwordTokenRepository
                ->findOneBy('email', $user->email)
                ->delete();
        }

        return $user;
    }

    public function findOneBy(string $field, mixed $value, string $operator = '='): User
    {
        $user = $this->userRepository->findOneBy($field, $value, $operator);

        if (!$user) {
            throw new NotFoundHttpException(__('exception.user.not_found'));
        }

        return $user;
    }

    public function listUsers(array $filters = []): LengthAwarePaginator
    {
        $userSession = getRedisSession();

        return $this->userRepository
            ->listUsers($filters, $userSession);
    }

    public function createUser(array $data, bool $isApproved = true): User
    {
        $userExists = $this->userRepository
            ->findOneBy('email', $data['email'])
            ?->exists;

        if ($userExists) {
            throw new UnauthorizedHttpException('', __('exception.user.duplicated_mail'));
        }

        $user = $this->userRepository
            ->createUser($data, $isApproved);

        $this->knowledgeAreaRepository
            ->syncForUser($data['knowledge_areas'], $user->uuid);

        return $user;
    }

    public function getUsersEvaluatedByEvent(string $eventUuid): Collection
    {
        return $this->userRepository
            ->getUsersEvaluatedByEvent($eventUuid);
    }
}
