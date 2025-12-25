<h2>FORMULARIO PARA CREAR UNA FRUTA NUEVA</h2>

<form action="{{ route('SaveFruta') }}" method="POST">
    @csrf
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required><br><br>

    <label for="color">Color:</label>
    <input type="text" id="color" name="color" required><br><br>

    <label for="peso">Peso (gramos):</label>
    <input type="number" id="peso" name="peso" required><br><br>

    <input type="submit" value="Crear Fruta">