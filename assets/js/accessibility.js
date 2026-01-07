/**
 * Sistema de Accesibilidad
 * Maneja el modo oscuro, tamaño de fuente, alto contraste y otras opciones
 */

class AccessibilityManager {
    constructor() {
        this.settings = {
            theme: 'auto',
            fontSize: 'normal',
            contrast: 'normal'
        };
        
        this.init();
    }
    
    init() {
        // Cargar preferencias guardadas
        this.loadSettings();
        
        // Detectar preferencias del sistema si está en auto
        this.detectSystemPreferences();
        
        // Aplicar configuración inicial
        this.applySettings();
        
        // Crear UI
        this.createUI();
        
        // Agregar event listeners
        this.attachEventListeners();
        
        // Escuchar cambios en preferencias del sistema
        this.watchSystemPreferences();
    }
    
    /**
     * Cargar configuración desde localStorage
     */
    loadSettings() {
        const saved = localStorage.getItem('accessibility_settings');
        if (saved) {
            try {
                this.settings = JSON.parse(saved);
            } catch (e) {
                console.error('Error al cargar configuración de accesibilidad:', e);
            }
        }
    }
    
    /**
     * Guardar configuración en localStorage
     */
    saveSettings() {
        localStorage.setItem('accessibility_settings', JSON.stringify(this.settings));
    }
    
    /**
     * Detectar preferencias del sistema
     */
    detectSystemPreferences() {
        if (this.settings.theme === 'auto') {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            this.systemTheme = prefersDark ? 'dark' : 'light';
        }
    }
    
    /**
     * Escuchar cambios en preferencias del sistema
     */
    watchSystemPreferences() {
        const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        darkModeQuery.addEventListener('change', (e) => {
            if (this.settings.theme === 'auto') {
                this.systemTheme = e.matches ? 'dark' : 'light';
                this.applySettings();
            }
        });
    }
    
    /**
     * Obtener el tema efectivo a aplicar
     */
    getEffectiveTheme() {
        if (this.settings.theme === 'auto') {
            return this.systemTheme || 'light';
        }
        return this.settings.theme;
    }
    
    /**
     * Aplicar configuración actual
     */
    applySettings() {
        const html = document.documentElement;
        
        // Aplicar tema (respetando preferencias del sistema si está en auto)
        const effectiveTheme = this.getEffectiveTheme();
        html.setAttribute('data-theme', effectiveTheme);
        
        // Aplicar tamaño de fuente
        html.classList.remove('font-size-small', 'font-size-normal', 'font-size-large', 'font-size-xlarge');
        if (this.settings.fontSize !== 'normal') {
            html.classList.add(`font-size-${this.settings.fontSize}`);
        }
        
        // Aplicar contraste
        if (this.settings.contrast === 'high') {
            html.classList.add('high-contrast');
        } else {
            html.classList.remove('high-contrast');
        }
    }
    
    /**
     * Crear interfaz de usuario
     */
    createUI() {
        // Crear botón flotante
        const button = document.createElement('button');
        button.className = 'accessibility-button';
        button.setAttribute('aria-label', 'Opciones de accesibilidad');
        button.innerHTML = '<i class="fas fa-universal-access"></i>';
        
        // Crear panel
        const panel = document.createElement('div');
        panel.className = 'accessibility-panel';
        panel.innerHTML = this.getPanelHTML();
        
        // Agregar al DOM
        document.body.appendChild(button);
        document.body.appendChild(panel);
        
        // Guardar referencias
        this.button = button;
        this.panel = panel;
    }
    
    /**
     * HTML del panel de accesibilidad
     */
    getPanelHTML() {
        return `
            <div class="accessibility-panel-header">
                <h3><i class="fas fa-universal-access"></i> Accesibilidad</h3>
                <button class="accessibility-panel-close" aria-label="Cerrar panel">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="accessibility-panel-body">
                <!-- Tema -->
                <div class="accessibility-section">
                    <div class="accessibility-section-title">
                        <i class="fas fa-moon"></i> Apariencia
                    </div>
                    <div class="accessibility-button-group">
                        <button class="accessibility-btn ${this.settings.theme === 'auto' ? 'active' : ''}" data-theme="auto">
                            <i class="fas fa-magic"></i>
                            Automático
                        </button>
                        <button class="accessibility-btn ${this.settings.theme === 'light' ? 'active' : ''}" data-theme="light">
                            <i class="fas fa-sun"></i>
                            Claro
                        </button>
                        <button class="accessibility-btn ${this.settings.theme === 'dark' ? 'active' : ''}" data-theme="dark">
                            <i class="fas fa-moon"></i>
                            Oscuro
                        </button>
                    </div>
                </div>
                
                <!-- Tamaño de Texto -->
                <div class="accessibility-section">
                    <div class="accessibility-section-title">
                        <i class="fas fa-text-height"></i> Tamaño de Texto
                    </div>
                    <div class="accessibility-button-group">
                        <button class="accessibility-btn ${this.settings.fontSize === 'small' ? 'active' : ''}" data-font-size="small">
                            <i class="fas fa-font"></i>
                            Pequeño
                        </button>
                        <button class="accessibility-btn ${this.settings.fontSize === 'normal' ? 'active' : ''}" data-font-size="normal">
                            <i class="fas fa-font"></i>
                            Normal
                        </button>
                        <button class="accessibility-btn ${this.settings.fontSize === 'large' ? 'active' : ''}" data-font-size="large">
                            <i class="fas fa-font"></i>
                            Grande
                        </button>
                        <button class="accessibility-btn ${this.settings.fontSize === 'xlarge' ? 'active' : ''}" data-font-size="xlarge">
                            <i class="fas fa-font"></i>
                            Muy Grande
                        </button>
                    </div>
                </div>
                
                <!-- Contraste -->
                <div class="accessibility-section">
                    <div class="accessibility-section-title">
                        <i class="fas fa-adjust"></i> Contraste
                    </div>
                    <div class="accessibility-control">
                        <label class="accessibility-control-label">
                            <i class="fas fa-eye"></i>
                            Alto Contraste
                        </label>
                        <label class="toggle-switch">
                            <input type="checkbox" id="contrast-toggle" ${this.settings.contrast === 'high' ? 'checked' : ''}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                
                <!-- Información -->
                <div class="accessibility-section">
                    <div class="accessibility-section-title">
                        <i class="fas fa-info-circle"></i> Información
                    </div>
                    <p style="font-size: 0.875rem; color: var(--color-gray); margin: 0;">
                        Estas configuraciones se guardan en tu navegador para mejorar tu experiencia de navegación.
                    </p>
                </div>
                
                <!-- Botón Reset -->
                <button class="accessibility-reset">
                    <i class="fas fa-redo"></i> Restablecer Configuración
                </button>
            </div>
        `;
    }
    
    /**
     * Agregar event listeners
     */
    attachEventListeners() {
        // Botón de abrir/cerrar panel
        this.button.addEventListener('click', () => this.togglePanel());
        
        // Botón de cerrar panel
        const closeBtn = this.panel.querySelector('.accessibility-panel-close');
        closeBtn.addEventListener('click', () => this.closePanel());
        
        // Botones de tema
        const themeButtons = this.panel.querySelectorAll('[data-theme]');
        themeButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const theme = e.currentTarget.dataset.theme;
                this.settings.theme = theme;
                
                // Actualizar estado visual de botones
                themeButtons.forEach(b => b.classList.remove('active'));
                e.currentTarget.classList.add('active');
                
                // Si cambia a auto, detectar preferencias del sistema
                if (theme === 'auto') {
                    this.detectSystemPreferences();
                }
                
                this.applySettings();
                this.saveSettings();
            });
        });
        
        // Botones de tamaño de fuente
        const fontButtons = this.panel.querySelectorAll('[data-font-size]');
        fontButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const size = e.currentTarget.dataset.fontSize;
                this.settings.fontSize = size;
                
                // Actualizar estado visual de botones
                fontButtons.forEach(b => b.classList.remove('active'));
                e.currentTarget.classList.add('active');
                
                this.applySettings();
                this.saveSettings();
            });
        });
        
        // Toggle de contraste
        const contrastToggle = document.getElementById('contrast-toggle');
        contrastToggle.addEventListener('change', (e) => {
            this.settings.contrast = e.target.checked ? 'high' : 'normal';
            this.applySettings();
            this.saveSettings();
        });
        
        // Botón de reset
        const resetBtn = this.panel.querySelector('.accessibility-reset');
        resetBtn.addEventListener('click', () => this.resetSettings());
        
        // Cerrar panel al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (!this.panel.contains(e.target) && !this.button.contains(e.target)) {
                this.closePanel();
            }
        });
        
        // Cerrar con tecla Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.panel.classList.contains('active')) {
                this.closePanel();
            }
        });
    }
    
    /**
     * Alternar visibilidad del panel
     */
    togglePanel() {
        this.panel.classList.toggle('active');
        
        if (this.panel.classList.contains('active')) {
            // Enfocar el primer elemento interactivo
            const firstInput = this.panel.querySelector('input, button');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        }
    }
    
    /**
     * Cerrar panel
     */
    closePanel() {
        this.panel.classList.remove('active');
    }
    
    /**
     * Restablecer configuración por defecto
     */
    resetSettings() {
        // Confirmar acción
        if (!confirm('¿Estás seguro de restablecer la configuración de accesibilidad?')) {
            return;
        }
        
        // Restaurar valores por defecto
        this.settings = {
            theme: 'auto',
            fontSize: 'normal',
            contrast: 'normal'
        };
        
        // Detectar preferencias del sistema
        this.detectSystemPreferences();
        
        // Aplicar y guardar
        this.applySettings();
        this.saveSettings();
        
        // Actualizar UI del panel
        const themeButtons = this.panel.querySelectorAll('[data-theme]');
        themeButtons.forEach(btn => {
            if (btn.dataset.theme === 'auto') {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        document.getElementById('contrast-toggle').checked = false;
        
        const fontButtons = this.panel.querySelectorAll('[data-font-size]');
        fontButtons.forEach(btn => {
            if (btn.dataset.fontSize === 'normal') {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        // Mostrar mensaje
        this.showNotification('Configuración restablecida correctamente');
    }
    
    /**
     * Mostrar notificación temporal
     */
    showNotification(message) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            bottom: 100px;
            right: 2rem;
            background: var(--color-success, #28a745);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }
}

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.accessibilityManager = new AccessibilityManager();
    });
} else {
    window.accessibilityManager = new AccessibilityManager();
}

// Añadir animaciones CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
