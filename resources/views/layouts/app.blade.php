<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body>
    <header>
        @include('partials.sidebar')
        @include('partials.header')
    </header>
    <main class="mt-4">
        <div class="container py-5">
            @yield('content')
        </div>
    </main>
</body>
</html>