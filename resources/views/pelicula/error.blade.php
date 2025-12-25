<h1>ESTO ES LA PAGINA DE ERROR</h1>

<p>El id del error es {{$id}}</p>

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif