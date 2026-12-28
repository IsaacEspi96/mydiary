<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="agregarModalLabel" aria-hidden="true">
    <div id="modal-dialog-Agregar" class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="agregarModalLabel"></h1>
                <button type="button" class="xModal btn shadow-none ms-auto" data-bs-dismiss="modal" aria-label="Cerrar"> <i class="bi bi-x-lg"></i> </button>
            </div>
            <div class="modal-body">
                <div id="contenidoBuscar">
                    <form id="buscarApiForm">
                        <div class=" my-3">
                            <input class="form-control" id="nombreFormBuscarApi" name="nombreFormBuscarApi" type="text" placeholder="Nombre..." aria-label="Nombre a buscar" required />
                        </div>
                    </form>
                    <div id="resultadosApi">
                    </div>
                </div>

                <div id="contenidoAgregar" class="d-none">

                    <div class="text-center mb-3">
                        <h1 id="nombreAgregar" class="fw-bold mb-0"></h1>
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6 border-end">
                            <div id="nuevosAgregar"></div>
                        </div>

                        <div id="selectorSerie" class="col-md-6 d-flex flex-column d-none">
                        </div>

                        <form id="formAgregar" class=" col-md-6 d-flex flex-column d-none">

                            <div id="detallesFormAgregar"></div>

                            <div class="row text-center align-items-center mt-4">

                                <div class="col-7">

                                    <label class="form-label d-block">
                                        Valoración
                                    </label>

                                    <div class="d-flex flex-column align-items-center">

                                        <div class="estrellasConQuitar">
                                            <div id="estrellasAgregar">
                                                <i class="estrella bi bi-star fs-1" data-valor="1"></i>
                                                <i class="estrella bi bi-star fs-1" data-valor="2"></i>
                                                <i class="estrella bi bi-star fs-1" data-valor="3"></i>
                                                <i class="estrella bi bi-star fs-1" data-valor="4"></i>
                                                <i class="estrella bi bi-star fs-1" data-valor="5"></i>

                                                <input type="hidden" id="ratingFormAgregar">
                                            </div>
                                            <button type="button" class="quitarValoracion" title="Quitar valoración" aria-label="Quitar valoración"><i class="bi bi-x-lg"></i></button>
                                        </div>

                                        <span id="infoEstrellasAgregar" class="invisible mt-2"> 0 de 5 </span>

                                    </div>
                                </div>

                                <div class="col-5">
                                    <label class="form-label d-block"> Favorita </label>
                                    <i id="corazonFormAgregar" class="bi bi-heart fav text-danger fs-2" style="-webkit-text-stroke: 1px;"> </i>
                                </div>

                            </div>

                            <hr class="my-4">

                            <div class="flex-grow-1 d-flex flex-column">

                                <label for="notasFormAgregar" class="form-label fw-bold">
                                    Notas
                                </label>

                                <textarea id="notasFormAgregar" class="form-control flex-grow-1" placeholder="Escribe aquí tus notas..."></textarea>

                            </div>
                            <input type="hidden" id="idFormAgregarPendTabla" name="idFormAgregarPendTabla">
                        </form>
                    </div>
                </div>

                <div id="pieAgregar" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarAceptar" class="btn"> Agregar </button>
                </div>

                <div id="pieAgregarTemporada" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarTemporadaAceptar" class="btn"> Agregar </button>
                </div>

                <div id="pieAgregarEpisodio" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarEpisodioAceptar" class="btn"> Agregar </button>
                </div>

                <div id="pieAgregarPendTabla" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarPendTablaAceptar" class="btn"> Agregar </button>
                </div>

            </div>
        </div>
    </div>
</div> <!-- Fin Modal Agregar -->

<!-- Modal Agregar Pendiente-->
<div class="modal fade" id="modalPendiente" tabindex="-1" aria-labelledby="pendienteModalLabel" aria-hidden="true">
    <div id="modal-dialog-Pend" class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="pendienteModalLabel"></h1>
                <button type="button" class="xModal btn shadow-none ms-auto" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="modal-body">
                <div id="contenidoBuscarPend">
                    <form id="formPend">
                        <div class=" my-3">
                            <input class="form-control" id="nombreFormPend" name="nombreFormPend" type="text" placeholder="Nombre..." required />
                        </div>
                    </form>
                    <div id="resultadosApiPend"></div>
                </div>

                <div id="contenidoAgregarPend" class="d-none">

                    <div class="text-center mb-3">
                        <h1 id="nombreAgregarPend" class="fw-bold mb-0"></h1>
                    </div>

                    <div class="row g-3">

                        <div id="capaNuevosAgregarPend" class="border-end">
                            <div id="nuevosAgregarPend"></div>
                        </div>

                        <div id="selectorSeriePend" class="col-md-6 d-flex flex-column d-none">
                        </div>

                    </div>
                </div>

                <div id="pieAgregarPend" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarPendAceptar" class="btn"> Agregar </button>
                </div>

                <div id="pieAgregarTemporadaPend" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarTemporadaPendAceptar" class="btn"> Agregar </button>
                </div>

                <div id="pieAgregarEpisodioPend" class="modal-footer d-none mt-4">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"> Cancelar </button>
                    <button id="botAgregarEpisodioPendAceptar" class="btn"> Agregar </button>
                </div>

            </div>
        </div>
    </div>
</div> <!-- Fin Modal Agregar Pendiente-->

<!-- Modal Editar -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editarModalLabel"></h1>
                <button type="button" class="xModal btn shadow-none ms-auto" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">

                <form id="editarValForm" class="d-none">
                    <div class="d-flex flex-column align-items-center my-3">
                        <div class="estrellasConQuitar">
                            <div id="estrellasEditar" class="fs-1">
                            </div>
                            <button type="button" class="quitarValoracion" title="Quitar valoración" aria-label="Quitar valoración"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <span id="infoEstrellasEditar" class="invisible mt-2">0 de 5</span>
                    </div>
                </form>

                <form id="editarFechaForm" class="d-none">
                    <div id="nuevosEditarFecha">
                    </div>
                </form>

                <form id="editarEstadoForm" class="d-none">
                    <div id="nuevosEditarEstado">
                    </div>
                </form>

                <form id="editarPlataformaForm" class="d-none">
                    <div id="nuevosEditarPlataforma">
                    </div>
                </form>

                <input type="hidden" id="ratingFormEditar" name="ratingFormEditar">
                <input type="hidden" id="idFormEditar" name="idFormEditar">
            </div>
            <div id="botVal" class="modal-footer d-none">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormEditarValCerrar">Cancelar</button>
                <button type="submit" class="btn" id="botFormEditarValAceptar">Guardar</button>
            </div>

            <div id="botFecha" class="modal-footer d-none">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormEditarFechaCerrar">Cancelar</button>
                <button type="submit" class="btn" id="botFormEditarFechaAceptar">Guardar</button>
            </div>
            <div id="botEstado" class="modal-footer d-none">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormEditarEstadoCerrar">Cancelar</button>
                <button type="submit" class="btn" id="botFormEditarEstadoAceptar">Guardar</button>
            </div>
            <div id="botPlat" class="modal-footer d-none">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="botFormEditarPlatCerrar">Cancelar</button>
                <button type="submit" class="btn" id="botFormEditarPlatAceptar">Guardar</button>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Editar -->

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="eliminarModalLabel"></h1>
            </div>
            <div class="modal-body d-flex justify-content-center">
                <form id="eliminarForm">
                    <button type="button" class="btn btn-secondary mx-2" data-bs-dismiss="modal" id="botFormEliminarCerrar">No</button>
                    <button type="submit" class="btn btn-danger mx-2" id="botFormEliminarAceptar">Sí</button>

                    <input type="hidden" id="idFormEliminar" name="idFormEliminar">
                </form>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Eliminar-->

<!-- Modal Notas -->
<div class="modal fade" id="modalNotas" tabindex="-1" aria-labelledby="notasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modalContent modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="notasModalLabel">Notas</h1>
                <button type="button" class="xModal btn shadow-none ms-auto" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">

                <!-- Título -->
                <div class="text-center mb-3">
                    <h1 id="nombreNotas" class="fw-bold mb-0"></h1>
                </div>

                <div class="row g-3">

                    <!-- Póster -->
                    <div class="col-4">
                        <img id="posterNotas"
                            src=""
                            class="img-fluid rounded shadow"
                            alt="Póster">
                    </div>

                    <div class="col-8">

                        <!-- Vista de las notas -->
                        <div id="textoNotas"
                            class="border rounded p-3 text-white"
                            style="min-height: 300px; white-space: pre-wrap;">
                        </div>

                        <div class="d-flex justify-content-end mt-2">
                            <button id="botEditarNotas"
                                type="button"
                                class="btn shadow-none p-0"
                                title="Editar notas">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </div>

                        <input type="hidden" id="idFormEditarNotas" name="idFormEditarNotas">
                        <input type="hidden" id="notasFormEditarNotas" name="notasFormEditarNotas">

                        <!-- Editor -->
                        <div id="editorNotas" class="d-none">

                            <textarea id="notasTextarea" class="form-control" rows="10"></textarea>

                            <div class="d-flex justify-content-end gap-2 mt-2">

                                <button id="botCancelarNotas" type="button" class="btn btn-sm btn-secondary">Cancelar
                                </button>

                                <button id="botGuardarNotas" type="button" class="btn btn-sm">Guardar
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Notas -->