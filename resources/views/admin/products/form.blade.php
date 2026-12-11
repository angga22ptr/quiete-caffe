
@php
    $isEdit = isset($product);
@endphp

<div class="product-form-grid">

    <!-- ==============================
         INFORMASI PRODUK
    =============================== -->

    <div class="product-panel">

        <h3>
            <i class="fa-solid fa-circle-info"></i>
            Informasi Produk
        </h3>

        <!-- KODE PRODUK -->

        <div class="product-field">

            <label for="code">
                Kode Produk <span>*</span>
            </label>

            <input type="text"
                   id="code"
                   name="code"
                   value="{{ old('code', $product->code ?? '') }}"
                   placeholder="Contoh: PRD-001"
                   maxlength="255"
                   required>

            <small class="field-help">
                Gunakan kode unik untuk setiap produk.
            </small>

            @error('code')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <!-- NAMA PRODUK -->

        <div class="product-field">

            <label for="name">
                Nama Produk <span>*</span>
            </label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $product->name ?? '') }}"
                   placeholder="Contoh: Cappuccino"
                   maxlength="255"
                   required>

            @error('name')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <!-- KATEGORI PRODUK -->

        <div class="product-field">

            <label for="category_id">
                Kategori Produk <span>*</span>
            </label>

            <select name="category_id"
                    id="category_id"
                    required>

                <option value="">
                    Pilih Kategori
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(
                            old('category_id', $product->category_id ?? '')
                            == $category->id
                        )>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

            @error('category_id')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

            @if($categories->isEmpty())

                <small class="field-error">
                    Belum ada kategori.

                    <a href="{{ route('admin.categories.create') }}">
                        Tambahkan kategori terlebih dahulu.
                    </a>

                </small>

            @endif

        </div>

        <!-- DESKRIPSI -->

        <div class="product-field">

            <label for="description">
                Deskripsi Produk
            </label>

            <textarea name="description"
                      id="description"
                      rows="5"
                      placeholder="Masukkan deskripsi makanan atau minuman...">{{ old('description', $product->description ?? '') }}</textarea>

            @error('description')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <!-- HARGA JUAL -->

        <div class="product-field">

            <label for="price">
                Harga Jual (Rp) <span>*</span>
            </label>

            <input type="number"
                   id="price"
                   name="price"
                   min="0"
                   max="9999999999999.99"
                   step="0.01"
                   value="{{ old('price', $product->price ?? '') }}"
                   placeholder="Contoh: 25000"
                   required>

            <small class="field-help">
                Masukkan harga tanpa pemisah ribuan.
            </small>

            @error('price')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>

        <!-- ==============================
             INFORMASI STOK PRODUK
        =============================== -->

        <div class="product-field-row">

            <div class="product-field">

                @if($isEdit)

                    <!-- STOK SAAT EDIT PRODUK -->

                    <label for="stock_current">

                        <i class="fa-solid fa-lock"></i>

                        Stok Saat Ini

                    </label>

                    <input type="number"
                           id="stock_current"
                           class="stock-locked"
                           value="{{ $product->stock }}"
                           readonly>

                    <small class="field-help">
                        Stok tidak dapat diubah melalui
                        halaman edit produk.
                    </small>

                @else

                    <!-- STOK SAAT TAMBAH PRODUK -->

                    <label for="stock">
                        Stok Awal <span>*</span>
                    </label>

                    <input type="number"
                           id="stock"
                           name="stock"
                           min="0"
                           max="4294967295"
                           step="1"
                           value="{{ old('stock', 0) }}"
                           required>

                    <small class="field-help">
                        Stok awal otomatis tercatat
                        dalam riwayat jika lebih dari 0.
                    </small>

                    @error('stock')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                @endif

            </div>

            <!-- MINIMUM STOK -->

            <div class="product-field">

                <label for="minimum_stock">
                    Minimum Stok <span>*</span>
                </label>

                <input type="number"
                       id="minimum_stock"
                       name="minimum_stock"
                       min="0"
                       max="4294967295"
                       step="1"
                       value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}"
                       required>

                <small class="field-help">
                    Batas peringatan persediaan menipis.
                </small>

                @error('minimum_stock')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>

        </div>

        <!-- ==============================
             INFORMASI MANAJEMEN STOK
        =============================== -->

        @if($isEdit)

            <div class="stock-management-info">

                <div class="stock-management-icon">

                    <i class="fa-solid fa-boxes-stacked"></i>

                </div>

                <div class="stock-management-content">

                    <strong>Manajemen Persediaan</strong>

                    <p>
                        Penambahan dan pengurangan stok
                        dilakukan melalui menu Manajemen Stok
                        agar seluruh perubahan tercatat
                        dalam riwayat.
                    </p>

                    <a href="{{ route('admin.stocks.index') }}"
                       class="product-btn secondary">

                        <i class="fa-solid fa-boxes-stacked"></i>

                        Kelola Stok

                    </a>

                </div>

            </div>

        @endif

        <!-- STATUS PRODUK -->

        <div class="product-field">

            <label for="is_active">
                Status Produk <span>*</span>
            </label>

            <select name="is_active"
                    id="is_active"
                    required>

                <option value="1"
                    @selected(
                        old('is_active', $product->is_active ?? 1) == 1
                    )>

                    Aktif

                </option>

                <option value="0"
                    @selected(
                        old('is_active', $product->is_active ?? 1) == 0
                    )>

                    Nonaktif

                </option>

            </select>

            <small class="field-help">
                Status aktif menandakan produk dapat digunakan
                sebagai menu penjualan.
            </small>

            @error('is_active')

                <small class="field-error">
                    {{ $message }}
                </small>

            @enderror

        </div>

    </div>

    <!-- ==============================
         FOTO PRODUK
    =============================== -->

    <div class="product-panel">

        <h3>
            <i class="fa-solid fa-image"></i>
            Foto Produk
        </h3>

        @php
            $existingImage = !empty($product->image)
                && \Illuminate\Support\Facades\Storage::disk('public')
                    ->exists($product->image)
                ? asset('storage/' . $product->image)
                : '';
        @endphp

        <!-- PREVIEW FOTO -->

        <div class="image-preview-box">

            <img id="imagePreview"
                 @if($existingImage)
                     src="{{ $existingImage }}"
                 @else
                     hidden
                 @endif
                 alt="Preview foto produk">

            <div id="imagePlaceholder"
                 @if($existingImage) hidden @endif>

                <i class="fa-solid fa-cloud-arrow-up"></i>

                <p>Preview Foto Produk</p>

                <small>
                    Belum ada foto yang dipilih
                </small>

            </div>

        </div>

        <!-- INPUT FOTO -->

        <div class="product-field">

            <label for="productImage">
                Pilih Foto Produk
            </label>

            <input type="file"
                   name="image"
                   id="productImage"
                   accept="image/jpeg,image/png,image/webp">

            <small class="field-help">

                Format: JPG, JPEG, PNG, dan WEBP.

                Maksimal ukuran foto 2 MB.

            </small>

            @error('image')

                <small class="field-error">
                    {{ $message }}
                </small>

            @enderror

        </div>

        @if($existingImage)

            <small class="field-help">

                Kosongkan pilihan foto apabila tidak ingin
                mengganti foto produk sebelumnya.

            </small>

        @endif

    </div>

</div>

<!-- ==============================
     TOMBOL AKSI FORM
=============================== -->

<div class="product-form-actions">

    <a href="{{ route('admin.products.index') }}"
       class="product-btn secondary">

        <i class="fa-solid fa-xmark"></i>

        Batal

    </a>

    <button type="submit"
            class="product-btn primary">

        <i class="fa-solid fa-floppy-disk"></i>

        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}

    </button>

</div>

<!-- ==============================
     JAVASCRIPT PREVIEW FOTO
=============================== -->

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('productImage');

    const imagePreview = document.getElementById('imagePreview');

    const imagePlaceholder = document.getElementById('imagePlaceholder');

    if (!imageInput || !imagePreview || !imagePlaceholder) {
        return;
    }

    const originalImage = imagePreview.getAttribute('src') || '';

    function resetPreview() {

        if (originalImage) {

            imagePreview.src = originalImage;
            imagePreview.hidden = false;
            imagePlaceholder.hidden = true;

        } else {

            imagePreview.removeAttribute('src');
            imagePreview.hidden = true;
            imagePlaceholder.hidden = false;

        }

    }

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {

            resetPreview();
            return;

        }

        // VALIDASI FORMAT FOTO

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            alert('Format foto harus JPG, JPEG, PNG atau WEBP.');

            this.value = '';

            resetPreview();

            return;

        }

        // VALIDASI UKURAN FOTO

        if (file.size > 2 * 1024 * 1024) {

            alert('Ukuran foto maksimal 2 MB.');

            this.value = '';

            resetPreview();

            return;

        }

        // TAMPILKAN PREVIEW FOTO

        const reader = new FileReader();

        reader.onload = function (event) {

            if (imageInput.files[0] !== file) {
                return;
            }

            imagePreview.src = event.target.result;

            imagePreview.hidden = false;

            imagePlaceholder.hidden = true;

        };

        reader.onerror = function () {

            if (imageInput.files[0] !== file) {
                return;
            }

            alert('Foto tidak dapat dibaca.');

            imageInput.value = '';

            resetPreview();

        };

        reader.readAsDataURL(file);

    });

});

</script>

@endpush
