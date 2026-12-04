<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransactionLog;
use App\Models\InventoryTransactionType;
use App\Models\InventoryType;
use App\Models\Product;
use App\Models\SubProduct;
use App\Exports\InventoryTransactionExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class InventoryReportController extends Controller
{
    public function inventory_report(Request $request)
    {
        if (Auth::user()->can(ability: 'manage inventory report')) {
            $transactionTypes = InventoryTransactionType::orderBy('name')->get();
            $inventoryTypes = InventoryType::orderBy('name')->get();
            $products = Product::orderBy('product_name')->get();
            $subProducts = SubProduct::orderBy('product_name')->get();
            $users = User::orderBy('name')->get();

            return view('pages.inventory_report.index', compact(
                'transactionTypes',
                'inventoryTypes',
                'products',
                'subProducts',
                'users'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getTransactions(Request $request)
    {
        if (!Auth::user()->can(ability: 'manage inventory report')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $perPage = $request->input('per_page', 15);
        $page = $request->input('page', 1);
        $transactionTypeId = $request->input('transaction_type_id');
        $inventoryTypeId = $request->input('inventory_type_id');
        $productId = $request->input('product_id');
        $subProductId = $request->input('sub_product_id');
        $performedById = $request->input('performed_by_id');

        $query = InventoryTransactionLog::with([
            'transactionType',
            'product',
            'subProduct',
            'inventoryType',
            'colorMaster',
            'size',
            'performedBy'
        ])
        ->orderBy('created_at', 'desc');

        // Apply date filter
        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }

        // Apply additional filters
        if ($transactionTypeId) {
            $query->where('transaction_type_id', $transactionTypeId);
        }

        if ($inventoryTypeId) {
            $query->where('inventory_type_id', $inventoryTypeId);
        }

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($subProductId) {
            $query->where('sub_product_id', $subProductId);
        }

        if ($performedById) {
            $query->where('performed_by', $performedById);
        }

        $transactions = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $transactions->items(),
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'per_page' => $transactions->perPage(),
            'total' => $transactions->total(),
            'from' => $transactions->firstItem(),
            'to' => $transactions->lastItem(),
        ]);
    }

    public function export(Request $request)
    {
        if (!Auth::user()->can(ability: 'manage inventory report')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $transactionTypeId = $request->input('transaction_type_id');
        $inventoryTypeId = $request->input('inventory_type_id');
        $productId = $request->input('product_id');
        $subProductId = $request->input('sub_product_id');
        $performedById = $request->input('performed_by_id');

        // Generate filename with date range if provided
        $filename = 'inventory_transactions_report';
        if ($startDate && $endDate) {
            $startFormatted = Carbon::parse($startDate)->format('Y-m-d');
            $endFormatted = Carbon::parse($endDate)->format('Y-m-d');
            $filename .= '_' . $startFormatted . '_to_' . $endFormatted;
        }
        $filename .= '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new InventoryTransactionExport(
                $startDate,
                $endDate,
                $transactionTypeId,
                $inventoryTypeId,
                $productId,
                $subProductId,
                $performedById
            ),
            $filename
        );
    }

    public function searchUsers(Request $request)
    {
        if (!Auth::user()->can(ability: 'manage inventory report')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = User::query();
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $users = $query->orderBy('name')->limit(20)->get();

        $results = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'text' => $user->name,
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function searchProducts(Request $request)
    {
        if (!Auth::user()->can(ability: 'manage inventory report')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = Product::query();
        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        $products = $query->orderBy('product_name')->limit(20)->get();

        $results = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'text' => $product->product_name,
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function searchSubProducts(Request $request)
    {
        if (!Auth::user()->can(ability: 'manage inventory report')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = SubProduct::query();
        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        $subProducts = $query->orderBy('product_name')->limit(20)->get();

        $results = $subProducts->map(function ($subProduct) {
            return [
                'id' => $subProduct->id,
                'text' => $subProduct->product_name,
            ];
        });

        return response()->json(['results' => $results]);
    }
}
