<?php

namespace App\Services;

use App\Queries\InventoryItemQuery;

class InventoryItemService
{
    public function __construct(
        private InventoryItemQuery $query
    ) {}

    /**
     * List inventory items with filters and pagination.
     */
    public function list($request)
    {
        $query = $this->query->build($request);

        if ($request->get('queryType') === 'all') {
            return $query->get();
        }

        return $query->paginate($request->get('perPage', 15));
    }
}
