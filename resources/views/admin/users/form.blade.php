
@php
    $isEdit = isset($user);
    $isSelf = $isEdit && $user->id == auth()->id();
@endphp

<div class="user-form-grid">

    {{-- INFORMASI PENGGUNA --}}

    <div class="user-panel">

        <h3>
            <i class="fa-solid fa-user"></i>
            Informasi Pengguna
        </h3>

        <div class="user-field">

            <label for="name">
                Nama Lengkap <span>*</span>
            </label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $user->name ?? '') }}"
                   placeholder="Masukkan nama lengkap"
                   maxlength="255"
                   required>

            @error('name')
                <small class="user-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="user-field">

            <label for="email">
                Alamat Email <span>*</span>
            </label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $user->email ?? '') }}"
                   placeholder="Contoh: kasir@quietecaffe.com"
                   maxlength="255"
                   required>

            <small class="user-field-help">
                Email digunakan untuk masuk ke sistem.
            </small>

            @error('email')
                <small class="user-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="user-field">

            <label for="role">
                Role Pengguna <span>*</span>
            </label>

            @if($isSelf)

                <input type="hidden"
                       name="role"
                       value="{{ $user->role }}">

                <input type="text"
                       id="role"
                       value="{{ ucfirst($user->role) }}"
                       readonly>

                <small class="user-field-help">
                    Anda tidak dapat mengubah role akun sendiri.
                </small>

            @else

                <select name="role" id="role" required>

                    <option value="kasir"
                        @selected(old('role', $user->role ?? 'kasir') === 'kasir')>
                        Kasir
                    </option>

                    <option value="admin"
                        @selected(old('role', $user->role ?? 'kasir') === 'admin')>
                        Administrator
                    </option>

                </select>

            @endif

            @error('role')
                <small class="user-field-error">{{ $message }}</small>
            @enderror

        </div>

        {{-- INFORMASI HAK AKSES --}}

        <div class="user-role-info">

            <h4>
                <i class="fa-solid fa-shield-halved"></i>
                Informasi Hak Akses
            </h4>

            <div class="user-role-item">

                <i class="fa-solid fa-user-shield"></i>

                <div>
                    <strong>Administrator</strong>
                    <p>
                        Mengelola produk, stok, pengguna,
                        transaksi, laporan dan pengaturan.
                    </p>
                </div>

            </div>

            <div class="user-role-item">

                <i class="fa-solid fa-cash-register"></i>

                <div>
                    <strong>Kasir</strong>
                    <p>
                        Melayani transaksi penjualan,
                        pembayaran dan pencetakan struk.
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- KEAMANAN AKUN --}}

    <div class="user-panel">

        <h3>
            <i class="fa-solid fa-lock"></i>
            Keamanan Akun
        </h3>

        @if($isEdit)

            <div class="user-notice">
                <i class="fa-solid fa-circle-info"></i>

                Kosongkan password apabila tidak ingin
                mengganti password sebelumnya.
            </div>

        @endif

        <div class="user-field">

            <label for="password">

                {{ $isEdit ? 'Password Baru' : 'Password' }}

                @unless($isEdit)
                    <span>*</span>
                @endunless

            </label>

            <div class="user-password-wrapper">

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       @required(!$isEdit)>

                <button type="button"
                        class="user-password-toggle"
                        data-target="password"
                        aria-label="Tampilkan password"
                        aria-pressed="false">

                    <i class="fa-solid fa-eye"></i>

                </button>

            </div>

            @error('password')
                <small class="user-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="user-field">

            <label for="password_confirmation">

                Konfirmasi Password

                @unless($isEdit)
                    <span>*</span>
                @endunless

            </label>

            <div class="user-password-wrapper">

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       placeholder="Masukkan ulang password"
                       @required(!$isEdit)>

                <button type="button"
                        class="user-password-toggle"
                        data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password"
                        aria-pressed="false">

                    <i class="fa-solid fa-eye"></i>

                </button>

            </div>

            @error('password_confirmation')
                <small class="user-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="user-security-info">

            <h4>
                <i class="fa-solid fa-shield-halved"></i>
                Keamanan Password
            </h4>

            <p>
                <i class="fa-solid fa-check"></i>
                Minimal 8 karakter.
            </p>

            <p>
                <i class="fa-solid fa-check"></i>
                Gunakan kombinasi huruf dan angka.
            </p>

            <p>
                <i class="fa-solid fa-check"></i>
                Hindari password yang mudah ditebak.
            </p>

            <p>
                <i class="fa-solid fa-check"></i>
                Password disimpan menggunakan hashing.
            </p>

        </div>

    </div>

</div>

{{-- TOMBOL AKSI --}}

<div class="user-form-actions">

    <a href="{{ route('admin.users.index') }}"
       class="user-btn secondary">

        <i class="fa-solid fa-xmark"></i>
        Batal

    </a>

    <button type="submit" class="user-btn primary">

        <i class="fa-solid fa-floppy-disk"></i>

        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}

    </button>

</div>

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.user-password-toggle')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (!input) return;

                const visible = input.type === 'password';

                input.type = visible ? 'text' : 'password';

                icon.classList.toggle('fa-eye', !visible);
                icon.classList.toggle('fa-eye-slash', visible);

                this.setAttribute('aria-pressed', visible);

                this.setAttribute(
                    'aria-label',
                    visible ? 'Sembunyikan password' : 'Tampilkan password'
                );

            });

        });

    const password = document.getElementById('password');

    const confirmation = document.getElementById(
        'password_confirmation'
    );

    function validateConfirmation() {

        confirmation.required = password.value.length > 0
            || {{ $isEdit ? 'false' : 'true' }};

        confirmation.setCustomValidity(
            password.value !== confirmation.value
                ? 'Konfirmasi password tidak sesuai.'
                : ''
        );

    }

    password.addEventListener('input', validateConfirmation);

    confirmation.addEventListener('input', validateConfirmation);

});

</script>

@endpush
