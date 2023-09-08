<?php

namespace App\Domain\Services;

use App\Domain\Repositories\KnowledgeAreaRepository;
use App\Models\KnowledgeArea;
use Illuminate\Database\Eloquent\Collection;

class KnowledgeAreaService
{
    public function __construct(
        private KnowledgeAreaRepository $knowledgeAreaRepository
    ){
    }

    public function create(array $attributes): KnowledgeArea
    {
        return $this->knowledgeAreaRepository->create($attributes);
    }

    public function list(): Collection
    {
        return $this->knowledgeAreaRepository->all();
    }

    public function syncAreasToEvent(array $knowledgeAreaIds, string $eventUuid): void
    {
        $this->knowledgeAreaRepository->syncAreasToEvent($knowledgeAreaIds, $eventUuid);
    }

    public function syncForUser(array $knowledgeAreaIds, string $userUuid): void
    {
        $this->knowledgeAreaRepository->syncForUser($knowledgeAreaIds, $userUuid);
    }
}