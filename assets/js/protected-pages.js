/**
 * Sistema de Páginas Protegidas
 * Portal Sindical - Firebase Authentication
 * 
 * @package Portal_Sindical
 * @version 1.0.0
 */

// Estado global del usuario
let protectedPageUser = null;

/**
 * Verificar autenticación en páginas protegidas
 */
function checkAuthForProtectedPage() {
    const authCheck = document.getElementById('authCheck');
    const protectedContent = document.getElementById('protectedContent');
    const loadingState = document.getElementById('loadingState');

    if (!authCheck || !protectedContent || !loadingState) {
        return; // No estamos en una página protegida
    }

    // Mostrar loading
    loadingState.style.display = 'flex';

    // Esperar a que Firebase esté listo
    if (typeof firebase === 'undefined' || !firebase.auth) {
        console.error('Firebase no está cargado');
        showAuthRequired();
        return;
    }

    // Verificar estado de autenticación
    firebase.auth().onAuthStateChanged((user) => {
        if (user) {
            protectedPageUser = user;
            showProtectedContent(user);
        } else {
            showAuthRequired();
        }
    });
}

/**
 * Mostrar contenido protegido
 */
function showProtectedContent(user) {
    const authCheck = document.getElementById('authCheck');
    const protectedContent = document.getElementById('protectedContent');
    const loadingState = document.getElementById('loadingState');

    authCheck.style.display = 'none';
    loadingState.style.display = 'none';
    protectedContent.style.display = 'block';

    // Cargar datos según la página
    if (document.querySelector('.expediente-page')) {
        loadExpedienteData(user);
    } else if (document.querySelector('.tramites-page')) {
        loadTramitesData(user);
    }
}

/**
 * Mostrar mensaje de autenticación requerida
 */
function showAuthRequired() {
    const authCheck = document.getElementById('authCheck');
    const protectedContent = document.getElementById('protectedContent');
    const loadingState = document.getElementById('loadingState');

    protectedContent.style.display = 'none';
    loadingState.style.display = 'none';
    authCheck.style.display = 'block';
}

/**
 * Cargar datos del expediente
 */
function loadExpedienteData(user) {
    // Datos básicos del usuario
    document.getElementById('userName').textContent = user.displayName || 'Usuario';
    document.getElementById('userEmail').textContent = user.email;
    document.getElementById('fullName').value = user.displayName || '';
    document.getElementById('email').value = user.email;

    // Generar matrícula basada en UID (simulado)
    const matricula = generateMatricula(user.uid);
    document.getElementById('userMatricula').textContent = matricula;
    document.getElementById('matricula').value = matricula;

    // Foto del usuario
    if (user.photoURL) {
        const photoDiv = document.getElementById('userPhoto');
        photoDiv.innerHTML = `<img src="${user.photoURL}" alt="Foto de perfil">`;
    }

    // Datos simulados (en producción vendrían de Firebase Firestore)
    loadSimulatedExpedienteData();

    // Configurar tabs
    setupExpedienteTabs();
}

/**
 * Generar matrícula simulada
 */
function generateMatricula(uid) {
    return 'MAT-' + uid.substring(0, 8).toUpperCase();
}

/**
 * Cargar datos simulados del expediente
 */
function loadSimulatedExpedienteData() {
    // Estos datos deberían venir de Firebase Firestore
    const datosSimulados = {
        curp: 'AAAA000000HDFXXX00',
        rfc: 'AAAA000000XXX',
        telefono: '+52 (555) 000-0000',
        plantel: 'Plantel Central',
        categoria: 'Docente Titular',
        fechaIngreso: '01/09/2020',
        antiguedad: calcularAntiguedad('2020-09-01'),
        turno: 'Matutino',
        tipoContrato: 'Base'
    };

    // Llenar campos
    document.getElementById('curp').value = datosSimulados.curp;
    document.getElementById('rfc').value = datosSimulados.rfc;
    document.getElementById('telefono').value = datosSimulados.telefono;
    document.getElementById('plantel').value = datosSimulados.plantel;
    document.getElementById('categoria').value = datosSimulados.categoria;
    document.getElementById('fechaIngreso').value = datosSimulados.fechaIngreso;
    document.getElementById('antiguedad').value = datosSimulados.antiguedad;
    document.getElementById('turno').value = datosSimulados.turno;
    document.getElementById('tipoContrato').value = datosSimulados.tipoContrato;
}

/**
 * Calcular antigüedad
 */
function calcularAntiguedad(fechaIngreso) {
    const inicio = new Date(fechaIngreso);
    const ahora = new Date();
    const diff = ahora - inicio;
    const años = Math.floor(diff / (1000 * 60 * 60 * 24 * 365));
    const meses = Math.floor((diff % (1000 * 60 * 60 * 24 * 365)) / (1000 * 60 * 60 * 24 * 30));
    return `${años} años, ${meses} meses`;
}

/**
 * Configurar tabs del expediente
 */
function setupExpedienteTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.dataset.tab;

            // Remover active de todos
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            // Activar seleccionado
            btn.classList.add('active');
            document.getElementById(`tab-${targetTab}`).classList.add('active');
        });
    });
}

/**
 * Cargar datos de trámites
 */
function loadTramitesData(user) {
    // Configurar selector de vista
    setupViewSelector();

    // Configurar formulario
    setupTramiteForm();

    // Cargar trámites existentes
    loadUserTramites(user.uid);
}

/**
 * Configurar selector de vista
 */
function setupViewSelector() {
    const viewBtns = document.querySelectorAll('.view-btn');
    const viewContents = document.querySelectorAll('.view-content');

    viewBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetView = btn.dataset.view;

            viewBtns.forEach(b => b.classList.remove('active'));
            viewContents.forEach(c => c.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(`view-${targetView}`).classList.add('active');
        });
    });
}

/**
 * Configurar formulario de trámites
 */
function setupTramiteForm() {
    const form = document.getElementById('nuevoTramiteForm');
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const filesList = document.getElementById('filesList');
    let selectedFiles = [];

    // Click en área de upload
    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        handleFiles(e.dataTransfer.files);
    });

    // Selección de archivos
    fileInput.addEventListener('change', (e) => {
        handleFiles(e.target.files);
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (file.size > 5 * 1024 * 1024) {
                alert(`El archivo ${file.name} excede el tamaño máximo de 5MB`);
                return;
            }
            selectedFiles.push(file);
            addFileToList(file);
        });
    }

    function addFileToList(file) {
        const fileItem = document.createElement('div');
        fileItem.className = 'file-item';
        fileItem.innerHTML = `
            <i class="fas fa-file-${getFileIcon(file.type)}"></i>
            <span class="file-name">${file.name}</span>
            <span class="file-size">${formatFileSize(file.size)}</span>
            <button type="button" class="btn-remove-file" onclick="removeFile('${file.name}')">
                <i class="fas fa-times"></i>
            </button>
        `;
        filesList.appendChild(fileItem);
    }

    window.removeFile = function(fileName) {
        selectedFiles = selectedFiles.filter(f => f.name !== fileName);
        const fileItems = filesList.querySelectorAll('.file-item');
        fileItems.forEach(item => {
            if (item.querySelector('.file-name').textContent === fileName) {
                item.remove();
            }
        });
    };

    // Submit del formulario
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        await submitTramite(form, selectedFiles);
    });

    // Botón cancelar
    document.getElementById('cancelarBtn').addEventListener('click', () => {
        form.reset();
        selectedFiles = [];
        filesList.innerHTML = '';
    });
}

/**
 * Enviar trámite
 */
async function submitTramite(form, files) {
    const submitBtn = document.getElementById('submitTramiteBtn');
    const errorDiv = document.getElementById('tramiteError');
    const successDiv = document.getElementById('tramiteSuccess');

    try {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        const formData = {
            tipo: form.tipoTramite.value,
            asunto: form.asunto.value,
            descripcion: form.descripcion.value,
            fechaInicio: form.fechaInicio.value,
            fechaFin: form.fechaFin.value,
            prioridad: form.prioridad.value,
            userId: protectedPageUser.uid,
            userEmail: protectedPageUser.email,
            userName: protectedPageUser.displayName,
            estatus: 'enviado',
            fechaCreacion: new Date().toISOString(),
            archivos: files.map(f => f.name)
        };

        // Aquí irá la integración con Firebase Firestore
        console.log('Trámite a enviar:', formData);
        
        // Simular envío
        await new Promise(resolve => setTimeout(resolve, 2000));

        successDiv.textContent = 'Trámite enviado exitosamente. Folio: TRA-' + Date.now();
        successDiv.style.display = 'block';

        // Limpiar formulario
        form.reset();
        document.getElementById('filesList').innerHTML = '';

        // Cambiar a vista de listado después de 3 segundos
        setTimeout(() => {
            document.querySelector('[data-view="listado"]').click();
        }, 3000);

    } catch (error) {
        errorDiv.textContent = 'Error al enviar el trámite: ' + error.message;
        errorDiv.style.display = 'block';
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Trámite';
    }
}

/**
 * Cargar trámites del usuario
 */
function loadUserTramites(userId) {
    // Aquí iría la carga desde Firebase Firestore
    const tramitesSimulados = [
        {
            id: 'TRA-001',
            tipo: 'Permiso',
            asunto: 'Permiso por asuntos personales',
            estatus: 'revision',
            fecha: '2026-01-05',
            prioridad: 'normal'
        },
        {
            id: 'TRA-002',
            tipo: 'Vacaciones',
            asunto: 'Solicitud de vacaciones periodo verano',
            estatus: 'resuelto',
            fecha: '2025-12-15',
            prioridad: 'normal'
        }
    ];

    displayTramites(tramitesSimulados);
}

/**
 * Mostrar trámites
 */
function displayTramites(tramites) {
    const lista = document.getElementById('tramitesLista');
    
    if (tramites.length === 0) {
        lista.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No tienes trámites registrados</p>
            </div>
        `;
        return;
    }

    lista.innerHTML = tramites.map(tramite => `
        <div class="tramite-item" data-id="${tramite.id}">
            <div class="tramite-timeline">
                ${generateTimeline(tramite.estatus)}
            </div>
            <div class="tramite-info">
                <div class="tramite-header">
                    <h4>${tramite.asunto}</h4>
                    <span class="tramite-badge badge-${tramite.estatus}">${getEstatusText(tramite.estatus)}</span>
                </div>
                <div class="tramite-meta">
                    <span><i class="fas fa-hashtag"></i> ${tramite.id}</span>
                    <span><i class="fas fa-tag"></i> ${tramite.tipo}</span>
                    <span><i class="fas fa-calendar"></i> ${formatDate(tramite.fecha)}</span>
                </div>
                <button class="btn btn-sm btn-outline" onclick="verDetallesTramite('${tramite.id}')">
                    <i class="fas fa-eye"></i> Ver Detalles
                </button>
            </div>
        </div>
    `).join('');
}

/**
 * Generar timeline del trámite
 */
function generateTimeline(estatus) {
    const estados = ['enviado', 'revision', 'resuelto'];
    const labels = ['Enviado', 'En Revisión', 'Resuelto'];
    const currentIndex = estados.indexOf(estatus);

    return estados.map((estado, index) => {
        const isActive = index <= currentIndex;
        const isComplete = index < currentIndex;
        return `
            <div class="timeline-step ${isActive ? 'active' : ''} ${isComplete ? 'complete' : ''}">
                <div class="timeline-dot">
                    ${isComplete ? '<i class="fas fa-check"></i>' : (index + 1)}
                </div>
                <span class="timeline-label">${labels[index]}</span>
            </div>
        `;
    }).join('<div class="timeline-line"></div>');
}

/**
 * Obtener texto del estatus
 */
function getEstatusText(estatus) {
    const textos = {
        'enviado': 'Enviado',
        'revision': 'En Revisión',
        'resuelto': 'Resuelto',
        'rechazado': 'Rechazado'
    };
    return textos[estatus] || estatus;
}

/**
 * Ver detalles del trámite
 */
window.verDetallesTramite = function(tramiteId) {
    const modal = document.getElementById('tramiteModal');
    const modalBody = document.getElementById('modalBody');
    
    // Aquí cargarías los detalles completos desde Firebase
    modalBody.innerHTML = `
        <div class="tramite-detalle">
            <p><strong>Folio:</strong> ${tramiteId}</p>
            <p>Aquí irían todos los detalles del trámite...</p>
        </div>
    `;
    
    modal.style.display = 'flex';
};

// Cerrar modal
document.addEventListener('DOMContentLoaded', () => {
    const closeModal = document.getElementById('closeModal');
    if (closeModal) {
        closeModal.addEventListener('click', () => {
            document.getElementById('tramiteModal').style.display = 'none';
        });
    }
});

/**
 * Utilidades
 */
function getFileIcon(mimeType) {
    if (mimeType.includes('pdf')) return 'pdf';
    if (mimeType.includes('image')) return 'image';
    return 'alt';
}

function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-MX', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', checkAuthForProtectedPage);
