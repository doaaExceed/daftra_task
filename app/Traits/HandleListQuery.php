<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HandleListQuery
{
    /**
     * Apply search, sorting and pagination to query.
     */
    protected function handleListQuery(Builder $query, $request)
    {
        if ($request->filled('search') && property_exists($this, 'searchable')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                foreach ($this->searchable as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $query->orderBy(
            $request->get('sortBy', 'id'),
            $request->get('sortDir', 'desc')
        );

        if ($request->get('queryType') === 'all') {
            return $query->get();
        }

        return $query->paginate($request->get('perPage', 15));
    }
}
