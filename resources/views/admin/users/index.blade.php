
@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/users.css') }}">
@endpush

@section('content')

<div class="user-page">

    <div class="user-header">
        <div>
            <h1>Kelola Pengguna</h1>
            <p>Kelola akun administrator dan kasir Quiete Caffe.</p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="user-btn primary">
            <i class="fa-solid fa-user-plus"></i>
            Tambah Pengguna
        </a>
    </div>

    {{-- NOTIFIKASI --}}

    @if(session('success'))
        <div class="user-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="user-alert danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK PENGGUNA --}}

    <div class="user-stats">

        <div class="user-stat">
            <div class="user-stat-icon brown">
                <i class="fa-solid fa-users"></i>
            </div>
            <p>Total Pengguna</p>
            <h2>{{ $totalUsers }}</h2>
            <small>Seluruh akun terdaftar</small>
        </div>

        <div class="user-stat">
            <div class="user-stat-icon blue">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <p>Administrator</p>
            <h2>{{ $totalAdmins }}</h2>
            <small>Pengelola sistem</small>
        </div>

        <div class="user-stat">
            <div class="user-stat-icon green">
                <i class="fa-solid fa-cash-register"></i>
            </div>
            <p>Kasir</p>
            <h2>{{ $totalKasir }}</h2>
            <small>Petugas penjualan</small>
        </div>

    </div>

    {{-- DAFTAR PENGGUNA --}}

    <div class="user-panel">

        <h3>
            <i class="fa-solid fa-address-book"></i>
            Daftar Pengguna
        </h3>

        <form action="{{ route('admin.users.index') }}"
              method="GET"
              class="user-filter">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama atau email...">

            <select name="role">

                <option value="">Semua Role</option>

                <option value="admin"
                    @selected($role === 'admin')>
                    Administrator
                </option>

                <option value="kasir"
                    @selected($role === 'kasir')>
                    Kasir
                </option>

            </select>

            <button type="submit" class="user-btn primary">
                <i class="fa-solid fa-filter"></i>
                Filter
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="user-btn secondary">
                <i class="fa-solid fa-rotate-right"></i>
                Reset
            </a>

        </form>

        <div class="user-table-responsive">

            <table class="user-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>

                                <div class="user-info">

                                    <div class="user-avatar">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>

                                        <strong>{{ $user->name }}</strong>

                                        @if($user->id == auth()->id())
                                            <small>Akun Anda</small>
                                        @else
                                            <small>
                                                ID: {{ $user->id }}
                                            </small>
                                        @endif

                                    </div>

                                </div>

                            </td>

                            <td>{{ $user->email }}</td>

                            <td>

                                @if($user->role === 'admin')

                                    <span class="user-badge admin">
                                        <i class="fa-solid fa-user-shield"></i>
                                        Administrator
                                    </span>

                                @else

                                    <span class="user-badge kasir">
                                        <i class="fa-solid fa-cash-register"></i>
                                        Kasir
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>

                                <div class="user-actions">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="user-btn edit">

                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit

                                    </a>

                                    @if(
                                        $user->id == auth()->id() ||
                                        ($user->role === 'admin' && $totalAdmins <= 1)
                                    )

                                        <button type="button"
                                                class="user-btn delete"
                                                title="Akun ini dilindungi"
                                                disabled>

                                            <i class="fa-solid fa-lock"></i>
                                            Hapus

                                        </button>

                                    @else

                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="user-btn delete">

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
                            <td colspan="6" class="user-empty">

                                <i class="fa-solid fa-users-slash"></i>

                                <p>Data pengguna tidak ditemukan.</p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        <div class="user-pagination">

            <p>
                Menampilkan {{ $users->firstItem() ?? 0 }}
                - {{ $users->lastItem() ?? 0 }}
                dari {{ $users->total() }} pengguna
            </p>

            <div class="user-actions">

                @if(!$users->onFirstPage())

                    <a href="{{ $users->previousPageUrl() }}"
                       class="user-btn secondary">

                        <i class="fa-solid fa-chevron-left"></i>
                        Sebelumnya

                    </a>

                @endif

                <span>
                    Halaman {{ $users->currentPage() }}
                    dari {{ $users->lastPage() }}
                </span>

                @if($users->hasMorePages())

                    <a href="{{ $users->nextPageUrl() }}"
                       class="user-btn secondary">

                        Selanjutnya
                        <i class="fa-solid fa-chevron-right"></i>

                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
