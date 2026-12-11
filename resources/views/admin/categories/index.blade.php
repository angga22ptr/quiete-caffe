
@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('assets/css/categories.css') }}">
@endpush

@section('content')

    <!-- Judul Halaman -->
    <div class="page-header">

        <div>
            <h1>Kategori Menu</h1>
            <p>Kelola kategori makanan dan minuman Quiete Caffe.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Kategori
        </a>

    </div>

    <!-- Notifikasi Berhasil -->
    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Notifikasi Gagal -->
    @if(session('error'))
        <div class="alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistik Kategori -->
    <div class="category-stats">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <p>Total Kategori</p>

            <h2>{{ $totalCategories }}</h2>

            <small>Seluruh kategori menu</small>

        </div>

    </div>

    <!-- Daftar Kategori -->
    <div class="panel">

        <div class="category-toolbar">

            <h3>Daftar Kategori</h3>

            <form action="{{ route('admin.categories.index') }}"
                  method="GET"
                  class="search-form">

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari kategori...">

                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari
                </button>

                @if($search)
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn-secondary">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        <div class="table-responsive">

            <table class="category-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>

                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="category-name">

                                    <div class="category-icon">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </div>

                                    <strong>{{ $category->name }}</strong>

                                </div>
                            </td>

                            <td class="description-cell">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                <span class="product-count">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn-edit">

                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit

                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete"
                                                @disabled($category->products_count > 0)>

                                            <i class="fa-solid fa-trash"></i>
                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">

                                <div class="empty-state">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <p>Data kategori tidak ditemukan.</p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="category-pagination">

            <p>
                Menampilkan {{ $categories->firstItem() ?? 0 }}
                - {{ $categories->lastItem() ?? 0 }}
                dari {{ $categories->total() }} kategori
            </p>

            <div class="pagination-buttons">

                @if($categories->onFirstPage())
                    <span class="btn-secondary disabled">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $categories->previousPageUrl() }}"
                       class="btn-secondary">
                        Sebelumnya
                    </a>
                @endif

                <span>
                    {{ $categories->currentPage() }}
                    / {{ $categories->lastPage() }}
                </span>

                @if($categories->hasMorePages())
                    <a href="{{ $categories->nextPageUrl() }}"
                       class="btn-secondary">
                        Selanjutnya
                    </a>
                @else
                    <span class="btn-secondary disabled">
                        Selanjutnya
                    </span>
                @endif

            </div>

        </div>

    </div>

@endsection
