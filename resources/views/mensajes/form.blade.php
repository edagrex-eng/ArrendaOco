<x-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h2 class="h4 mb-0">Nuevo Chat</h2>
                    </div>
                    <div class="card-body">
                        <form class="row g-3 needs-validation" novalidate>
                            <div class="col-sm-8 col-md-6">
                                <label for="inquilino" class="form-label">Inquilino</label>
                                <input type="text" class="form-control" id="inquilino" name="inquilino" required
                                    maxlength="40" placeholder="Ej. Carlos Mendoza">
                                <div class="invalid-feedback">
                                    Este campo es requerido y debe tener máximo 40 caracteres.
                                </div>
                            </div>

                            <div class="col-sm-8 col-md-6">
                                <label for="propiedad" class="form-label">Propiedad</label>
                                <input type="text" class="form-control" id="propiedad" name="propiedad" required
                                    maxlength="50" placeholder="Ej. Depto Centro #12">
                                <div class="invalid-feedback">
                                    Este campo es requerido y debe tener máximo 50 caracteres.
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-4 col-lg-4">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                                <div class="invalid-feedback">
                                    Este campo es requerido.
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="mensaje" class="form-label">Mensaje inicial</label>
                                <textarea class="form-control" id="mensaje" name="mensaje" required maxlength="150" rows="3"
                                    placeholder="Escribe el mensaje con el que iniciarás el chat..."></textarea>
                                <div class="invalid-feedback">
                                    Este campo es requerido y debe tener máximo 150 caracteres.
                                </div>
                            </div>

                            <div class="col-12 text-end mt-3">
                                 <button class="btn btn-primary" type="submit">Enviar comentario</button>
                                <a href="/mensajes" class="btn btn-outline-secondary ms-2">Volver</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('js')
        <script>
            // Validación Bootstrap (idéntica a tu ejemplo)
            (() => {
                'use strict'
                const forms = document.querySelectorAll('.needs-validation')
                Array.from(forms).forEach(form => {
                    form.addEventListener('submit', event => {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        } else {
                            event.preventDefault()
                            const inquilino = document.getElementById('inquilino').value
                            const propiedad = document.getElementById('propiedad').value
                            const fecha = document.getElementById('fecha').value
                            const mensaje = document.getElementById('mensaje').value

                            alert(
                                `Nuevo chat creado:\n\nInquilino: ${inquilino}\nPropiedad: ${propiedad}\nFecha: ${fecha}\nMensaje: ${mensaje}`)
                            window.location.href = '/mensajes'
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
            })()
        </script>
    @endsection
</x-layout>
