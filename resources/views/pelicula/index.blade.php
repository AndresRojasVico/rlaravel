<h1> {{$titulo}}</h1>

@if(isset($pagina))
<h3>Pagina actual: {{$pagina}}</h3>
@else
<h3>No hay pagina seleccionada</h3>
@endif

<a href="{{route('detalle.pelicula')}}">Ir a detalles de la pelicula</a>