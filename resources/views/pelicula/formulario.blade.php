<form action="{{route('recibirFormulario')}}" method="POST">
    @csrf
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre"><br><br>
    <label for="director">email:</label>
    <input type="mail" id="email" name="email"><br><br>
    <input type="submit" value="Enviar">
</form>