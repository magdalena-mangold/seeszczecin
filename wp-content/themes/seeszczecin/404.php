<?php
/**
 * 404 Error Page Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <div class="error-404">
        <div class="container">
            
            <div class="error-404__content">
                
                <div class="error-404__illustration">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="200" height="200">
                        <circle cx="100" cy="100" r="90" fill="var(--color-gray-100)" stroke="var(--color-primary)" stroke-width="2"/>
                        <text x="100" y="115" text-anchor="middle" fill="var(--color-primary)" font-family="var(--font-primary)" font-size="48" font-weight="700">404</text>
                        <circle cx="70" cy="70" r="8" fill="var(--color-primary)"/>
                        <circle cx="130" cy="70" r="8" fill="var(--color-primary)"/>
                        <path d="M70 130 Q100 110 130 130" fill="none" stroke="var(--color-primary)" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </div>

                <h1 class="error-404__title"><?php esc_html_e('Ups! Strona nie istnieje', 'seeszczecin'); ?></h1>
                
                <p class="error-404__description">
                    <?php esc_html_e('Przepraszamy, ale strona której szukasz nie została znaleziona. Mogła zostać przeniesiona lub usunięta.', 'seeszczecin'); ?>
                </p>

                <div class="error-404__search">
                    <p><?php esc_html_e('Spróbuj wyszukać:', 'seeszczecin'); ?></p>
                    <?php get_search_form(); ?>
                </div>

                <div class="error-404__actions">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary">
                        <?php esc_html_e('Strona główna', 'seeszczecin'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/atrakcje')); ?>" class="btn btn--outline">
                        <?php esc_html_e('Przeglądaj atrakcje', 'seeszczecin'); ?>
                    </a>
                </div>

                <div class="error-404__suggestions">
                    <h3><?php esc_html_e('Popularne strony:', 'seeszczecin'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/atrakcje')); ?>"><?php esc_html_e('Atrakcje Szczecina', 'seeszczecin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/informator')); ?>"><?php esc_html_e('Informator Turysty', 'seeszczecin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/blog')); ?>"><?php esc_html_e('Blog', 'seeszczecin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>"><?php esc_html_e('Kontakt', 'seeszczecin'); ?></a></li>
                    </ul>
                </div>

            </div>

        </div>
    </div>

</main>

<?php
get_footer();

