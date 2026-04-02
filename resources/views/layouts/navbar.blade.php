<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">

        <a class="navbar-brand" href="/admin/dashboard">
            <img src="{{ asset('images/IconOnly_Transparent_NoBuffer.png') }}" alt="Logo" width="60" height="30" class="d-inline-block align-text-top">
                Rentcar
        </a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="/admin/media">Media</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/admin/mobil">Mobil</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/admin/motor">Motor</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/admin/booking">Booking</a>
            </li>

            <li class="nav-item position-relative me-3">
                <a href="/admin/booking" class="nav-link">
                    <i class="fa-solid fa-bell"></i>
                        @if(($notif ?? 0) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $notif }}
                            </span>
                        @endif
                    </a>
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