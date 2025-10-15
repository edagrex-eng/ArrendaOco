<x-layout>
    
    <?php
        $comentarios = [
            ['id' => 1, 'user' => 'Juan Pérez', 'description' => 'Muy buen servivio, cumple con las expectativas', 'fecha' => '25-09-2025'],
            ['id' => 2, 'user' => 'José Raúl', 'description' => 'Espacio adaptable, todo muy bien', 'fecha' => '25-09-2025'],
            ['id' => 3, 'user' => 'Ana ',  'description' => 'Arroz 500 grs', '10/10 me gusta', 'fecha' => '25-09-2025'],
            ['id' => 4, 'user' => 'Andrea', 'description' => 'Cuenta con todo lo que se meciona', 'fecha' => '25-09-2025'],
            ['id' => 5, 'user' => 'Luis Manuel', 'description' => 'Apato para todo. un buen lugar ', 'fecha' => '25-09-2025'],
            ['id' => 6, 'user' => 'José Julián', 'description' => 'Espacio muy tranquilo', 'fecha' => '25-09-2025'],
            ['id' => 7, 'user' => 'Francisco Ramirez', 'description' => 'Ubicado en un muy buen luagar, y cuenta con lo que menciona', 'fecha' => '25-09-2025'],
            ['id' => 8, 'user' => 'Génesis Hernandez', 'description' => 'Apto para más de una persona', 'fecha' => '25-09-2025'],
            ['id' => 9, 'user' => 'Luz Jiménez', 'description' => 'Excelente espacio', 'fecha' => '25-09-2025'],
            ['id' => 10, 'user' => 'Miguel López',  'description' => 'Me gustó, cumple con todo', 'fecha' => '25-09-2025'],
            ['id' => 10, 'user' => 'Yoshine López', 'description' => 'Todo bien', 'fecha' => '25-09-2025'],

        ];
    ?>
    <div class="container">
        <div class="row my-4 mx-1">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Comentarios</h1>
                <button class="btn btn-primary btn-sm" onclick="execute('/comentarios/agregar')">
                    <i class="bi bi-plus"></i>
                    <span class="d-none d-sm-inline">Nuevo Comentario</span>
                </button>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="table-responsive">
                <table id="myTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Comentario</th>
                            <th>Fecha</th>
                            <th class="text-end text-nowrap w-auto">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($comentarios as $comentario)
                            <tr>
                                <td>{{ $comentario['user'] }}</td>
                                <td>{{ $comentario['description'] }}</td>
                                <td>{{ $comentario['fecha'] }}</td>
                                <td class="text-end text-nowrap w-auto">
                                    <button class="btn btn-primary btn-sm" onclick="execute('/comentarios/{{ $comentario['id'] }}/edit')">
                                        <i class="bi bi-pencil"></i>
                                            <span class="d-none d-sm-inline">Edit</span>
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteRecord('/comentarios/{{ $comentario['id'] }}/delete')">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-none d-sm-inline">Delete</span>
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
        function execute(url){
            window.location.href = url;
        }
    </script>
    @endsection

</x-layout>
