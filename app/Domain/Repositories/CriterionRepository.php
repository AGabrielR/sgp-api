<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\ProjectCategoryEnum;
use App\Models\Criterion;
use Illuminate\Database\Eloquent\Collection;

class CriterionRepository extends RepositoryAbstract
{
    protected $model = Criterion::class;

    public function listQuestions(int|ProjectCategoryEnum $categoryId, string $eventUuid): Collection
    {
        if ($categoryId instanceof ProjectCategoryEnum) {
            $categoryId  = $categoryId->value;
        }

        return $this->createModel()
            ->select([
                'criteria.*'
            ])
            ->with(['subCriteria'])
            ->join('criterion_event', 'criterion_event.criterion_id', 'criteria.id')
            ->where('criterion_event.event_uuid', $eventUuid)
            ->where(function ($query) use ($categoryId) {
                return $query->where('criteria.project_category_id', $categoryId)
                    ->orWhereNull('criteria.project_category_id');
            })
            ->get();
    }
}