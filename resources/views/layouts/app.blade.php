<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Power House</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>


    @yield('content')


    <footer class="footer">
        <p>&copy; {{ date('Y') }} Gym Power House. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
