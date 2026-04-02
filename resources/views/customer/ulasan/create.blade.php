@extends('layouts.home')

@section('title', 'Ulasan')

@section('content')
<h5>Beri Ulasan</h5>

<form action="/ulasan" method="POST">
@csrf

<div class="mb-3">
    <label>Rating</label>
        <select name="rating" class="form-control" required>
            <option value="">Pilih Rating</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
        </select>
</div>

<textarea name="komentar" class="form-control mb-3"
placeholder="Tulis pengalaman sewa kamu..." required></textarea>

<button class="btn btn-primary">
Kirim Ulasan
</button>

</form>
@endsection