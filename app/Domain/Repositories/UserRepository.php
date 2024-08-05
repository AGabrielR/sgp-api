<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserRepository extends RepositoryAbstract
{
    protected $model = User::class;

    public function setUserRoleOnEvent(string $eventUuid, string $userUuid, RoleEnum $role): void
    {
        DB::table('user_role_event')
            ->upsert([
                [
                    'user_uuid'  => $userUuid,
                    'event_uuid' => $eventUuid,
                    'role_uuid'  => $role->uuid(),
                ],
            ], [
                'user_uuid',
                'event_uuid',
            ], ['role_uuid']);
    }

    public function removeKnowledgeArea(string $userUuid, KnowledgeAreasEnum $knowledgeArea): bool
    {
        return DB::table('user_knowledge_areas')
            ->where('user_uuid', $userUuid)
            ->where('knowledge_area_id', $knowledgeArea->value)
            ->delete();
    }

    public function importEvaluator(array $attributes): User
    {
        return $this->createModel()
            ->updateOrCreate(
                [
                    'email' => $attributes['email'],
                ]
                ,
                [
                    'name'     => $attributes['name'],
                    'password' => $attributes['password'],
                    'contact'  => $attributes['contact'],
                    'document' => $attributes['document'],
                ]);
    }

    public function verifyUserHasRoleOnEvent(string $eventUuid, string $userUuid): bool
    {
        return DB::table('user_role_event')
            ->where(
                [
                    'user_uuid'  => $userUuid,
                    'event_uuid' => $eventUuid,
                ],
            )->exists();
    }

    public function getUserDataByEmail(string $email): ?User
    {
        return $this->createModel()
            ->select('*')
            ->with(['knowledgeArea', 'events'])
            ->where('email', $email)
            ->get()
            ->first();
    }
}
