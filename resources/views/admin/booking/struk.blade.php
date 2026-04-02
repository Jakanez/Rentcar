<div class="struk">

    <div class="center">

        <div style="text-align:center;">
            <img src="{{ $logo }}" width="80">

            <h3>RENTCAR</h3>
            <p>Jl. Ciperna - Cirebon No.02</p>
            <p>Telp: 081297267975</p>
        </div>

    </div>

    <hr>

    <p>No Booking : {{ $booking->id }}</p>
    <p>Tanggal    : {{ date('d-m-Y') }}</p>

    <hr>

    <p>Kendaraan :</p>
    <p>{{ $booking->mobil->nama ?? $booking->motor->nama }}</p>

    <p>Tanggal Sewa :</p>
    <p>{{ $booking->tanggal_mulai }} - {{ $booking->tanggal_selesai }}</p>

    <p>
        Lama Sewa :
        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->diffInDays($booking->tanggal_selesai) }} hari
    </p>

    <hr>

    <p>Total Bayar :</p>
    <h3>Rp {{ number_format($booking->total_harga) }}</h3>

    <hr>

    <p>
        Status :
        <strong>{{ strtoupper($booking->status) }}</strong>
    </p>

    <hr>

    <div class="center">
        <p>Terima Kasih</p>
    </div>

</div>