
@extends('layouts.admin')

@section('title', 'Riwayat Stok')
@section('page-title', 'Riwayat Stok')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stocks.css') }}">
@endpush

@section('content')

<div class="stock-page">

    <!-- HEADER -->

    <div class="stock-header">

        <div>

            <h1>Riwayat Pergerakan Stok</h1>

            <p>
                Pantau seluruh aktivitas perubahan
                persediaan produk Quiete Caffe.
            </p>

        </div>

        <a href="{{ route('admin.stocks.index') }}"
           class="stock-btn secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <!-- STATISTIK RIWAYAT -->

    <div class="stock-stats three">

        <div class="stock-stat">

            <div class="stock-stat-icon green">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

            <p>Total Stok Masuk</p>

            <h2>{{ number_format($totalIn, 0, ',', '.') }}</h2>

            <small>Total unit masuk seluruh periode</small>

        </div>

        <div class="stock-stat">

            <div class="stock-stat-icon red">

                <i class="fa-solid fa-arrow-up"></i>

            </div>

            <p>Total Stok Keluar</p>

            <h2>{{ number_format($totalOut, 0, ',', '.') }}</h2>

            <small>Total unit keluar seluruh periode</small>

        </div>

        <div class="stock-stat">

            <div class="stock-stat-icon brown">

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

            <p>Total Aktivitas</p>

            <h2>{{ $totalMovements }}</h2>

            <small>Seluruh riwayat perubahan stok</small>

        </div>

    </div>

    <!-- TABEL RIWAYAT -->

    <div class="stock-panel">

        <h3>

            <i class="fa-solid fa-list"></i>
            Daftar Riwayat Stok

        </h3>

        @if($errors->any())

            <div class="stock-alert danger">

                <div>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            </div>

        @endif

        <!-- FILTER RIWAYAT -->

        <form action="{{ route('admin.stocks.history') }}"
              method="GET"
              class="stock-history-filter">

            <div class="stock-field">

                <label>Produk</label>

                <select name="product_id">

                    <option value="">Semua Produk</option>

                    @foreach($products as $product)

                        <option value="{{ $product->id }}"
                            @selected($productId == $product->id)>

                            {{ $product->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="stock-field">

                <label>Jenis Pergerakan</label>

                <select name="type">

                    <option value="">Semua Jenis</option>

                    <option value="in"
                        @selected($type === 'in')>

                        Stok Masuk

                    </option>

                    <option value="out"
                        @selected($type === 'out')>

                        Stok Keluar

                    </option>

                </select>

            </div>

            <div class="stock-field">

                <label>Dari Tanggal</label>

                <input type="date"
                       name="date_from"
                       value="{{ $dateFrom }}">

            </div>

            <div class="stock-field">

                <label>Sampai Tanggal</label>

                <input type="date"
                       name="date_to"
                       value="{{ $dateTo }}">

            </div>

            <div class="stock-actions">

                <button type="submit"
                        class="stock-btn primary">

                    <i class="fa-solid fa-filter"></i>
                    Filter

                </button>

                <a href="{{ route('admin.stocks.history') }}"
                   class="stock-btn secondary">

                    <i class="fa-solid fa-rotate-right"></i>
                    Reset

                </a>

            </div>

        </form>

        <!-- TABEL -->

        <div class="stock-table-responsive">

            <table class="stock-table history-table">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Sebelum</th>
                        <th>Sesudah</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($movements as $movement)

                        <tr>

                            <td>
                                {{ $movements->firstItem() + $loop->index }}
                            </td>

                            <td>

                                <strong>
                                    {{ $movement->created_at?->format('d/m/Y') ?? '-' }}
                                </strong>

                                <small class="stock-time">
                                    {{ $movement->created_at?->format('H:i') ?? '-' }}
                                </small>

                            </td>

                            <td>

                                <strong>
                                    {{ $movement->product->name ?? '-' }}
                                </strong>

                                <small class="stock-time">
                                    {{ $movement->product->code ?? '-' }}
                                </small>

                            </td>

                            <td>

                                @if($movement->type === 'in')

                                    <span class="stock-badge success">

                                        <i class="fa-solid fa-arrow-down"></i>
                                        Masuk

                                    </span>

                                @else

                                    <span class="stock-badge danger">

                                        <i class="fa-solid fa-arrow-up"></i>
                                        Keluar

                                    </span>

                                @endif

                                @if(str_starts_with($movement->description ?? '', 'Stock Opname:'))

                                    <small class="stock-time">
                                        Stock Opname
                                    </small>

                                @elseif($movement->transaction_id)

                                    <small class="stock-time">
                                        Transaksi POS
                                    </small>

                                @endif

                            </td>

                            <td>

                                <strong class="{{ $movement->type === 'in' ? 'stock-text-green' : 'stock-text-red' }}">

                                    {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}

                                </strong>

                            </td>

                            <td>
                                {{ $movement->stock_before }}
                            </td>

                            <td>

                                <strong>
                                    {{ $movement->stock_after }}
                                </strong>

                            </td>

                            <td class="stock-description">

                                {{ $movement->description ?? '-' }}

                            </td>

                            <td>

                                <div class="stock-user">

                                    <i class="fa-solid fa-circle-user"></i>

                                    {{ $movement->user->name ?? '-' }}

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9" class="stock-empty">

                                <i class="fa-solid fa-clock-rotate-left"></i>

                                <p>Belum ada riwayat perubahan stok.</p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <div class="stock-pagination">

            <p>

                Menampilkan {{ $movements->firstItem() ?? 0 }}
                - {{ $movements->lastItem() ?? 0 }}
                dari {{ $movements->total() }} aktivitas

            </p>

            <div class="stock-actions">

                @if(!$movements->onFirstPage())

                    <a href="{{ $movements->previousPageUrl() }}"
                       class="stock-btn secondary small">

                        <i class="fa-solid fa-chevron-left"></i>
                        Sebelumnya

                    </a>

                @endif

                <span>

                    {{ $movements->currentPage() }}
                    / {{ $movements->lastPage() }}

                </span>

                @if($movements->hasMorePages())

                    <a href="{{ $movements->nextPageUrl() }}"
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
