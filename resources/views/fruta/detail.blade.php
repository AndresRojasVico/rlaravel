<h1>DETALLES DE LA FRUTA</h1>
<p><strong>ID:</strong> {{ $fruta->id }}</p>
<p><strong>Nombre:</strong> {{ $fruta->nombre }}</p>
<p><strong>Color:</strong> {{ $fruta->color }}</p>

<p><strong>Peso:</strong> ${{ $fruta->peso }}</p>

<a href="{{route('fruta.delete',['id' => $fruta->id]) }}">Eliminar</a>