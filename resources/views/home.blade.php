
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #212529, #495057);
            color: white;
            padding: 65px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .meal-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            height: 100%;
        }

        .meal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .price {
            color: #198754;
            font-size: 20px;
            font-weight: bold;
        }

        footer {
            background: #212529;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Restaurant</a>

        <div class="ms-auto">
            @auth
                <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-sm">
                    Categories
                </a>

                <a href="{{ route('meals.index') }}" class="btn btn-outline-light btn-sm">
                    Manage Meals
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn btn-success btn-sm">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to Our Restaurant</h1>
        <p class="lead mt-3">
            Discover our delicious meals and explore our menu.
        </p>

        <a href="#menu" class="btn btn-success btn-lg mt-3">
            Explore Menu
        </a>
    </div>
</section>

<!-- Menu Section -->
<section class="container py-5" id="menu">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Menu</h2>
        <p class="text-muted">Choose your favorite meal</p>
    </div>

    <div class="row g-4">

        @forelse($meals as $meal)

            <div class="col-md-4 col-sm-6">

                <div class="card meal-card shadow-sm">

                    <div class="card-body p-4">

                        <span class="badge bg-success mb-3">
                            {{ $meal->category->name ?? 'Uncategorized' }}
                        </span>

                        <h4 class="card-title fw-bold">
                            {{ $meal->name }}
                        </h4>

                        <p class="price mt-3">
                            {{ number_format($meal->price, 2) }} EGP
                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center">
                <div class="alert alert-info">
                    No meals available at the moment.
                </div>
            </div>

        @endforelse

    </div>

</section>

<!-- Footer -->
<footer>
    <p class="mb-0">
        © {{ date('Y') }} Restaurant Management System.
        All Rights Reserved.
    </p>
</footer>

</body>
</html>
```