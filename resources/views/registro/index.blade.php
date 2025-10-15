<x-layout>
    
    <?php
        $usuarios = [
            ['id'=>1,  'name'=>'Carlos Mendoza',      'telefono'=>'5512347890', 'correo'=>'carlos.mendoza@example.com', 'fechaNacimiento'=>'1990-05-15', 'direccion'=>'Av. Reforma 120, CDMX', 'usuario'=>'carlitos90', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>2,  'name'=>'María López',         'telefono'=>'5547891230', 'correo'=>'maria.lopez@example.com', 'fechaNacimiento'=>'1995-09-21', 'direccion'=>'Calle Morelos 45, Puebla', 'usuario'=>'maryLpz', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>3,  'name'=>'Jorge Hernández',     'telefono'=>'5589012345', 'correo'=>'jorge.hernandez@example.com', 'fechaNacimiento'=>'1988-01-10', 'direccion'=>'Priv. Las Rosas 78, Toluca', 'usuario'=>'jorgeHdz', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>4,  'name'=>'Ana Torres',          'telefono'=>'5578903456', 'correo'=>'ana.torres@example.com', 'fechaNacimiento'=>'1997-03-14', 'direccion'=>'Callejón Hidalgo 23, Cancún', 'usuario'=>'anaT97', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>5,  'name'=>'Luis Ramírez',        'telefono'=>'5598761234', 'correo'=>'luis.ramirez@example.com', 'fechaNacimiento'=>'1985-12-30', 'direccion'=>'Blvd. Juárez 200, León', 'usuario'=>'lramirez85', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>6,  'name'=>'Sofía Gómez',         'telefono'=>'5565432198', 'correo'=>'sofia.gomez@example.com', 'fechaNacimiento'=>'2000-04-19', 'direccion'=>'Av. Independencia 33, Mérida', 'usuario'=>'sofii_g', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>7,  'name'=>'Eduardo Castillo',    'telefono'=>'5512345678', 'correo'=>'eduardo.castillo@example.com', 'fechaNacimiento'=>'1992-07-02', 'direccion'=>'Col. Centro 89, Guadalajara', 'usuario'=>'ed_cast', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>8,  'name'=>'Laura Sánchez',       'telefono'=>'5543218765', 'correo'=>'laura.sanchez@example.com', 'fechaNacimiento'=>'1999-10-27', 'direccion'=>'Av. Patria 45, Tijuana', 'usuario'=>'lauSan99', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>9,  'name'=>'Miguel Ángel Rojas',  'telefono'=>'5599912233', 'correo'=>'miguel.rojas@example.com', 'fechaNacimiento'=>'1984-08-09', 'direccion'=>'Calle Real 102, Oaxaca', 'usuario'=>'mikeR84', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>10, 'name'=>'Verónica Castro',     'telefono'=>'5576543210', 'correo'=>'veronica.castro@example.com', 'fechaNacimiento'=>'1991-02-18', 'direccion'=>'Av. Central 190, Monterrey', 'usuario'=>'veroC91', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>11, 'name'=>'Ricardo Domínguez',   'telefono'=>'5566123409', 'correo'=>'ricardo.dominguez@example.com', 'fechaNacimiento'=>'1986-11-12', 'direccion'=>'Calle 20 No. 56, Querétaro', 'usuario'=>'rdom86', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>12, 'name'=>'Fernanda Aguilar',    'telefono'=>'5534789012', 'correo'=>'fernanda.aguilar@example.com', 'fechaNacimiento'=>'1998-06-07', 'direccion'=>'Prol. Hidalgo 78, Hermosillo', 'usuario'=>'ferAgu', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>13, 'name'=>'Daniel Rivera',       'telefono'=>'5589001122', 'correo'=>'daniel.rivera@example.com', 'fechaNacimiento'=>'1993-09-04', 'direccion'=>'Av. Sur 25, Veracruz', 'usuario'=>'danRiv93', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>14, 'name'=>'Patricia García',     'telefono'=>'5577012234', 'correo'=>'patricia.garcia@example.com', 'fechaNacimiento'=>'1989-05-20', 'direccion'=>'Calle Jardín 60, Morelia', 'usuario'=>'patyG89', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>15, 'name'=>'Oscar Jiménez',       'telefono'=>'5512234455', 'correo'=>'oscar.jimenez@example.com', 'fechaNacimiento'=>'1994-12-02', 'direccion'=>'Av. Las Flores 98, Tuxtla', 'usuario'=>'oscarJ94', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>16, 'name'=>'Gabriela Ortiz',      'telefono'=>'5556789900', 'correo'=>'gabriela.ortiz@example.com', 'fechaNacimiento'=>'1996-03-28', 'direccion'=>'Calle Luna 11, Tepic', 'usuario'=>'gabyOrt96', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>17, 'name'=>'Raúl Pérez',          'telefono'=>'5545567890', 'correo'=>'raul.perez@example.com', 'fechaNacimiento'=>'1987-07-23', 'direccion'=>'Av. Colón 67, Toluca', 'usuario'=>'raulpz87', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>18, 'name'=>'Alejandra Flores',    'telefono'=>'5598760000', 'correo'=>'alejandra.flores@example.com', 'fechaNacimiento'=>'2001-09-05', 'direccion'=>'Calle Estrella 21, Pachuca', 'usuario'=>'aleFlo21', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>19, 'name'=>'Julio Morales',       'telefono'=>'5523456790', 'correo'=>'julio.morales@example.com', 'fechaNacimiento'=>'1990-01-30', 'direccion'=>'Priv. Cedros 10, Campeche', 'usuario'=>'julioM90', 'fechaRegistro'=>'2025-09-25'],
            ['id'=>20, 'name'=>'Monserrat Vega',      'telefono'=>'5588776655', 'correo'=>'monserrat.vega@example.com', 'fechaNacimiento'=>'1999-11-11', 'direccion'=>'Blvd. Las Torres 88, Culiacán', 'usuario'=>'monsV99', 'fechaRegistro'=>'2025-09-25'],
        ];
    ?>

    <div class="container">
        <div class="row my-4 mx-1">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Usuarios Registrados</h1>
                <button class="btn btn-primary btn-sm" onclick="execute('/registro/agregar')">
                    <i class="bi bi-plus"></i>
                    <span class="d-none d-sm-inline">Nuevo Usuario</span>
                </button>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="table-responsive">
                <table id="myTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Usuario</th>
                            <th>Fecha Nacimiento</th>
                            <th>Dirección</th>
                            <th>Fecha Registro</th>
                            <th class="text-end text-nowrap">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $u)
                            <tr>
                                <td>{{ $u['name'] }}</td>
                                <td>{{ $u['telefono'] }}</td>
                                <td>{{ $u['correo'] }}</td>
                                <td>{{ $u['usuario'] }}</td>
                                <td>{{ $u['fechaNacimiento'] }}</td>
                                <td>{{ $u['direccion'] }}</td>
                                <td>{{ $u['fechaRegistro'] }}</td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-primary btn-sm" onclick="execute('/usuarios/{{ $u['id'] }}/edit')">
                                        <i class="bi bi-pencil"></i>
                                        <span class="d-none d-sm-inline">Editar</span>
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteRecord('/usuarios/{{ $u['id'] }}/delete')">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-none d-sm-inline">Eliminar</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @section('js')
    <script>
        new DataTable('#myTable');
        function execute(url){ window.location.href = url; }
    </script>
    @endsection

</x-layout>
