
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurant System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/">
            Restaurant System
        </a>

        <div class="d-flex gap-2">

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-light">
                Categories
            </a>

            <a href="{{ route('meals.index') }}"
               class="btn btn-outline-light">
                Meals
            </a>

        </div>
    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>
