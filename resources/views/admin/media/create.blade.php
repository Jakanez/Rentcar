@extends('layouts.app')

@section('content')

<h2>Upload Media</h2>

<form method="POST" action="/admin/media" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label>Judul</label>
<input type="text" name="judul" class="form-control">
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>

<button class="btn btn-success">Upload</button>

</form>

@endsection