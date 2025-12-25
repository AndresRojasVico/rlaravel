<h2>ESTO SON LOS DATOS DE LAS FRUTAS </h2>

@if(isset($frutas) && count($frutas) >=1)
@if(session('status'))
<strong>{{ session('status') }}</strong>
<br><br>
@endif
<ul>
    @foreach($frutas as $fruta)
    <li>
        <a href="{{ route('frutas.detail', ['id' => $fruta->id]) }}"> Nombre: {{$fruta->nombre}} - Color: {{$fruta->color}} - Peso: {{$fruta->peso}} gramos </a>
    </li>
    @endforeach
</ul>
<a href="{{ route('frutas.create') }}" role="button" class="btn btn-primary">Crear una nueva fruta</a>
@else
<p>No hay frutas disponibles.</p>
@endif