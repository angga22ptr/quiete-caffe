<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DAFTAR PRODUK
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        $products = Product::with('category')

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");

                });

            })

            ->when($categoryId, function ($query) use ($categoryId) {

                $query->where('category_id', $categoryId);

            })

            ->when(
                in_array($status, ['0', '1'], true),
                function ($query) use ($status) {

                    $query->where('is_active', $status);

                }
            )

            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Data kategori

        $categories = Category::orderBy('name')->get();

        // Statistik produk

        $totalProducts = Product::count();

        $activeProducts = Product::where('is_active', true)
            ->count();

        $lowStock = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        $outOfStock = Product::where('stock', 0)
            ->count();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'totalProducts',
            'activeProducts',
            'lowStock',
            'outOfStock',
            'search',
            'categoryId',
            'status'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. HALAMAN TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact(
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. SIMPAN PRODUK BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['is_active'] = $request->boolean('is_active');

        $imagePath = null;

        // Upload foto produk

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('products', 'public');

            if (!$imagePath) {

                return back()->withInput()->withErrors([
                    'image' => 'Foto produk gagal disimpan.'
                ]);

            }

            $validated['image'] = $imagePath;

        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN PRODUK DAN RIWAYAT STOK AWAL
        |--------------------------------------------------------------------------
        */

        try {

            DB::transaction(function () use ($validated) {

                // Simpan produk baru

                $product = Product::create($validated);

                $initialStock = (int) $product->stock;

                // Catat stok awal jika lebih dari 0

                if ($initialStock > 0) {

                    StockMovement::create([

                        'product_id' => $product->id,

                        'user_id' => auth()->id(),

                        'transaction_id' => null,

                        'type' => 'in',

                        'quantity' => $initialStock,

                        'stock_before' => 0,

                        'stock_after' => $initialStock,

                        'description' => 'Stok awal saat penambahan produk baru.',

                    ]);

                }

            }, 3);

        } catch (\Throwable $e) {

            // Hapus foto jika penyimpanan database gagal

            if ($imagePath) {

                Storage::disk('public')->delete($imagePath);

            }

            throw $e;

        }

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan. Stok awal dicatat jika lebih dari 0.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. HALAMAN EDIT PRODUK
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 5. UPDATE PRODUK
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct(
            $request,
            $product
        );

        $validated['is_active'] = $request->boolean('is_active');

        /*
        |--------------------------------------------------------------------------
        | LINDUNGI DATA STOK
        |--------------------------------------------------------------------------
        | Stok hanya boleh diubah melalui Manajemen Stok
        | atau transaksi POS yang akan dikembangkan.
        |--------------------------------------------------------------------------
        */

        unset($validated['stock']);

        $oldImage = $product->image;
        $newImage = null;

        unset($validated['image']);

        // Upload foto baru

        if ($request->hasFile('image')) {

            $newImage = $request->file('image')
                ->store('products', 'public');

            if (!$newImage) {

                return back()->withInput()->withErrors([
                    'image' => 'Foto produk gagal disimpan.'
                ]);

            }

            $validated['image'] = $newImage;

        }

        // Update informasi produk tanpa mengubah stok

        try {

            $product->update($validated);

        } catch (\Throwable $e) {

            if ($newImage) {

                Storage::disk('public')->delete($newImage);

            }

            throw $e;

        }

        // Hapus foto lama setelah update berhasil

        if ($newImage && $oldImage) {

            Storage::disk('public')->delete($oldImage);

        }

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Informasi produk berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. HAPUS PRODUK
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {
        // Cegah penghapusan produk yang memiliki riwayat

        if (
            $product->transactionDetails()->exists() ||
            $product->stockMovements()->exists()
        ) {

            return back()->with(
                'error',
                'Produk memiliki riwayat transaksi atau stok. Silakan nonaktifkan produk.'
            );

        }

        // Cegah penghapusan produk yang masih memiliki stok

        if ($product->stock > 0) {

            return back()->with(
                'error',
                'Produk masih memiliki persediaan. Silakan nonaktifkan produk.'
            );

        }

        $image = $product->image;

        try {

            $product->delete();

        } catch (QueryException $e) {

            if (($e->errorInfo[1] ?? null) == 1451) {

                return back()->with(
                    'error',
                    'Produk masih digunakan oleh data lain.'
                );

            }

            throw $e;

        }

        // Hapus foto produk

        if ($image) {

            Storage::disk('public')->delete($image);

        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | 7. VALIDASI DATA PRODUK
    |--------------------------------------------------------------------------
    */

    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array
    {
        $uniqueCode = Rule::unique('products', 'code');

        if ($product) {

            $uniqueCode->ignore($product->id);

        }

        $rules = [

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'code' => [
                'required',
                'string',
                'max:255',
                $uniqueCode,
            ],

            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999999.99',
            ],

            'minimum_stock' => 'required|integer|min:0|max:4294967295',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'is_active' => 'required|boolean',

        ];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STOK HANYA SAAT TAMBAH PRODUK
        |--------------------------------------------------------------------------
        */

        if (!$product) {

            $rules['stock'] = [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ];

        }

        return $request->validate($rules, [

            'category_id.required' => 'Kategori wajib dipilih.',

            'category_id.exists' => 'Kategori tidak ditemukan.',

            'code.required' => 'Kode produk wajib diisi.',

            'code.unique' => 'Kode produk sudah digunakan.',

            'name.required' => 'Nama produk wajib diisi.',

            'price.required' => 'Harga produk wajib diisi.',

            'price.numeric' => 'Harga harus berupa angka.',

            'price.min' => 'Harga tidak boleh negatif.',

            'stock.required' => 'Stok awal wajib diisi.',

            'stock.integer' => 'Stok harus berupa bilangan bulat.',

            'stock.min' => 'Stok tidak boleh negatif.',

            'stock.max' => 'Stok melebihi batas maksimal.',

            'minimum_stock.required' => 'Minimum stok wajib diisi.',

            'minimum_stock.min' => 'Minimum stok tidak boleh negatif.',

            'image.image' => 'File harus berupa gambar.',

            'image.mimes' => 'Format foto harus JPG, JPEG, PNG atau WEBP.',

            'image.max' => 'Ukuran foto maksimal 2 MB.',

            'is_active.required' => 'Status produk wajib dipilih.',

        ]);
    }
}
