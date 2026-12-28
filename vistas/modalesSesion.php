<!-- Modal Iniciar Sesion -->
<div class="modal fade" id="modalSesion" tabindex="-1" aria-labelledby="sesionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="sesionModalLabel">Introduzca sus credenciales</h1>
                <button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <form id="sesionForm">
                    <div class=" my-3">
                        <label for="usernameFormSesion">Nombre de usuario o correo electrónico:</label>
                        <input class="form-control" id="usernameFormSesion" name="usernameFormSesion" type="text" autocomplete="username" required />
                        <div id="invalidUsernameSesion" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre de usuario válido o correo electrónico asociado por favor.</div>
                    </div>
                    <div class=" my-3">
                        <label for="contraFormSesion">Contraseña:</label>
                        <input class="form-control" id="contraFormSesion" name="contraFormSesion" type="password" autocomplete="current-password" required />
                        <div id="invalidContraSesion" class="invalid-feedback" data-sb-feedback="name:required">Introduzca una contraseña válida por favor.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer mt-0 pt-0">
                <button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormSesionCerrar">Cerrar</button>
                <button type="button" class="mt-4 btn" id="botFormSesionConfirmar">Confirmar</button>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Iniciar Sesion -->

<!-- Modal Registro -->
<div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="registroModalLabel">Introduzca sus datos</h1>
                <button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <form id="registroForm">
                    <div class=" my-3">
                        <label for="usernameFormRegistro">Nombre de usuario:</label>
                        <input class="form-control" id="usernameFormRegistro" name="usernameFormRegistro" type="text" autocomplete="username" required />
                        <div id="invalidUsernameRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre de usuario válido por favor.</div>
                    </div>
                    <div class=" my-3">
                        <label for="emailFormRegistro">Correo Electrónico:</label>
                        <input class="form-control" id="emailFormRegistro" name="emailFormRegistro" type="email" autocomplete="email" required />
                        <div id="invalidEmailRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un correo electrónico válido por favor.</div>
                    </div>
                    <div class=" my-3">
                        <label for="contraFormRegistro">Contraseña:</label>
                        <input class="form-control" id="contraFormRegistro" name="contraFormRegistro" type="password" autocomplete="new-password" required />
                        <div id="invalidContraRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca una contraseña válida por favor.</div>
                        <div id="invalidContra2Registro" class="invalid-feedback" data-sb-feedback="name:required">La contraseña no coincide.</div>
                    </div>
                    <div class=" my-3">
                        <label for="confirmarContraFormRegistro">Confirmar Contraseña:</label>
                        <input class="form-control" id="confirmarContraFormRegistro" name="confirmarContraFormRegistro" type="password" autocomplete="new-password" required />
                        <div class="invalid-feedback" data-sb-feedback="name:required">La contraseña no coincide.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer mt-0 pt-0">
                <button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormRegistroCerrar">Cerrar</button>
                <button type="button" class="mt-4 btn" id="botFormRegistroConfirmar">Confirmar</button>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Registro -->

<!-- Modal Nombre Usuario -->
<div class="modal fade" id="modalNombre" tabindex="-1" aria-labelledby="nombreModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="nombreModalLabel">Introduzca su nombre de pila</h1>
                <button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <form id="nombreForm">
                    <div class=" my-3">
                        <label for="FormNombre">Nombre de pila:</label>
                        <input class="form-control" id="FormNombre" name="FormNombre" type="text" autocomplete="given-name" required />
                        <div id="invalidNombre" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre válido por favor.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer mt-0 pt-0">
                <button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormNombreCerrar">Omitir</button>
                <button type="button" class="mt-4 btn" id="botFormNombreConfirmar">Confirmar</button>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Nombre Usuario -->