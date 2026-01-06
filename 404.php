<?php
/**
 * Template para páginas 404
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<main class="site-main error-404">
    <section style="padding: 4rem 0; text-align: center;">
        <div class="container">
            <div style="max-width: 600px; margin: 0 auto;">
                <div style="font-size: 8rem; color: var(--color-primary); font-weight: bold; line-height: 1;">
                    404
                </div>
                
                <h1 style="margin: 2rem 0 1rem;">Página No Encontrada</h1>
                
                <p style="font-size: 1.2rem; color: var(--color-gray); margin-bottom: 2rem;">
                    Lo sentimos, la página que buscas no existe o ha sido movida.
                </p>
                
                <!-- Búsqueda -->
                <div class="search-bar" style="margin: 3rem auto;">
                    <form class="search-form" role="search" method="get" action="<?php echo home_url('/'); ?>">
                        <input type="search" name="s" placeholder="¿Qué estás buscando?" aria-label="Buscar">
                        <button type="submit"><i class="fas fa-search"></i> Buscar</button>
                    </form>
                </div>
                
                <!-- Enlaces útiles -->
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 3rem;">
                    <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">
                        <i class="fas fa-home"></i> Ir al Inicio
                    </a>
                    <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="btn btn-secondary">
                        <i class="fas fa-megaphone"></i> Comunicados
                    </a>
                    <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="btn btn-secondary">
                        <i class="fas fa-book"></i> Estatutos
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Enlaces recientes -->
    <section style="padding: 3rem 0; background: var(--color-light);">
        <div class="container">
            <h2 class="section-title">Comunicados Recientes</h2>
            
            <div class="cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                <?php
                $recent_comunicados = new WP_Query(array(
                    'post_type' => 'comunicado',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));
                
                if ($recent_comunicados->have_posts()) :
                    while ($recent_comunicados->have_posts()) : $recent_comunicados->the_post();
                        ?>
                        <article class="card">
                            <div class="card-header">
                                <h3><?php the_title(); ?></h3>
                            </div>
                            <div class="card-body">
                                <div class="card-meta">
                                    <span><i class="far fa-calendar"></i> <?php echo get_the_date('d/m/Y'); ?></span>
                                </div>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Leer más</a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
