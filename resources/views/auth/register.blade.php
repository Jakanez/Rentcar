<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bg-blue{
            background: linear-gradient(135deg, #003a8f 0%, #0d6efd 50%, #001f5c 100%);
        }

        .login-card{
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .logo{
            width: 80px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body class="bg-blue d-flex align-items-center justify-content-center vh-100">

<div class="card p-4 shadow">
    <div class="text-center mb-3">
        <img src="/images/FullLogo_Transparent_NoBuffer.png" class="logo" alt="Logo">
    </div>
    <h3 class="text-center mb-4">Register</h3>

    @if ($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif

    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">
            Register
        </button>

    </form>
</div>

</body>
</html>