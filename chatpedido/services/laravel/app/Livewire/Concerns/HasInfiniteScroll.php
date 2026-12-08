<?php

namespace App\Livewire\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

trait HasInfiniteScroll
{
    public int $loadedCount = 0;

    public function mountHasInfiniteScroll(): void
    {
        if ($this->loadedCount <= 0) {
            $this->loadedCount = $this->getInfiniteScrollPerPage();
        }
    }

    protected function getInfiniteScrollPerPage(): int
    {
        return 12;
    }

    public function loadMore(): void
    {
        if ($this->loadedCount <= 0) {
            $this->loadedCount = $this->getInfiniteScrollPerPage();
        }

        $this->loadedCount += $this->getInfiniteScrollPerPage();
    }

    public function resetInfiniteScroll(): void
    {
        $this->loadedCount = $this->getInfiniteScrollPerPage();
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return array{items: Collection<int, TModel>, hasMore: bool}
     */
    protected function paginateInfinite(Builder $query): array
    {
        $limit = $this->loadedCount > 0
            ? $this->loadedCount
            : $this->getInfiniteScrollPerPage();

        $records = $query->limit($limit + 1)->get();
        $hasMore = $records->count() > $limit;

        return [
            'items' => $hasMore ? $records->take($limit) : $records,
            'hasMore' => $hasMore,
        ];
    }
}
