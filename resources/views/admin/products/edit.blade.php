
@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('assets/css/products.css') }}">

@endpush

@section('content')

<div class="product-page">

    <!-- ==============================
         HEADER HALAMAN
    =============================== -->

    <div class="product-header">

        <div>

            <h1>Edit Produk</h1>

            <p>

                Perbarui informasi produk
                {{ $product->name }}.

            </p>

        </div>

        <a href="{{ route('admin.products.index') }}"
           class="product-btn secondary">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </a>

    </div>

    <!-- ==============================
         NOTIFIKASI VALIDASI
    =============================== -->

    @if($errors->any())

        <div class="product-alert danger">

            <i class="fa-solid fa-circle-exclamation"></i>

            Terdapat kesalahan pada data yang dimasukkan.
            Silakan periksa kembali form produk.

        </div>

    @endif

    <!-- ==============================
         FORM EDIT PRODUK
    =============================== -->

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @method('PUT')

        @include('admin.products.form')

    </form>

</div>

@endsection
