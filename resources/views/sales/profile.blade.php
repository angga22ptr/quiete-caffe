@extends('sales.base')
@section('page-title','Profil')
@section('sales')
<h1>Profil Pengguna</h1><form class="sale-panel" method="POST" action="{{ route(auth()->user()->role.'.profile.update') }}">@csrf @method('PUT')<label>Nama<input name="name" required value="{{ old('name',$user->name) }}"></label><label>Email<input type="email" name="email" required value="{{ old('email',$user->email) }}"></label><label>Password saat ini<input type="password" name="current_password" required></label><label>Password baru (opsional)<input type="password" name="password" minlength="8" autocomplete="new-password"></label><label>Konfirmasi password baru<input type="password" name="password_confirmation" autocomplete="new-password"></label><button class="sale-btn">Simpan profil</button></form>
@endsection
