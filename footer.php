<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <!-- Columna 1: Sobre el Sindicato -->
            <div class="footer-section">
                <?php if (is_active_sidebar('footer-1')) : ?>
                    <?php dynamic_sidebar('footer-1'); ?>
                <?php else : ?>
                    <h3>Sobre Nosotros</h3>
                    <p>Sindicato comprometido con la defensa de los derechos de los trabajadores desde 1950. Trabajando por un futuro mejor para todos.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Columna 2: Enlaces Rápidos -->
            <div class="footer-section">
                <?php if (is_active_sidebar('footer-2')) : ?>
                    <?php dynamic_sidebar('footer-2'); ?>
                <?php else : ?>
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="<?php echo home_url('/comunicados'); ?>">Comunicados</a></li>
                        <li><a href="<?php echo home_url('/estatutos'); ?>">Estatutos</a></li>
                        <li><a href="<?php echo home_url('/afiliacion'); ?>">Afiliación</a></li>
                        <li><a href="<?php echo home_url('/contacto'); ?>">Contacto</a></li>
                        <li><a href="<?php echo home_url('/transparencia'); ?>">Transparencia</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            
            <!-- Columna 3: Contacto -->
            <div class="footer-section">
                <?php if (is_active_sidebar('footer-3')) : ?>
                    <?php dynamic_sidebar('footer-3'); ?>
                <?php else : ?>
                    <h3>Contacto</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Av. Principal #123, Col. Centro, Ciudad, CP 12345</li>
                        <li><i class="fas fa-phone"></i> +52 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@sindicato.org</li>
                        <li><i class="fas fa-clock"></i> Lunes a Viernes: 9:00 - 18:00</li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.</p>
            <p>Desarrollado con <i class="fas fa-heart" style="color: #DC143C;"></i> para el bienestar de los trabajadores</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
