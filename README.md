# Portal Web de Comunicación Oficial - Sindicato

Portal web responsivo desarrollado con WordPress para centralizar comunicados y estatutos vigentes del sindicato.

## 📋 Características

- ✅ **100% Responsivo** - Optimizado para dispositivos móviles, tablets y escritorio
- 📢 **Gestión de Comunicados** - Custom Post Type para comunicados oficiales
- 📖 **Estatutos Vigentes** - Custom Post Type para estatutos y reglamentos
- 🔍 **Búsqueda Avanzada** - Sistema de búsqueda y filtrado
- 🎨 **Diseño Moderno** - Interfaz limpia y profesional
- ⚡ **Optimizado** - Carga rápida y rendimiento óptimo
- ♿ **Accesible** - Cumple con estándares de accesibilidad web

## 🛠️ Tecnologías Utilizadas

- **CMS**: WordPress (última versión)
- **Frontend**: HTML5, CSS3, JavaScript (jQuery)
- **PHP**: 7.4 o superior
- **Base de Datos**: MySQL 5.7 o superior

## 📁 Estructura del Proyecto

```
portal-sindical/
├── style.css                    # Hoja de estilos principal del tema
├── functions.php                # Funciones del tema y custom post types
├── header.php                   # Encabezado del sitio
├── footer.php                   # Pie de página
├── index.php                    # Página principal
├── single-comunicado.php        # Template para comunicados individuales
├── single-estatuto.php          # Template para estatutos individuales
├── archive-comunicado.php       # Listado de comunicados
├── archive-estatuto.php         # Listado de estatutos
├── assets/
│   ├── css/
│   │   └── responsive.css       # Estilos responsivos adicionales
│   ├── js/
│   │   ├── main.js             # JavaScript principal
│   │   └── admin.js            # JavaScript para administración
│   └── images/
│       └── logo.png            # Logo del sindicato (agregar)
└── README.md                    # Este archivo
```

## 🚀 Instalación

### Requisitos Previos

- Servidor web (Apache/Nginx)
- PHP 7.4 o superior
- MySQL 5.7 o superior
- WordPress instalado y configurado

### Pasos de Instalación

1. **Subir el tema a WordPress**
   ```bash
   # Copiar la carpeta del tema a wp-content/themes/
   cp -r portal-sindical /path/to/wordpress/wp-content/themes/
   ```

2. **Activar el tema**
   - Ir al panel de administración de WordPress
   - Navegar a: Apariencia > Temas
   - Activar "Portal Sindical"

3. **Configurar permalinks**
   - Ir a: Ajustes > Enlaces permanentes
   - Seleccionar "Nombre de la entrada"
   - Guardar cambios

4. **Crear menús**
   - Ir a: Apariencia > Menús
   - Crear menú principal y asignarlo a "Menú Principal"
   - Crear menú footer y asignarlo a "Menú Footer"

5. **Configurar widgets** (opcional)
   - Ir a: Apariencia > Widgets
   - Configurar widgets en las áreas de Footer

## 📝 Uso

### Crear Comunicados

1. En el panel de administración, ir a: **Comunicados > Añadir Nuevo**
2. Completar los campos:
   - **Título**: Nombre del comunicado
   - **Contenido**: Texto completo del comunicado
   - **Número de Comunicado**: Ej: COM-2026-001
   - **Fecha Efectiva**: Fecha de vigencia
   - **Archivo PDF**: URL del documento PDF
   - **Categorías**: Asignar categorías
   - **Prioridad**: Urgente, Importante o General
3. Publicar

### Crear Estatutos

1. En el panel de administración, ir a: **Estatutos > Añadir Nuevo**
2. Completar los campos:
   - **Título**: Nombre del estatuto
   - **Contenido**: Texto completo del estatuto
   - **Número de Artículo**: Ej: Art. 15
   - **Fecha de Vigencia**: Fecha desde la que está vigente
   - **Última Modificación**: Fecha de última actualización
   - **Estado**: Vigente, Modificado o Derogado
   - **Archivo PDF**: URL del documento PDF
   - **Tipo**: Asignar tipo de estatuto
3. Publicar

## 🎨 Personalización

### Colores

Los colores principales se definen en [style.css](style.css) usando variables CSS:

```css
:root {
    --color-primary: #003D7A;     /* Azul principal */
    --color-secondary: #DC143C;   /* Rojo secundario */
    --color-accent: #FFB81C;      /* Amarillo acento */
    /* ... más colores ... */
}
```

### Logo

1. Ir a: Apariencia > Personalizar > Identidad del sitio
2. Cargar el logo del sindicato
3. Ajustar tamaño si es necesario

### Información de Contacto

Editar en [header.php](header.php) líneas 18-22:

```php
<span><i class="fas fa-phone"></i> +52 (555) 123-4567</span>
<span><i class="fas fa-envelope"></i> contacto@sindicato.org</span>
<span><i class="fas fa-clock"></i> Lun-Vie: 9:00 - 18:00</span>
```

## 📱 Características Responsivas

El portal está optimizado para los siguientes breakpoints:

- **Desktop**: > 992px
- **Tablet**: 768px - 992px
- **Mobile**: < 768px
- **Mobile pequeño**: < 480px

## 🔒 Seguridad

- Validación de nonces en formularios AJAX
- Sanitización de entradas de usuario
- Escape de salidas
- Protección contra acceso directo a archivos PHP

## ⚡ Optimización

- Lazy loading de imágenes
- Minificación recomendada de CSS/JS en producción
- Caché de navegador configurado
- Optimización de consultas de base de datos

## 🤝 Contribución

Para contribuir al desarrollo:

1. Crear un fork del repositorio
2. Crear una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Commit de cambios (`git commit -m 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Crear un Pull Request

## 📄 Licencia

Este tema está licenciado bajo GNU General Public License v2 or later.

## 👥 Soporte

Para soporte técnico:
- **Email**: soporte@sindicato.org
- **Teléfono**: +52 (555) 123-4567
- **Horario**: Lunes a Viernes, 9:00 - 18:00

## 🔄 Actualizaciones

### Versión 1.0.0 (5 de enero de 2026)
- ✨ Lanzamiento inicial
- ✅ Custom Post Types para Comunicados y Estatutos
- ✅ Diseño responsivo completo
- ✅ Sistema de búsqueda y filtrado
- ✅ Integración con WordPress

## 📚 Recursos Adicionales

- [Documentación de WordPress](https://wordpress.org/documentation/)
- [Codex de WordPress](https://codex.wordpress.org/)
- [Guía de desarrollo de temas](https://developer.wordpress.org/themes/)

## ✨ Créditos

Desarrollado con ❤️ para el bienestar de los trabajadores.

---

**Portal Sindical v1.0.0** - © 2026 Todos los derechos reservados
