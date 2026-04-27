<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockItem;
use App\Models\StockCheckLog;

class StockController extends Controller
{
    public function index()
    {
        $items = StockItem::with('surgery')->get();
        $lowStockItems = $items->filter(fn($i) => in_array($i->computed_status, ['low', 'critical', 'expiring']));
        $surgeries = \App\Models\Surgery::all();
        return view('stock.index', compact('items', 'lowStockItems', 'surgeries'));
    }

    /**
     * Staff submits a stock count check.
     * Records previous_quantity BEFORE the update so we have a full before/after audit trail.
     */
    public function submitCheck(Request $request)
    {
        $request->validate(['counts' => 'required|array']);

        foreach ($request->counts as $itemId => $quantity) {
            $item = StockItem::find($itemId);
            if (!$item) continue;

            $previousQty = $item->current_quantity;   // ← capture BEFORE update

            $item->update(['current_quantity' => (int) $quantity]);

            StockCheckLog::create([
                'stock_item_id'     => $itemId,
                'item_name'         => $item->name,             // snapshot
                'checked_by'        => auth()->id(),
                'quantity_counted'  => (int) $quantity,
                'previous_quantity' => $previousQty,            // before value
                'status'            => $item->computed_status,
                'log_type'          => 'stock_check',
            ]);
        }

        $count = count($request->counts);

        return redirect()->route('stock.history')
            ->with('success', "✓ Stock check submitted — {$count} item(s) recorded in the audit log.");

    }

    /**
     * Manager adds a new stock item.
     * Logs the initial creation as an audit entry.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'par_level'        => 'required|numeric|min:0',
            'current_quantity' => 'required|numeric|min:0',
            'expiry_date'      => 'nullable|date',
            'surgery_id'       => 'nullable|exists:surgeries,id',
        ]);
        $data['is_fill_item'] = $request->has('is_fill_item');

        $item = StockItem::create($data);

        // Audit log — initial creation
        StockCheckLog::create([
            'stock_item_id'     => $item->id,
            'item_name'         => $item->name,
            'checked_by'        => auth()->id(),
            'quantity_counted'  => (int) $item->current_quantity,
            'previous_quantity' => null,                  // no previous — brand new
            'status'            => $item->computed_status,
            'log_type'          => 'item_created',
        ]);

        return back()->with('success', 'Stock Item Added and logged!');
    }

    /**
     * Manager edits a stock item (name, par level, quantity, expiry).
     * ALWAYS logs the change with previous and new quantity.
     */
    public function update(Request $request, StockItem $item)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'par_level'        => 'required|numeric|min:0',
            'current_quantity' => 'required|numeric|min:0',
            'expiry_date'      => 'nullable|date',
            'surgery_id'       => 'nullable|exists:surgeries,id',
        ]);
        $data['is_fill_item'] = $request->has('is_fill_item');

        $previousQty = $item->current_quantity;   // ← capture BEFORE update

        $item->update($data);

        // Only log if quantity actually changed OR if name/par_level changed
        StockCheckLog::create([
            'stock_item_id'     => $item->id,
            'item_name'         => $item->name,             // use updated name
            'checked_by'        => auth()->id(),
            'quantity_counted'  => (int) $item->current_quantity,
            'previous_quantity' => $previousQty,
            'status'            => $item->computed_status,
            'log_type'          => 'manager_update',
        ]);

        return back()->with('success', 'Stock Item Updated and change recorded in audit log!');
    }

    public function destroy(StockItem $item)
    {
        $item->delete();
        return back()->with('success', 'Stock Item Removed!');
    }

    public function history()
    {
        $logs = StockCheckLog::with(['item', 'checker'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('stock.history', compact('logs'));
    }
}
