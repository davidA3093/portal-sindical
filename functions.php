<?php
/**
 * Portal Sindical Functions
 * 
 * @package Portal_Sindical
 * @version 1.0.0
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Cargar configuración personalizada si existe
if (file_exists(get_template_directory() . '/config.php')) {
    require_once get_template_directory() . '/config.php';
}

/**
 * Configuración del tema
 */
function portal_sindical_setup() {
    // Configurar idioma español de México para fechas
    setlocale(LC_TIME, 'es_MX.UTF-8', 'es_MX', 'Spanish_Mexican', 'Spanish_Mexico', 'Spanish');
    
    // Soporte para título del sitio
    add_theme_support('title-tag');
    
    // Soporte para imágenes destacadas
    add_theme_support('post-thumbnails');
    
    // Tamaños de imagen personalizados
    add_image_size('comunicado-thumb', 400, 300, true);
    add_image_size('estatuto-thumb', 800, 600, true);
    add_image_size('hero-image', 1920, 800, true);
    
    // Soporte para HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    
    // Soporte para logo personalizado
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 100,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Registrar menús de navegación
    register_nav_menus(array(
        'primary' => __('Menú Principal', 'portal-sindical'),
        'footer'  => __('Menú Footer', 'portal-sindical'),
    ));
    
    // Soporte para feeds automáticos
    add_theme_support('automatic-feed-links');
    
    // Soporte para editor de bloques
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'portal_sindical_setup');

/**
 * Registrar Custom Post Types
 */
function portal_sindical_register_post_types() {
    
    // Custom Post Type: Comunicados
    $labels_comunicados = array(
        'name'               => 'Comunicados',
        'singular_name'      => 'Comunicado',
        'menu_name'          => 'Comunicados',
        'add_new'            => 'Añadir Nuevo',
        'add_new_item'       => 'Añadir Nuevo Comunicado',
        'edit_item'          => 'Editar Comunicado',
        'new_item'           => 'Nuevo Comunicado',
        'view_item'          => 'Ver Comunicado',
        'search_items'       => 'Buscar Comunicados',
        'not_found'          => 'No se encontraron comunicados',
        'not_found_in_trash' => 'No se encontraron comunicados en la papelera',
    );
    
    $args_comunicados = array(
        'labels'              => $labels_comunicados,
        'public'              => true,
        'has_archive'         => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true, // Para Gutenberg
        'menu_icon'           => 'dashicons-megaphone',
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions'),
        'rewrite'             => array('slug' => 'comunicados'),
        'capability_type'     => 'post',
        'menu_position'       => 5,
    );
    
    register_post_type('comunicado', $args_comunicados);
    
    // Custom Post Type: Estatutos
    $labels_estatutos = array(
        'name'               => 'Estatutos',
        'singular_name'      => 'Estatuto',
        'menu_name'          => 'Estatutos',
        'add_new'            => 'Añadir Nuevo',
        'add_new_item'       => 'Añadir Nuevo Estatuto',
        'edit_item'          => 'Editar Estatuto',
        'new_item'           => 'Nuevo Estatuto',
        'view_item'          => 'Ver Estatuto',
        'search_items'       => 'Buscar Estatutos',
        'not_found'          => 'No se encontraron estatutos',
        'not_found_in_trash' => 'No se encontraron estatutos en la papelera',
    );
    
    $args_estatutos = array(
        'labels'              => $labels_estatutos,
        'public'              => true,
        'has_archive'         => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-book',
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
        'rewrite'             => array('slug' => 'estatutos'),
        'capability_type'     => 'post',
        'menu_position'       => 6,
    );
    
    register_post_type('estatuto', $args_estatutos);
}
add_action('init', 'portal_sindical_register_post_types');

/**
 * Registrar Taxonomías
 */
function portal_sindical_register_taxonomies() {
    
    // Taxonomía: Categorías de Comunicados
    $labels_cat = array(
        'name'              => 'Categorías de Comunicados',
        'singular_name'     => 'Categoría',
        'search_items'      => 'Buscar Categorías',
        'all_items'         => 'Todas las Categorías',
        'edit_item'         => 'Editar Categoría',
        'update_item'       => 'Actualizar Categoría',
        'add_new_item'      => 'Añadir Nueva Categoría',
        'new_item_name'     => 'Nuevo Nombre de Categoría',
        'menu_name'         => 'Categorías',
    );
    
    register_taxonomy('categoria_comunicado', 'comunicado', array(
        'hierarchical'      => true,
        'labels'            => $labels_cat,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'categoria-comunicado'),
    ));
    
    // Taxonomía: Tipo de Estatuto
    $labels_tipo = array(
        'name'              => 'Tipos de Estatuto',
        'singular_name'     => 'Tipo',
        'search_items'      => 'Buscar Tipos',
        'all_items'         => 'Todos los Tipos',
        'edit_item'         => 'Editar Tipo',
        'update_item'       => 'Actualizar Tipo',
        'add_new_item'      => 'Añadir Nuevo Tipo',
        'new_item_name'     => 'Nuevo Nombre de Tipo',
        'menu_name'         => 'Tipos',
    );
    
    register_taxonomy('tipo_estatuto', 'estatuto', array(
        'hierarchical'      => true,
        'labels'            => $labels_tipo,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo-estatuto'),
    ));
    
    // Taxonomía: Prioridad de Comunicado
    $labels_prioridad = array(
        'name'              => 'Prioridades',
        'singular_name'     => 'Prioridad',
        'search_items'      => 'Buscar Prioridades',
        'all_items'         => 'Todas las Prioridades',
        'edit_item'         => 'Editar Prioridad',
        'update_item'       => 'Actualizar Prioridad',
        'add_new_item'      => 'Añadir Nueva Prioridad',
        'new_item_name'     => 'Nuevo Nombre de Prioridad',
        'menu_name'         => 'Prioridades',
    );
    
    register_taxonomy('prioridad_comunicado', 'comunicado', array(
        'hierarchical'      => false,
        'labels'            => $labels_prioridad,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'prioridad'),
    ));
}
add_action('init', 'portal_sindical_register_taxonomies');

/**
 * Registrar campos personalizados (Custom Fields)
 */
function portal_sindical_register_meta_boxes() {
    
    // Meta box para Comunicados
    add_meta_box(
        'comunicado_details',
        'Detalles del Comunicado',
        'portal_sindical_comunicado_meta_box_callback',
        'comunicado',
        'normal',
        'high'
    );
    
    // Meta box para Estatutos
    add_meta_box(
        'estatuto_details',
        'Detalles del Estatuto',
        'portal_sindical_estatuto_meta_box_callback',
        'estatuto',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'portal_sindical_register_meta_boxes');

/**
 * Callback para meta box de Comunicados
 */
function portal_sindical_comunicado_meta_box_callback($post) {
    wp_nonce_field('portal_sindical_comunicado_nonce', 'comunicado_nonce');
    
    $fecha_efectiva = get_post_meta($post->ID, '_fecha_efectiva', true);
    $numero_comunicado = get_post_meta($post->ID, '_numero_comunicado', true);
    $archivo_pdf = get_post_meta($post->ID, '_archivo_pdf', true);
    ?>
    
    <p>
        <label for="numero_comunicado"><strong>Número de Comunicado:</strong></label><br>
        <input type="text" id="numero_comunicado" name="numero_comunicado" 
               value="<?php echo esc_attr($numero_comunicado); ?>" 
               class="widefat" placeholder="Ej: COM-2026-001">
    </p>
    
    <p>
        <label for="fecha_efectiva"><strong>Fecha Efectiva:</strong></label><br>
        <input type="date" id="fecha_efectiva" name="fecha_efectiva" 
               value="<?php echo esc_attr($fecha_efectiva); ?>" 
               class="widefat">
    </p>
    
    <p>
        <label for="archivo_pdf"><strong>URL del Archivo PDF:</strong></label><br>
        <input type="url" id="archivo_pdf" name="archivo_pdf" 
               value="<?php echo esc_attr($archivo_pdf); ?>" 
               class="widefat" placeholder="https://ejemplo.com/comunicado.pdf">
        <button type="button" class="button" id="upload_pdf_button">Subir PDF</button>
    </p>
    <?php
}

/**
 * Callback para meta box de Estatutos
 */
function portal_sindical_estatuto_meta_box_callback($post) {
    wp_nonce_field('portal_sindical_estatuto_nonce', 'estatuto_nonce');
    
    $fecha_vigencia = get_post_meta($post->ID, '_fecha_vigencia', true);
    $fecha_modificacion = get_post_meta($post->ID, '_fecha_modificacion', true);
    $numero_articulo = get_post_meta($post->ID, '_numero_articulo', true);
    $archivo_pdf = get_post_meta($post->ID, '_archivo_estatuto_pdf', true);
    $estado = get_post_meta($post->ID, '_estado_estatuto', true);
    ?>
    
    <p>
        <label for="numero_articulo"><strong>Número de Artículo:</strong></label><br>
        <input type="text" id="numero_articulo" name="numero_articulo" 
               value="<?php echo esc_attr($numero_articulo); ?>" 
               class="widefat" placeholder="Ej: Art. 15">
    </p>
    
    <p>
        <label for="fecha_vigencia"><strong>Fecha de Vigencia:</strong></label><br>
        <input type="date" id="fecha_vigencia" name="fecha_vigencia" 
               value="<?php echo esc_attr($fecha_vigencia); ?>" 
               class="widefat">
    </p>
    
    <p>
        <label for="fecha_modificacion"><strong>Última Modificación:</strong></label><br>
        <input type="date" id="fecha_modificacion" name="fecha_modificacion" 
               value="<?php echo esc_attr($fecha_modificacion); ?>" 
               class="widefat">
    </p>
    
    <p>
        <label for="estado_estatuto"><strong>Estado:</strong></label><br>
        <select id="estado_estatuto" name="estado_estatuto" class="widefat">
            <option value="vigente" <?php selected($estado, 'vigente'); ?>>Vigente</option>
            <option value="modificado" <?php selected($estado, 'modificado'); ?>>Modificado</option>
            <option value="derogado" <?php selected($estado, 'derogado'); ?>>Derogado</option>
        </select>
    </p>
    
    <p>
        <label for="archivo_estatuto_pdf"><strong>URL del Archivo PDF:</strong></label><br>
        <input type="url" id="archivo_estatuto_pdf" name="archivo_estatuto_pdf" 
               value="<?php echo esc_attr($archivo_pdf); ?>" 
               class="widefat" placeholder="https://ejemplo.com/estatuto.pdf">
        <button type="button" class="button" id="upload_estatuto_pdf_button">Subir PDF</button>
    </p>
    <?php
}

/**
 * Guardar meta boxes
 */
function portal_sindical_save_meta_boxes($post_id) {
    // Verificar nonce para Comunicados
    if (isset($_POST['comunicado_nonce']) && wp_verify_nonce($_POST['comunicado_nonce'], 'portal_sindical_comunicado_nonce')) {
        if (isset($_POST['numero_comunicado'])) {
            update_post_meta($post_id, '_numero_comunicado', sanitize_text_field($_POST['numero_comunicado']));
        }
        if (isset($_POST['fecha_efectiva'])) {
            update_post_meta($post_id, '_fecha_efectiva', sanitize_text_field($_POST['fecha_efectiva']));
        }
        if (isset($_POST['archivo_pdf'])) {
            update_post_meta($post_id, '_archivo_pdf', esc_url_raw($_POST['archivo_pdf']));
        }
    }
    
    // Verificar nonce para Estatutos
    if (isset($_POST['estatuto_nonce']) && wp_verify_nonce($_POST['estatuto_nonce'], 'portal_sindical_estatuto_nonce')) {
        if (isset($_POST['numero_articulo'])) {
            update_post_meta($post_id, '_numero_articulo', sanitize_text_field($_POST['numero_articulo']));
        }
        if (isset($_POST['fecha_vigencia'])) {
            update_post_meta($post_id, '_fecha_vigencia', sanitize_text_field($_POST['fecha_vigencia']));
        }
        if (isset($_POST['fecha_modificacion'])) {
            update_post_meta($post_id, '_fecha_modificacion', sanitize_text_field($_POST['fecha_modificacion']));
        }
        if (isset($_POST['estado_estatuto'])) {
            update_post_meta($post_id, '_estado_estatuto', sanitize_text_field($_POST['estado_estatuto']));
        }
        if (isset($_POST['archivo_estatuto_pdf'])) {
            update_post_meta($post_id, '_archivo_estatuto_pdf', esc_url_raw($_POST['archivo_estatuto_pdf']));
        }
    }
}
add_action('save_post', 'portal_sindical_save_meta_boxes');

/**
 * Encolar estilos y scripts
 */
function portal_sindical_enqueue_scripts() {
    // Estilos
    wp_enqueue_style('portal-sindical-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('portal-sindical-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), '1.0.0');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Open+Sans:wght@400;600&display=swap', array(), null);
    
    // Font Awesome para iconos
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Firebase SDK (solo si está habilitado en config)
    if (defined('FIREBASE_AUTH_ENABLED') && FIREBASE_AUTH_ENABLED) {
        // Firebase App (Core)
        wp_enqueue_script('firebase-app', 'https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js', array(), '9.22.0', false);
        
        // Firebase Auth
        wp_enqueue_script('firebase-auth', 'https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js', array('firebase-app'), '9.22.0', false);
        
        // Firebase Auth Handler
        wp_enqueue_script('portal-sindical-firebase', get_template_directory_uri() . '/assets/js/firebase-auth.js', array('firebase-app', 'firebase-auth'), '1.0.0', true);
        
        // Script para páginas protegidas
        wp_enqueue_script('portal-sindical-protected', get_template_directory_uri() . '/assets/js/protected-pages.js', array('firebase-app', 'firebase-auth', 'portal-sindical-firebase'), '1.0.0', true);
        
        // Pasar configuración de Firebase a JavaScript
        if (defined('FIREBASE_API_KEY')) {
            wp_localize_script('portal-sindical-firebase', 'firebaseConfig', array(
                'apiKey' => FIREBASE_API_KEY,
                'authDomain' => FIREBASE_AUTH_DOMAIN,
                'projectId' => FIREBASE_PROJECT_ID,
                'storageBucket' => FIREBASE_STORAGE_BUCKET,
                'messagingSenderId' => FIREBASE_MESSAGING_SENDER_ID,
                'appId' => FIREBASE_APP_ID,
                'measurementId' => defined('FIREBASE_MEASUREMENT_ID') ? FIREBASE_MEASUREMENT_ID : '',
                'redirectUrl' => defined('FIREBASE_REDIRECT_URL') ? FIREBASE_REDIRECT_URL : home_url('/')
            ));
        }
    }
    
    // Scripts
    wp_enqueue_script('portal-sindical-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Script de accesibilidad
    wp_enqueue_script('portal-sindical-accessibility', get_template_directory_uri() . '/assets/js/accessibility.js', array(), '1.0.0', true);
    
    // Pasar datos a JavaScript
    wp_localize_script('portal-sindical-main', 'portalSindical', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('portal_sindical_nonce')
    ));
    
    // Script para media uploader en admin
    if (is_admin()) {
        wp_enqueue_media();
        wp_enqueue_script('portal-sindical-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'portal_sindical_enqueue_scripts');

/**
 * Registrar widgets
 */
function portal_sindical_widgets_init() {
    register_sidebar(array(
        'name'          => 'Sidebar Principal',
        'id'            => 'sidebar-1',
        'description'   => 'Área de widgets para la barra lateral',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'Footer Widget 1',
        'id'            => 'footer-1',
        'description'   => 'Primera columna del footer',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'Footer Widget 2',
        'id'            => 'footer-2',
        'description'   => 'Segunda columna del footer',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => 'Footer Widget 3',
        'id'            => 'footer-3',
        'description'   => 'Tercera columna del footer',
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'portal_sindical_widgets_init');

/**
 * Función auxiliar para obtener badge de prioridad
 */
function portal_sindical_get_priority_badge($post_id) {
    $terms = get_the_terms($post_id, 'prioridad_comunicado');
    if ($terms && !is_wp_error($terms)) {
        $term = array_shift($terms);
        $class = 'badge-info';
        
        if (strtolower($term->name) == 'urgente') {
            $class = 'badge-urgent';
        } elseif (strtolower($term->name) == 'importante') {
            $class = 'badge-important';
        }
        
        return '<span class="badge ' . esc_attr($class) . '">' . esc_html($term->name) . '</span>';
    }
    return '';
}

/**
 * Función para buscar comunicados y estatutos
 */
function portal_sindical_search_content() {
    check_ajax_referer('portal_sindical_nonce', 'nonce');
    
    $search_query = sanitize_text_field($_POST['query']);
    $post_type = sanitize_text_field($_POST['type']);
    
    $args = array(
        'post_type' => $post_type,
        's' => $search_query,
        'posts_per_page' => 10,
    );
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template-parts/content', $post_type);
        }
    } else {
        echo '<p>No se encontraron resultados.</p>';
    }
    
    $output = ob_get_clean();
    wp_reset_postdata();
    
    wp_send_json_success($output);
}
add_action('wp_ajax_search_content', 'portal_sindical_search_content');
add_action('wp_ajax_nopriv_search_content', 'portal_sindical_search_content');

/**
 * Formatear fechas en español
 */
function portal_sindical_format_date_es($date) {
    if (empty($date)) {
        return '';
    }
    
    // Convertir la fecha a timestamp
    $timestamp = strtotime($date);
    if (!$timestamp) {
        return $date; // Si no se puede convertir, devolver la fecha original
    }
    
    // Nombres de meses en español
    $meses = array(
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    );
    
    $dia = date('j', $timestamp);
    $mes = $meses[(int)date('n', $timestamp)];
    $año = date('Y', $timestamp);
    
    return "$dia de $mes de $año";
}

/**
 * Truncar texto y agregar puntos suspensivos
 */
function portal_sindical_truncate_text($text, $max_length = 50, $append = '...') {
    if (mb_strlen($text) <= $max_length) {
        return $text;
    }
    return mb_substr($text, 0, $max_length) . $append;
}

/**
 * Modificar el excerpt length
 */
function portal_sindical_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'portal_sindical_excerpt_length');

/**
 * Modificar el excerpt more
 */
function portal_sindical_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'portal_sindical_excerpt_more');

/**
 * Agregar columnas personalizadas en el admin
 */
function portal_sindical_custom_columns($columns) {
    $columns['numero'] = 'Número';
    $columns['fecha_efectiva'] = 'Fecha Efectiva';
    $columns['pdf'] = 'PDF';
    return $columns;
}
add_filter('manage_comunicado_posts_columns', 'portal_sindical_custom_columns');

function portal_sindical_custom_column_content($column, $post_id) {
    switch ($column) {
        case 'numero':
            echo get_post_meta($post_id, '_numero_comunicado', true);
            break;
        case 'fecha_efectiva':
            echo get_post_meta($post_id, '_fecha_efectiva', true);
            break;
        case 'pdf':
            $pdf = get_post_meta($post_id, '_archivo_pdf', true);
            if ($pdf) {
                echo '<a href="' . esc_url($pdf) . '" target="_blank">Ver PDF</a>';
            }
            break;
    }
}
add_action('manage_comunicado_posts_custom_column', 'portal_sindical_custom_column_content', 10, 2);

/**
 * Agregar estilos al panel de administración
 */
function portal_sindical_admin_styles() {
    echo '<style>
        .column-numero, .column-fecha_efectiva { width: 15%; }
        .column-pdf { width: 10%; }
    </style>';
}
add_action('admin_head', 'portal_sindical_admin_styles');

/**
 * Crear página de login automáticamente
 */
function portal_sindical_create_login_page() {
    // Verificar si Firebase está habilitado
    if (!defined('FIREBASE_AUTH_ENABLED') || !FIREBASE_AUTH_ENABLED) {
        return;
    }
    
    // Buscar si ya existe una página con el template de login
    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-login.php'
    ));
    
    // Si no existe, crear la página
    if (empty($pages)) {
        $page_id = wp_insert_post(array(
            'post_title'    => 'Login',
            'post_content'  => '',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => 'login'
        ));
        
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-login.php');
        }
    }
}
add_action('after_switch_theme', 'portal_sindical_create_login_page');

/**
 * Redirigir wp-login.php a la página de login personalizada (solo para front-end)
 * NOTA: Esta función está deshabilitada temporalmente para evitar bucles
 */
function portal_sindical_redirect_to_custom_login() {
    return; // Deshabilitado temporalmente
    
    // Solo si Firebase está habilitado
    if (!defined('FIREBASE_AUTH_ENABLED') || !FIREBASE_AUTH_ENABLED) {
        return;
    }
    
    // Solo si estamos en wp-login.php
    global $pagenow;
    if ($pagenow !== 'wp-login.php') {
        return;
    }
    
    // Permitir logout
    if (isset($_GET['action']) && $_GET['action'] === 'logout') {
        return;
    }
    
    // Permitir reseteo de contraseña desde el admin
    if (isset($_GET['action']) && $_GET['action'] === 'lostpassword') {
        return;
    }
    
    // Permitir acciones de registro desde el admin
    if (isset($_GET['action']) && $_GET['action'] === 'register') {
        return;
    }
    
    // Obtener la página de login personalizada
    $login_page = home_url('/login/');
    
    // Solo redirigir si no estamos ya en la página de login
    if ($_SERVER['REQUEST_URI'] !== '/login/') {
        wp_safe_redirect($login_page);
        exit;
    }
}
// add_action('login_init', 'portal_sindical_redirect_to_custom_login'); // Deshabilitado temporalmente

/**
 * Redirigir la URL de registro de WordPress
 */
function portal_sindical_redirect_registration() {
    if (!defined('FIREBASE_AUTH_ENABLED') || !FIREBASE_AUTH_ENABLED) {
        return home_url('/wp-login.php?action=register');
    }
    return home_url('/login/');
}
add_filter('register_url', 'portal_sindical_redirect_registration');

/**
 * Redirigir la URL de recuperación de contraseña
 */
function portal_sindical_redirect_password_reset() {
    if (!defined('FIREBASE_AUTH_ENABLED') || !FIREBASE_AUTH_ENABLED) {
        return home_url('/wp-login.php?action=lostpassword');
    }
    return home_url('/login/');
}
add_filter('lostpassword_url', 'portal_sindical_redirect_password_reset');
