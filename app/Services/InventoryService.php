<?php
namespace App\Services;

use App\Queries\InventoryQuery;
class InventoryService
{
    public function __construct(
        private InventoryQuery $query
    ) {}

    /**
     * List inventory stocks with filters and pagination.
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

