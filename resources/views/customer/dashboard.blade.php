@extends('layouts.home')

@section('title', 'Dashboard Customer')

@section('content')
<div class="container">

    <h3 class="mb-2">Dashboard Customer</h3>
    <p class="mb-4">Halo, <strong>{{ auth()->user()->name }}</strong></p>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body text-center py-4">
                    <i class="fa-solid fa-car fa-3x text-success mb-3"></i>
                    <h5>Sewa Kendaraan</h5>
                    <p class="text-muted">Pilih kendaraan yang tersedia</p>
                    <a href="/customer/booking/create" class="btn btn-success btn-sm">
                        Sewa Sekarang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body text-center py-4">
                    <i class="fa-solid fa-clock-rotate-left fa-3x text-secondary mb-3"></i>
                    <h5>Riwayat Sewa</h5>
                    <p class="text-muted">Lihat riwayat rental</p>
                    <a href="/customer/riwayat" class="btn btn-secondary btn-sm">
                        Lihat
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-body text-center py-4">
                    <i class="fa-solid fa-star fa-3x text-warning mb-3"></i>
                    <h5>Ulasan</h5>
                    <p class="text-muted">Berikan penilaian layanan</p>
                    <a href="/customer/ulasan" class="btn btn-warning btn-sm text-white">
                        Buat
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection