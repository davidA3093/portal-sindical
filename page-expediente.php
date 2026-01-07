<?php
/**
 * Template Name: Mi Expediente
 * Template para expediente digital del usuario
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main expediente-page">
    <!-- Verificación de autenticación -->
    <div id="authCheck" style="display: none;">
        <div class="container" style="padding: 3rem 0;">
            <div class="auth-required">
                <i class="fas fa-lock" style="font-size: 4rem; color: var(--color-gray); margin-bottom: 1rem;"></i>
                <h2>Acceso Restringido</h2>
                <p>Debes iniciar sesión para acceder a tu expediente digital.</p>
                <a href="<?php echo home_url('/login/'); ?>" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido protegido -->
    <div id="protectedContent" style="display: none;">
        <div class="container" style="padding: 3rem 0;">
            
            <!-- Header del Expediente -->
            <div class="expediente-header">
                <div class="expediente-photo">
                    <div id="userPhoto" class="user-photo-circle">
                        <i class="fas fa-user"></i>
                    </div>
                    <button type="button" class="btn-change-photo" id="changePhotoBtn" style="display: none;">
                        <i class="fas fa-camera"></i> Cambiar foto
                    </button>
                </div>
                <div class="expediente-info">
                    <h1 id="userName">Cargando...</h1>
                    <div class="expediente-meta">
                        <span><i class="fas fa-id-card"></i> Matrícula: <strong id="userMatricula">-</strong></span>
                        <span><i class="fas fa-envelope"></i> <span id="userEmail">-</span></span>
                    </div>
                    <div class="status-badge status-active">
                        <i class="fas fa-circle"></i> Activo
                    </div>
                </div>
            </div>

            <!-- Tabs de navegación -->
            <div class="expediente-tabs">
                <button class="tab-btn active" data-tab="personal">
                    <i class="fas fa-user"></i> Información Personal
                </button>
                <button class="tab-btn" data-tab="laboral">
                    <i class="fas fa-briefcase"></i> Estatus Laboral
                </button>
                <button class="tab-btn" data-tab="historial">
                    <i class="fas fa-history"></i> Historial de Trámites
                </button>
            </div>

            <!-- Tab: Información Personal -->
            <div class="tab-content active" id="tab-personal">
                <div class="info-card">
                    <h3><i class="fas fa-user-circle"></i> Datos Personales</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nombre Completo</label>
                            <input type="text" id="fullName" readonly class="readonly-input">
                        </div>
                        <div class="form-group">
                            <label>Matrícula</label>
                            <input type="text" id="matricula" readonly class="readonly-input">
                        </div>
                        <div class="form-group">
                            <label>CURP</label>
                            <input type="text" id="curp" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>RFC</label>
                            <input type="text" id="rfc" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Correo Electrónico</label>
                            <input type="email" id="email" readonly class="readonly-input">
                        </div>
                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="tel" id="telefono" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Estatus Laboral -->
            <div class="tab-content" id="tab-laboral">
                <div class="info-card">
                    <h3><i class="fas fa-briefcase"></i> Información Laboral</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Plantel</label>
                            <input type="text" id="plantel" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Categoría</label>
                            <input type="text" id="categoria" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Fecha de Ingreso</label>
                            <input type="text" id="fechaIngreso" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Antigüedad</label>
                            <input type="text" id="antiguedad" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Turno</label>
                            <input type="text" id="turno" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                        <div class="form-group">
                            <label>Tipo de Contrato</label>
                            <input type="text" id="tipoContrato" readonly class="readonly-input" placeholder="No registrado">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Historial de Trámites -->
            <div class="tab-content" id="tab-historial">
                <div class="info-card">
                    <h3><i class="fas fa-history"></i> Historial de Trámites</h3>
                    <div id="tramitesHistorial">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>No hay trámites registrados</p>
                            <a href="<?php echo home_url('/gestion-tramites/'); ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Crear Nuevo Trámite
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Loading State -->
    <div id="loadingState" class="loading-state">
        <div class="spinner"></div>
        <p>Cargando tu información...</p>
    </div>
</main>

<?php get_footer(); ?>
