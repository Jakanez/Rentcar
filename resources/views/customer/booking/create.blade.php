@extends('layouts.home')

@section('title', 'Booking Kendaraan')

@section('content')

<div class="container mt-4">

<h2 class="mb-4">Booking Kendaraan</h2>

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

{{-- FORM PILIH JENIS --}}
<form method="GET" action="/customer/booking/create">

<div class="mb-3">
<label>Jenis Kendaraan</label>

<select name="jenis" class="form-control">

<option value="">-- Pilih Jenis --</option>

<option value="mobil" {{ $jenis == 'mobil' ? 'selected' : '' }}>
Mobil
</option>

<option value="motor" {{ $jenis == 'motor' ? 'selected' : '' }}>
Motor
</option>

</select>

</div>

<button class="btn btn-secondary mb-3">
Pilih
</button>

</form>


{{-- FORM BOOKING --}}
@if($jenis)

<form method="POST" action="/customer/booking">
@csrf

<input type="hidden" name="jenis" value="{{ $jenis }}">

@if($jenis == 'mobil')

<div class="mb-3">
<h5 class="text-white mb-3">Pilih Mobil</h5>

<div class="row">

@foreach($mobils as $m)
<div class="col-md-4 mb-4">

    <label class="w-100">
        <div class="card shadow-sm h-100 pilih-mobil">

            @if($m->foto)
                <img src="{{ asset('storage/'.$m->foto) }}"
                     class="card-img-top"
                     style="height:180px; object-fit:cover;">
            @endif

            <div class="card-body text-center">

                <h5>{{ $m->nama }}</h5>

                <p>
                    Merk: {{ $m->merk }} <br>
                    Rp {{ number_format($m->harga_per_hari) }} / hari
                </p>
                <p>Keterangan: {{ $m->keterangan }}</p>

                <span class="badge bg-success">
                    Stok {{ $m->stok }}
                </span>

                <div class="form-check mt-2">
                    <label for="Pilih"> Pilih Ini</label>
                    <input class="form-check-input"
                        type="radio"
                        name="mobil_id"
                        value="{{ $m->id }}"
                        style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);"
                        required>
                </div>

            </div>
        </div>
    </label>

</div>
@endforeach

</div>
</div>

@endif


@if($jenis == 'motor')

<div class="mb-3">
<h5 class="text-white mb-3">Pilih Motor</h5>

<div class="row">

@foreach($motors as $m)
<div class="col-md-4 mb-4">

    <label class="w-100">
        <div class="card shadow-sm h-100 pilih-mobil">

            @if($m->foto)
                <img src="{{ asset('storage/'.$m->foto) }}"
                     class="card-img-top"
                     style="height:180px; object-fit:cover;">
            @endif

            <div class="card-body text-center">

                <h5>{{ $m->nama }}</h5>

                <p>
                    Merk: {{ $m->merk }} <br>
                    Rp {{ number_format($m->harga_per_hari) }} / hari
                </p>
                <p>Keterangan: {{ $m->keterangan }}</p>

                <span class="badge bg-success">
                    Stok {{ $m->stok }}
                </span>

                <div class="form-check mt-2">
                    <label for="Pilih"> Pilih Ini</label>
                    <input class="form-check-input"
                        type="radio"
                        name="motor_id"
                        value="{{ $m->id }}"
                        style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);"
                        required>
                </div>

            </div>
        </div>
    </label>

</div>
@endforeach

</div>
</div>

@endif


<div class="mb-3">
<label>Tanggal Mulai</label>
<input type="date" name="tanggal_mulai" class="form-control">
</div>

<div class="mb-3">
<label>Tanggal Selesai</label>
<input type="date" name="tanggal_selesai" class="form-control">
</div>

<button class="btn btn-primary">
Booking Sekarang
</button>

</form>

@endif

</div>

@endsection