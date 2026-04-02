<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primer CRUD</title>
</head>
<body>
    <p>
        <a href="{{ route('home') }}">Taskeator CRUD</a>
        <a href="{{ route('tasker') }}">Tasker</a>
    </p>

    <hr>

    @yield('content')
</body>
</html>