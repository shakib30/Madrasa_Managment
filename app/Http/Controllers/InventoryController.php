<?php

namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with('category');

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $items = $query->latest()->paginate(15);
        $categories = InventoryCategory::all();

        return view('inventory.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = InventoryCategory::all();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:inventory_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'condition' => 'required|in:new,good,fair,poor',
            'location' => 'nullable|string'
        ]);

        $item = InventoryItem::create($validated);

        // Create initial transaction
        if ($item->quantity > 0) {
            InventoryTransaction::create([
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => $item->quantity,
                'date' => $request->purchase_date ?? now(),
                'remarks' => 'Initial stock',
                'user_id' => Auth::id()
            ]);
        }

        return redirect()->route('admin.inventory.index')->with('success', 'আইটেম সফলভাবে যোগ করা হয়েছে।');
    }

    public function stockForm()
    {
        $items = InventoryItem::with('category')->get();
        return view('inventory.stock', compact('items'));
    }

    public function stockIn(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'remarks' => 'nullable|string'
        ]);

        $item = InventoryItem::findOrFail($request->item_id);
        $item->increment('quantity', $request->quantity);

        InventoryTransaction::create([
            'item_id' => $item->id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'remarks' => $request->remarks,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'স্টক যোগ করা হয়েছে।');
    }

    public function stockOut(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'remarks' => 'nullable|string'
        ]);

        $item = InventoryItem::findOrFail($request->item_id);

        if ($item->quantity < $request->quantity) {
            return back()->with('error', 'পর্যাপ্ত স্টক নেই!');
        }

        $item->decrement('quantity', $request->quantity);

        InventoryTransaction::create([
            'item_id' => $item->id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'date' => $request->date,
            'remarks' => $request->remarks,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'স্টক বাদ দেওয়া হয়েছে।');
    }

    public function report()
    {
        $items = InventoryItem::with(['category', 'transactions'])->get();
        $lowStock = $items->where('quantity', '<', 10);

        return view('inventory.report', compact('items', 'lowStock'));
    }

    public function categories()
    {
        $categories = InventoryCategory::withCount('items')->get();
        return view('inventory.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        InventoryCategory::create($validated);

        return back()->with('success', 'ক্যাটাগরি যোগ করা হয়েছে।');
    }
}
