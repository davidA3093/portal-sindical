/**
 * Firebase Authentication Handler
 * Portal Sindical
 * 
 * @package Portal_Sindical
 * @version 1.0.0
 */

// Importar Firebase modules (se cargan desde CDN en functions.php)
let auth = null;
let currentUser = null;

/**
 * Inicializar Firebase
 */
function initializeFirebase() {
    // La configuración de Firebase se carga desde PHP
    if (typeof firebaseConfig === 'undefined') {
        console.error('Firebase config not found');
        return;
    }

    try {
        // Inicializar Firebase
        firebase.initializeApp(firebaseConfig);
        auth = firebase.auth();
        
        // Configurar persistencia
        auth.setPersistence(firebase.auth.Auth.Persistence.LOCAL);
        
        // Observar cambios en el estado de autenticación
        auth.onAuthStateChanged(onAuthStateChanged);
        
        console.log('Firebase initialized successfully');
    } catch (error) {
        console.error('Error initializing Firebase:', error);
    }
}

/**
 * Manejar cambios en el estado de autenticación
 */
function onAuthStateChanged(user) {
    currentUser = user;
    
    if (user) {
        // Usuario autenticado
        updateUIForAuthenticatedUser(user);
        console.log('User logged in:', user.email);
    } else {
        // Usuario no autenticado
        updateUIForGuestUser();
        console.log('User logged out');
    }
}

/**
 * Actualizar UI para usuario autenticado
 */
function updateUIForAuthenticatedUser(user) {
    const loginBtn = document.getElementById('userLoginBtn');
    if (loginBtn) {
        loginBtn.innerHTML = `
            <i class="fas fa-user-circle"></i>
            <span class="login-text">${user.displayName || user.email}</span>
        `;
        loginBtn.href = '#';
        loginBtn.onclick = (e) => {
            e.preventDefault();
            showUserMenu();
        };
    }
    
    // Si estamos en la página de login, redirigir
    if (window.location.pathname.includes('/login')) {
        window.location.href = firebaseConfig.redirectUrl || '/';
    }
}

/**
 * Actualizar UI para usuario invitado
 */
function updateUIForGuestUser() {
    const loginBtn = document.getElementById('userLoginBtn');
    if (loginBtn) {
        loginBtn.innerHTML = `
            <i class="fas fa-user-circle"></i>
            <span class="login-text">Iniciar Sesión</span>
        `;
        loginBtn.href = '/login';
        loginBtn.onclick = null;
    }
}

/**
 * Mostrar menú de usuario
 */
function showUserMenu() {
    // Crear menú desplegable
    const existingMenu = document.querySelector('.user-dropdown-menu');
    if (existingMenu) {
        existingMenu.remove();
        return;
    }
    
    const menu = document.createElement('div');
    menu.className = 'user-dropdown-menu';
    menu.innerHTML = `
        <div class="user-info">
            <strong>${currentUser.displayName || 'Usuario'}</strong>
            <small>${currentUser.email}</small>
        </div>
        <div class="user-menu-divider"></div>
        <a href="#" id="userProfileLink">
            <i class="fas fa-user"></i> Mi Perfil
        </a>
        <a href="#" id="userSettingsLink">
            <i class="fas fa-cog"></i> Configuración
        </a>
        <div class="user-menu-divider"></div>
        <a href="#" id="logoutLink">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    `;
    
    const loginBtn = document.getElementById('userLoginBtn');
    loginBtn.parentElement.appendChild(menu);
    
    // Agregar event listener para cerrar sesión
    document.getElementById('logoutLink').addEventListener('click', (e) => {
        e.preventDefault();
        handleLogout();
    });
    
    // Cerrar menú al hacer clic fuera
    setTimeout(() => {
        document.addEventListener('click', closeUserMenu);
    }, 100);
}

/**
 * Cerrar menú de usuario
 */
function closeUserMenu(e) {
    const menu = document.querySelector('.user-dropdown-menu');
    if (menu && !menu.contains(e.target)) {
        menu.remove();
        document.removeEventListener('click', closeUserMenu);
    }
}

/**
 * Iniciar sesión con email y contraseña
 */
async function handleEmailLogin(email, password) {
    try {
        showLoading('loginBtn');
        const userCredential = await auth.signInWithEmailAndPassword(email, password);
        showMessage('loginSuccess', 'Inicio de sesión exitoso. Redirigiendo...', 'success');
        
        setTimeout(() => {
            window.location.href = firebaseConfig.redirectUrl || '/';
        }, 1500);
        
        return userCredential.user;
    } catch (error) {
        hideLoading('loginBtn');
        handleAuthError(error, 'loginError');
        throw error;
    }
}

/**
 * Registrar nuevo usuario
 */
async function handleEmailRegister(email, password, displayName) {
    try {
        showLoading('registerBtn');
        const userCredential = await auth.createUserWithEmailAndPassword(email, password);
        
        // Actualizar perfil con nombre
        if (displayName) {
            await userCredential.user.updateProfile({
                displayName: displayName
            });
        }
        
        // Enviar email de verificación
        await userCredential.user.sendEmailVerification();
        
        showMessage('registerSuccess', 'Cuenta creada exitosamente. Revisa tu email para verificar tu cuenta.', 'success');
        
        setTimeout(() => {
            switchToLogin();
        }, 2000);
        
        return userCredential.user;
    } catch (error) {
        hideLoading('registerBtn');
        handleAuthError(error, 'registerError');
        throw error;
    }
}

/**
 * Iniciar sesión con Google
 */
async function handleGoogleLogin() {
    try {
        const provider = new firebase.auth.GoogleAuthProvider();
        provider.setCustomParameters({
            prompt: 'select_account'
        });
        
        const result = await auth.signInWithPopup(provider);
        showMessage('loginSuccess', 'Inicio de sesión exitoso con Google', 'success');
        
        setTimeout(() => {
            window.location.href = firebaseConfig.redirectUrl || '/';
        }, 1500);
        
        return result.user;
    } catch (error) {
        handleAuthError(error, 'loginError');
        throw error;
    }
}

/**
 * Recuperar contraseña
 */
async function handlePasswordReset(email) {
    try {
        showLoading('resetPasswordBtn');
        await auth.sendPasswordResetEmail(email);
        showMessage('resetSuccess', 'Se ha enviado un enlace de recuperación a tu correo.', 'success');
        hideLoading('resetPasswordBtn');
        
        setTimeout(() => {
            switchToLogin();
        }, 3000);
    } catch (error) {
        hideLoading('resetPasswordBtn');
        handleAuthError(error, 'resetError');
        throw error;
    }
}

/**
 * Cerrar sesión
 */
async function handleLogout() {
    try {
        await auth.signOut();
        window.location.href = '/';
    } catch (error) {
        console.error('Error logging out:', error);
    }
}

/**
 * Manejar errores de autenticación
 */
function handleAuthError(error, elementId) {
    let message = 'Ha ocurrido un error. Inténtalo de nuevo.';
    
    switch (error.code) {
        case 'auth/email-already-in-use':
            message = 'Este correo ya está registrado.';
            break;
        case 'auth/invalid-email':
            message = 'Correo electrónico inválido.';
            break;
        case 'auth/user-not-found':
            message = 'Usuario no encontrado.';
            break;
        case 'auth/wrong-password':
            message = 'Contraseña incorrecta.';
            break;
        case 'auth/weak-password':
            message = 'La contraseña debe tener al menos 6 caracteres.';
            break;
        case 'auth/too-many-requests':
            message = 'Demasiados intentos. Intenta más tarde.';
            break;
        case 'auth/popup-closed-by-user':
            message = 'Inicio de sesión cancelado.';
            break;
        case 'auth/network-request-failed':
            message = 'Error de conexión. Verifica tu internet.';
            break;
    }
    
    showMessage(elementId, message, 'error');
}

/**
 * Mostrar mensaje
 */
function showMessage(elementId, message, type) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = message;
        element.className = type === 'success' ? 'success-message' : 'error-message';
        element.style.display = 'block';
        
        // Ocultar después de 5 segundos
        setTimeout(() => {
            element.style.display = 'none';
        }, 5000);
    }
}

/**
 * Mostrar loading en botón
 */
function showLoading(buttonId) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.disabled = true;
        button.dataset.originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cargando...';
    }
}

/**
 * Ocultar loading en botón
 */
function hideLoading(buttonId) {
    const button = document.getElementById(buttonId);
    if (button) {
        button.disabled = false;
        button.innerHTML = button.dataset.originalText || button.innerHTML;
    }
}

/**
 * Cambiar entre formularios
 */
function switchToLogin() {
    document.getElementById('loginContainer').style.display = 'block';
    document.getElementById('registerContainer').style.display = 'none';
    document.getElementById('resetPasswordContainer').style.display = 'none';
}

function switchToRegister() {
    document.getElementById('loginContainer').style.display = 'none';
    document.getElementById('registerContainer').style.display = 'block';
    document.getElementById('resetPasswordContainer').style.display = 'none';
}

function switchToReset() {
    document.getElementById('loginContainer').style.display = 'none';
    document.getElementById('registerContainer').style.display = 'none';
    document.getElementById('resetPasswordContainer').style.display = 'block';
}

/**
 * Inicializar eventos cuando el DOM esté listo
 */
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Firebase
    initializeFirebase();
    
    // Event listeners para formularios (solo si estamos en la página de login)
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        // Login form
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            await handleEmailLogin(email, password);
        });
        
        // Register form
        const registerForm = document.getElementById('registerForm');
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const passwordConfirm = document.getElementById('registerPasswordConfirm').value;
            
            if (password !== passwordConfirm) {
                showMessage('registerError', 'Las contraseñas no coinciden', 'error');
                return;
            }
            
            await handleEmailRegister(email, password, name);
        });
        
        // Reset password form
        const resetForm = document.getElementById('resetPasswordForm');
        resetForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('resetEmail').value;
            await handlePasswordReset(email);
        });
        
        // Google login
        document.getElementById('googleLoginBtn').addEventListener('click', handleGoogleLogin);
        
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        document.getElementById('toggleRegisterPassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('registerPassword');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Navigation links
        document.getElementById('showRegisterLink').addEventListener('click', (e) => {
            e.preventDefault();
            switchToRegister();
        });
        
        document.getElementById('showLoginLink').addEventListener('click', (e) => {
            e.preventDefault();
            switchToLogin();
        });
        
        document.getElementById('forgotPasswordLink').addEventListener('click', (e) => {
            e.preventDefault();
            switchToReset();
        });
        
        document.getElementById('backToLoginLink').addEventListener('click', (e) => {
            e.preventDefault();
            switchToLogin();
        });
    }
});
