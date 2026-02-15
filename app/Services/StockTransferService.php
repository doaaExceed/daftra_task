<?php

namespace App\Services;

use App\Models\Stock;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockTransferService
{
    /**
     * List stock transfers with optional filters and pagination.
     */
    public function list(Request $request): LengthAwarePaginator
    {
        $query = StockTransfer::query()->with([
            'items.inventoryItem',
            'sourceWarehouse',
            'destinationWarehouse',
            'sender',
            'receiver',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('source_warehouse_id')) {
            $query->where('source_warehouse_id', $request->source_warehouse_id);
        }
        if ($request->filled('destination_warehouse_id')) {
            $query->where('destination_warehouse_id', $request->destination_warehouse_id);
        }

        $perPage = (int) ($request->get('per_page') ?? $request->get('perPage') ?? 15) ?: 15;
        $page = (int) ($request->get('page') ?? $request->get('pageNumber') ?? 1) ?: 1;

        return $query->orderBy('id', 'desc')->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Create a new stock transfer with items.
     * Requires valid source and destination warehouses with sufficient stock.
     */
    public function store($request): StockTransfer
    {
        return DB::transaction(function () use ($request) {
            $transferData = $request->only(['source_warehouse_id', 'destination_warehouse_id', 'sender_id', 'receiver_id', 'notes', 'items']);

            $transfer = StockTransfer::create($transferData);

            foreach ($transferData['items'] as $item) {
                $stock = $this->getStock($item['inventory_item_id'], $transferData['source_warehouse_id']);

                if ($stock->on_hand_quantity < $item['quantity']) {
                    throw new InvalidArgumentException("Insufficient quantity for item {$item['inventory_item_id']}");
                }

                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'inventory_item_id' => $item['inventory_item_id'],
                    'quantity'          => $item['quantity'],
                    'current_on_hand_quantity' => $stock->on_hand_quantity,
                ]);
            }

            return $transfer;
        });
    }

    /**
     * Update transfer details. Only allowed when status is Open.
     */
    public function update(StockTransfer $transfer, array $data): StockTransfer
    {
        if ($transfer->status !== 'Open') {
            throw new InvalidArgumentException('Only Open transfers can be edited.');
        }

        return DB::transaction(function () use ($transfer, $data) {
            $transfer->update([
                'receiver_id' => $data['receiver_id'] ?? $transfer->receiver_id,
                'notes'       => $data['notes'] ?? $transfer->notes,
            ]);

            return $transfer;
        });
    }

    /**
     * Change transfer status. Validates state transition and updates stock accordingly.
     * Rollback occurs if reserved quantity is insufficient when completing transfer.
     */
    public function changeStatus(StockTransfer $transfer, string $newStatus): StockTransfer
    {
        $this->validateTransition($transfer->status, $newStatus);

        return DB::transaction(function () use ($transfer, $newStatus) {
            foreach ($transfer->items as $item) {
                $source = $this->getStock($item->inventory_item_id, $transfer->source_warehouse_id);
                $dest   = $this->getStock($item->inventory_item_id, $transfer->destination_warehouse_id);
                $qty = (float) $item->quantity;

                if ($transfer->status === 'Open' && $newStatus === 'Transferred') {
                    if ($source->on_hand_quantity < $qty) {
                        throw new InvalidArgumentException("Insufficient quantity for item {$item->inventory_item_id}");
                    }
                    $source->on_hand_quantity -= $qty;
                    $source->reserved_quantity += $qty;
                    $transfer->transferred_date = now();
                } elseif ($transfer->status === 'Transferred' && $newStatus === 'Completed') {
                    if ($source->reserved_quantity < $qty) {
                        throw new InvalidArgumentException("Insufficient reserved quantity for item {$item->inventory_item_id}. Required: {$qty}, Available: {$source->reserved_quantity}");
                    }
                    $source->reserved_quantity -= $qty;
                    $dest->on_hand_quantity += $qty;
                    $transfer->receiver_id = auth()->id();
                    $transfer->completed_date = now();
                } elseif ($transfer->status === 'Transferred' && $newStatus === 'Open') {
                    $source->on_hand_quantity += $qty;
                    $source->reserved_quantity -= $qty;
                    $transfer->receiver_id = null;
                    $transfer->completed_date = null;
                    $transfer->transferred_date = null;
                }

                $source->save();
                $dest->save();
            }

            $transfer->status = $newStatus;
            $transfer->save();

            return $transfer->refresh();
        });
    }

    /**
     * Delete transfer. Only allowed when status is Open.
     */
    public function delete(StockTransfer $transfer): void
    {
        if ($transfer->status !== 'Open') {
            throw new InvalidArgumentException('Only Open transfers can be deleted.');
        }
        $transfer->delete();
    }

    /**
     * Validate that the requested status transition is allowed.
     */
    private function validateTransition(string $current, string $new): void
    {
        $allowed = [
            'Open'        => ['Transferred', 'Cancelled'],
            'Transferred' => ['Completed', 'Open'],
            'Completed'   => [],
            'Cancelled'   => [],
        ];
        if (! isset($allowed[$current]) || ! in_array($new, $allowed[$current])) {
            throw new InvalidArgumentException("Cannot change status from {$current} to {$new}");
        }
    }

    /**
     * Get or create stock record for item in warehouse.
     */
    private function getStock(int $itemId, int $warehouseId): Stock
    {
        return Stock::firstOrCreate(
            ['warehouse_id' => $warehouseId, 'inventory_item_id' => $itemId],
            ['on_hand_quantity' => 0, 'reserved_quantity' => 0, 'transferred_quantity' => 0]
        );
    }
}
