<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>area create</title>
</head>
<body>
    <h1>formulario company</h1>

    <form action="{{route('company.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>
            Actividad de la company:
            <br>
            <input type="text" name="actividad">
        </label>
        <br>
        <br>

        <button type="submit">Crear Company:</button>
    </form>
</body>
</html>
