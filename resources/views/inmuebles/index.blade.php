<x-layout>
    <?php

    $inmuebles = [
        ['id' => 1, 'nombre' => 'Casa', 'descripcion' => 'Casa de dos pisos', 'ubicacion' => 'Centro', 'categoria' => 'Residencial', 'servicios' => 'Agua, Luz', 'precio' => 200000.00],
        ['id' => 2, 'nombre' => 'Departamento', 'descripcion' => 'Departamento en el centro', 'ubicacion' => 'Centro', 'categoria' => 'Residencial', 'servicios' => 'Agua, Luz, Internet', 'precio' => 150000.00],
        ['id' => 3, 'nombre' => 'Oficina', 'descripcion' => 'Oficina en edificio corporativo', 'ubicacion' => 'Centro', 'categoria' => 'Comercial', 'servicios' => 'Agua, Luz, Internet', 'precio' => 300000.00],
        ['id' => 4, 'nombre' => 'Local Comercial', 'descripcion' => 'Local en zona comercial', 'ubicacion' => 'Centro', 'categoria' => 'Comercial', 'servicios' => 'Agua, Luz', 'precio' => 250000.00],
    ]; ?> <div class="container">
        <div class="row my-4 mx-1">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Inmuebles</h1> <button class="btn btn-primary btn-sm" onclick="execute('/inmuebles/agregar')"> <i class="bi bi-plus"></i> <span class="d-none d-sm-inline">Agregar</span> </button>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="table-responsive">
                <table id="myTable" class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Ubicación</th>
                            <th>Categoría</th>
                            <th>Servicios</th>
                            <th>Precio</th>
                            <th class="text-end text-nowrap w-auto">Acciones</th>
                        </tr>
                    </thead>
                    <tbody> @foreach ($inmuebles as $inmueble) <tr>
                            <td class="fw-semibold">{{ $inmueble['nombre'] }}</td>
                            <td>{{ $inmueble['descripcion'] }}</td>
                            <td>{{ $inmueble['ubicacion'] }}</td>
                            <td>{{ $inmueble['categoria'] }}</td>
                            <td>{{ $inmueble['servicios'] }}</td>
                            <td>${{ number_format($inmueble['precio'], 2) }}</td>
                            <td class="text-end text-nowrap w-auto"> <button class="btn btn-primary btn-sm" onclick="execute('/inmuebles/{{ $inmueble['id'] }}/edit')">
                                    <i class="bi bi-pencil"></i> <span class="d-none d-sm-inline">Edit</span> </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteRecord('/inmuebles/{{ $inmueble['id'] }}/delete')"> <i class="bi bi-trash"></i>
                                    <span class="d-none d-sm-inline">Delete</span> </button>
                            </td>
                        </tr> @endforeach </tbody>
                </table>
            </div>
        </div>
    </div> @section('js') <script>
        new DataTable('#myTable');

        function execute(url) {
            window.location.href = url;
        }
    </script> @endsection </x-layout>