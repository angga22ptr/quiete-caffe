
@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/users.css') }}">
@endpush

@section('content')

<div class="user-page">

    <div class="user-header">

        <div>
            <h1>Tambah Pengguna</h1>
            <p>Buat akun administrator atau kasir baru.</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="user-btn secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <form action="{{ route('admin.users.store') }}"
          method="POST">

        @csrf

        @include('admin.users.form')

    </form>

</div>

@endsection
