@extends('layouts.app')

@section('content')

<h1>Daftar Booking</h1>

<div class="d-flex gap-4 flex-wrap mb-4">

    <!-- KENDARAAN -->
    <div>
        <label class="form-label fw-semibold">Cari Kendaraan</label>

        <form method="GET" action="/admin/booking">
            <div class="input-group" style="width:230px;">
                <input type="text" name="search"
                    class="form-control"
                    placeholder="Cari kendaraan..."
                    value="{{ request('search') }}">
                <button class="btn btn-primary">Cari</button>
            </div>
        </form>
    </div>


    <!-- TANGGAL -->
    <div>
        <label class="form-label fw-semibold">Cari Tanggal</label>

        <form method="GET" action="/admin/booking">
            <div class="input-group" style="width:210px;">
                <select name="filter" class="form-control">
                    <option value="">Semua</option>
                    <option value="hari">Hari Ini</option>
                    <option value="minggu">Minggu Ini</option>
                    <option value="bulan">Bulan Ini</option>
                </select>
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>


    <!-- NAMA -->
    <div>
        <label class="form-label fw-semibold">Cari Nama</label>

        <form method="GET" action="/admin/booking">
            <div class="input-group" style="width:230px;">
                <input type="text" name="nama"
                    class="form-control"
                    placeholder="Cari nama..."
                    value="{{ request('nama') }}">
                <button class="btn btn-primary">Cari</button>
            </div>
        </form>
    </div>

</div>

<div class="card" style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
    <div class="card-body">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Kendaraan</th>
                    <th>
                        Tanggal Sewa
                            <a href="/admin/booking?sort=terbaru">
                                <i class="fa fa-arrow-up"></i>
                            </a>
                            <a href="/admin/booking?sort=terlama">
                                <i class="fa fa-arrow-down"></i>
                            </a>
                    </th>
                    <th>Lama Sewa</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            @forelse($bookings as $b)
                <tr>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->mobil->nama ?? $b->motor->nama }}</td>

                    <td>
                        {{ $b->tanggal_mulai }} - {{ $b->tanggal_selesai }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($b->tanggal_mulai)->diffInDays($b->tanggal_selesai) }} hari
                    </td>

                    <td>Rp {{ number_format($b->total_harga) }}</td>

                    <td>
    @if($b->status == 'sudah_bayar')
        <span class="text-success fw-bold">✔ Lunas</span>
    @else
        <span class="badge bg-danger">Belum Bayar</span>
    @endif
</td>

<td>
    @if($b->status != 'sudah_bayar')
        <a href="/admin/booking/bayar/{{ $b->id }}" class="btn btn-success btn-sm">
            Bayar
        </a>
    @endif

    <a href="/admin/booking/edit/{{ $b->id }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="/admin/booking/delete/{{ $b->id }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin menghapus booking ini?')">
            Hapus
        </button>
    </form>

    <a href="/admin/booking/struk/{{ $b->id }}" class="btn btn-secondary btn-sm">
        Struk
    </a>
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
            {{ $bookings->links() }}
        </div>
    </div>
</div>

@endsection