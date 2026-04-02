@extends('layouts.app')

@section('title','Tambah Motor')

@section('content')

<h1 class="text-center mb-4">Tambah Motor</h1>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow">
        <div class="card-body">

<form method="POST" action="/admin/motor" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label>Foto Motor</label>
<input type="file" name="foto" class="form-control">
</div>

<div class="mb-3">
<label>Nama Motor</label>
<input type="text" name="nama" class="form-control">
</div>

<div class="mb-3">
<label>Merk</label>
<input type="text" name="merk" class="form-control">
</div>

<div class="mb-3">
<label>Harga per Hari</label>
<input type="number" name="harga_per_hari" class="form-control">
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control">
</div>

<div class="d-flex gap-2">
<button class="btn btn-primary">
Simpan
</button>

<a href="/admin/motor" class="btn btn-secondary">
Kembali
</a>
</div>

</form>

        </div>
        </div>

    </div>
</div>

@endsection