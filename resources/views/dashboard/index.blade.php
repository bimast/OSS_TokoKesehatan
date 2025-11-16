<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <h1 class="mb-3">Welcome to OSS Dashboard</h1>
                <p class="lead">Anda login sebagai <strong>{{ Auth::user()->role }}</strong></p>
                <a href="{{ route('logout') }}" class="btn btn-danger mt-3">Logout</a>
            </div>
        </div>
    </div>
</body>

</html>
