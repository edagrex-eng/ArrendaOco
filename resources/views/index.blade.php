<x-layout>
    <div class="container mt-4">
        <!-- 1 col en móvil, 2 en sm, 3 en md+, con separación -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">

            <div class="col">
                <div class="card border-secondary text-center shadow h-100 position-relative">
                    <img class="rounded d-block mx-auto mt-3 img-fluid" src="{{ asset('media/iniciar-sesion.png') }}"
                        alt="Usuarios registrados" style="max-height:110px; width:auto;">
                    <div class="card-body">
                        <h4 class="card-title mb-2">Usuarios Registrados</h4>
                        <p class="card-text mb-0">Gestión de usuarios registrados</p>
                    </div>
                    <a href="/registro" class="stretched-link" aria-label="Ir a usuarios registrados"></a>
                </div>
            </div>
            <div class="col">
                <div class="card border-secondary text-center shadow h-100 position-relative">
                    <img class="rounded d-block mx-auto mt-3 img-fluid" src="{{ asset('media/casa.png') }}"
                        alt="Inmuebles" style="max-height:110px; width:auto;">
                    <div class="card-body">
                        <h4 class="card-title mb-2">Inmuebles</h4>
                        <p class="card-text mb-0">Gestión de inmuebles</p>
                    </div>
                    <a href="/inmuebles" class="stretched-link" aria-label="Ir a inmuebles"></a>
                </div>
            </div>

            <div class="col">
                <div class="card border-secondary text-center shadow h-100 position-relative">
                    <img class="rounded d-block mx-auto mt-3 img-fluid" src="{{ asset('media/chat-bot.png') }}"
                        alt="Comentarios" style="max-height:110px; width:auto;">
                    <div class="card-body">
                        <h4 class="card-title mb-2">Comentarios</h4>
                        <p class="card-text mb-0">Gestión de comentarios</p>
                    </div>
                    <a href="/comentarios" class="stretched-link" aria-label="Ir a comentarios"></a>
                </div>
            </div>



            <div class="col">
                <div class="card border-secondary text-center shadow h-100 position-relative">
                    <img class="rounded d-block mx-auto mt-3 img-fluid" src="{{ asset('media/mensaje.png') }}"
                        alt="Chats" style="max-height:110px; width:auto;">
                    <div class="card-body">
                        <h4 class="card-title mb-2">Mensajes</h4>
                        <p class="card-text mb-0">Gestión de mensajes</p>
                    </div>
                    <a href="/mensajes" class="stretched-link" aria-label="Ir a mensajes"></a>
                </div>
            </div>



        </div>
    </div>
</x-layout>
