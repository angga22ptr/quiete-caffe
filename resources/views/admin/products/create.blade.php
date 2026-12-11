
@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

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

            <h1>Tambah Produk</h1>

            <p>
                Tambahkan menu makanan atau minuman baru
                Quiete Caffe.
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
         FORM TAMBAH PRODUK
    =============================== -->

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.products.form')

    </form>

</div>

@endsection
