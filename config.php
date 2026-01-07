/**
 * Configuración del tema Portal Sindical
 * Archivo de ejemplo - Copiar a config.php y ajustar según necesidades
 */

<?php
// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuración de información de contacto
 */
define('SINDICATO_TELEFONO', '+52 (555) 123-4567');
define('SINDICATO_EMAIL', 'contacto@sindicato.org');
define('SINDICATO_HORARIO', 'Lun-Vie: 9:00 - 18:00');
define('SINDICATO_DIRECCION', 'Av. Principal #123, Col. Centro, Ciudad, CP 12345');

/**
 * Configuración de redes sociales
 */
define('SINDICATO_FACEBOOK', 'https://facebook.com/sindicato');
define('SINDICATO_TWITTER', 'https://twitter.com/sindicato');
define('SINDICATO_INSTAGRAM', 'https://instagram.com/sindicato');
define('SINDICATO_LINKEDIN', 'https://linkedin.com/company/sindicato');

/**
 * Configuración de paginación
 */
define('COMUNICADOS_POR_PAGINA', 12);
define('ESTATUTOS_POR_PAGINA', 10);

/**
 * Configuración de caché
 */
define('CACHE_DURATION', 3600); // 1 hora en segundos

/**
 * Configuración de PDF
 */
define('MAX_PDF_SIZE', 10485760); // 10 MB en bytes
define('ALLOWED_PDF_TYPES', 'pdf');

/**
 * Configuración de Firebase Authentication
 * 
 * INSTRUCCIONES:
 * 1. Ve a Firebase Console: https://console.firebase.google.com/
 * 2. Crea un proyecto o selecciona uno existente
 * 3. Ve a Project Settings > General
 * 4. En "Your apps", agrega una aplicación web
 * 5. Copia las credenciales de Firebase Config y pégalas abajo
 * 6. Habilita Authentication > Sign-in method > Email/Password y Google
 */
define('FIREBASE_API_KEY', 'AIzaSyB64qcWHFnQ2FmhoAfwTsd0CSxjlqQfIKQ');
define('FIREBASE_AUTH_DOMAIN', 'portal-sindical-f89d6.firebaseapp.com');
define('FIREBASE_PROJECT_ID', 'portal-sindical-f89d6');
define('FIREBASE_STORAGE_BUCKET', 'portal-sindical-f89d6.firebasestorage.app');
define('FIREBASE_MESSAGING_SENDER_ID', '511402910118');
define('FIREBASE_APP_ID', '1:511402910118:web:4c30c7c99678fa25712f67');
define('FIREBASE_MEASUREMENT_ID', 'G-4YQKGZ9FWF'); // Opcional

// Configuración de autenticación
define('FIREBASE_AUTH_ENABLED', true);
define('FIREBASE_REDIRECT_URL', home_url('/'));
