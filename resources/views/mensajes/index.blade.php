<x-layout>
    <?php
        // Datos simulados (sin BD)
        $chats = [
            ['id' => 1,  'inquilino' => 'Carlos Mendoza',   'propiedad' => 'Depto Centro #12',  'ultimo' => 'Hola, puedo visitar el sábado?',   'actualizado' => '2025-09-25 18:45'],
            ['id' => 2,  'inquilino' => 'María López',      'propiedad' => 'Loft Roma Norte',   'ultimo' => 'Gracias por la info del contrato', 'actualizado' => '2025-09-25 17:20'],
            ['id' => 3,  'inquilino' => 'Luis Herrera',     'propiedad' => 'Casa Jardines #45', 'ultimo' => '¿Podemos firmar el lunes?',        'actualizado' => '2025-09-24 14:30'],
            ['id' => 4,  'inquilino' => 'Ana Torres',       'propiedad' => 'Depto Polanco #3',  'ultimo' => 'Recibí el contrato, gracias.',     'actualizado' => '2025-09-24 10:15'],
            ['id' => 5,  'inquilino' => 'Ricardo Pérez',    'propiedad' => 'Casa Sur #22',      'ultimo' => '¿Hay estacionamiento?',            'actualizado' => '2025-09-23 19:05'],
            ['id' => 6,  'inquilino' => 'Fernanda Gómez',   'propiedad' => 'Loft Condesa #7',   'ultimo' => 'Perfecto, nos vemos el sábado.',   'actualizado' => '2025-09-22 11:40'],
            ['id' => 7,  'inquilino' => 'Jorge Ramírez',    'propiedad' => 'Casa Norte #18',    'ultimo' => '¿Se permite mascota pequeña?',     'actualizado' => '2025-09-22 09:20'],
            ['id' => 8,  'inquilino' => 'Sofía Aguilar',    'propiedad' => 'Depto Roma Sur #5', 'ultimo' => 'Ya deposité la renta.',            'actualizado' => '2025-09-21 13:10'],
            ['id' => 9,  'inquilino' => 'David Sánchez',    'propiedad' => 'Estudio Narvarte #9','ultimo' => '¿Incluye servicios?',            'actualizado' => '2025-09-20 16:00'],
            ['id' => 10, 'inquilino' => 'Laura Castillo',   'propiedad' => 'Depto Del Valle #2','ultimo' => 'Le mandé los documentos.',         'actualizado' => '2025-09-20 08:30'],
        ];
    ?>

    <div class="container">
        <div class="row my-4 mx-1">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="mb-0">Mensajes (Arrendador)</h1>
                <button class="btn btn-primary btn-sm" onclick="go('/mensajes/agregar')">
                    <i class="bi bi-plus"></i>
                    <span class="d-none d-sm-inline">Nuevo chat</span>
                </button>
            </div>
            <div class="text-muted small">Chats de inquilinos</div>
        </div>

        <div class="row justify-content-center">
            <div class="table-responsive">
                <table id="tablaChats" class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:70px">ID</th>
                            <th>Inquilino</th>
                            <th>Propiedad</th>
                            <th>Último mensaje</th>
                            <th style="width:210px">Actualizado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($chats as $c)
                            <tr data-href="/chats/{{ $c['id'] }}">
                                <td>{{ $c['id'] }}</td>
                                <td>{{ $c['inquilino'] }}</td>
                                <td>{{ $c['propiedad'] }}</td>
                                <td class="text-muted">{{ $c['ultimo'] }}</td>
                                <td>{{ $c['actualizado'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @section('js')
    <script>
        document.addEventListener('click', function (e) {
            const tr = e.target.closest('tr[data-href]');
            if (tr) window.location.href = tr.dataset.href;
        });

        function go(url){ window.location.href = url; }

        // Inicializa DataTable si existe (opcional)
        if (typeof DataTable !== 'undefined') {
            new DataTable('#tablaChats', {
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: true
            });
        }
    </script>
    @endsection
</x-layout>
