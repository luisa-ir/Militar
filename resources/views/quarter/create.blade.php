<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>quarter create</title>
</head>
<body>
    <h1>formulario quarter</h1>

    <form action="{{route('quarter.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>
            Nombre quarter:
            <br>
            <input type="text" name="nombre">
        </label>
        <br>
        <label>
            Ubicación:
            <br>
            <input type="text" name="ubicacion">
        </label>
        <br>
        <br>

        <button type="submit">Crear Quarter:</button>
    </form>
</body>
</html>
