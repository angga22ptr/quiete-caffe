
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

    <!-- Welcome Banner -->
    <div class="welcome-banner">

        <div>

            <h1>
                Selamat datang, {{ auth()->user()->name }}!
            </h1>

            <p>
                Pantau aktivitas dan performa bisnis Quiete Caffe.
            </p>

            <p>
                Find Your Peace in Every Sip.
            </p>

        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-mug-hot"></i>
        </div>

    </div>

    <!-- Statistik -->
    <div class="stats-grid">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <p>Pendapatan Hari Ini</p>

            <h2>Rp —</h2>

            <small>Menunggu data penjualan</small>

        </div>

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>

            <p>Transaksi Hari Ini</p>

            <h2>—</h2>

            <small>Menunggu data transaksi</small>

        </div>

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-mug-saucer"></i>
            </div>

            <p>Total Produk</p>

            <h2>—</h2>

            <small>Menu Quiete Caffe</small>

        </div>

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <p>Stok Menipis</p>

            <h2>—</h2>

            <small>Monitoring persediaan</small>

        </div>

    </div>

    <!-- Grafik dan Produk Terlaris -->
    <div class="dashboard-grid">

        <div class="panel">

            <div class="panel-header">

                <h3>Grafik Penjualan</h3>

                <span>7 Hari Terakhir</span>

            </div>

            <div class="empty-state">

                <i class="fa-solid fa-chart-column"></i>

                <p>Grafik belum terhubung ke data penjualan.</p>

            </div>

        </div>

        <div class="panel">

            <div class="panel-header">

                <h3>Menu Terlaris</h3>

            </div>

            <div class="empty-state">

                <i class="fa-solid fa-trophy"></i>

                <p>Menunggu data penjualan produk.</p>

            </div>

        </div>

    </div>

    <!-- Transaksi Terbaru -->
    <div class="panel">

        <div class="panel-header">

            <h3>Transaksi Terbaru</h3>

        </div>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total Bayar</th>
                        <th>Metode Bayar</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td colspan="6" class="empty-table">

                            Data transaksi belum dihubungkan.

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
