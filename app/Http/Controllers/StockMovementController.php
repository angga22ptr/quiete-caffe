<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. HALAMAN MANAJEMEN STOK
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $products = Product::with('category')

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");

                });

            })

            ->when($status === 'safe', function ($query) {

                $query->whereColumn(
                    'stock',
                    '>',
                    'minimum_stock'
                );

            })

            ->when($status === 'low', function ($query) {

                $query->where('stock', '>', 0)
                      ->whereColumn(
                          'stock',
                          '<=',
                          'minimum_stock'
                      );

            })

            ->when($status === 'empty', function ($query) {

                $query->where('stock', 0);

            })

            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Statistik persediaan

        $totalStock = Product::sum('stock');

        $safeStock = Product::whereColumn(
            'stock',
            '>',
            'minimum_stock'
        )->count();

        $lowStock = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        $outOfStock = Product::where('stock', 0)
            ->count();

        return view('admin.stocks.index', compact(
            'products',
            'totalStock',
            'safeStock',
            'lowStock',
            'outOfStock',
            'search',
            'status'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. FORM PERUBAHAN STOK
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $selectedProduct = $request->input('product_id');

        return view('admin.stocks.create', compact(
            'products',
            'selectedProduct'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. SIMPAN PERUBAHAN STOK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // Validasi input

        $validated = $request->validate([

            'product_id' => [
                'required',
                'exists:products,id',
            ],

            'type' => [
                'required',
                'in:in,out,adjustment',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'description' => [
                'required',
                'string',
                'max:1000',
            ],

        ], [

            'product_id.required' => 'Produk wajib dipilih.',

            'product_id.exists' => 'Produk tidak ditemukan.',

            'type.required' => 'Jenis perubahan stok wajib dipilih.',

            'type.in' => 'Jenis perubahan stok tidak valid.',

            'quantity.required' => 'Jumlah stok wajib diisi.',

            'quantity.integer' => 'Jumlah stok harus berupa bilangan bulat.',

            'quantity.min' => 'Jumlah stok tidak boleh negatif.',

            'quantity.max' => 'Jumlah stok melebihi batas maksimal.',

            'description.required' => 'Keterangan wajib diisi.',

            'description.max' => 'Keterangan maksimal 1000 karakter.',

        ]);

        DB::transaction(function () use ($validated) {

            // Mengunci data produk selama perubahan stok

            $product = Product::where(
                'id',
                $validated['product_id']
            )->lockForUpdate()->firstOrFail();

            $stockBefore = (int) $product->stock;

            $quantity = (int) $validated['quantity'];

            $type = $validated['type'];

            $description = $validated['description'];

            // Validasi jumlah perubahan

            if ($type !== 'adjustment' && $quantity < 1) {

                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah perubahan minimal 1 unit.'
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | STOK MASUK
            |--------------------------------------------------------------------------
            */

            if ($type === 'in') {

                $stockAfter = $stockBefore + $quantity;

                $description = 'Stok Masuk: ' . $description;

            }

            /*
            |--------------------------------------------------------------------------
            | STOK KELUAR
            |--------------------------------------------------------------------------
            */

            elseif ($type === 'out') {

                if ($quantity > $stockBefore) {

                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi.'
                    ]);

                }

                $stockAfter = $stockBefore - $quantity;

                $description = 'Stok Keluar: ' . $description;

            }

            /*
            |--------------------------------------------------------------------------
            | STOCK OPNAME / PENYESUAIAN STOK
            |--------------------------------------------------------------------------
            */

            else {

                // Quantity merupakan jumlah stok aktual

                $stockAfter = $quantity;

                if ($stockAfter === $stockBefore) {

                    throw ValidationException::withMessages([
                        'quantity' => 'Stok aktual sama dengan stok sistem.'
                    ]);

                }

                // Menentukan jenis perubahan

                $type = $stockAfter > $stockBefore
                    ? 'in'
                    : 'out';

                // Menghitung selisih stok

                $quantity = abs(
                    $stockAfter - $stockBefore
                );

                $description = 'Stock Opname: ' . $description;

            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI BATAS STOK
            |--------------------------------------------------------------------------
            */

            if ($stockAfter < 0 || $stockAfter > 4294967295) {

                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah stok melebihi batas yang diperbolehkan.'
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE STOK PRODUK
            |--------------------------------------------------------------------------
            */

            $product->update([

                'stock' => $stockAfter,

            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN RIWAYAT PERGERAKAN STOK
            |--------------------------------------------------------------------------
            */

            StockMovement::create([

                'product_id' => $product->id,

                'user_id' => auth()->id(),

                'transaction_id' => null,

                'type' => $type,

                'quantity' => $quantity,

                'stock_before' => $stockBefore,

                'stock_after' => $stockAfter,

                'description' => $description,

            ]);

        }, 3);

        return redirect()
            ->route('admin.stocks.index')
            ->with(
                'success',
                'Perubahan stok berhasil disimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. RIWAYAT PERGERAKAN STOK
    |--------------------------------------------------------------------------
    */

    public function history(Request $request)
    {
        // Validasi filter riwayat

        $request->validate([

            'product_id' => 'nullable|exists:products,id',

            'type' => 'nullable|in:in,out',

            'date_from' => 'nullable|date_format:Y-m-d',

            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('date_from')
                    ? ['after_or_equal:date_from']
                    : []),
            ],

        ]);

        $productId = $request->input('product_id');

        $type = $request->input('type');

        $dateFrom = $request->input('date_from');

        $dateTo = $request->input('date_to');

        // Mengambil riwayat stok

        $movements = StockMovement::with([
            'product',
            'user',
        ])

            ->when($productId, function ($query) use ($productId) {

                $query->where('product_id', $productId);

            })

            ->when($type, function ($query) use ($type) {

                $query->where('type', $type);

            })

            ->when($dateFrom, function ($query) use ($dateFrom) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $dateFrom
                );

            })

            ->when($dateTo, function ($query) use ($dateTo) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $dateTo
                );

            })

            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Daftar produk untuk filter

        $products = Product::orderBy('name')->get();

        // Statistik seluruh riwayat pergerakan stok

        $totalIn = StockMovement::where('type', 'in')
            ->sum('quantity');

        $totalOut = StockMovement::where('type', 'out')
            ->sum('quantity');

        $totalMovements = StockMovement::count();

        return view('admin.stocks.history', compact(
            'movements',
            'products',
            'productId',
            'type',
            'dateFrom',
            'dateTo',
            'totalIn',
            'totalOut',
            'totalMovements'
        ));
    }
}
