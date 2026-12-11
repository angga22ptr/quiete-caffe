
@extends('layouts.admin')

@section('title', 'Kelola Stok')
@section('page-title', 'Kelola Stok')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/stocks.css') }}">
@endpush

@section('content')

<div class="stock-page">

    <!-- HEADER -->

    <div class="stock-header">

        <div>

            <h1>Kelola Stok</h1>

            <p>
                Tambahkan, kurangi, atau sesuaikan
                persediaan produk.
            </p>

        </div>

        <a href="{{ route('admin.stocks.index') }}"
           class="stock-btn secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

    </div>

    <!-- VALIDASI -->

    @if($errors->any())

        <div class="stock-alert danger">

            <i class="fa-solid fa-circle-exclamation"></i>

            <div>

                <strong>Periksa kembali data yang dimasukkan.</strong>

                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        </div>

    @endif

    <form action="{{ route('admin.stocks.store') }}"
          method="POST"
          id="stockForm">

        @csrf

        <div class="stock-form-grid">

            <!-- FORM PERUBAHAN STOK -->

            <div class="stock-panel">

                <h3>

                    <i class="fa-solid fa-boxes-stacked"></i>
                    Informasi Perubahan Stok

                </h3>

                <!-- PILIH PRODUK -->

                <div class="stock-field">

                    <label for="product_id">
                        Pilih Produk *
                    </label>

                    <select name="product_id"
                            id="product_id"
                            required>

                        <option value="">
                            Pilih produk
                        </option>

                        @foreach($products as $product)

                            <option value="{{ $product->id }}"
                                    data-stock="{{ $product->stock }}"
                                    data-minimum="{{ $product->minimum_stock }}"
                                    data-name="{{ $product->name }}"
                                    @selected(old('product_id', $selectedProduct) == $product->id)>

                                {{ $product->name }}
                                ({{ $product->code }})
                                - Stok: {{ $product->stock }}

                            </option>

                        @endforeach

                    </select>

                    @error('product_id')
                        <small class="stock-error">{{ $message }}</small>
                    @enderror

                </div>

                <!-- JENIS PERUBAHAN -->

                <div class="stock-field">

                    <label for="type">
                        Jenis Perubahan Stok *
                    </label>

                    <select name="type" id="type" required>

                        <option value="in"
                            @selected(old('type', 'in') === 'in')>
                            Stok Masuk
                        </option>

                        <option value="out"
                            @selected(old('type') === 'out')>
                            Stok Keluar
                        </option>

                        <option value="adjustment"
                            @selected(old('type') === 'adjustment')>
                            Stock Opname / Penyesuaian
                        </option>

                    </select>

                    @error('type')
                        <small class="stock-error">{{ $message }}</small>
                    @enderror

                </div>

                <!-- JUMLAH -->

                <div class="stock-field">

                    <label for="quantity" id="quantityLabel">
                        Jumlah Perubahan *
                    </label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           min="1"
                           max="4294967295"
                           step="1"
                           value="{{ old('quantity') }}"
                           placeholder="Masukkan jumlah stok"
                           required>

                    <small class="stock-help" id="quantityHelp">
                        Masukkan jumlah stok yang ingin ditambahkan.
                    </small>

                    @error('quantity')
                        <small class="stock-error">{{ $message }}</small>
                    @enderror

                </div>

                <!-- KETERANGAN -->

                <div class="stock-field">

                    <label for="description">
                        Keterangan *
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="5"
                              maxlength="1000"
                              placeholder="Contoh: Restock produk dari supplier..."
                              required>{{ old('description') }}</textarea>

                    @error('description')
                        <small class="stock-error">{{ $message }}</small>
                    @enderror

                </div>

            </div>

            <!-- PREVIEW PERHITUNGAN -->

            <div class="stock-panel">

                <h3>

                    <i class="fa-solid fa-calculator"></i>
                    Preview Perubahan Stok

                </h3>

                <div class="stock-preview">

                    <div class="stock-preview-product">

                        <i class="fa-solid fa-box"></i>

                        <h4 id="previewProduct">
                            Belum memilih produk
                        </h4>

                    </div>

                    <div class="stock-preview-row">

                        <span>Stok Saat Ini</span>

                        <strong id="previewBefore">-</strong>

                    </div>

                    <div class="stock-preview-row">

                        <span>Perubahan Stok</span>

                        <strong id="previewChange">-</strong>

                    </div>

                    <div class="stock-preview-row">

                        <span>Minimum Stok</span>

                        <strong id="previewMinimum">-</strong>

                    </div>

                    <div class="stock-preview-result">

                        <p>Estimasi Stok Setelah Perubahan</p>

                        <h2 id="previewAfter">-</h2>

                        <span id="previewStatus"
                              class="stock-badge neutral">

                            Pilih Produk

                        </span>

                    </div>

                </div>

                <div class="stock-alert danger"
                     id="stockWarning"
                     hidden>

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span id="warningText"></span>

                </div>

                <div class="stock-guide">

                    <h4>
                        <i class="fa-solid fa-circle-info"></i>
                        Panduan Perubahan Stok
                    </h4>

                    <p>
                        <strong>Stok Masuk:</strong>
                        Menambah jumlah persediaan produk.
                    </p>

                    <p>
                        <strong>Stok Keluar:</strong>
                        Mengurangi persediaan produk.
                    </p>

                    <p>
                        <strong>Stock Opname:</strong>
                        Menyesuaikan stok sistem dengan
                        jumlah stok fisik aktual.
                    </p>

                </div>

            </div>

        </div>

        <!-- TOMBOL AKSI -->

        <div class="stock-form-actions">

            <a href="{{ route('admin.stocks.index') }}"
               class="stock-btn secondary">

                <i class="fa-solid fa-xmark"></i>
                Batal

            </a>

            <button type="submit"
                    id="saveStock"
                    class="stock-btn primary">

                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan Stok

            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const product = document.getElementById('product_id');
    const type = document.getElementById('type');
    const quantity = document.getElementById('quantity');
    const form = document.getElementById('stockForm');

    const previewProduct = document.getElementById('previewProduct');
    const previewBefore = document.getElementById('previewBefore');
    const previewChange = document.getElementById('previewChange');
    const previewMinimum = document.getElementById('previewMinimum');
    const previewAfter = document.getElementById('previewAfter');
    const previewStatus = document.getElementById('previewStatus');

    const quantityLabel = document.getElementById('quantityLabel');
    const quantityHelp = document.getElementById('quantityHelp');

    const stockWarning = document.getElementById('stockWarning');
    const warningText = document.getElementById('warningText');
    const saveStock = document.getElementById('saveStock');

    const maxStock = 4294967295;

    function updatePreview() {

        const selected = product.options[product.selectedIndex];
        const movementType = type.value;

        stockWarning.hidden = true;
        saveStock.disabled = true;

        if (movementType === 'adjustment') {

            quantityLabel.textContent = 'Jumlah Stok Aktual *';

            quantityHelp.textContent =
                'Masukkan jumlah stok fisik yang tersedia saat ini.';

            quantity.min = 0;

        } else {

            quantityLabel.textContent = 'Jumlah Perubahan *';

            quantityHelp.textContent = movementType === 'in'
                ? 'Masukkan jumlah stok yang ingin ditambahkan.'
                : 'Masukkan jumlah stok yang ingin dikurangi.';

            quantity.min = 1;

        }

        if (!selected || !selected.value) {

            previewProduct.textContent = 'Belum memilih produk';
            previewBefore.textContent = '-';
            previewChange.textContent = '-';
            previewMinimum.textContent = '-';
            previewAfter.textContent = '-';

            previewStatus.className = 'stock-badge neutral';
            previewStatus.textContent = 'Pilih Produk';

            return;

        }

        const before = Number(selected.dataset.stock);
        const minimum = Number(selected.dataset.minimum);
        const amount = Number(quantity.value);

        previewProduct.textContent = selected.dataset.name;
        previewBefore.textContent = before + ' Unit';
        previewMinimum.textContent = minimum + ' Unit';

        if (quantity.value === '') {

            previewChange.textContent = '-';
            previewAfter.textContent = '-';
            previewStatus.className = 'stock-badge neutral';
            previewStatus.textContent = 'Masukkan Jumlah';

            return;

        }

        let after = before;
        let error = '';

        if (!Number.isInteger(amount) || amount < 0 || amount > maxStock) {

            error = 'Masukkan jumlah stok yang valid.';

        } else if (movementType !== 'adjustment' && amount < 1) {

            error = 'Jumlah perubahan minimal 1 unit.';

        } else if (movementType === 'in') {

            after = before + amount;

        } else if (movementType === 'out') {

            after = before - amount;

        } else {

            after = amount;

            if (after === before) {
                error = 'Stok aktual sama dengan stok sistem.';
            }

        }

        if (after < 0) {

            error = 'Stok tidak mencukupi untuk pengurangan ini.';

        }

        if (after > maxStock) {

            error = 'Jumlah stok melebihi batas maksimal.';

        }

        if (error) {

            stockWarning.hidden = false;
            warningText.textContent = error;

            previewChange.textContent = '-';
            previewAfter.textContent = '-';
            previewStatus.className = 'stock-badge danger';
            previewStatus.textContent = 'Tidak Valid';

            return;

        }

        const difference = after - before;

        previewChange.textContent =
            (difference > 0 ? '+' : '') + difference + ' Unit';

        previewAfter.textContent = after + ' Unit';

        if (after === 0) {

            previewStatus.className = 'stock-badge danger';
            previewStatus.textContent = 'Stok Habis';

        } else if (after <= minimum) {

            previewStatus.className = 'stock-badge warning';
            previewStatus.textContent = 'Stok Menipis';

        } else {

            previewStatus.className = 'stock-badge success';
            previewStatus.textContent = 'Stok Aman';

        }

        saveStock.disabled = false;

    }

    product.addEventListener('change', updatePreview);
    type.addEventListener('change', updatePreview);
    quantity.addEventListener('input', updatePreview);

    form.addEventListener('submit', function (event) {

        updatePreview();

        if (saveStock.disabled) {

            event.preventDefault();
            return;

        }

        if (!confirm('Simpan perubahan stok produk ini?')) {

            event.preventDefault();
            return;

        }

        saveStock.disabled = true;

        saveStock.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

    });

    updatePreview();

});

</script>

@endpush
