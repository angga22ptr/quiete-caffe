
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Quiete Caffe</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5efe6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(48,36,29,.15);
        }

        .branding {
            width: 50%;
            background: linear-gradient(145deg, #30241d, #795548);
            color: #f5efe6;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
        }

        .logo {
            font-size: 85px;
            margin-bottom: 20px;
        }

        .branding h1 {
            font-family: Georgia, serif;
            font-size: 42px;
            letter-spacing: 5px;
        }

        .branding p {
            margin-top: 18px;
            line-height: 1.8;
            color: #e8d5b7;
        }

        .login-form {
            width: 50%;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            font-size: 30px;
            color: #30241d;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #30241d;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #795548;
            box-shadow: 0 0 0 3px rgba(121,85,72,.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 110px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #795548;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-login {
            width: 100%;
            border: none;
            padding: 15px;
            border-radius: 10px;
            background: #4b2e20;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #795548;
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .input-error {
            border-color: #dc2626;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .branding, .login-form {
                width: 100%;
                padding: 35px 25px;
            }

            .branding h1 {
                font-size: 28px;
            }

            .logo {
                font-size: 50px;
            }

            .login-form h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-container {
                border-radius: 18px;
            }

            .branding {
                padding: 30px 20px;
            }

            .login-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- Branding Quiete Caffe -->
        <div class="branding">

            <div class="logo">☕</div>

            <h1>QUIETE</h1>
            <h1>CAFFE</h1>

            <p>
                Find Your Peace in Every Sip.
            </p>

            <p>
                Point of Sale &amp; Management System
            </p>

        </div>

        <!-- Halaman Login -->
        <div class="login-form">

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Masuk ke sistem Quiete Caffe.
            </p>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="alert-error" role="alert">

                    <strong>Login gagal!</strong>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>
            @endif

            <!-- Pesan Berhasil -->
            @if (session('success'))
                <div class="alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.process') }}"
                  method="POST"
                  id="loginForm">

                @csrf

                <!-- Email -->
                <div class="form-group">

                    <label for="email">Email</label>

                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           class="@error('email') input-error @enderror"
                           placeholder="Masukkan email"
                           autocomplete="username"
                           required>

                </div>

                <!-- Password -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="password-wrapper">

                        <input type="password"
                               name="password"
                               id="password"
                               class="@error('password') input-error @enderror"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-controls="password"
                                aria-pressed="false"
                                onclick="togglePassword()">
                            Lihat
                        </button>

                    </div>

                </div>

                <!-- Tombol Login -->
                <button type="submit"
                        class="btn-login"
                        id="loginButton">

                    Masuk ke Sistem

                </button>

            </form>

            <!-- Footer -->
            <div class="footer">

                &copy; {{ date('Y') }} Quiete Caffe.
                All Rights Reserved.

            </div>

        </div>

    </div>

    <script>

        // Menampilkan dan menyembunyikan password
        function togglePassword() {

            const password = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');

            if (password.type === 'password') {

                password.type = 'text';
                toggle.textContent = 'Sembunyikan';
                toggle.setAttribute('aria-pressed', 'true');

            } else {

                password.type = 'password';
                toggle.textContent = 'Lihat';
                toggle.setAttribute('aria-pressed', 'false');

            }

        }

        // Mencegah tombol login diklik berulang kali
        document.getElementById('loginForm')
            .addEventListener('submit', function () {

                const button = document.getElementById('loginButton');

                button.disabled = true;
                button.textContent = 'Sedang masuk...';

            });

        // Mengaktifkan kembali tombol jika kembali dari halaman lain
        window.addEventListener('pageshow', function () {

            const button = document.getElementById('loginButton');

            button.disabled = false;
            button.textContent = 'Masuk ke Sistem';

        });

    </script>

</body>
</html>
