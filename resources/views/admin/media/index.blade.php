@extends('layouts.app')

@section('content')

<h2>Media Dokumentasi</h2>

<a href="/admin/media/create" class="btn btn-primary mb-3">
Tambah Media
</a>

<div class="row">
@foreach($media as $m)
<div class="col-md-3 mb-4">
<div class="card">

<img src="{{ asset('storage/'.$m->foto) }}"
style="height:200px;object-fit:cover">

<div class="card-body text-center">
<h6>{{ $m->judul }}</h6>

<form action="/admin/media/{{ $m->id }}" method="POST">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">
Hapus
</button>
</form>

</div>
</div>
</div>
@endforeach
</div>

@endsection