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

<div class="container">
    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card login-card">

                <div class="card-body p-4">

                <div class="text-center mb-3">
                    <img src="/images/FullLogo_Transparent_NoBuffer.png" class="logo" alt="Logo">
                </div>

                    <h5 class="text-center mb-4">Login</h5>

                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control" 
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control" 
                                required
                            >
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>

                <p class="text-center mt-3">
                    Belum punya akun?
                        <a href="/register">Register</a>
                </p>

                <div class="card-footer text-center bg-white border-0">
                    <small>© {{ date('Y') }} Rental</small>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>