@extends('layouts.home')

@section('title', 'Ulasan')

@section('content')

<h2 style="text-align:center; margin-bottom:30px;">Ulasan</h2>

    <div class="row">
    @foreach($ulasans as $ulasan)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">

                <div class="card-body">
                    <h5 class="fw-bold">
                        {{ $ulasan->user->name ?? 'Anonim' }}
                    </h5>

                    <div class="mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <span style="color: gold;">
                                {{ $i <= $ulasan->rating ? '★' : '☆' }}
                            </span>
                        @endfor
                    </div>

                    <p class="text-muted">
                        Ulasan : {{ $ulasan->komentar }}
                    </p>
                </div>

            </div>
        </div>
    @endforeach
</div>
<a href="/" class="btn btn-secondary">← Kembali</a>
@endsection