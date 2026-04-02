@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h4 class="mb-3">Data Ulasan Customer</h4>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ulasans as $u)
                <tr>
                    <td>{{ $u->user->name }}</td>
                    <td>{{ $u->rating }} ⭐</td>
                    <td>{{ $u->komentar }}</td>
                    <td>
                        <form action="{{ route('ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                        @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection