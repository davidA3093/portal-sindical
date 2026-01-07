# Módulos Protegidos - Portal Sindical

## 📋 Módulos Implementados

### 1. Mi Expediente Digital (Perfil)
**URL:** `/mi-expediente/`

Consulta de datos personales y laborales del afiliado.

#### Características:
- ✅ **Verificación de autenticación con Firebase**
- ✅ **Información Personal:**
  - Foto de perfil
  - Nombre completo
  - Matrícula
  - CURP, RFC
  - Correo electrónico
  - Teléfono

- ✅ **Estatus Laboral:**
  - Plantel
  - Categoría
  - Fecha de ingreso
  - Antigüedad (calculada automáticamente)
  - Turno
  - Tipo de contrato
  - Indicador de estatus (círculo verde para "Activo")

- ✅ **Historial de Trámites:**
  - Lista de trámites realizados
  - Enlace a crear nuevo trámite

- ✅ **Tabs de navegación** entre secciones
- ✅ **Campos de solo lectura**
- ✅ **Diseño responsive**

---

### 2. Gestión de Trámites
**URL:** `/gestion-tramites/`

Registro y seguimiento de solicitudes e incidencias.

#### Características:
- ✅ **Verificación de autenticación con Firebase**
- ✅ **Nuevo Trámite:**
  - Selección de tipo de trámite (Permiso, Incapacidad, Vacaciones, etc.)
  - Asunto y descripción detallada
  - Fechas de inicio y fin
  - Nivel de prioridad
  - **Drag & Drop** para subir archivos (PDF, imágenes)
  - Vista previa de archivos adjuntos
  - Validación de tamaño máximo (5MB)

- ✅ **Mis Trámites:**
  - Listado de trámites registrados
  - Filtro por estatus
  - **Timeline/Stepper** con progreso visual:
    - 📤 Enviado
    - 🔍 En Revisión
    - ✅ Resuelto
  - Badges de estatus con código de colores
  - Modal de detalles completos

- ✅ **Diseño responsive**

---

## 🔒 Sistema de Protección

### Verificación de Autenticación
Ambas páginas están protegidas y requieren que el usuario haya iniciado sesión con Firebase Authentication.

#### Flujo de Autenticación:
1. Usuario accede a `/mi-expediente/` o `/gestion-tramites/`
2. Sistema verifica estado de autenticación con Firebase
3. **Si no está autenticado:** Muestra mensaje de acceso restringido con botón de login
4. **Si está autenticado:** Carga y muestra el contenido protegido

### Estados Visuales:
- **Loading:** Spinner mientras verifica autenticación
- **Auth Required:** Mensaje de login requerido
- **Protected Content:** Contenido completo visible

---

## 🎨 Componentes Implementados

### Formularios
- ✅ Inputs de solo lectura (read-only)
- ✅ Selectores dinámicos
- ✅ Textareas
- ✅ Campos de fecha
- ✅ Validación de formularios

### Drag & Drop
- ✅ Área de carga con arrastrar y soltar
- ✅ Click para seleccionar archivos
- ✅ Vista previa de archivos seleccionados
- ✅ Botón para eliminar archivos
- ✅ Validación de tipo y tamaño
- ✅ Iconos según tipo de archivo

### Timeline/Stepper
- ✅ Visualización paso a paso del progreso
- ✅ Estados: Pendiente, Activo, Completado
- ✅ Iconos y colores diferenciados
- ✅ Responsive

### Badges de Estatus
- ✅ Código de colores:
  - 🔵 Enviado (Azul)
  - 🟠 En Revisión (Naranja)
  - 🟢 Resuelto (Verde)
  - 🔴 Rechazado (Rojo)

### Tabs
- ✅ Navegación entre secciones
- ✅ Indicador visual de tab activo
- ✅ Iconos descriptivos

---

## 📁 Archivos Creados

```
portal-sindical/
├── page-expediente.php           # Template Mi Expediente
├── page-tramites.php             # Template Gestión de Trámites
├── assets/
│   ├── js/
│   │   └── protected-pages.js   # Lógica de páginas protegidas
│   └── css/
│       └── style.css            # Estilos agregados
├── create-protected-pages.php    # Script de creación (eliminar después)
└── MODULOS_PROTEGIDOS.md        # Esta guía
```

---

## 🚀 Instalación y Configuración

### 1. Crear las Páginas en WordPress

**Opción A: Script Automático (Recomendado)**
1. Accede a: `http://localhost:10005/create-protected-pages.php`
2. Las páginas se crearán automáticamente
3. **Elimina el archivo** `create-protected-pages.php`

**Opción B: Manual**
1. Ve a **Páginas > Añadir nueva**
2. Crea "Mi Expediente":
   - Título: `Mi Expediente`
   - Plantilla: `Mi Expediente`
   - Publicar
3. Crea "Gestión de Trámites":
   - Título: `Gestión de Trámites`
   - Plantilla: `Gestión de Trámites`
   - Publicar

### 2. Verificar Firebase
Asegúrate de que Firebase Authentication esté configurado:
- Archivo `config.php` con credenciales correctas
- `FIREBASE_AUTH_ENABLED` = `true`

### 3. Probar las Páginas

1. **Sin login:** `http://localhost:10005/mi-expediente/`
   - Deberías ver el mensaje de acceso restringido

2. **Con login:** Inicia sesión en `/login/` y luego:
   - `http://localhost:10005/mi-expediente/`
   - `http://localhost:10005/gestion-tramites/`

---

## 🔄 Integración con Firebase Firestore (Próximos Pasos)

Actualmente, los datos son **simulados**. Para producción, necesitas:

### 1. Habilitar Firestore en Firebase Console
```
Firebase Console > Firestore Database > Create Database
```

### 2. Estructura de Colecciones Sugerida

**Colección: `usuarios`**
```javascript
usuarios/{uid}/
  - nombre: string
  - matricula: string
  - curp: string
  - rfc: string
  - telefono: string
  - datosLaborales: {
      plantel: string
      categoria: string
      fechaIngreso: timestamp
      turno: string
      tipoContrato: string
    }
  - createdAt: timestamp
  - updatedAt: timestamp
```

**Colección: `tramites`**
```javascript
tramites/{tramiteId}/
  - userId: string
  - folio: string
  - tipo: string
  - asunto: string
  - descripcion: string
  - estatus: string (enviado|revision|resuelto|rechazado)
  - prioridad: string (normal|urgente)
  - fechaInicio: date
  - fechaFin: date
  - archivos: array
  - createdAt: timestamp
  - updatedAt: timestamp
```

### 3. Modificar JavaScript

En `protected-pages.js`, reemplaza las funciones simuladas con llamadas a Firestore:

```javascript
// Ejemplo: Cargar datos del usuario
async function loadExpedienteDataFromFirestore(uid) {
    const db = firebase.firestore();
    const doc = await db.collection('usuarios').doc(uid).get();
    
    if (doc.exists) {
        const data = doc.data();
        // Llenar formularios con datos reales
        document.getElementById('curp').value = data.curp;
        // ... etc
    }
}

// Ejemplo: Guardar trámite
async function submitTramiteToFirestore(formData) {
    const db = firebase.firestore();
    await db.collection('tramites').add(formData);
}
```

---

## 🎯 Funcionalidades Adicionales Sugeridas

### Para Mi Expediente:
- [ ] Editar datos personales
- [ ] Subir/cambiar foto de perfil
- [ ] Descargar expediente en PDF
- [ ] Notificaciones de cambios

### Para Gestión de Trámites:
- [ ] Chat/comentarios en el trámite
- [ ] Notificaciones push de cambios de estatus
- [ ] Exportar trámite a PDF
- [ ] Adjuntar más documentos después de enviado
- [ ] Sistema de calificación del servicio

---

## 🔐 Seguridad

### Implementado:
- ✅ Verificación de autenticación en cliente
- ✅ Validación de tipos de archivo
- ✅ Límite de tamaño de archivos
- ✅ Sanitización de datos del formulario

### Recomendaciones Adicionales:
- Agregar verificación en servidor (Firebase Security Rules)
- Validar permisos de acceso a datos
- Implementar rate limiting
- Logs de auditoría

---

## 📱 Responsive Design

Ambas páginas están optimizadas para:
- 💻 Desktop (1200px+)
- 💻 Laptop (992px - 1199px)
- 📱 Tablet (768px - 991px)
- 📱 Mobile (< 768px)

---

## 🐛 Solución de Problemas

### Problema: "No carga el contenido protegido"
**Solución:** 
- Verifica que Firebase esté configurado correctamente
- Revisa la consola del navegador (F12) para errores
- Confirma que el usuario esté autenticado

### Problema: "No se suben los archivos"
**Solución:**
- Verifica el tamaño del archivo (máx. 5MB)
- Confirma que el tipo de archivo sea permitido (PDF, JPG, PNG)
- Revisa la consola para errores de JavaScript

### Problema: "No aparecen los trámites"
**Solución:**
- Actualmente son datos simulados
- Integra con Firestore para datos reales
- Verifica la función `loadUserTramites()` en `protected-pages.js`

---

## 📞 Soporte

Para más información sobre la implementación, revisa:
- `protected-pages.js` - Lógica principal
- `page-expediente.php` - Template del expediente
- `page-tramites.php` - Template de trámites
- `FIREBASE_SETUP.md` - Configuración de Firebase

---

**¡Los módulos están listos para usar! 🎉**
