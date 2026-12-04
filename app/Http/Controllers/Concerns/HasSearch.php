<?php

namespace App\Http\Controllers\Concerns;

trait HasSearch
{
    protected function searchTerm(): string
    {
        return trim((string) request()->input('q', ''));
    }

    protected function applySearch($query, array $columns): void
    {
        $term = $this->searchTerm();

        if ($term === '') {
            return;
        }

        $query->where(function ($builder) use ($columns, $term) {
            foreach ($columns as $index => $column) {
                $method = $index === 0 ? 'where' : 'orWhere';
                $builder->{$method}($column, 'like', '%'.$term.'%');
            }
        });
    }
}
