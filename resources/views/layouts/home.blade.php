<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/IconOnly_Transparent_NoBuffer.png') }}" >
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.dashboard-bg{
    background: linear-gradient(135deg, #0b3d91, #1e5bd8);
    min-height: 100vh;
    padding-top: 30px;
}

.navbar-custom{
    background-color: #001f54;
}

.rating input{
    display:none;
}
.rating label{
    font-size:25px;
    cursor:pointer;
}
</style>

</head>
<body>

@include('layouts.nav')

<div class="dashboard-bg">
    <div class="container mt-4 text-white">
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>