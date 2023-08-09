<?php

namespace App\Domain\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

interface RepositoryInterface
{
    public function all(array $attributes = ['*']): Collection;

    public function create(array $data = []): Model;

    public function findOneBy(string $key, mixed $value, string $operator = '='): ?Model;

    public function findBy(string $key, mixed $value, string $operator): ?Collection;

    public function update(Model $instance, array $attributes = []): Model;

    public function delete(Model $instance): bool;

    public function setModel(Model $instance): void;

    public function createModel(): Model;
}
