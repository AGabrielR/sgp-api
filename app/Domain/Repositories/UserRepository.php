<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class UserRepository extends RepositoryAbstract
{
    protected $model = User::class;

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
                    'name'      => $attributes['name'],
                    'password'  => $attributes['password'],
                    'contact'   => $attributes['contact'],
                    'document'  => $attributes['document'],
                    'role_uuid' => RoleEnum::EVALUATOR->uuid(),
                ]);
    }

    public function createUser(array $data, bool $isApproved = true): User
    {
        return $this->create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'is_approved' => $isApproved,
            'contact'     => $data['contact'],
            'document'    => $data['document'],
            'password'    => $data['password'],
            'role_uuid'   => RoleEnum::EVALUATOR->uuid(),
        ]);
    }

    public function getUserDataByEmail(string $email): ?User
    {
        return $this->createModel()
            ->select('*')
            ->with([
                'knowledgeArea',
                'events',
                'role',
                'role.permissions',
            ])
            ->where('email', $email)
            ->get()
            ->first();
    }

    public function listUsers(array $filters, array $userSession): Collection
    {
        $query = $this->createModel()
            ->select('*')
            ->with([
                'knowledgeArea',
                'events',
            ]);

        return $query->get();
    }
}
