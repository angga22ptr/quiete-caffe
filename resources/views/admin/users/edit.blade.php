
@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/users.css') }}">
@endpush

@section('content')

<div class="user-page">

    <div class="user-header">

        <div>
            <h1>Edit Pengguna</h1>
            <p>Perbarui informasi akun {{ $user->name }}.</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="user-btn secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <form action="{{ route('admin.users.update', $user) }}"
          method="POST">

        @csrf
        @method('PUT')

        @include('admin.users.form')

    </form>

</div>

@endsection
