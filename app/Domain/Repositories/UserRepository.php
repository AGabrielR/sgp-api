<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Fluent;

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
            'name'           => $data['name'],
            'email'          => $data['email'],
            'is_approved'    => $isApproved,
            'contact'        => $data['contact'],
            'document'       => $data['document'],
            'password'       => $data['password'],
            'temporary_pass' => array_key_exists('temporary_pass', $data) ? $data['temporary_pass'] : false,
            'role_uuid'      => RoleEnum::EVALUATOR->uuid(),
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

    public function listUsers(array $filters, array $userSession): LengthAwarePaginator
    {
        $filters = new Fluent($filters);

        $query = $this->createModel()
            ->select('*')
            ->with([
                'knowledgeAreas',
                'role',
            ])
            ->when(is_null($filters->get('is_approved')) == false,
                function ($query) use ($filters) {
                    $query->where('is_approved', (int)($filters->get('is_approved') == 'true'));
                });


        return $query->paginate($filters->get('per_page', 15), $filters->get('page', 1));
    }
}
