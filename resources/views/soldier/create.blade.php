
<html>
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>area create</title>
</head>
<body>

    <h1>Formulario Soldado</h1>

    <form action="{{route('soldier.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>
            Nombre:
            <br>
            <input type="text" name="nombre">
        </label>
        <br>
        <label>
            Apellido:
            <br>
            <input type="text" name="apellido">
        </label>
        <br>
        <label>
            Grado:
            <br>
            <input type="text" name="grado">
        </label>
        <br>
        <br>

        <label for="army_corp_id">Corporacion de Ejército</label>
        <select name="army_corp_id" id="army_corp_id">
            <option value="">Seleccione una corporacion</option>
            @foreach($cuerpos as $cuerpo)
                <option value="{{ $cuerpo->id }}">
                    {{ $cuerpo->denominacion }}
                </option>
            @endforeach
        </select>
        <br>
        <br>

        <label for="quarter_id">Cuartel</label>
        <select name="quarter_id" id="quarter_id">
            <option value="">Seleccione un cuartel</option>
            @foreach($cuarteles as $cuartel)
                <option value="{{ $cuartel->id }}">
                    {{ $cuartel->nombre }}
                </option>
            @endforeach
        </select>
        <br>
        <br>

        <label for="company_id">Compañía</label>
        <select name="company_id" id="company_id">
            <option value="">Seleccione una compañía</option>
            @foreach($companias as $compania)
                <option value="{{ $compania->id }}">
                    {{ $compania->actividad }}
                </option>
            @endforeach
        </select>
        <br>
        <br>

        <label>Servicios a prestar (Tabla Pivote):</label>
        <br>
        @foreach($servicios as $servicio)
            <input type="checkbox" name="services[]" value="{{ $servicio->id }}"> {{ $servicio->actividad_servicio }}
            <br>
        @endforeach
        <br>

        <button type="submit">Crear Soldado:</button>
    </form>
</body>
</html>
