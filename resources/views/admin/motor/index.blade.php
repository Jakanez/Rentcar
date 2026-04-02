@extends('layouts.app')

@section('title','Data Motor')

@section('content')

<h1 class="mb-4">Data Motor</h1>

<form method="GET" action="/admin/motor" class="mb-3">
<div class="row">

<div class="col-md-4">
<input type="text"
name="search"
class="form-control"
placeholder="Cari motor atau merk..."
value="{{ request('search') }}">
</div>

<div class="col-md-2">
<button class="btn btn-primary">
🔎 Cari
</button>
</div>

</div>
</form>

<a href="/admin/motor/create" class="btn btn-primary mb-3">
    Tambah Motor
</a>

<div class="row">
    @foreach($motors as $m)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($m->foto)
                    <img src="{{ asset('storage/'.$m->foto) }}" class="card-img-top" alt="{{ $m->nama }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $m->nama }}</h5>
                    <p class="card-text">
                        <strong>Merk:</strong> {{ $m->merk }} <br>
                        <strong>Harga / Hari:</strong> Rp {{ number_format($m->harga_per_hari) }} <br>
                        <strong>Stok: {{ $m->stok }}</strong>
                        <br>
                        <strong>Keterangan:</strong> {{ $m->keterangan }}
                    </p>
                </div>
                <div class="card-footer text-center">
                    <a href="/admin/motor/{{ $m->id }}/edit" class="btn btn-primary btn-sm">
                        Kelola
                    </a>

                    <form action="/admin/motor/delete/{{ $m->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-4 d-flex justify-content-center">
    {{ $motors->links() }}
</div>
@endsection