<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use Illuminate\Http\Request;

class FeeCategoryController extends Controller
{
    public function index()
    {
        $categories = FeeCategory::latest()->paginate(10);
        return view('fees.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('fees.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:fee_categories,name']);
        FeeCategory::create($request->all());
        return redirect()->route('admin.fee-categories.index')->with('success', 'Fee Category created successfully.');
    }

    public function edit(FeeCategory $feeCategory)
    {
        return view('fees.categories.edit', compact('feeCategory'));
    }

    public function update(Request $request, FeeCategory $feeCategory)
    {
        $request->validate(['name' => 'required|string|unique:fee_categories,name,' . $feeCategory->id]);
        $feeCategory->update($request->all());
        return redirect()->route('admin.fee-categories.index')->with('success', 'Fee Category updated successfully.');
    }

    public function destroy(FeeCategory $feeCategory)
    {
        $feeCategory->delete();
        return redirect()->route('admin.fee-categories.index')->with('success', 'Fee Category deleted successfully.');
    }
}
