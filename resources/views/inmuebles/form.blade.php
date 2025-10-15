<x-layout>
    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-secondary text-white text-center py-3">
                <h1 class="h3 mb-0"><i class="bi bi-house-door-fill me-2"></i>Agregar Inmueble</h1>
            </div>

            <div class="card-body bg-light">
                <form class="row g-4 needs-validation" novalidate>

                    <div class="col-md-6">
                        <label for="validationCustom01" class="form-label fw-semibold">Inmueble</label>
                        <input type="text" class="form-control shadow-sm" id="validationCustom01" required
                            name="name" minlength="5" maxlength="40">
                        <div class="invalid-feedback">
                            Este campo es requerido y debe tener máximo 40 caracteres
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="validationCustom02" class="form-label fw-semibold">Ubicación</label>
                        <input type="text" class="form-control shadow-sm" id="validationCustom02" required
                            name="ubicacion" minlength="5" maxlength="40">
                        <div class="invalid-feedback">
                            Este campo es requerido y debe tener máximo 40 caracteres
                        </div>
                    </div>
                    <div class="col-md-6">
                    <label for="validationCustom04" class="form-label fw-semibold">Categoría</label>
                    <select class="form-select" aria-label="Default select example">
                        <option selected>Casa</option>
                        <option value="2">Cuarto</option>
                        <option value="3">Departamento</option>
                    </select>
                  </div>

                    <div class="col-md-6">
                        <label for="validationCustom04" class="form-label fw-semibold">Precio</label>
                        <div class="input-group has-validation shadow-sm">
                            <span class="input-group-text text-black" id="inputGroupPrepend">$</span>
                            <input type="number" class="form-control" id="validationCustom04"
                                aria-describedby="inputGroupPrepend" required min="1" max="99999999"
                                step=".01">
                            <div class="invalid-feedback">
                                Este campo es requerido y debe ser entre 1 a 99999999 y .01
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="validationCustom05" class="form-label fw-semibold">Descripción</label>
                        <textarea class="form-control shadow-sm" name="description" id="validationCustom05" rows="3" required
                            minlength="5" maxlength="100"></textarea>
                        <div class="invalid-feedback">
                            Este campo es requerido y debe tener máximo 100 caracteres
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="validationCustom06" class="form-label fw-semibold">Servicios</label>
                        <textarea class="form-control shadow-sm" name="servicios" id="validationCustom06" rows="3" required minlength="5"
                            maxlength="100"></textarea>
                        <div class="invalid-feedback">
                            Este campo es requerido y debe tener máximo 100 caracteres
                        </div>
                    </div>

                    <div class="col-12 text-center mt-4">
                        <button class="btn btn-success px-5 py-2 shadow-sm --bs-éxito" type="submit">
                            <i class="bi bi-send-fill me-1"></i> Enviar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @section('js')
        <script>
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
