@extends('layouts.app2')

@section('content')

<!-- Tentang Kami -->
<section id="tentang" class="py-5 text-white" 
style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">

<div class="container">

    <h2 class="text-center mb-4 fw-bold">Tentang Kami</h2>
    <p class="text-center mb-5 text-white">
        Rentcar adalah layanan sewa mobil dan motor terpercaya yang menyediakan berbagai pilihan kendaraan 
        dengan harga terjangkau, kondisi prima, dan pelayanan profesional untuk memenuhi kebutuhan perjalanan Anda.
    </p>

    <div class="row text-center">

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 p-4">
                <i class="bi bi-car-front-fill fs-1 text-primary mb-3"></i>
                <h5 class="fw-bold">Kendaraan Lengkap</h5>
                <p>Kami menyediakan berbagai pilihan mobil dan motor sesuai kebutuhan perjalanan Anda.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 p-4">
                <i class="bi bi-cash-coin fs-1 text-success mb-3"></i>
                <h5 class="fw-bold">Harga Terjangkau</h5>
                <p>Harga kompetitif dengan kualitas terbaik untuk semua kalangan.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 p-4">
                <i class="bi bi-headset fs-1 text-danger mb-3"></i>
                <h5 class="fw-bold">Layanan 24/7</h5>
                <p>Customer service siap membantu kapan saja untuk kenyamanan Anda.</p>
            </div>
        </div>

    </div>

</div>
</section>

<!-- Produk -->
<section id="produk" class="py-5 bg-white" style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
<div class="container">

    <h2 class="text-center mb-5 fw-bold text-white">Produk Kami</h2>

    <!-- Mobil -->
    <h4 class="mb-4 text-white">🚗 Mobil</h4>
    <div class="row">
        @foreach($mobil as $m)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    @if($m->foto)
                        <img src="{{ asset('storage/'.$m->foto) }}" 
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $m->nama }}</h5>
                        <p class="mb-1">Merk: {{ $m->merk }}</p>
                        <p class="mb-1">Keterangan: {{ $m->keterangan }}</p>
                        <p class="text-primary fw-bold">
                            Rp {{ number_format($m->harga_per_hari) }} / hari
                        </p>

                        @if($m->stok > 0)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <!-- PAGINATION MOBIL -->
    <div class="d-flex justify-content-center mb-5">
        {{ $mobil->links('pagination::bootstrap-5') }}
    </div>

    <hr class="my-5">

    <!-- Motor -->
    <h4 class="mb-4 text-white">🏍️ Motor</h4>
    <div class="row">
        @foreach($motor as $m)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">

                    @if($m->foto)
                        <img src="{{ asset('storage/'.$m->foto) }}" 
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="fw-bold">{{ $m->nama }}</h5>
                        <p class="mb-1">Merk: {{ $m->merk }}</p>
                        <p class="mb-1">Keterangan: {{ $m->keterangan }}</p>
                        <p class="text-primary fw-bold">
                            Rp {{ number_format($m->harga_per_hari) }} / hari
                        </p>

                        @if($m->stok > 0)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <!-- PAGINATION MOTOR -->
    <div class="d-flex justify-content-center mb-5">
        {{ $motor->links('pagination::bootstrap-5') }}
    </div>

</div>
</section>

<!--- Media -->
<section id="media" class="py-5" style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
<div class="container">

<h2 class="text-center text-white mb-5">
Media Dokumentasi
</h2>

<div class="row">
@foreach($media as $m)
<div class="col-md-4 mb-4">
<div class="card media-card">

<img src="{{ asset('storage/'.$m->foto) }}"
class="card-img-top media-img">

<div class="card-body text-center">
<h5>{{ $m->judul }}</h5>
</div>

</div>
</div>
@endforeach
</div>

</div>
</section>


<!--- Kontak -->
<section id="kontak" style="background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
<div class="container text-center">
    <h2 class="mb-4 text-white">Hubungi Kami</h2>

    <p class="text-white"><i class="bi bi-telephone"></i> 0812-9726-7975</p>
    <p class="text-white"><i class="bi bi-instagram"></i> @rentcar.id</p>
    <p class="text-white"><i class="bi bi-whatsapp"></i> 0812-9726-7975</p>

    <a href="https://wa.me/6281297267975" class="btn btn-success mt-3 text-white">
        Chat via WhatsApp
    </a>
</div>
</section>

<!-- Hero -->
<section class="bg-light d-flex align-items-center" style="height:400px; background: linear-gradient(135deg, #0b3d91, #1e5bd8);">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-10">
                <h1 class="fw-bold text-white">
                    Tertarik dengan ini? Sewa Mobil & Motor Sekarang Juga!
                </h1>

                <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 mt-3 text-white">
                    Sewa Sekarang
                </a>
            </div>

        </div>
    </div>
</section>

@endsection