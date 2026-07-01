<html lang="en>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Ejército create</title>
        </head>
        <body>
            <h1>formulario armycorp</h1>
            <form action="{{route('army_corp.store')}}" method="POST" enctype="multipart/form-data">
                @csrf

                <label>
                    Denominacion de la corporacion:
                    <br>
                    <input type="text" name="denominacion">
                </label>
                <br>
                <br>
                <button type="submit">Crear Corporacion:</button>
            </form>
        </body>
    </html>

