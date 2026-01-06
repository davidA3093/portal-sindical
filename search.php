<?php
/**
 * Template para la página de búsqueda
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main search-results">
    <!-- Hero Section -->
    <section class="hero-section" style="padding: 2rem 0;">
        <div class="container">
            <div class="hero-content">
                <h1>Resultados de Búsqueda</h1>
                <p>Buscando: "<?php echo get_search_query(); ?>"</p>
            </div>
        </div>
    </section>
    
    <!-- Resultados -->
    <section style="padding: 3rem 0; background: var(--color-light);">
        <div class="container">
            <?php if (have_posts()) : ?>
                
                <p style="margin-bottom: 2rem; font-size: 1.1rem;">
                    Se encontraron <strong><?php echo $wp_query->found_posts; ?></strong> resultados
                </p>
                
                <div class="cards-grid">
                    <?php
                    while (have_posts()) : the_post();
                        $post_type = get_post_type();
                        ?>
                        <article class="card">
                            <div class="card-header">
                                <h3><?php the_title(); ?></h3>
                                <span class="badge badge-info"><?php echo $post_type == 'comunicado' ? 'Comunicado' : ($post_type == 'estatuto' ? 'Estatuto' : 'Página'); ?></span>
                            </div>
                            <div class="card-body">
                                <div class="card-meta">
                                    <span><i class="far fa-calendar"></i> <?php echo get_the_date('d/m/Y'); ?></span>
                                </div>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Ver más</a>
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
                    <i class="fas fa-search" style="font-size: 4rem; color: var(--color-gray); margin-bottom: 1rem;"></i>
                    <h3>No se encontraron resultados</h3>
                    <p>No se encontraron resultados para "<?php echo get_search_query(); ?>"</p>
                    <p>Intenta con otras palabras clave o navega por las categorías.</p>
                    
                    <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="btn btn-primary">Ver Comunicados</a>
                        <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="btn btn-secondary">Ver Estatutos</a>
                        <a href="<?php echo home_url('/'); ?>" class="btn btn-outline">Ir al Inicio</a>
                    </div>
                </div>
                
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
