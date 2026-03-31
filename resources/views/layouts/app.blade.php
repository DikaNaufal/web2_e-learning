<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2F855A;
            --light-green: #F0FFF4;
            --accent-green: #48BB78;
        }
        body { background-color: var(--light-green); font-family: 'Segoe UI', Tahoma, sans-serif; }
        .bg-primary-green { background-color: var(--primary-green) !important; }
        .text-primary-green { color: var(--primary-green) !important; }
        .btn-green { background-color: var(--accent-green); color: white; border: none; }
        .btn-green:hover { background-color: var(--primary-green); color: white; }
        .feature-card { border-left: 4px solid var(--accent-green); transition: transform 0.3s; }
        .feature-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>