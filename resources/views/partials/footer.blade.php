<footer class="text-white pt-5 pb-4" style="background: #001f54;">
    <div class="container">

        <div class="row">

            <div class="col-md-4 mb-4">
                <img src="/images/FullLogo_Transparent_NoBuffer.png" height="40">

                <p class="mt-3">
                    Sewa mobil korporasi berskala nasional
                </p>

                <a href="#kontak" class="btn btn-light rounded-pill">
                    Hubungi Kami
                </a>
            </div>

            <div class="col-md-2 mb-4">
                <h6>Menu</h6>

                <ul class="list-unstyled mt-3">
                    <li><a href="/" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="#produk" class="text-white text-decoration-none">Produk</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Cabang Kami</a></li>
                </ul>
            </div>

            <div class="col-md-3 mb-4">
                <h6>Rating Customer</h6>
                <h4>
                    ⭐ {{ number_format($ratingAvg,1) }} / 5
                </h4>

                <a href="{{ route('customer.ulasan.index') }}" class="btn btn-light rounded-pill">
                    Lihat Ulasan
                </a>
            </div>

            <div class="col-md-3 text-md-end mb-4">
                <p class="mb-1">081297267975</p>

                <p class="mb-2">
                    Jl. Ciperna - Cirebon No. 02 <br>
                    Cirebon 45131
                </p>

                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29720.256589321205!2d108.53156440864888!3d-6.74777522220736!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6ee2649e6e5bbb%3A0x70a07638a7fe12fe!2sCirebon%2C%20Cirebon%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1774720612036!5m2!1sen!2sid"
                    width="100%"
                    height="150"
                    style="border:0; border-radius:10px;"
                    loading="lazy">
                </iframe>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="d-flex justify-content-between small">
            <span>PT Setia Abadi Tbk.</span>
            <span>Syarat & Ketentuan | Kebijakan Privasi</span>
        </div>

    </div>
</footer>