@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h3>Dashboard Admin</h3>
<p>Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>

<div class="container mb-4">
    <div class="card p-4 shadow">
        <h5 class="mb-3">Grafik Booking Per Bulan</h5>

        <canvas id="bookingChart"></canvas>
    </div>
</div>

<div class="container">
    <div class="row">

    <div class="col-md-6 mb-4">
    <div class="card text-center p-4 shadow">
        <i class="fa-solid fa-image fa-3x mb-3 text-info"></i>
        <h3>Media</h3>
        <p>Upload Dokumentasi Rental</p>
        <a href="/admin/media" class="btn btn-primary btn-sm">
            Kelola
        </a>
    </div>
    </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4 shadow">
                <i class="fa-solid fa-car fa-3x mb-3 text-primary"></i>
                <h3>Data Mobil</h3>
                <p>Kelola mobil rental</p>
                <a href="/admin/mobil" class="btn btn-primary btn-sm">Kelola</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4 shadow">
                <i class="fa-solid fa-motorcycle fa-3x mb-3 text-success"></i>
                <h3>Data Motor</h3>
                <p>Kelola motor rental</p>
                <a href="/admin/motor" class="btn btn-primary btn-sm">Kelola</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4 shadow">
                <i class="fa-solid fa-calendar-check fa-3x mb-3 text-warning"></i>
                <h3>Booking</h3>
                <p>Lihat semua booking</p>
                <a href="/admin/booking" class="btn btn-primary btn-sm">Lihat</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4 shadow">
                <i class="fa-solid fa-receipt fa-3x mb-3 text-danger"></i>
                <h3>Bukti</h3>
                <p>Bukti Pembayaran Customer</p>
                <a href="/admin/booking" class="btn btn-primary btn-sm">Lihat</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4 shadow">
                <i class="fa-solid fa-image fa-3x mb-3 text-info"></i>
                    <h3>Ulasan</h3>
                        <p>Lihat Ulasan</p>
                            <a href="/admin/ulasan" class="btn btn-primary btn-sm">
                                Lihat
                            </a>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('bookingChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Jumlah Booking',
            data: {!! json_encode($data) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1 
                },
                title: {
                    display: true,
                    text: 'Jumlah Booking'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Bulan'
                }
            }
        }
    }
});
</script>
@endsection