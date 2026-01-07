<?php
/**
 * Template Name: Página de Inicio
 * 
 * @package Portal_Sindical
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Portal Oficial del Sindicato</h1>
            <p>Comunicación transparente y actualizada para todos nuestros afiliados</p>
            <div class="hero-buttons">
                <a href="#comunicados" class="btn btn-primary">Ver Comunicados</a>
                <a href="#estatutos" class="btn btn-outline">Consultar Estatutos</a>
            </div>
        </div>
    </div>
</section>

<!-- Barra de Búsqueda -->
<section class="search-bar-section" style="padding: 2rem 0; background-color: white;">
    <div class="container">
        <div class="search-bar">
            <form class="search-form" role="search" method="get" action="<?php echo home_url('/'); ?>">
                <input type="search" name="s" placeholder="Buscar comunicados, estatutos..." aria-label="Buscar">
                <button type="submit"><i class="fas fa-search"></i> Buscar</button>
            </form>
        </div>
    </div>
</section>

<!-- Comunicados Recientes -->
<section id="comunicados" class="cards-section comunicados-section">
    <div class="container">
        <h2 class="section-title">Comunicados Recientes</h2>
        
        <div class="filter-tabs">
            <button class="filter-tab active" data-filter="all">Todos</button>
            <button class="filter-tab" data-filter="urgente">Urgentes</button>
            <button class="filter-tab" data-filter="importante">Importantes</button>
            <button class="filter-tab" data-filter="general">Generales</button>
        </div>
        
        <div class="cards-grid">
            <?php
            $comunicados = new WP_Query(array(
                'post_type' => 'comunicado',
                'posts_per_page' => 6,
                'orderby' => 'date',
                'order' => 'DESC'
            ));
            
            if ($comunicados->have_posts()) :
                while ($comunicados->have_posts()) : $comunicados->the_post();
                    ?>
                    <article class="card">
                        <div class="card-header">
                            <h3 title="<?php echo esc_attr(get_the_title()); ?>"><?php echo esc_html(portal_sindical_truncate_text(get_the_title(), 80)); ?></h3>
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <span><i class="far fa-calendar"></i> <?php echo portal_sindical_format_date_es(get_the_date('Y-m-d')); ?></span>
                                <span><?php echo portal_sindical_get_priority_badge(get_the_ID()); ?></span>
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
                wp_reset_postdata();
            else :
                ?>
                <p>No hay comunicados disponibles en este momento.</p>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo get_post_type_archive_link('comunicado'); ?>" class="btn btn-primary">
                Ver Todos los Comunicados
            </a>
        </div>
    </div>
</section>

<!-- Estatutos Vigentes -->
<section id="estatutos" class="estatutos-section">
    <div class="container">
        <h2 class="section-title">Estatutos Vigentes</h2>
        
        <div class="estatuto-list">
            <?php
            $estatutos = new WP_Query(array(
                'post_type' => 'estatuto',
                'posts_per_page' => 8,
                'meta_query' => array(
                    array(
                        'key' => '_estado_estatuto',
                        'value' => 'vigente',
                        'compare' => '='
                    )
                ),
                'orderby' => 'title',
                'order' => 'ASC'
            ));
            
            if ($estatutos->have_posts()) :
                while ($estatutos->have_posts()) : $estatutos->the_post();
                    $numero = get_post_meta(get_the_ID(), '_numero_articulo', true);
                    $fecha_vigencia = get_post_meta(get_the_ID(), '_fecha_vigencia', true);
                    $pdf = get_post_meta(get_the_ID(), '_archivo_estatuto_pdf', true);
                    ?>
                    <div class="estatuto-item">
                        <div class="estatuto-info">
                            <h4><?php the_title(); ?></h4>
                            <div class="estatuto-meta">
                                <?php if ($numero) : ?>
                                    <span><?php echo esc_html($numero); ?></span> |
                                <?php endif; ?>
                                <span>Vigencia: <?php echo $fecha_vigencia ? date('d/m/Y', strtotime($fecha_vigencia)) : 'N/A'; ?></span>
                                <span class="badge badge-vigente">Vigente</span>
                            </div>
                        </div>
                        <div class="estatuto-actions">
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Ver Detalles</a>
                            <?php if ($pdf) : ?>
                                <a href="<?php echo esc_url($pdf); ?>" class="btn btn-primary" target="_blank">
                                    <i class="far fa-file-pdf"></i> Descargar PDF
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p>No hay estatutos vigentes disponibles en este momento.</p>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo get_post_type_archive_link('estatuto'); ?>" class="btn btn-primary">
                Ver Todos los Estatutos
            </a>
        </div>
    </div>
</section>

<!-- Sección de Información -->
<section class="cards-section" style="background-color: white;">
    <div class="container">
        <h2 class="section-title">Servicios y Recursos</h2>
        <div class="cards-grid">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-users"></i> Afiliación</h3>
                </div>
                <div class="card-body">
                    <p>Información sobre cómo afiliarte y los beneficios de ser parte del sindicato.</p>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-secondary">Más Información</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-balance-scale"></i> Asesoría Legal</h3>
                </div>
                <div class="card-body">
                    <p>Consulta con nuestros expertos legales sobre tus derechos laborales.</p>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-secondary">Solicitar Asesoría</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-check"></i> Eventos</h3>
                </div>
                <div class="card-body">
                    <p>Mantente informado sobre asambleas, reuniones y eventos importantes.</p>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-secondary">Ver Calendario</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
