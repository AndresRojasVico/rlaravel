<h1>ESTO ES DETALLES DE PELICULA</h1>

@if (isset($year))
<h3>El años de la peli es : {{$year}}</h3>
@else
<h3>No hay año para esta pelicula</h3>
@endif

<a href="{{route('peliculas.index')}}">Ir a listado</a>