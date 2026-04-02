<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">

        <a class="navbar-brand" href="/customer/dashboard">
            <img src="{{ asset('images/IconOnly_Transparent_NoBuffer.png') }}" alt="Logo" width="60" height="30" class="d-inline-block align-text-top">
            Rentcar
        </a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="/customer/booking/create">Sewa</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/customer/riwayat">Riwayat</a>
            </li>
        </ul>

        @auth
            <div class="d-flex align-items-center gap-3 text-white">
                @auth
                    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>
                @endauth

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        @endauth

    </div>
</nav>