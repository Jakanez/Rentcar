<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title> Rentcar </title>

<link rel="icon" type="image/png" href="{{ asset('images/IconOnly_Transparent_NoBuffer.png') }}" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>

.navbar .nav-link{
color:white;
}

.bg-blue{
background:#1f6ed4;
}

.hero-title{
font-size:60px;
font-weight:800;
line-height:1.1;
}

.whatsapp-float{
position:fixed;
bottom:25px;
right:25px;
background:#25D366;
color:white;
padding:12px 20px;
border-radius:50px;
text-decoration:none;
font-weight:500;
box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

footer{
background:#000;
color:white;
}

section{
padding-top:80px;
padding-bottom:80px;
}

.pagination svg {
    width: 20px;
    height: 20px;
}

.pagination {
    font-size: 14px;
}

.pagination .page-link {
    border-radius: 50px !important; 
    padding: 8px 16px;
    color: white;
    background-color: transparent;
    border: 1px solid rgba(255,255,255,0.5);
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background-color: white;
    color: #0b3d91;
    transform: translateY(-2px); 
}

.pagination .page-item.active .page-link {
    background-color: white;
    color: #0b3d91;
    border-color: white;
    font-weight: bold;
}

.pagination .page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

.card:hover {
    transform: translateY(-5px);
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.media-img{
    height: 250px;
    width: 100%;
    object-fit: cover;
}

</style>

</head>
<body>

@include('partials.header')

@yield('content')

@include('partials.footer')

<a href="https://wa.me/6281297267975" class="whatsapp-float" target="_blank">
    <i class="bi bi-whatsapp"></i>
    WhatsApp
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>