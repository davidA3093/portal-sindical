<?php
/**
 * Template Name: Gestión de Trámites
 * Template para gestionar trámites y solicitudes
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main tramites-page">
    <!-- Verificación de autenticación -->
    <div id="authCheck" style="display: none;">
        <div class="container" style="padding: 3rem 0;">
            <div class="auth-required">
                <i class="fas fa-lock" style="font-size: 4rem; color: var(--color-gray); margin-bottom: 1rem;"></i>
                <h2>Acceso Restringido</h2>
                <p>Debes iniciar sesión para gestionar trámites.</p>
                <a href="<?php echo home_url('/login/'); ?>" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido protegido -->
    <div id="protectedContent" style="display: none;">
        <div class="container" style="padding: 3rem 0;">
            
            <div class="page-header">
                <h1><i class="fas fa-file-alt"></i> Gestión de Trámites</h1>
                <p>Registra y da seguimiento a tus solicitudes</p>
            </div>

            <!-- Selector de vista -->
            <div class="view-selector">
                <button class="view-btn active" data-view="nuevo">
                    <i class="fas fa-plus-circle"></i> Nuevo Trámite
                </button>
                <button class="view-btn" data-view="listado">
                    <i class="fas fa-list"></i> Mis Trámites
                </button>
            </div>

            <!-- Vista: Nuevo Trámite -->
            <div class="view-content active" id="view-nuevo">
                <div class="tramite-card">
                    <h3><i class="fas fa-file-medical"></i> Crear Nuevo Trámite</h3>
                    
                    <form id="nuevoTramiteForm" class="tramite-form">
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="tipoTramite">
                                    <i class="fas fa-list-ul"></i> Tipo de Trámite *
                                </label>
                                <select id="tipoTramite" name="tipoTramite" required>
                                    <option value="">Selecciona un tipo de trámite</option>
                                    <option value="permiso">Permiso</option>
                                    <option value="incapacidad">Incapacidad</option>
                                    <option value="vacaciones">Solicitud de Vacaciones</option>
                                    <option value="cambio-turno">Cambio de Turno</option>
                                    <option value="queja">Queja o Inconformidad</option>
                                    <option value="credencial">Renovación de Credencial</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label for="asunto">
                                    <i class="fas fa-heading"></i> Asunto *
                                </label>
                                <input type="text" id="asunto" name="asunto" required 
                                       placeholder="Breve descripción del trámite">
                            </div>

                            <div class="form-group full-width">
                                <label for="descripcion">
                                    <i class="fas fa-align-left"></i> Descripción Detallada *
                                </label>
                                <textarea id="descripcion" name="descripcion" rows="5" required
                                          placeholder="Describe detalladamente tu solicitud o situación"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="fechaInicio">
                                    <i class="fas fa-calendar-alt"></i> Fecha de Inicio
                                </label>
                                <input type="date" id="fechaInicio" name="fechaInicio">
                            </div>

                            <div class="form-group">
                                <label for="fechaFin">
                                    <i class="fas fa-calendar-check"></i> Fecha de Fin
                                </label>
                                <input type="date" id="fechaFin" name="fechaFin">
                            </div>

                            <div class="form-group">
                                <label for="prioridad">
                                    <i class="fas fa-flag"></i> Prioridad
                                </label>
                                <select id="prioridad" name="prioridad">
                                    <option value="normal">Normal</option>
                                    <option value="urgente">Urgente</option>
                                </select>
                            </div>
                        </div>

                        <!-- Área de carga de archivos -->
                        <div class="form-group full-width">
                            <label>
                                <i class="fas fa-paperclip"></i> Archivos Adjuntos (Evidencias)
                            </label>
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Arrastra archivos aquí o haz clic para seleccionar</p>
                                    <small>PDF, imágenes (máx. 5MB por archivo)</small>
                                </div>
                                <input type="file" id="fileInput" multiple accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                            </div>
                            <div id="filesList" class="files-list"></div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelarBtn">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitTramiteBtn">
                                <i class="fas fa-paper-plane"></i> Enviar Trámite
                            </button>
                        </div>

                        <div id="tramiteError" class="error-message" style="display: none;"></div>
                        <div id="tramiteSuccess" class="success-message" style="display: none;"></div>
                    </form>
                </div>
            </div>

            <!-- Vista: Listado de Trámites -->
            <div class="view-content" id="view-listado">
                <div class="tramite-card">
                    <h3><i class="fas fa-list"></i> Mis Trámites</h3>
                    
                    <!-- Filtros -->
                    <div class="tramites-filters">
                        <select id="filtroEstatus" class="filter-select">
                            <option value="todos">Todos los estados</option>
                            <option value="enviado">Enviado</option>
                            <option value="revision">En Revisión</option>
                            <option value="resuelto">Resuelto</option>
                            <option value="rechazado">Rechazado</option>
                        </select>
                    </div>

                    <div id="tramitesLista" class="tramites-lista">
                        <!-- Se llenará dinámicamente -->
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No tienes trámites registrados</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal de Detalles del Trámite -->
    <div id="tramiteModal" class="modal" style="display: none;">
        <div class="modal-content modal-large">
            <div class="modal-header">
                <h3 id="modalTitulo">Detalles del Trámite</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="loadingState" class="loading-state">
        <div class="spinner"></div>
        <p>Cargando...</p>
    </div>
</main>

<?php get_footer(); ?>
