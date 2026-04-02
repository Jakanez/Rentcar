@extends('layouts.home')

@section('title', 'Riwayat Booking Kendaraan')

@section('content')
<div class="container mt-4">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Riwayat Saya</h2>
</div>

<form method="GET" action="/customer/riwayat" class="mb-3">
<select name="filter" class="form-control w-25 d-inline">
    <option value="">Semua</option>
    <option value="hari">Hari Ini</option>
    <option value="minggu">Minggu Ini</option>
    <option value="bulan">Bulan Ini</option>
</select>
<button class="btn btn-primary">Filter</button>
</form>

<div class="card" style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
    <div class="card-body">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Kendaraan</th>
                    <th>
                        Tanggal Sewa

                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">
                                <i class="fa fa-arrow-up"></i>
                            </a>

                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}">
                                <i class="fa fa-arrow-down"></i>
                            </a>
                    </th>
                    <th>Lama Sewa</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($riwayat as $r)

                <tr>
                    <td>{{ $r->mobil->nama ?? $r->motor->nama }}</td>
                    <td>
                    {{ $r->tanggal_mulai }} - {{ $r->tanggal_selesai }}
                    </td>
                    <td>
                    {{ \Carbon\Carbon::parse($r->tanggal_mulai)->diffInDays($r->tanggal_selesai) }} hari
                    </td>
                    <td>Rp {{ number_format($r->total_harga) }}</td>
                    <td>
                        <span class="badge {{ $r->status == 'sudah_bayar' ? 'bg-success' : 'bg-danger' }}">
                            {{ $r->status == 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Belum ada booking kendaraan
                    </td>
                </tr>

            @endforelse
            </tbody>
        </table>
        <div class="mt-3 d-flex justify-content-center">
            {{ $riwayat->links() }}
        </div>
    </div>
</div>
</div>
@endsection