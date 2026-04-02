@extends('layouts.app')

@section('title', 'Tambah Mobil')

@section('content')

<h1 class="text-center mb-4">Tambah Mobil</h1>

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow">
            <div class="card-body">

<form method="POST" action="/admin/mobil" enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <label>Foto Mobil</label>
    <input type="file" name="foto" class="form-control">
</div>

<div class="mb-3">
    <label>Nama Mobil</label>
    <input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
    <label>Merk</label>
    <input type="text" name="merk" class="form-control" required>
</div>

<div class="mb-3">
    <label>Harga per Hari</label>
    <input type="number" name="harga_per_hari" class="form-control" required>
</div>

<div class="mb-3">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>
</div>

<div class="mb-3">
    <label>Stok</label>
    <input type="number" name="stok" class="form-control">
</div>

<button type="submit" class="btn btn-primary w-100">
    Simpan
</button>

</form>

            </div>
        </div>

    </div>
</div>

@endsection