<x-layout>
    <div class="container mt-4" >
        <div class="container d-flex justify-content-center align-items-center vh-1000">
            <div class="card p-4 shadow" style="max-width: 500px; width: 100%; color: rgba(142, 193, 180, 1;   ">
                <div class="text-center">
                    <h2 class="card-title">¡Regístrate!</h2>
                    <p class="card-subtitle mb-4 text-muted">Sé parte de la comunidad Arrendadora</p>
                </div>
                <form class="needs-validation" novalidate> 
                    <div class="mb-3">
                        <label class="mb-1" for="nombreCompleto" > Ingrese su Nombre completo </label>
                        <div>
                            <input type="text" class="form-control" id="nombreCompleto" 
                                value="" placeholder="Ej. Sandro Hernandez" required name="name" maxlength="40">
                            <div class="invalid-feedback">
                                Ingrese su nombre
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="telefono" > Teléfono </label>
                        <div>
                            <input type="tel" class="form-control" id="telefono" 
                                value="" placeholder="999 999 9999" required name="telefono" pattern="[0-9]{10}">
                            <div class="invalid-feedback">
                                Debe tener 10 dígitos.
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="correo"> Correo </label>
                        <input type="mail" class="form-control" id="correo" placeholder="Correo...*" required>
                        <div class="invalid-feedback">
                            Por favor, ingrese un correo válido.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="fechaNacimiento"> Fecha de Nacimiento </label>
                        <input type="date" class="form-control" id="fechaNacimiento" required>
                        <div class="invalid-feedback">
                            Por favor, ingrese su fecha de nacimiento.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="direccion"> Ingrese su dirección actual </label>
                        <input type="text" class="form-control" id="direccion" placeholder="Dirección...*" required>
                        <div class="invalid-feedback">
                            Por favor, ingrese su dirección.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="usuario"> Crea un usuario </label>
                        <input type="text" class="form-control" id="usuario" placeholder="Ej. Sandro.54" required>
                        <div class="invalid-feedback">
                            Por favor, cree un usuario.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="contrasena"> Crea una contraseña </label>
                        <input type="password" class="form-control" id="contrasena" required>
                        <div class="invalid-feedback">
                            Por favor, cree una contraseña.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="mb-1" for="confirmarContrasena"> Confirme su contraseña </label>
                        <input type="password" class="form-control" id="confirmarContrasena" required>
                        <div class="invalid-feedback">
                            Por favor, confirme su contraseña.
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <button class="btn btn-primary" type="submit"> Registrarse</button>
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