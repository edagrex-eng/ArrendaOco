<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h1 class="h5 mb-0">Nuevo Comentario</h1>
                    </div>

                    <div class="card-body">
                        <form class="row g-3 needs-validation" novalidate>
                            {{-- Usuario --}}
                            <div class="col-sm-8 col-md-6">
                                <label for="usuario" class="form-label">Usuario</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ej. Juan Pérez" required maxlength="40">
                                <div class="form-text">Máximo 40 caracteres.</div>
                                <div class="invalid-feedback">
                                    Este campo es requerido y debe tener máx. 40 caracteres.
                                </div>
                            </div>

                            {{-- Fecha --}}
                            <div class="col-sm-4 col-md-3 col-lg-2">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                                <div class="invalid-feedback">
                                    Este campo es requerido.
                                </div>
                            </div>

                            {{-- Descripción --}}
                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required minlength="10" maxlength="100" placeholder="Escribe tu comentario (mín. 10 y máx. 100 caracteres)..."></textarea>
                                </textarea>
                                <div class="form-text">
                                    Debe contener entre 10 y 100 caracteres.
                                </div>
                                <div class="invalid-feedback">
                                    Este campo es requerido y debe cumplir con el rango de caracteres.
                                </div>
                            </div>

                            {{-- Botones --}}
                            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                                <a href="/comentarios" class="btn btn-outline-secondary">Cancelar</a>
                                <button class="btn btn-primary" type="submit">Enviar comentario</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('js')
    <script>
        // Validación Bootstrap (sin contador JS)
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
    @endsection
</x-layout>
