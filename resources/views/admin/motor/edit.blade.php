@extends('layouts.app')

@section('title', 'Edit Motor')

@section('content')
<h1 class="mb-4">Edit Motor</h1>

<div class="card col-md-6">
<div class="card-body">

<form method="POST" action="/admin/motor/{{ $motor->id }}" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label>Foto Motor</label>

@if($motor->foto)
<br>
<img src="{{ asset('storage/'.$motor->foto) }}" width="200" class="mb-2">
@endif

<input type="file" name="foto" class="form-control">
</div>

<div class="mb-3">
<label>Nama Motor</label>
<input type="text" name="nama" class="form-control"
value="{{ $motor->nama }}">
</div>

<div class="mb-3">
<label>Merk</label>
<input type="text" name="merk" class="form-control"
value="{{ $motor->merk }}">
</div>

<div class="mb-3">
<label>Harga per Hari</label>
<input type="number" name="harga_per_hari" class="form-control"
value="{{ $motor->harga_per_hari }}">
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control">{{ $motor->keterangan }}</textarea>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control"
value="{{ $motor->stok }}">
</div>

<button class="btn btn-primary">Update</button>
<a href="/admin/motor" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
@endsection