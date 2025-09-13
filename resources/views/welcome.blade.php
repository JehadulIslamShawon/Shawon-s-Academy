<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Softvancy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .card-header h1 {
            font-weight: bold;
            color: #2575fc;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .btn-custom {
            width: 150px;
            margin: 0.5rem;
            font-size: 1.2rem;
            font-weight: 500;
            border-radius: 50px;
            transition: transform 0.3s, background-color 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            background-color: #6a11cb;
            color: #fff;
        }

        .links-container {
            margin-top: 2rem;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="card bg-white">
                    <div class="card-header mb-3">
                        <h1>Welcome to Shawon's Academy <i class="fas fa-graduation-cap"></i></h1>
                    </div>
                    <div class="card-body">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-custom">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            @else
                                <div class="links-container">
                                    <a href="{{ route('login') }}" class="btn btn-success btn-custom">
                                        <i class="fas fa-sign-in-alt me-2"></i>Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-warning btn-custom">
                                            <i class="fas fa-user-plus me-2"></i>Register
                                        </a>
                                    @endif
                                </div>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
