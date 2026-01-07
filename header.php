<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <!-- Barra superior con información de contacto -->
    <div class="header-top">
        <div class="container">
            <div class="header-contact">
                <span><i class="fas fa-phone"></i> +52 (555) 123-4567</span>
                <span><i class="fas fa-envelope"></i> contacto@sindicato.org</span>
                <span><i class="fas fa-clock"></i> Lun-Vie: 9:00 - 18:00</span>
            </div>
        </div>
    </div>
    
    <!-- Header principal con logo y navegación -->
    <div class="header-main">
        <div class="container">
            <div class="header-content">
                <div class="site-logo">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" 
                             alt="<?php bloginfo('name'); ?>" 
                             onerror="this.style.display='none'">
                        <?php
                    }
                    ?>
                    <div>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php bloginfo('name'); ?>
                            </a>
                        </h1>
                        <?php
                        $description = get_bloginfo('description', 'display');
                        if ($description || is_customize_preview()) :
                            ?>
                            <p class="site-description"><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <nav class="site-navigation">
                    <button class="menu-toggle" aria-label="Menú de navegación">
                        <i class="fas fa-bars"></i>
                    </button>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'main-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ));
                    ?>
                    <div class="user-menu">
                        <a href="<?php echo home_url('/login'); ?>" class="login-btn" id="userLoginBtn">
                            <i class="fas fa-user-circle"></i>
                            <span class="login-text">Iniciar Sesión</span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
