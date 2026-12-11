
@extends('layouts.admin')

@section('title', 'Manajemen Stok')
@section('page-title', 'Manajemen Stok')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stocks.css') }}">
@endpush

@section('content')

<div class="stock-page">

    <!-- HEADER -->

    <div class="stock-header">

        <div>
            <h1>Manajemen Stok</h1>
            <p>Pantau dan kelola persediaan produk Quiete Caffe.</p>
        </div>

        <div class="stock-actions">

            <a href="{{ route('admin.stocks.history') }}"
               class="stock-btn secondary">

                <i class="fa-solid fa-clock-rotate-left"></i>
                Riwayat Stok

            </a>

            <a href="{{ route('admin.stocks.create') }}"
               class="stock-btn primary">

                <i class="fa-solid fa-plus"></i>
                Kelola Stok

            </a>

        </div>

    </div>

    <!-- NOTIFIKASI -->

    @if(session('success'))

        <div class="stock-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="stock-alert danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>

    @endif

    <!-- STATISTIK STOK -->

    <div class="stock-stats">

        <div class="stock-stat">

            <div class="stock-stat-icon brown">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <p>Total Persediaan</p>

            <h2>{{ number_format($totalStock, 0, ',', '.') }}</h2>

            <small>Total unit seluruh produk</small>

        </div>

        <div class="stock-stat">

            <div class="stock-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <p>Stok Aman</p>

            <h2>{{ $safeStock }}</h2>

            <small>Produk dengan stok mencukupi</small>

        </div>

        <div class="stock-stat">

            <div class="stock-stat-icon orange">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <p>Stok Menipis</p>

            <h2>{{ $lowStock }}</h2>

            <small>Produk perlu restock</small>

        </div>

        <div class="stock-stat">

            <div class="stock-stat-icon red">
                <i class="fa-solid fa-box-open"></i>
            </div>

            <p>Stok Habis</p>

            <h2>{{ $outOfStock }}</h2>

            <small>Produk tidak tersedia</small>

        </div>

    </div>

    <!-- PERINGATAN STOK -->

    @if($lowStock > 0 || $outOfStock > 0)

        <div class="stock-alert warning">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <div>

                <strong>Perhatian Persediaan!</strong>

                <p>
                    Terdapat {{ $lowStock }} produk dengan stok
                    menipis dan {{ $outOfStock }} produk
                    dengan stok habis.
                </p>

            </div>

        </div>

    @endif

    <!-- DAFTAR PERSEDIAAN -->

    <div class="stock-panel">

        <h3>
            <i class="fa-solid fa-warehouse"></i>
            Daftar Persediaan Produk
        </h3>

        <!-- FILTER -->

        <form action="{{ route('admin.stocks.index') }}"
              method="GET"
              class="stock-filter">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama atau kode produk...">

            <select name="status">

                <option value="">Semua Status Stok</option>

                <option value="safe"
                    @selected($status === 'safe')>
                    Stok Aman
                </option>

                <option value="low"
                    @selected($status === 'low')>
                    Stok Menipis
                </option>

                <option value="empty"
                    @selected($status === 'empty')>
                    Stok Habis
                </option>

            </select>

            <button type="submit" class="stock-btn primary">

                <i class="fa-solid fa-filter"></i>
                Filter

            </button>

            <a href="{{ route('admin.stocks.index') }}"
               class="stock-btn secondary">

                <i class="fa-solid fa-rotate-right"></i>
                Reset

            </a>

        </form>

        <!-- TABEL -->

        <div class="stock-table-responsive">

            <table class="stock-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Minimum Stok</th>
                        <th>Status Stok</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td>
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>

                                <div class="stock-product">

                                    @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))

                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             loading="lazy">

                                    @else

                                        <div class="stock-placeholder">
                                            <i class="fa-solid fa-mug-hot"></i>
                                        </div>

                                    @endif

                                    <div>

                                        <strong>{{ $product->name }}</strong>

                                        <small>{{ $product->code }}</small>

                                        @unless($product->is_active)
                                            <small>Produk nonaktif</small>
                                        @endunless

                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <td>

                                <strong class="stock-number">
                                    {{ $product->stock }}
                                </strong>

                                Unit

                            </td>

                            <td>
                                {{ $product->minimum_stock }} Unit
                            </td>

                            <td>

                                @if($product->stock == 0)

                                    <span class="stock-badge danger">

                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Habis

                                    </span>

                                @elseif($product->stock <= $product->minimum_stock)

                                    <span class="stock-badge warning">

                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        Menipis

                                    </span>

                                @else

                                    <span class="stock-badge success">

                                        <i class="fa-solid fa-circle-check"></i>
                                        Aman

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('admin.stocks.create', ['product_id' => $product->id]) }}"
                                   class="stock-btn primary small">

                                    <i class="fa-solid fa-boxes-stacked"></i>
                                    Kelola

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="stock-empty">

                                <i class="fa-solid fa-box-open"></i>

                                <p>Data persediaan tidak ditemukan.</p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <div class="stock-pagination">

            <p>
                Menampilkan {{ $products->firstItem() ?? 0 }}
                - {{ $products->lastItem() ?? 0 }}
                dari {{ $products->total() }} produk
            </p>

            <div class="stock-actions">

                @if(!$products->onFirstPage())

                    <a href="{{ $products->previousPageUrl() }}"
                       class="stock-btn secondary small">

                        <i class="fa-solid fa-chevron-left"></i>
                        Sebelumnya

                    </a>

                @endif

                <span>
                    {{ $products->currentPage() }}
                    / {{ $products->lastPage() }}
                </span>

                @if($products->hasMorePages())

                    <a href="{{ $products->nextPageUrl() }}"
                       class="stock-btn secondary small">

                        Selanjutnya
                        <i class="fa-solid fa-chevron-right"></i>

                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
