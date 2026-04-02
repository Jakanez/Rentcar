@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')
<h1 class="mb-4">Edit Mobil</h1>

<div class="card col-md-6">
<div class="card-body">

<form method="POST" action="/admin/mobil/{{ $mobil->id }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
<label>Foto Mobil</label>

@if($mobil->foto)
<br>
<img src="{{ asset('storage/'.$mobil->foto) }}" width="200" class="mb-2">
@endif

<input type="file" name="foto" class="form-control">
</div>

<div class="mb-3">
<label>Nama Mobil</label>
<input type="text" name="nama" class="form-control"
value="{{ $mobil->nama }}">
</div>

<div class="mb-3">
<label>Merk</label>
<input type="text" name="merk" class="form-control"
value="{{ $mobil->merk }}">
</div>

<div class="mb-3">
<label>Harga per Hari</label>
<input type="number" name="harga_per_hari" class="form-control"
value="{{ $mobil->harga_per_hari }}">
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control">{{ $mobil->keterangan }}</textarea>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control"
value="{{ $mobil->stok }}">
</div>

<button class="btn btn-primary">Update</button>
<a href="/admin/mobil" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
@endsection