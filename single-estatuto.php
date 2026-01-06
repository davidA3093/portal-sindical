<?php
/**
 * Template para mostrar estatutos individuales
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main single-estatuto">
    <div class="container" style="padding: 3rem 0;">
        <?php
        while (have_posts()) : the_post();
            $numero = get_post_meta(get_the_ID(), '_numero_articulo', true);
            $fecha_vigencia = get_post_meta(get_the_ID(), '_fecha_vigencia', true);
            $fecha_modificacion = get_post_meta(get_the_ID(), '_fecha_modificacion', true);
            $estado = get_post_meta(get_the_ID(), '_estado_estatuto', true);
            $pdf = get_post_meta(get_the_ID(), '_archivo_estatuto_pdf', true);
            ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-content'); ?>>
                <!-- Encabezado del Estatuto -->
                <header class="entry-header" style="background: linear-gradient(135deg, var(--color-primary) 0%, #005099 100%); color: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <?php if ($numero) : ?>
                                <p style="margin: 0; opacity: 0.9; font-size: 0.875rem;"><?php echo esc_html($numero); ?></p>
                            <?php endif; ?>
                            <h1 style="color: white; margin: 0.5rem 0; word-wrap: break-word; overflow-wrap: break-word;"><?php the_title(); ?></h1>
                        </div>
                        <div>
                            <?php
                            $badge_class = 'badge-vigente';
                            $estado_texto = 'Vigente';
                            
                            if ($estado == 'modificado') {
                                $badge_class = 'badge-important';
                                $estado_texto = 'Modificado';
                            } elseif ($estado == 'derogado') {
                                $badge_class = 'badge-urgent';
                                $estado_texto = 'Derogado';
                            }
                            ?>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo $estado_texto; ?></span>
                        </div>
                    </div>
                </header>
                
                <!-- Información del Estatuto -->
                <div style="background: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <?php if ($fecha_vigencia) : ?>
                        <div>
                            <strong style="color: var(--color-gray);">Fecha de Vigencia:</strong><br>
                            <span><?php echo portal_sindical_format_date_es($fecha_vigencia); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($fecha_modificacion) : ?>
                        <div>
                            <strong style="color: var(--color-gray);">Última Modificación:</strong><br>
                            <span><?php echo portal_sindical_format_date_es($fecha_modificacion); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <strong style="color: var(--color-gray);">Publicado:</strong><br>
                        <span><?php echo portal_sindical_format_date_es(get_the_date('Y-m-d')); ?></span>
                    </div>
                    
                    <?php
                    $tipos = get_the_terms(get_the_ID(), 'tipo_estatuto');
                    if ($tipos && !is_wp_error($tipos)) :
                        ?>
                        <div>
                            <strong style="color: var(--color-gray);">Tipo:</strong><br>
                            <?php
                            foreach ($tipos as $tipo) {
                                echo '<span class="badge badge-info">' . esc_html($tipo->name) . '</span> ';
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Contenido del Estatuto -->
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
                        <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver a Estatutos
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
