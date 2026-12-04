<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InventoryTransactionTypeController extends Controller
{
    public function index()
    {
        $types = InventoryTransactionType::orderBy('name')->get();
        return response()->json([
            'status' => 'success',
            'data' => $types,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:inventory_transaction_types,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $slug = Str::slug($request->input('name'));
        if (InventoryTransactionType::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . uniqid();
        }

        $type = InventoryTransactionType::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $type,
        ]);
    }

    public function show($id)
    {
        $type = InventoryTransactionType::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $type,
        ]);
    }

    public function update(Request $request, $id)
    {
        $type = InventoryTransactionType::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:inventory_transaction_types,name,' . $type->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $slug = $type->slug;
        if ($request->input('name') !== $type->name) {
            $slugCandidate = Str::slug($request->input('name'));
            if (InventoryTransactionType::where('slug', $slugCandidate)->where('id', '!=', $type->id)->exists()) {
                $slugCandidate = $slugCandidate . '-' . uniqid();
            }
            $slug = $slugCandidate;
        }

        $type->update([
            'name' => $request->input('name'),
            'slug' => $slug,
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $type,
        ]);
    }

    public function destroy($id)
    {
        $type = InventoryTransactionType::findOrFail($id);
        $type->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Deleted',
        ]);
    }
}


