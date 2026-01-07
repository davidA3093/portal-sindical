<?php
/**
 * Template para el archivo de comunicados
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main archive-comunicados">
    <!-- Hero Section -->
    <section class="hero-section" style="padding: 2rem 0;">
        <div class="container">
            <div class="hero-content">
                <h1>Comunicados Oficiales</h1>
                <p>Información oficial y actualizada del sindicato</p>
            </div>
        </div>
    </section>
    
    <!-- Búsqueda y Filtros -->
    <section style="background: white; padding: 2rem 0;">
        <div class="container">
            <div class="search-bar">
                <form class="search-form" role="search" method="get" action="<?php echo home_url('/'); ?>">
                    <input type="hidden" name="post_type" value="comunicado">
                    <input type="search" name="s" placeholder="Buscar comunicados..." value="<?php echo get_search_query(); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Buscar</button>
                </form>
            </div>
            
            <div class="filter-tabs">
                <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="filter-tab <?php echo !isset($_GET['prioridad']) ? 'active' : ''; ?>">Todos</a>
                <a href="?prioridad=urgente" class="filter-tab <?php echo (isset($_GET['prioridad']) && $_GET['prioridad'] == 'urgente') ? 'active' : ''; ?>">Urgentes</a>
                <a href="?prioridad=importante" class="filter-tab <?php echo (isset($_GET['prioridad']) && $_GET['prioridad'] == 'importante') ? 'active' : ''; ?>">Importantes</a>
                <a href="?prioridad=general" class="filter-tab <?php echo (isset($_GET['prioridad']) && $_GET['prioridad'] == 'general') ? 'active' : ''; ?>">Generales</a>
            </div>
        </div>
    </section>
    
    <!-- Lista de Comunicados -->
    <section style="padding: 3rem 0; background: var(--color-light);">
        <div class="container">
            <?php
            // Modificar query si hay filtro
            if (isset($_GET['prioridad'])) {
                global $wp_query;
                $args = array_merge($wp_query->query_vars, array(
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'prioridad_comunicado',
                            'field' => 'slug',
                            'terms' => sanitize_text_field($_GET['prioridad'])
                        )
                    )
                ));
                query_posts($args);
            }
            
            if (have_posts()) :
                ?>
                <div class="cards-grid">
                    <?php
                    while (have_posts()) : the_post();
                        ?>
                        <article class="card">
                            <div class="card-header">
                                <h3 title="<?php echo esc_attr(get_the_title()); ?>"><?php echo esc_html(portal_sindical_truncate_text(get_the_title(), 80)); ?></h3>
                            </div>
                            <div class="card-body">
                                <div class="card-meta">
                                    <span><i class="far fa-calendar"></i> <?php echo portal_sindical_format_date_es(get_the_date('Y-m-d')); ?></span>
                                    <?php
                                    $numero = get_post_meta(get_the_ID(), '_numero_comunicado', true);
                                    if ($numero) :
                                        ?>
                                        <span title="<?php echo esc_attr($numero); ?>"><i class="fas fa-hashtag"></i> <?php echo esc_html(portal_sindical_truncate_text($numero, 20)); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div style="margin: 1rem 0;">
                                    <?php echo portal_sindical_get_priority_badge(get_the_ID()); ?>
                                </div>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Leer más</a>
                                <?php
                                $pdf = get_post_meta(get_the_ID(), '_archivo_pdf', true);
                                if ($pdf) :
                                    ?>
                                    <a href="<?php echo esc_url($pdf); ?>" class="btn btn-outline" target="_blank">
                                        <i class="far fa-file-pdf"></i> PDF
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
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
                    <i class="fas fa-inbox" style="font-size: 4rem; color: var(--color-gray); margin-bottom: 1rem;"></i>
                    <h3>No se encontraron comunicados</h3>
                    <p>Intenta con otros criterios de búsqueda.</p>
                    <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="btn btn-primary">Ver Todos</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
