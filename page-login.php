<?php
/**
 * Template Name: Login Page
 * Template para la página de inicio de sesión con Firebase
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main login-page">
    <div class="container" style="padding: 3rem 0; max-width: 500px;">
        
        <!-- Formulario de Login -->
        <div class="login-container" id="loginContainer">
            <div class="login-box">
                <div class="login-header">
                    <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                    <h2>Iniciar Sesión</h2>
                    <p>Accede a tu cuenta del portal sindical</p>
                </div>
                
                <form id="loginForm" class="login-form">
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            placeholder="tu-email@ejemplo.com"
                            autocomplete="email"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Contraseña
                        </label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                placeholder="Tu contraseña"
                                autocomplete="current-password"
                            >
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberMe">
                            <span>Recordarme</span>
                        </label>
                        <a href="#" id="forgotPasswordLink">¿Olvidaste tu contraseña?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                    </button>
                    
                    <div id="loginError" class="error-message" style="display: none;"></div>
                    <div id="loginSuccess" class="success-message" style="display: none;"></div>
                </form>
                
                <div class="login-divider">
                    <span>O continuar con</span>
                </div>
                
                <div class="social-login">
                    <button type="button" class="btn btn-google" id="googleLoginBtn">
                        <i class="fab fa-google"></i> Google
                    </button>
                </div>
                
                <div class="login-footer">
                    <p>¿No tienes cuenta? <a href="#" id="showRegisterLink">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
        
        <!-- Formulario de Registro -->
        <div class="login-container" id="registerContainer" style="display: none;">
            <div class="login-box">
                <div class="login-header">
                    <i class="fas fa-user-plus" style="font-size: 4rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                    <h2>Crear Cuenta</h2>
                    <p>Regístrate en el portal sindical</p>
                </div>
                
                <form id="registerForm" class="login-form">
                    <div class="form-group">
                        <label for="registerName">
                            <i class="fas fa-user"></i> Nombre Completo
                        </label>
                        <input 
                            type="text" 
                            id="registerName" 
                            name="name" 
                            required 
                            placeholder="Tu nombre completo"
                            autocomplete="name"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="registerEmail">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input 
                            type="email" 
                            id="registerEmail" 
                            name="email" 
                            required 
                            placeholder="tu-email@ejemplo.com"
                            autocomplete="email"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPassword">
                            <i class="fas fa-lock"></i> Contraseña
                        </label>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                id="registerPassword" 
                                name="password" 
                                required 
                                placeholder="Mínimo 6 caracteres"
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-password" id="toggleRegisterPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPasswordConfirm">
                            <i class="fas fa-lock"></i> Confirmar Contraseña
                        </label>
                        <input 
                            type="password" 
                            id="registerPasswordConfirm" 
                            name="passwordConfirm" 
                            required 
                            placeholder="Confirma tu contraseña"
                            autocomplete="new-password"
                        >
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block" id="registerBtn">
                        <i class="fas fa-user-plus"></i> Crear Cuenta
                    </button>
                    
                    <div id="registerError" class="error-message" style="display: none;"></div>
                    <div id="registerSuccess" class="success-message" style="display: none;"></div>
                </form>
                
                <div class="login-footer">
                    <p>¿Ya tienes cuenta? <a href="#" id="showLoginLink">Inicia sesión aquí</a></p>
                </div>
            </div>
        </div>
        
        <!-- Formulario de Recuperación de Contraseña -->
        <div class="login-container" id="resetPasswordContainer" style="display: none;">
            <div class="login-box">
                <div class="login-header">
                    <i class="fas fa-key" style="font-size: 4rem; color: var(--color-primary); margin-bottom: 1rem;"></i>
                    <h2>Recuperar Contraseña</h2>
                    <p>Te enviaremos un enlace para restablecer tu contraseña</p>
                </div>
                
                <form id="resetPasswordForm" class="login-form">
                    <div class="form-group">
                        <label for="resetEmail">
                            <i class="fas fa-envelope"></i> Correo Electrónico
                        </label>
                        <input 
                            type="email" 
                            id="resetEmail" 
                            name="email" 
                            required 
                            placeholder="tu-email@ejemplo.com"
                        >
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block" id="resetPasswordBtn">
                        <i class="fas fa-paper-plane"></i> Enviar Enlace
                    </button>
                    
                    <div id="resetError" class="error-message" style="display: none;"></div>
                    <div id="resetSuccess" class="success-message" style="display: none;"></div>
                </form>
                
                <div class="login-footer">
                    <p><a href="#" id="backToLoginLink">Volver al inicio de sesión</a></p>
                </div>
            </div>
        </div>
        
    </div>
</main>

<?php get_footer(); ?>
