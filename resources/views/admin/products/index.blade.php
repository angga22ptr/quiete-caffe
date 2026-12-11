
@extends('layouts.admin')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/products.css') }}">
@endpush

@section('content')

<div class="product-page">

    <!-- ==============================
         HEADER HALAMAN
    =============================== -->

    <div class="product-header">

        <div>
            <h1>Data Produk</h1>
            <p>Kelola menu makanan dan minuman Quiete Caffe.</p>
        </div>

        <div class="product-header-actions">

            <a href="{{ route('admin.stocks.history') }}"
               class="product-btn secondary">

                <i class="fa-solid fa-clock-rotate-left"></i>
                Riwayat Stok

            </a>

            <a href="{{ route('admin.stocks.index') }}"
               class="product-btn secondary">

                <i class="fa-solid fa-boxes-stacked"></i>
                Manajemen Stok

            </a>

            <a href="{{ route('admin.products.create') }}"
               class="product-btn primary">

                <i class="fa-solid fa-plus"></i>
                Tambah Produk

            </a>

        </div>

    </div>

    <!-- ==============================
         NOTIFIKASI
    =============================== -->

    @if(session('success'))

        <div class="product-alert success">

            <i class="fa-solid fa-circle-check"></i>

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="product-alert danger">

            <i class="fa-solid fa-circle-exclamation"></i>

            {{ session('error') }}

        </div>

    @endif

    <!-- ==============================
         STATISTIK PRODUK
    =============================== -->

    <div class="product-stats">

        <!-- Total Produk -->

        <div class="product-stat">

            <i class="fa-solid fa-mug-saucer"></i>

            <p>Total Produk</p>

            <h2>{{ $totalProducts }}</h2>

            <small>Seluruh menu terdaftar</small>

        </div>

        <!-- Produk Aktif -->

        <div class="product-stat">

            <i class="fa-solid fa-circle-check"></i>

            <p>Produk Aktif</p>

            <h2 class="text-success">
                {{ $activeProducts }}
            </h2>

            <small>Menu berstatus aktif</small>

        </div>

        <!-- Stok Menipis -->

        <div class="product-stat">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <p>Stok Menipis</p>

            <h2 class="text-warning">
                {{ $lowStock }}
            </h2>

            <small>Perlu penambahan stok</small>

        </div>

        <!-- Stok Habis -->

        <div class="product-stat">

            <i class="fa-solid fa-box-open"></i>

            <p>Stok Habis</p>

            <h2 class="text-danger">
                {{ $outOfStock }}
            </h2>

            <small>Stok tidak tersedia</small>

        </div>

    </div>

    <!-- ==============================
         PERINGATAN PERSEDIAAN
    =============================== -->

    @if($lowStock > 0 || $outOfStock > 0)

        <div class="product-stock-warning">

            <div class="product-stock-warning-icon">

                <i class="fa-solid fa-triangle-exclamation"></i>

            </div>

            <div class="product-stock-warning-content">

                <strong>Perhatian Persediaan Produk!</strong>

                <p>
                    Terdapat {{ $lowStock }} produk dengan stok
                    menipis dan {{ $outOfStock }} produk
                    dengan stok habis.
                </p>

            </div>

            <a href="{{ route('admin.stocks.index') }}"
               class="product-btn secondary">

                <i class="fa-solid fa-boxes-stacked"></i>
                Kelola Persediaan

            </a>

        </div>

    @endif

    <!-- ==============================
         DAFTAR PRODUK
    =============================== -->

    <div class="product-panel">

        <h3>
            <i class="fa-solid fa-list"></i>
            Daftar Produk
        </h3>

        <!-- PENCARIAN DAN FILTER -->

        <form action="{{ route('admin.products.index') }}"
              method="GET"
              class="product-filter">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama atau kode produk...">

            <!-- Filter Kategori -->

            <select name="category_id">

                <option value="">
                    Semua Kategori
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected($categoryId == $category->id)>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

            <!-- Filter Status -->

            <select name="status">

                <option value="">
                    Semua Status
                </option>

                <option value="1"
                    @selected($status === '1')>

                    Aktif

                </option>

                <option value="0"
                    @selected($status === '0')>

                    Nonaktif

                </option>

            </select>

            <button type="submit"
                    class="product-btn primary">

                <i class="fa-solid fa-filter"></i>
                Filter

            </button>

            <a href="{{ route('admin.products.index') }}"
               class="product-btn secondary">

                <i class="fa-solid fa-rotate-right"></i>
                Reset

            </a>

        </form>

        <!-- ==============================
             TABEL PRODUK
        =============================== -->

        <div class="product-table-responsive">

            <table class="product-table integrated-product-table">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Minimum Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <!-- NOMOR -->

                            <td>

                                {{ $products->firstItem() + $loop->index }}

                            </td>

                            <!-- INFORMASI PRODUK -->

                            <td>

                                <div class="product-info">

                                    @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))

                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="product-image"
                                            loading="lazy">

                                    @else

                                        <div class="product-placeholder">

                                            <i class="fa-solid fa-mug-hot"></i>

                                        </div>

                                    @endif

                                    <div>

                                        <strong>
                                            {{ $product->name }}
                                        </strong>

                                        <small>
                                            {{ $product->code }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <!-- KATEGORI -->

                            <td>

                                {{ $product->category->name ?? '-' }}

                            </td>

                            <!-- HARGA -->

                            <td class="product-price">

                                Rp {{ number_format(
                                    $product->price,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                            <!-- STATUS STOK -->

                            <td>

                                @if($product->stock == 0)

                                    <span class="product-badge danger">

                                        <i class="fa-solid fa-circle-xmark"></i>

                                        0 - Habis

                                    </span>

                                @elseif($product->isLowStock())

                                    <span class="product-badge warning">

                                        <i class="fa-solid fa-triangle-exclamation"></i>

                                        {{ $product->stock }} - Menipis

                                    </span>

                                @else

                                    <span class="product-badge success">

                                        <i class="fa-solid fa-box"></i>

                                        {{ $product->stock }} Unit

                                    </span>

                                @endif

                            </td>

                            <!-- MINIMUM STOK -->

                            <td>

                                <span class="product-minimum-stock">

                                    {{ $product->minimum_stock }} Unit

                                </span>

                            </td>

                            <!-- STATUS PRODUK -->

                            <td>

                                @if($product->is_active)

                                    <span class="product-badge success">

                                        <i class="fa-solid fa-circle-check"></i>

                                        Aktif

                                    </span>

                                @else

                                    <span class="product-badge neutral">

                                        <i class="fa-solid fa-circle-minus"></i>

                                        Nonaktif

                                    </span>

                                @endif

                            </td>

                            <!-- ==============================
                                 TOMBOL AKSI
                            =============================== -->

                            <td>

                                <div class="product-actions">

                                    <!-- EDIT PRODUK -->

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="product-btn edit"
                                       title="Edit informasi produk">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                        Edit

                                    </a>

                                    <!-- KELOLA STOK -->

                                    <a href="{{ route('admin.stocks.create', ['product_id' => $product->id]) }}"
                                       class="product-btn stock"
                                       title="Kelola persediaan produk">

                                        <i class="fa-solid fa-boxes-stacked"></i>

                                        Stok

                                    </a>

                                    <!-- HAPUS PRODUK -->

                                    @if($product->stock > 0)

                                        <button type="button"
                                                class="product-btn delete disabled"
                                                title="Produk masih memiliki stok. Silakan nonaktifkan produk."
                                                disabled>

                                            <i class="fa-solid fa-lock"></i>

                                            Hapus

                                        </button>

                                    @else

                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="product-btn delete">

                                                <i class="fa-solid fa-trash"></i>

                                                Hapus

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="product-empty">

                                <i class="fa-solid fa-box-open"></i>

                                <p>Data produk tidak ditemukan.</p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ==============================
             PAGINATION
        =============================== -->

        <div class="product-pagination">

            <p>

                Menampilkan

                {{ $products->firstItem() ?? 0 }}

                -

                {{ $products->lastItem() ?? 0 }}

                dari

                {{ $products->total() }}

                produk

            </p>

            <div class="product-actions">

                @if(!$products->onFirstPage())

                    <a href="{{ $products->previousPageUrl() }}"
                       class="product-btn secondary">

                        <i class="fa-solid fa-chevron-left"></i>

                        Sebelumnya

                    </a>

                @endif

                <span>

                    Halaman {{ $products->currentPage() }}

                    dari {{ $products->lastPage() }}

                </span>

                @if($products->hasMorePages())

                    <a href="{{ $products->nextPageUrl() }}"
                       class="product-btn secondary">

                        Selanjutnya

                        <i class="fa-solid fa-chevron-right"></i>

                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
