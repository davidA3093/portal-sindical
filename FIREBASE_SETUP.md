# Guía de Configuración de Firebase Authentication

## Introducción

Esta guía te ayudará a configurar Firebase Authentication para el Portal Sindical. Firebase Authentication proporciona un sistema de autenticación seguro y escalable con soporte para múltiples proveedores.

## Paso 1: Crear un Proyecto en Firebase

1. Ve a [Firebase Console](https://console.firebase.google.com/)
2. Haz clic en "Agregar proyecto" o "Add project"
3. Ingresa el nombre de tu proyecto (ejemplo: "Portal Sindical")
4. (Opcional) Habilita Google Analytics para tu proyecto
5. Haz clic en "Crear proyecto"

## Paso 2: Registrar tu Aplicación Web

1. En el panel de Firebase, haz clic en el ícono web `</>`
2. Registra tu aplicación con un apodo (ejemplo: "Portal Web")
3. No es necesario configurar Firebase Hosting por ahora
4. Haz clic en "Registrar app"
5. **IMPORTANTE:** Copia el objeto de configuración que aparece. Lo necesitarás más adelante.

El objeto de configuración se ve así:

```javascript
const firebaseConfig = {
  apiKey: "AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
  authDomain: "tu-proyecto.firebaseapp.com",
  projectId: "tu-proyecto-id",
  storageBucket: "tu-proyecto.appspot.com",
  messagingSenderId: "123456789012",
  appId: "1:123456789012:web:abcdef123456",
  measurementId: "G-XXXXXXXXXX"
};
```

## Paso 3: Habilitar Métodos de Autenticación

### Autenticación con Email/Password

1. En Firebase Console, ve a **Authentication** en el menú lateral
2. Haz clic en la pestaña **Sign-in method**
3. Haz clic en **Email/Password**
4. Habilita la opción **Enable**
5. Guarda los cambios

### Autenticación con Google

1. En la misma pestaña **Sign-in method**
2. Haz clic en **Google**
3. Habilita la opción **Enable**
4. Selecciona un correo de soporte del proyecto
5. Guarda los cambios

### Otros Proveedores (Opcional)

Puedes habilitar más proveedores como:
- Facebook
- Twitter
- GitHub
- Microsoft
- Apple

## Paso 4: Configurar el Tema de WordPress

### 4.1 Crear archivo de configuración

1. Navega a la carpeta del tema:
   ```
   wp-content/themes/portal-sindical/
   ```

2. Copia el archivo de ejemplo:
   ```bash
   cp config.example.php config.php
   ```

3. Edita `config.php` con tus credenciales de Firebase

### 4.2 Agregar las credenciales de Firebase

Abre `config.php` y actualiza las siguientes constantes con los valores de tu proyecto Firebase:

```php
// Configuración de Firebase Authentication
define('FIREBASE_API_KEY', 'TU_API_KEY_AQUI');
define('FIREBASE_AUTH_DOMAIN', 'tu-proyecto.firebaseapp.com');
define('FIREBASE_PROJECT_ID', 'tu-proyecto-id');
define('FIREBASE_STORAGE_BUCKET', 'tu-proyecto.appspot.com');
define('FIREBASE_MESSAGING_SENDER_ID', '123456789012');
define('FIREBASE_APP_ID', '1:123456789012:web:abcdef123456');
define('FIREBASE_MEASUREMENT_ID', 'G-XXXXXXXXXX'); // Opcional
```

### 4.3 Habilitar la autenticación

Asegúrate de que esta línea esté habilitada en `config.php`:

```php
define('FIREBASE_AUTH_ENABLED', true);
```

### 4.4 Configurar URL de redirección

Opcionalmente, puedes configurar a dónde redirigir después del login:

```php
define('FIREBASE_REDIRECT_URL', home_url('/')); // Página principal
// o
define('FIREBASE_REDIRECT_URL', home_url('/dashboard')); // Página específica
```

## Paso 5: Crear la Página de Login en WordPress

1. En el panel de WordPress, ve a **Páginas > Añadir nueva**
2. Título de la página: "Login"
3. En "Atributos de página", selecciona la plantilla: **Login Page**
4. Publica la página
5. La URL será: `https://tu-sitio.com/login`

## Paso 6: Configurar Dominios Autorizados en Firebase

Para que Firebase permita el login desde tu dominio:

1. En Firebase Console, ve a **Authentication > Settings**
2. En la pestaña **Authorized domains**, agrega:
   - `localhost` (para desarrollo local)
   - Tu dominio de producción (ejemplo: `www.tu-sitio.com`)
3. Guarda los cambios

## Paso 7: Probar la Autenticación

### Registro de Usuario

1. Ve a `https://tu-sitio.com/login`
2. Haz clic en "Regístrate aquí"
3. Completa el formulario con:
   - Nombre completo
   - Correo electrónico
   - Contraseña (mínimo 6 caracteres)
4. Haz clic en "Crear Cuenta"
5. Revisa tu correo para verificar la cuenta

### Inicio de Sesión

1. Ve a `https://tu-sitio.com/login`
2. Ingresa tu correo y contraseña
3. Haz clic en "Iniciar Sesión"
4. Serás redirigido a la página principal

### Inicio de Sesión con Google

1. En la página de login, haz clic en el botón "Google"
2. Selecciona tu cuenta de Google
3. Autoriza la aplicación
4. Serás redirigido automáticamente

## Características Implementadas

### Para Usuarios

- ✅ Registro con email y contraseña
- ✅ Inicio de sesión con email
- ✅ Inicio de sesión con Google
- ✅ Recuperación de contraseña
- ✅ Verificación de correo electrónico
- ✅ Persistencia de sesión
- ✅ Cerrar sesión
- ✅ Menú de usuario en el header
- ✅ Mostrar/ocultar contraseña
- ✅ Mensajes de error en español
- ✅ Diseño responsive

### Seguridad

- ✅ Validación de formularios
- ✅ Confirmación de contraseña
- ✅ Manejo seguro de credenciales
- ✅ Protección contra ataques de fuerza bruta
- ✅ Tokens de seguridad

## Estructura de Archivos

```
portal-sindical/
├── page-login.php              # Template de la página de login
├── config.example.php          # Archivo de configuración de ejemplo
├── config.php                  # Tu configuración (no incluir en Git)
├── functions.php               # Carga de Firebase SDK
├── header.php                  # Incluye el botón de login
├── assets/
│   ├── js/
│   │   └── firebase-auth.js   # Lógica de autenticación
│   └── css/
│       └── (estilos en style.css)
└── FIREBASE_SETUP.md          # Esta guía
```

## Personalización

### Cambiar la URL de Redirección

En `config.php`:

```php
define('FIREBASE_REDIRECT_URL', home_url('/mi-pagina'));
```

### Agregar más Proveedores de Autenticación

1. Habilita el proveedor en Firebase Console
2. Modifica `assets/js/firebase-auth.js` para agregar el botón y la función correspondiente

Ejemplo para Facebook:

```javascript
async function handleFacebookLogin() {
    const provider = new firebase.auth.FacebookAuthProvider();
    const result = await auth.signInWithPopup(provider);
    return result.user;
}
```

### Personalizar Estilos

Los estilos del login están en `style.css` bajo la sección "Login & Authentication Styles". Puedes modificarlos según tus necesidades.

## Solución de Problemas

### Error: "Firebase config not found"

**Solución:** Verifica que:
1. Creaste el archivo `config.php` con las credenciales correctas
2. Las constantes de Firebase están definidas
3. `FIREBASE_AUTH_ENABLED` está en `true`

### Error: "auth/unauthorized-domain"

**Solución:** Agrega tu dominio a los dominios autorizados en Firebase Console (Authentication > Settings > Authorized domains)

### El botón de Google no funciona

**Solución:** Verifica que:
1. Habilitaste Google como proveedor en Firebase Console
2. Tu dominio está en la lista de dominios autorizados
3. Las credenciales de Firebase son correctas

### Los estilos no se cargan correctamente

**Solución:** Limpia el caché del navegador y de WordPress. Si usas un plugin de caché, purgalo.

## Recursos Adicionales

- [Documentación de Firebase Authentication](https://firebase.google.com/docs/auth)
- [Firebase JavaScript SDK](https://firebase.google.com/docs/reference/js)
- [Guías de Firebase](https://firebase.google.com/docs/guides)

## Seguridad y Mejores Prácticas

1. **NO subas** `config.php` a repositorios públicos
2. Agrega `config.php` a tu `.gitignore`
3. Usa diferentes proyectos de Firebase para desarrollo y producción
4. Habilita la verificación de correo electrónico
5. Configura límites de tasa (rate limiting) en Firebase Console
6. Revisa periódicamente los logs de autenticación

## Soporte

Si tienes problemas con la configuración:

1. Revisa los logs de la consola del navegador (F12)
2. Verifica la configuración en Firebase Console
3. Consulta la documentación de Firebase
4. Revisa que todas las dependencias estén cargadas correctamente

---

**¡Listo!** Tu sistema de autenticación con Firebase está configurado y listo para usar.
