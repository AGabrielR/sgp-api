<?php

namespace App\Domain\Services;

use App\Domain\Repositories\ProjectTeachingLevelRepository;
use Illuminate\Database\Eloquent\Collection;

class ProjectTeachingLevelService
{
    public function __construct(
        private ProjectTeachingLevelRepository $projectTeachingLevelRepository,
    ){}

    public function list(): Collection
    {
        return $this->projectTeachingLevelRepository->all();
    }
}