<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir | Quiete Caffe</title>
</head>
<body>

    <h1>Quiete Caffe - Dashboard Kasir</h1>

    <h2>Selamat datang, {{ auth()->user()->name }}</h2>

    <p>Role: {{ auth()->user()->role }}</p>

    <p>Login Kasir berhasil!</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>