@include ('includes.header')
<h1>{{$titulo}}</h1>
<p> la fecha es : {{date('d-m-Y')}}</p>

{{-- esto es un comentario en blade --}}

<?= isset($director)  ? $director : 'no hay director'; ?>
{{ $director ?? 'no hay director' }}
echo <br>

@if ($titulo)
<h2>El titulo es: {{$titulo}}</h2>
@else
<h2>No hay titulo</h2>
@endif

<ul>
    <?php foreach ($listado as $pelicula): ?>
        <li><?= $pelicula ?></li>
    <?php endforeach; ?>
</ul>

@if($titulo && count($listado) >= 5)
<p>El titulo existe y es este {{$titulo}} y el listado es mayor a 5 peluculas</p>
@elseif($titulo)
<p>El titulo existe y es este {{$titulo}} y el listado es menor a 5 peluculas</p>
@else
<p>No hay titulo</p>
@endif

@for ($i = 0; $i < count($listado); $i++)
    <p>Indice {{$i}} - Pelicula: {{$listado[$i]}}</p>
    @endfor


    <?php $contador = 1; ?>
    @while($contador <= 10)
        @if($contador % 2==0)
        <p>El numero {{$contador}} es PAR</p>
        @endif
        <?php $contador++; ?>
        @endwhile

        @include ('includes.footer')