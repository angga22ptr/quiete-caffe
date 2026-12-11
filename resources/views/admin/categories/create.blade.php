
@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('assets/css/categories.css') }}">
@endpush

@section('content')

    <div class="page-header">

        <div>
            <h1>Tambah Kategori</h1>
            <p>Tambahkan kategori menu baru Quiete Caffe.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
           class="btn-secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <div class="panel form-panel">

        <div class="panel-header">
            <h3>Informasi Kategori</h3>
        </div>

        <form action="{{ route('admin.categories.store') }}"
              method="POST">

            @csrf

            <div class="form-group">

                <label for="name">
                    Nama Kategori <span class="required">*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Coffee"
                       maxlength="255"
                       required>

                @error('name')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label for="description">Deskripsi</label>

                <textarea id="description"
                          name="description"
                          rows="5"
                          placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>

                @error('description')
                    <small class="error-text">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-actions">

                <a href="{{ route('admin.categories.index') }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">

                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Kategori

                </button>

            </div>

        </form>

    </div>

@endsection
