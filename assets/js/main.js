/**
 * Portal Sindical - JavaScript Principal
 * 
 * @package Portal_Sindical
 * @version 1.0.0
 */

(function($) {
    'use strict';
    
    // Variables globales
    let lastScrollTop = 0;
    
    /**
     * Inicialización cuando el DOM está listo
     */
    $(document).ready(function() {
        initMobileMenu();
        initSearchFunctionality();
        initFilterTabs();
        initSmoothScroll();
        initBackToTop();
        initLazyLoading();
        initPrintStyles();
    });
    
    /**
     * Menú móvil
     */
    function initMobileMenu() {
        $('.menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.main-menu').toggleClass('active');
            $('body').toggleClass('menu-open');
            
            // Cambiar icono
            const icon = $(this).find('i');
            if (icon.hasClass('fa-bars')) {
                icon.removeClass('fa-bars').addClass('fa-times');
            } else {
                icon.removeClass('fa-times').addClass('fa-bars');
            }
        });
        
        // Cerrar menú al hacer clic fuera
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.site-navigation').length) {
                $('.menu-toggle').removeClass('active');
                $('.main-menu').removeClass('active');
                $('body').removeClass('menu-open');
                $('.menu-toggle i').removeClass('fa-times').addClass('fa-bars');
            }
        });
        
        // Cerrar menú al hacer clic en un enlace
        $('.main-menu a').on('click', function() {
            if ($(window).width() < 768) {
                $('.menu-toggle').removeClass('active');
                $('.main-menu').removeClass('active');
                $('body').removeClass('menu-open');
                $('.menu-toggle i').removeClass('fa-times').addClass('fa-bars');
            }
        });
    }
    
    /**
     * Funcionalidad de búsqueda AJAX
     */
    function initSearchFunctionality() {
        let searchTimeout;
        
        $('.search-form input[type="search"]').on('keyup', function() {
            const $input = $(this);
            const query = $input.val();
            
            clearTimeout(searchTimeout);
            
            if (query.length >= 3) {
                searchTimeout = setTimeout(function() {
                    performSearch(query);
                }, 500);
            }
        });
    }
    
    /**
     * Realizar búsqueda AJAX
     */
    function performSearch(query) {
        const postType = $('input[name="post_type"]').val() || 'post';
        
        $.ajax({
            url: portalSindical.ajaxurl,
            type: 'POST',
            data: {
                action: 'search_content',
                query: query,
                type: postType,
                nonce: portalSindical.nonce
            },
            beforeSend: function() {
                showLoadingSpinner();
            },
            success: function(response) {
                if (response.success) {
                    updateSearchResults(response.data);
                }
            },
            error: function() {
                showNotification('Error al realizar la búsqueda', 'error');
            },
            complete: function() {
                hideLoadingSpinner();
            }
        });
    }
    
    /**
     * Actualizar resultados de búsqueda
     */
    function updateSearchResults(html) {
        $('.cards-grid').fadeOut(300, function() {
            $(this).html(html).fadeIn(300);
        });
    }
    
    /**
     * Tabs de filtrado
     */
    function initFilterTabs() {
        $('.filter-tab').on('click', function(e) {
            if ($(this).is('button')) {
                e.preventDefault();
                
                const filter = $(this).data('filter');
                
                // Actualizar clase activa
                $('.filter-tab').removeClass('active');
                $(this).addClass('active');
                
                // Filtrar elementos
                if (filter === 'all') {
                    $('.card').fadeIn(300);
                } else {
                    $('.card').fadeOut(300);
                    $('.card[data-filter="' + filter + '"]').fadeIn(300);
                }
            }
        });
    }
    
    /**
     * Scroll suave
     */
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            
            if (target.length) {
                e.preventDefault();
                
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 800, 'swing');
            }
        });
    }
    
    /**
     * Botón "Volver arriba"
     */
    function initBackToTop() {
        // Crear botón si no existe
        if (!$('#back-to-top').length) {
            $('body').append('<button id="back-to-top" class="btn btn-primary" style="position: fixed; bottom: 2rem; right: 2rem; z-index: 999; display: none; width: 50px; height: 50px; border-radius: 50%; padding: 0;"><i class="fas fa-arrow-up"></i></button>');
        }
        
        // Mostrar/ocultar según scroll
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                $('#back-to-top').fadeIn();
            } else {
                $('#back-to-top').fadeOut();
            }
        });
        
        // Acción al hacer clic
        $('#back-to-top').on('click', function() {
            $('html, body').animate({ scrollTop: 0 }, 800);
            return false;
        });
    }
    
    /**
     * Lazy loading de imágenes
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img.lazy').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
    }
    
    /**
     * Estilos de impresión
     */
    function initPrintStyles() {
        window.addEventListener('beforeprint', function() {
            // Ocultar elementos innecesarios antes de imprimir
            $('.site-header, .site-footer, .btn, .filter-tabs, .search-bar').hide();
        });
        
        window.addEventListener('afterprint', function() {
            // Restaurar elementos después de imprimir
            $('.site-header, .site-footer, .btn, .filter-tabs, .search-bar').show();
        });
    }
    
    /**
     * Mostrar spinner de carga
     */
    function showLoadingSpinner() {
        if (!$('#loading-spinner').length) {
            $('body').append('<div id="loading-spinner" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9999;"><i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: var(--color-primary);"></i></div>');
            $('body').append('<div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9998;"></div>');
        }
    }
    
    /**
     * Ocultar spinner de carga
     */
    function hideLoadingSpinner() {
        $('#loading-spinner, #loading-overlay').remove();
    }
    
    /**
     * Mostrar notificación
     */
    function showNotification(message, type = 'info') {
        const notificationClass = type === 'error' ? 'badge-urgent' : 'badge-info';
        const notification = $('<div class="notification ' + notificationClass + '" style="position: fixed; top: 2rem; right: 2rem; z-index: 9999; padding: 1rem 1.5rem; border-radius: 4px; box-shadow: var(--shadow-lg);">' + message + '</div>');
        
        $('body').append(notification);
        
        setTimeout(function() {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
    
    /**
     * Header sticky al hacer scroll
     */
    $(window).on('scroll', function() {
        const st = $(this).scrollTop();
        
        if (st > lastScrollTop && st > 200) {
            // Scroll hacia abajo
            $('.site-header').addClass('header-hidden');
        } else {
            // Scroll hacia arriba
            $('.site-header').removeClass('header-hidden');
        }
        
        lastScrollTop = st;
    });
    
    /**
     * Animaciones al hacer scroll
     */
    function initScrollAnimations() {
        if ('IntersectionObserver' in window) {
            const animateObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, {
                threshold: 0.1
            });
            
            document.querySelectorAll('.card, .estatuto-item').forEach(function(el) {
                animateObserver.observe(el);
            });
        }
    }
    
    // Inicializar animaciones
    initScrollAnimations();
    
    /**
     * Validación de formularios
     */
    $('form').on('submit', function(e) {
        const $form = $(this);
        let isValid = true;
        
        // Validar campos requeridos
        $form.find('[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('error');
                
                if (!$(this).next('.error-message').length) {
                    $(this).after('<span class="error-message" style="color: var(--color-secondary); font-size: 0.875rem;">Este campo es requerido</span>');
                }
            } else {
                $(this).removeClass('error');
                $(this).next('.error-message').remove();
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showNotification('Por favor, completa todos los campos requeridos', 'error');
        }
    });
    
    /**
     * Manejo de enlaces externos
     */
    $('a[href^="http"]').not('[href*="' + window.location.hostname + '"]').attr({
        target: '_blank',
        rel: 'noopener noreferrer'
    });
    
    /**
     * Copiar al portapapeles
     */
    $('.copy-to-clipboard').on('click', function() {
        const text = $(this).data('text');
        
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(function() {
                showNotification('Copiado al portapapeles', 'info');
            });
        }
    });
    
    /**
     * Prevenir doble clic en botones de envío
     */
    $('form').on('submit', function() {
        $(this).find('button[type="submit"]').prop('disabled', true);
        
        setTimeout(function() {
            $('button[type="submit"]').prop('disabled', false);
        }, 3000);
    });
    
})(jQuery);

/**
 * Estilos adicionales para header sticky
 */
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        .site-header {
            transition: transform 0.3s ease;
        }
        .site-header.header-hidden {
            transform: translateY(-100%);
        }
        .card, .estatuto-item {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .card.animate-in, .estatuto-item.animate-in {
            opacity: 1;
            transform: translateY(0);
        }
    `;
    document.head.appendChild(style);
});
