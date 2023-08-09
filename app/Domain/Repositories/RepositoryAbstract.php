<?php

namespace App\Domain\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class RepositoryAbstract implements RepositoryInterface
{

    protected $model;

    public function all(array $attributes = ['*']): Collection
    {
        return $this->createModel()
            ->select($attributes)
            ->get();
    }

    public function create(array $data = []): Model
    {
        $instance = $this->createModel();

        $instance->fill($data);

        $instance->save();

        return $instance;
    }

    public function findOneBy(string $key, mixed $value, string $operator = '='): ?Model
    {
        return $this->findBy($key, $value, $operator)->first();
    }

    public function findBy(string $key, mixed $value, string $operator = '='): ?Collection
    {
        $instance = $this->createModel();

        if (is_array($value)) {
            return $instance->whereIn($key, $value);
        }

        return $instance->where($key, $value, $operator);
    }

    public function update(Model $instance, array $attributes = []): Model
    {
        $instance->fill($attributes);

        $instance->save();

        return $instance;
    }

    public function delete(Model $instance): bool
    {
        return $instance
            ->delete();
    }

    public function setModel(Model $instance): void
    {
        $this->model = $instance;
    }

    public function createModel(): Model
    {
        return new $this->model();
    }
}
