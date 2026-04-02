@extends('layouts.app')

@section('title', 'Edit Booking Kendaraan')

@section('content')

<div class="container mt-4">

<h2 class="mb-4">Edit Booking Kendaraan</h2>

<form method="POST" action="/admin/booking/update/{{ $booking->id }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Pilih Mobil</label>

        <select name="mobil_id" class="form-control">
            <option value="">-- Pilih Mobil --</option>

            @foreach ($mobils as $m)
                <option value="{{ $m->id }}"
                    {{ $booking->mobil_id == $m->id ? 'selected' : '' }}>
                    {{ $m->nama }} - Rp {{ number_format($m->harga_per_hari) }}/hari
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Pilih Motor</label>

        <select name="motor_id" class="form-control">
            <option value="">-- Pilih Motor --</option>

            @foreach ($motors as $m)
                <option value="{{ $m->id }}"
                    {{ $booking->motor_id == $m->id ? 'selected' : '' }}>
                    {{ $m->nama }} - Rp {{ number_format($m->harga_per_hari) }}/hari
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control"
        value="{{ $booking->tanggal_mulai }}">
    </div>

    <div class="mb-3">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control"
        value="{{ $booking->tanggal_selesai }}">
    </div>

    <button class="btn btn-warning">
        Update Booking
    </button>

    <a href="/admin/booking" class="btn btn-secondary">
        Kembali
    </a>

</form>

</div>

@endsection