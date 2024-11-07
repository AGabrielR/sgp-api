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

    public function getUserDataByUuid(string $uuid): ?User
    {
        return $this->createModel()
            ->select('*')
            ->with([
                'knowledgeAreas',
                'role',
                'role.permissions',
            ])
            ->where('uuid', $uuid)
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
                })
            ->when(is_null($filters->get('knowledge_areas')) == false,
                function ($query) use ($filters) {
                    $query->whereRelation('knowledgeAreas', 'id', $filters->get('knowledge_areas'));
                })
            ->when(is_null($filters->get('name')) == false,
                function ($query) use ($filters) {
                    $name = $filters->get('name');
                    $query->where('name', 'like', "%$name%");
                })
            ->when(is_null($filters->get('email')) == false,
                function ($query) use ($filters) {
                    $email = $filters->get('email');
                    if (strpos('@', $email) === false) {
                        $email = "%$email%@%";
                    } else {
                        $email = "%$email%";
                    }

                    $query->where('email', 'like', $email);
                })
            ->when($filters->get('order_desc', false) == 1, function ($query) use ($filters) {
                   $query->orderByDesc($filters->get('order_by', 'created_at'));
            })
            ->when(!$filters->get('order_desc') == 1, function ($query) use ($filters) {
                   $query->orderBy($filters->get('order_by', 'created_at'));
            });

        return $query->paginate($filters->get('per_page', 15), $filters->get('page', 1));
    }

    public function getUsersEvaluatedByEvent(string $eventUuid): Collection
    {
        return $this->createModel()
            ->select('*')
            ->whereExists(function ($query) use ($eventUuid) {
                $query->select(DB::raw(1))
                    ->from('evaluations')
                    ->join('projects', 'projects.uuid', 'evaluations.project_uuid')
                    ->whereRaw('created_by = users.uuid')
                    ->where('evaluations.active', 1)
                    ->where('projects.event_uuid', $eventUuid)
                    ->groupBy('evaluations.project_uuid')
                ;
            })
            ->get();
    }
}
