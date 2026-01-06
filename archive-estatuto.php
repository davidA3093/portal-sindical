<?php
/**
 * Template para el archivo de estatutos
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main archive-estatutos">
    <!-- Hero Section -->
    <section class="hero-section" style="padding: 2rem 0;">
        <div class="container">
            <div class="hero-content">
                <h1>Estatutos del Sindicato</h1>
                <p>Marco normativo completo y actualizado</p>
            </div>
        </div>
    </section>
    
    <!-- Búsqueda y Filtros -->
    <section style="background: white; padding: 2rem 0;">
        <div class="container">
            <div class="search-bar">
                <form class="search-form" role="search" method="get" action="<?php echo home_url('/'); ?>">
                    <input type="hidden" name="post_type" value="estatuto">
                    <input type="search" name="s" placeholder="Buscar estatutos..." value="<?php echo get_search_query(); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Buscar</button>
                </form>
            </div>
            
            <div class="filter-tabs">
                <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="filter-tab <?php echo !isset($_GET['estado']) ? 'active' : ''; ?>">Todos</a>
                <a href="?estado=vigente" class="filter-tab <?php echo (isset($_GET['estado']) && $_GET['estado'] == 'vigente') ? 'active' : ''; ?>">Vigentes</a>
                <a href="?estado=modificado" class="filter-tab <?php echo (isset($_GET['estado']) && $_GET['estado'] == 'modificado') ? 'active' : ''; ?>">Modificados</a>
            </div>
        </div>
    </section>
    
    <!-- Lista de Estatutos -->
    <section style="padding: 3rem 0; background: var(--color-light);">
        <div class="container">
            <?php
            // Modificar query si hay filtro
            if (isset($_GET['estado'])) {
                global $wp_query;
                $args = array_merge($wp_query->query_vars, array(
                    'meta_query' => array(
                        array(
                            'key' => '_estado_estatuto',
                            'value' => sanitize_text_field($_GET['estado']),
                            'compare' => '='
                        )
                    )
                ));
                query_posts($args);
            }
            
            if (have_posts()) :
                ?>
                <div class="estatuto-list">
                    <?php
                    while (have_posts()) : the_post();
                        $numero = get_post_meta(get_the_ID(), '_numero_articulo', true);
                        $fecha_vigencia = get_post_meta(get_the_ID(), '_fecha_vigencia', true);
                        $estado = get_post_meta(get_the_ID(), '_estado_estatuto', true);
                        $pdf = get_post_meta(get_the_ID(), '_archivo_estatuto_pdf', true);
                        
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
                        <div class="estatuto-item">
                            <div class="estatuto-info">
                                <h4><?php the_title(); ?></h4>
                                <div class="estatuto-meta">
                                    <?php if ($numero) : ?>
                                        <span><?php echo esc_html($numero); ?></span> |
                                    <?php endif; ?>
                                    <span>Vigencia: <?php echo $fecha_vigencia ? portal_sindical_format_date_es($fecha_vigencia) : 'N/A'; ?></span>
                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $estado_texto; ?></span>
                                </div>
                                <p style="margin-top: 0.5rem; color: var(--color-gray);">
                                    <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                                </p>
                            </div>
                            <div class="estatuto-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Ver Detalles</a>
                                <?php if ($pdf) : ?>
                                    <a href="<?php echo esc_url($pdf); ?>" class="btn btn-primary" target="_blank">
                                        <i class="far fa-file-pdf"></i> PDF
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    ?>
                </div>
                
                <!-- Paginación -->
                <div class="pagination">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '<i class="fas fa-chevron-left"></i>',
                        'next_text' => '<i class="fas fa-chevron-right"></i>',
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                <div style="text-align: center; padding: 3rem; background: white; border-radius: 8px;">
                    <i class="fas fa-book" style="font-size: 4rem; color: var(--color-gray); margin-bottom: 1rem;"></i>
                    <h3>No se encontraron estatutos</h3>
                    <p>Intenta con otros criterios de búsqueda.</p>
                    <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="btn btn-primary">Ver Todos</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
