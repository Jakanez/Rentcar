<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/customer/dashboard">🚗 Rentcar</a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="/customer/booking">Sewa</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/customer/riwayat">Riwayat</a>
            </li>
        </ul>

        @auth
            <div class="d-flex align-items-center gap-3">
                <p class="text-white mb-0">
                    Halo, <strong>{{ auth()->user()->name }}</strong>
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        @endauth

    </div>
</nav>