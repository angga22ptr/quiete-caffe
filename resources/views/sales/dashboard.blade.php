@extends('sales.base')
@section('page-title','Dashboard')
@section('sales')
<div class="welcome-banner"><div><h1>Selamat datang, {{ auth()->user()->name }}!</h1><p>Find Your Peace in Every Sip.</p></div><i class="fa-solid fa-mug-hot"></i></div>
<div class="sale-grid">@foreach(['Pendapatan hari ini'=>'Rp '.number_format($revenue,0,',','.'),'Transaksi hari ini'=>$count,'Produk'=>$products,'Stok minimum / habis'=>$low] as $label=>$value)<div class="sale-panel"><p>{{ $label }}</p><h2>{{ $value }}</h2></div>@endforeach</div>
<div class="sale-panel"><h2>Transaksi terbaru hari ini</h2>@if(auth()->user()->isKasir())<a class="sale-btn" href="{{ route('kasir.pos.index') }}">Mulai penjualan</a>@endif @forelse($recent as $s)<p><a href="{{ route(auth()->user()->role.'.transactions.show',$s) }}">{{ $s->invoice_number }}</a> — Rp {{ number_format($s->total,0,',','.') }}</p>@empty<p>Belum ada transaksi hari ini.</p>@endforelse</div>
@endsection
