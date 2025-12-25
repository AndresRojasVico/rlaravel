<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title')</title>
</head>

<body>
    @section('header')
    <h1>CABECERA DE LA WEB (esto esta en el master)</h1>
    @show

    <div class="container">
        @yield('content')
    </div>

    @section('footer')
    PIE DE LA WEB (esto esta en el master)
    @show
</body>

</html>