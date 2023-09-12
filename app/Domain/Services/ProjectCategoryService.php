<?php

namespace App\Domain\Services;

use App\Domain\Repositories\ProjectCategoryRepository;
use Illuminate\Database\Eloquent\Collection;

class ProjectCategoryService
{
    public function __construct(
        private ProjectCategoryRepository $projectCategoryRepository
    ){}

    public function list(): Collection
    {
        return $this->projectCategoryRepository->all();
    }
}