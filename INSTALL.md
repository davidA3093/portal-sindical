# Guía de Instalación - Portal Sindical

Esta guía te ayudará a instalar y configurar el Portal Web de Comunicación Oficial del Sindicato.

## 📋 Requisitos del Sistema

### Servidor Web
- **Apache** 2.4+ o **Nginx** 1.18+
- **PHP** 7.4 o superior (recomendado: PHP 8.0+)
- **MySQL** 5.7+ o **MariaDB** 10.3+
- **WordPress** 5.8 o superior (recomendado: última versión)

### Extensiones PHP Requeridas
- mysqli o PDO
- json
- gd o imagick
- mbstring
- zip
- xml

### Requisitos de Hosting Recomendados
- Memoria PHP: Mínimo 256 MB (recomendado: 512 MB)
- Tamaño máximo de subida: Mínimo 64 MB
- Límite de tiempo de ejecución: 300 segundos
- SSL/HTTPS habilitado

## 🚀 Instalación Paso a Paso

### Paso 1: Preparar WordPress

1. **Instalar WordPress**
   ```bash
   # Descargar WordPress
   wget https://wordpress.org/latest.zip
   unzip latest.zip
   
   # Mover archivos al directorio web
   mv wordpress/* /var/www/html/
   ```

2. **Configurar la base de datos**
   ```bash
   mysql -u root -p
   ```
   
   ```sql
   CREATE DATABASE sindicato_wp;
   CREATE USER 'sindicato_user'@'localhost' IDENTIFIED BY 'password_seguro';
   GRANT ALL PRIVILEGES ON sindicato_wp.* TO 'sindicato_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

3. **Configurar wp-config.php**
   ```php
   define('DB_NAME', 'sindicato_wp');
   define('DB_USER', 'sindicato_user');
   define('DB_PASSWORD', 'password_seguro');
   define('DB_HOST', 'localhost');
   ```

### Paso 2: Instalar el Tema

1. **Método 1: Subida por FTP/SFTP**
   ```bash
   # Conectar por FTP y subir la carpeta completa a:
   /wp-content/themes/portal-sindical/
   ```

2. **Método 2: Panel de WordPress**
   - Comprimir la carpeta del tema en formato .zip
   - Ir a: WordPress Admin > Apariencia > Temas > Añadir nuevo
   - Clic en "Subir tema"
   - Seleccionar el archivo .zip
   - Clic en "Instalar ahora"

3. **Método 3: Por línea de comandos**
   ```bash
   cd /var/www/html/wp-content/themes/
   # Copiar o clonar el tema aquí
   cp -r /path/to/portal-sindical ./
   
   # Establecer permisos correctos
   chown -R www-data:www-data portal-sindical
   chmod -R 755 portal-sindical
   ```

### Paso 3: Activar el Tema

1. Ir al panel de administración de WordPress
2. Navegar a: **Apariencia > Temas**
3. Buscar "Portal Sindical"
4. Clic en **Activar**

### Paso 4: Configuración Inicial

#### 4.1 Configurar Permalinks
1. Ir a: **Ajustes > Enlaces permanentes**
2. Seleccionar: **Nombre de la entrada**
3. Guardar cambios

#### 4.2 Crear Menús
1. Ir a: **Apariencia > Menús**
2. Crear un nuevo menú llamado "Menú Principal"
3. Agregar páginas:
   - Inicio
   - Comunicados
   - Estatutos
   - Contacto
4. Asignar a: **Menú Principal**
5. Guardar menú

6. Crear otro menú llamado "Menú Footer"
7. Agregar enlaces relevantes
8. Asignar a: **Menú Footer**
9. Guardar menú

#### 4.3 Configurar Logo
1. Ir a: **Apariencia > Personalizar > Identidad del sitio**
2. Clic en "Seleccionar logo"
3. Subir el logo del sindicato (formato PNG o SVG recomendado)
4. Ajustar el tamaño si es necesario
5. Publicar cambios

#### 4.4 Configurar Información del Sitio
1. Ir a: **Ajustes > Generales**
2. Configurar:
   - **Título del sitio**: Nombre del Sindicato
   - **Descripción corta**: Lema o descripción breve
   - **Zona horaria**: Tu zona horaria local
3. Guardar cambios

### Paso 5: Crear Contenido de Prueba

#### 5.1 Crear Categorías para Comunicados
1. Ir a: **Comunicados > Categorías**
2. Agregar categorías:
   - Avisos Generales
   - Eventos
   - Prestaciones
   - Recursos Humanos
   - Seguridad y Salud

#### 5.2 Crear Prioridades
1. Ir a: **Comunicados > Prioridades**
2. Agregar:
   - Urgente
   - Importante
   - General

#### 5.3 Crear Tipos de Estatutos
1. Ir a: **Estatutos > Tipos**
2. Agregar:
   - Estatutos Generales
   - Reglamento Interno
   - Convenios
   - Acuerdos

#### 5.4 Crear Comunicado de Prueba
1. Ir a: **Comunicados > Añadir Nuevo**
2. Título: "Bienvenidos al Portal Oficial"
3. Contenido: Mensaje de bienvenida
4. Completar campos personalizados:
   - Número: COM-2026-001
   - Fecha Efectiva: Fecha actual
5. Asignar categoría y prioridad
6. Publicar

#### 5.5 Crear Estatuto de Prueba
1. Ir a: **Estatutos > Añadir Nuevo**
2. Título: "Estatuto General del Sindicato"
3. Contenido: Texto del estatuto
4. Completar campos:
   - Número de Artículo: Art. 1
   - Fecha de Vigencia: Fecha relevante
   - Estado: Vigente
5. Asignar tipo
6. Publicar

### Paso 6: Configurar Widgets (Opcional)

1. Ir a: **Apariencia > Widgets**
2. Configurar widgets en:
   - **Sidebar Principal** (si se usa)
   - **Footer Widget 1**: Información del sindicato
   - **Footer Widget 2**: Enlaces rápidos
   - **Footer Widget 3**: Información de contacto

### Paso 7: Optimizaciones Recomendadas

#### 7.1 Instalar Plugins Esenciales
```
- Yoast SEO (para optimización SEO)
- Wordfence Security (para seguridad)
- WP Super Cache (para caché)
- Contact Form 7 (para formularios)
- Advanced Custom Fields (si se necesitan campos adicionales)
```

#### 7.2 Configurar Caché
1. Instalar plugin de caché (WP Super Cache o similar)
2. Activar caché de páginas
3. Habilitar compresión GZIP

#### 7.3 Optimizar Imágenes
1. Instalar plugin de optimización (Smush, ShortPixel)
2. Configurar compresión automática
3. Activar lazy loading

#### 7.4 Configurar Copias de Seguridad
1. Instalar UpdraftPlus o similar
2. Configurar copias automáticas diarias
3. Guardar en almacenamiento externo (Google Drive, Dropbox)

### Paso 8: Seguridad

#### 8.1 Archivo .htaccess (Apache)
```apache
# Proteger wp-config.php
<files wp-config.php>
order allow,deny
deny from all
</files>

# Deshabilitar navegación de directorios
Options -Indexes

# Proteger archivos sensibles
<FilesMatch "^.*(error_log|wp-config\.php|php.ini|\.[hH][tT][aApP].*)$">
Order deny,allow
Deny from all
</FilesMatch>
```

#### 8.2 Permisos de Archivos
```bash
# Permisos recomendados
find /var/www/html -type d -exec chmod 755 {} \;
find /var/www/html -type f -exec chmod 644 {} \;
chmod 600 wp-config.php
```

#### 8.3 SSL/HTTPS
1. Instalar certificado SSL (Let's Encrypt gratuito)
2. En wp-config.php agregar:
   ```php
   define('FORCE_SSL_ADMIN', true);
   ```
3. Redirigir todo el tráfico a HTTPS

### Paso 9: Pruebas

#### 9.1 Pruebas de Responsividad
- Probar en diferentes dispositivos
- Verificar en Chrome DevTools (F12)
- Probar orientación vertical y horizontal

#### 9.2 Pruebas de Funcionalidad
- ✅ Crear y publicar comunicado
- ✅ Crear y publicar estatuto
- ✅ Probar búsqueda
- ✅ Probar filtros
- ✅ Probar navegación entre posts
- ✅ Probar descarga de PDFs
- ✅ Probar formularios

#### 9.3 Pruebas de Rendimiento
- Usar Google PageSpeed Insights
- Usar GTmetrix
- Objetivo: Tiempo de carga < 3 segundos

### Paso 10: Configuración de Producción

#### 10.1 Optimizar wp-config.php
```php
// Deshabilitar edición de archivos
define('DISALLOW_FILE_EDIT', true);

// Limitar revisiones
define('WP_POST_REVISIONS', 5);

// Vaciar papelera automáticamente
define('EMPTY_TRASH_DAYS', 30);

// Habilitar caché
define('WP_CACHE', true);
```

#### 10.2 Configurar Cron Jobs
```bash
# Editar crontab
crontab -e

# Agregar tarea para wp-cron
*/15 * * * * curl https://tudominio.com/wp-cron.php > /dev/null 2>&1
```

## 🔧 Solución de Problemas

### El tema no aparece en la lista
- Verificar que todos los archivos estén en la carpeta correcta
- Verificar permisos de archivos (755 para carpetas, 644 para archivos)
- Verificar que style.css tenga el encabezado correcto

### Los custom post types no aparecen
- Ir a Ajustes > Enlaces permanentes
- Guardar sin hacer cambios (esto regenera las reglas de reescritura)

### Errores 404 en comunicados/estatutos
- Regenerar permalinks (Ajustes > Enlaces permanentes > Guardar)
- Verificar configuración de .htaccess

### Imágenes no cargan
- Verificar permisos en /wp-content/uploads/
- Debe ser 755 para carpetas, 644 para archivos
- Verificar propiedad: debe ser www-data (o usuario del servidor web)

### Error de memoria PHP
```php
// Agregar a wp-config.php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');
```

## 📞 Soporte

Si encuentras problemas durante la instalación:

1. **Revisar logs**:
   - Logs de PHP: `/var/log/php/error.log`
   - Logs de WordPress: `/wp-content/debug.log`

2. **Habilitar debug**:
   ```php
   // En wp-config.php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```

3. **Contactar soporte técnico**:
   - Email: soporte@sindicato.org
   - Teléfono: +52 (555) 123-4567

## ✅ Lista de Verificación Post-Instalación

- [ ] WordPress instalado y configurado
- [ ] Tema activado correctamente
- [ ] Permalinks configurados
- [ ] Menús creados y asignados
- [ ] Logo subido y configurado
- [ ] Categorías y taxonomías creadas
- [ ] Contenido de prueba publicado
- [ ] Plugins esenciales instalados
- [ ] Caché configurado
- [ ] Copias de seguridad configuradas
- [ ] SSL/HTTPS habilitado
- [ ] Permisos de archivos correctos
- [ ] Pruebas de responsividad completadas
- [ ] Pruebas de funcionalidad completadas
- [ ] Optimizaciones de rendimiento aplicadas

## 🎉 ¡Listo!

El Portal Web del Sindicato está ahora instalado y listo para usar. Comienza a publicar comunicados y estatutos para mantener informados a los afiliados.

---

**Última actualización**: 5 de enero de 2026
