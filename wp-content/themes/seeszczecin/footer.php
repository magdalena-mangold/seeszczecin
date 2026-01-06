<?php
/**
 * Theme Footer
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */
?>

<footer class="site-footer" id="site-footer">
    <div class="container">
        
        <div class="site-footer__main">
            
            <?php // Footer branding ?>
            <div class="site-footer__brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-footer__logo" rel="home">
                    <span class="site-footer__logo-text">
                        <span class="site-footer__logo-see">See</span><span class="site-footer__logo-szczecin">Szczecin</span>
                    </span>
                </a>
                <p class="site-footer__tagline">
                    <?php esc_html_e('Twój przewodnik po Szczecinie', 'seeszczecin'); ?>
                </p>
                
                <?php // Social links ?>
                <div class="site-footer__social">
                    <a href="#" class="site-footer__social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="site-footer__social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="#" class="site-footer__social-link" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#fff"/></svg>
                    </a>
                </div>
            </div>

            <?php // Footer widgets/columns ?>
            <div class="site-footer__columns">
                
                <?php if (is_active_sidebar('footer-1')) : ?>
                    <div class="site-footer__column">
                        <?php dynamic_sidebar('footer-1'); ?>
                    </div>
                <?php else : ?>
                    <div class="site-footer__column">
                        <h4 class="widget__title"><?php esc_html_e('Odkrywaj', 'seeszczecin'); ?></h4>
                        <ul class="site-footer__links">
                            <li><a href="<?php echo esc_url(home_url('/atrakcje')); ?>"><?php esc_html_e('Atrakcje', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/blog')); ?>"><?php esc_html_e('Blog', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/informator')); ?>"><?php esc_html_e('Informator Turysty', 'seeszczecin'); ?></a></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (is_active_sidebar('footer-2')) : ?>
                    <div class="site-footer__column">
                        <?php dynamic_sidebar('footer-2'); ?>
                    </div>
                <?php else : ?>
                    <div class="site-footer__column">
                        <h4 class="widget__title"><?php esc_html_e('Usługi', 'seeszczecin'); ?></h4>
                        <ul class="site-footer__links">
                            <li><a href="<?php echo esc_url(home_url('/noclegi')); ?>"><?php esc_html_e('Noclegi', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/wycieczki')); ?>"><?php esc_html_e('Wycieczki', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/rowery')); ?>"><?php esc_html_e('Rowery', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/karaoke')); ?>"><?php esc_html_e('Karaoke', 'seeszczecin'); ?></a></li>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (is_active_sidebar('footer-3')) : ?>
                    <div class="site-footer__column">
                        <?php dynamic_sidebar('footer-3'); ?>
                    </div>
                <?php else : ?>
                    <div class="site-footer__column">
                        <h4 class="widget__title"><?php esc_html_e('Kontakt', 'seeszczecin'); ?></h4>
                        <ul class="site-footer__links">
                            <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>"><?php esc_html_e('Formularz kontaktowy', 'seeszczecin'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/wspolpraca')); ?>"><?php esc_html_e('Współpraca', 'seeszczecin'); ?></a></li>
                        </ul>
                        <p class="site-footer__contact-info">
                            <a href="mailto:kontakt@seeszczecin.pl">kontakt@seeszczecin.pl</a>
                        </p>
                    </div>
                <?php endif; ?>

            </div>

        </div>

        <?php // Footer bottom ?>
        <div class="site-footer__bottom">
            <p class="site-footer__copyright">
                &copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. 
                <?php esc_html_e('Wszelkie prawa zastrzeżone.', 'seeszczecin'); ?>
            </p>
            
            <?php // Footer navigation ?>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'menu_class'     => 'site-footer__bottom-nav',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);
            ?>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

