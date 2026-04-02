@extends('layouts.app')

@section('title', 'Data Mobil')

@section('content')
<h1 class="mb-4">Data Mobil</h1>

<form method="GET" action="/admin/mobil" class="mb-3">
<div class="row">

<div class="col-md-4">
<input type="text"
name="search"
class="form-control"
placeholder="Cari mobil atau merk..."
value="{{ request('search') }}">
</div>

<div class="col-md-2">
<button class="btn btn-primary">
🔎 Cari
</button>
</div>

</div>
</form>

<a href="/admin/mobil/create" class="btn btn-primary mb-3">Tambah Mobil</a>

<div class="row">
@foreach($mobils as $m)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                @if($m->foto)
                    <img src="{{ asset('storage/'.$m->foto) }}" class="card-img-top" alt="{{ $m->nama }}">
                @endif
                <h5 class="card-title">{{ $m->nama }}</h5>
                <p class="card-text">
                    Merk: {{ $m->merk }} <br>
                    Harga: Rp {{ number_format($m->harga_per_hari) }} / hari
                </p>
                <p>Keterangan: {{ $m->keterangan }}</p>
                <p>Stok: {{ $m->stok }}</p>
                <a href="/admin/mobil/{{ $m->id }}/edit" class="btn btn-primary btn-sm">Kelola</a>
                <form action="/admin/mobil/delete/{{ $m->id }}" method="POST" style="display:inline;">
                    @csrf
                        @method('DELETE')
                <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus?')"> Hapus </button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>
<div class="mt-4 d-flex justify-content-center">
    {{ $mobils->links() }}
</div>
@endsection