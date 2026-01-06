<?php
/**
 * Template para mostrar comunicados individuales
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main single-comunicado">
    <div class="container" style="padding: 3rem 0;">
        <?php
        while (have_posts()) : the_post();
            $numero = get_post_meta(get_the_ID(), '_numero_comunicado', true);
            $fecha_efectiva = get_post_meta(get_the_ID(), '_fecha_efectiva', true);
            $pdf = get_post_meta(get_the_ID(), '_archivo_pdf', true);
            ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-content'); ?>>
                <!-- Encabezado del Comunicado -->
                <header class="entry-header" style="background: linear-gradient(135deg, var(--color-primary) 0%, #005099 100%); color: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <?php if ($numero) : ?>
                                <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;">Comunicado No. <?php echo esc_html($numero); ?></p>
                            <?php endif; ?>
                            <h1 style="color: white; margin: 0.5rem 0; word-wrap: break-word; overflow-wrap: break-word;"><?php the_title(); ?></h1>
                            <div style="display: flex; gap: 1rem; margin-top: 1rem; flex-wrap: wrap;">
                                <span><i class="far fa-calendar"></i> <?php echo portal_sindical_format_date_es(get_the_date('Y-m-d')); ?></span>
                                <?php if ($fecha_efectiva) : ?>
                                    <span><i class="fas fa-calendar-check"></i> Efectivo: <?php echo portal_sindical_format_date_es($fecha_efectiva); ?></span>
                                <?php endif; ?>
                                <span><i class="far fa-user"></i> <?php the_author(); ?></span>
                            </div>
                        </div>
                        <div>
                            <?php echo portal_sindical_get_priority_badge(get_the_ID()); ?>
                        </div>
                    </div>
                </header>
                
                <!-- Categorías -->
                <?php
                $categorias = get_the_terms(get_the_ID(), 'categoria_comunicado');
                if ($categorias && !is_wp_error($categorias)) :
                    ?>
                    <div style="margin-bottom: 2rem;">
                        <strong>Categorías:</strong>
                        <?php
                        foreach ($categorias as $categoria) {
                            echo '<span class="badge badge-info" style="margin-left: 0.5rem;">' . esc_html($categoria->name) . '</span>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <!-- Contenido del Comunicado -->
                <div class="entry-content" style="background: white; padding: 2rem; border-radius: 8px; line-height: 1.8; font-size: 1.1rem;">
                    <?php the_content(); ?>
                </div>
                
                <!-- Acciones -->
                <div style="margin-top: 2rem; padding: 1.5rem; background: white; border-radius: 8px; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: space-between; align-items: center;">
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <?php if ($pdf) : ?>
                            <a href="<?php echo esc_url($pdf); ?>" class="btn btn-primary" target="_blank">
                                <i class="far fa-file-pdf"></i> Descargar PDF
                            </a>
                        <?php endif; ?>
                        <button onclick="window.print()" class="btn btn-secondary">
                            <i class="fas fa-print"></i> Imprimir
                        </button>
                        <button onclick="navigator.share ? navigator.share({title: '<?php echo esc_js(get_the_title()); ?>', url: '<?php echo get_permalink(); ?>'}) : alert('Compartir no disponible')" class="btn btn-outline">
                            <i class="fas fa-share-alt"></i> Compartir
                        </button>
                    </div>
                    
                    <div>
                        <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Comunicados
                        </a>
                    </div>
                </div>
            </article>
            
            <!-- Navegación entre posts -->
            <nav class="post-navigation" style="margin-top: 3rem; padding: 1.5rem; background: white; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    
                    <?php if ($prev_post) : ?>
                        <div style="flex: 1;">
                            <p style="margin: 0; font-size: 0.875rem; color: var(--color-gray);">Anterior</p>
                            <a href="<?php echo get_permalink($prev_post); ?>" style="font-weight: 600;">
                                <i class="fas fa-chevron-left"></i> <?php echo wp_trim_words($prev_post->post_title, 8); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($next_post) : ?>
                        <div style="flex: 1; text-align: right;">
                            <p style="margin: 0; font-size: 0.875rem; color: var(--color-gray);">Siguiente</p>
                            <a href="<?php echo get_permalink($next_post); ?>" style="font-weight: 600;">
                                <?php echo wp_trim_words($next_post->post_title, 8); ?> <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </nav>
            
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
