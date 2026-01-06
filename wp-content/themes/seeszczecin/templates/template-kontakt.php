<?php
/**
 * Template Name: Kontakt
 * 
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php // Page Header ?>
    <header class="page-hero" style="background-color: var(--color-primary);">
        <div class="page-hero__overlay" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.95), rgba(26, 95, 122, 0.85));"></div>
        <div class="container">
            <div class="page-hero__content">
                <h1 class="page-hero__title"><?php esc_html_e('Kontakt', 'seeszczecin'); ?></h1>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="contact-page-grid">
                
                <?php // Contact Info ?>
                <div class="contact-info">
                    <h2><?php esc_html_e('Skontaktuj się z nami', 'seeszczecin'); ?></h2>
                    <p class="contact-info__intro">
                        <?php esc_html_e('Masz pytanie? Chcesz nawiązać współpracę? Zauważyłeś błąd w danych? Napisz do nas!', 'seeszczecin'); ?>
                    </p>

                    <div class="contact-info__details">
                        <div class="contact-info__item">
                            <span class="contact-info__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <div>
                                <strong><?php esc_html_e('E-mail', 'seeszczecin'); ?></strong>
                                <a href="mailto:kontakt@seeszczecin.pl">kontakt@seeszczecin.pl</a>
                            </div>
                        </div>

                        <div class="contact-info__item">
                            <span class="contact-info__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div>
                                <strong><?php esc_html_e('Lokalizacja', 'seeszczecin'); ?></strong>
                                <span>Szczecin, Polska</span>
                            </div>
                        </div>
                    </div>

                    <?php // Social Links ?>
                    <div class="contact-info__social">
                        <h3><?php esc_html_e('Znajdziesz nas też na', 'seeszczecin'); ?></h3>
                        <div class="contact-info__social-links">
                            <a href="#" class="contact-info__social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                Facebook
                            </a>
                            <a href="#" class="contact-info__social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                Instagram
                            </a>
                        </div>
                    </div>
                </div>

                <?php // Contact Form ?>
                <div class="contact-form-wrapper">
                    <h2><?php esc_html_e('Formularz kontaktowy', 'seeszczecin'); ?></h2>
                    <?php seeszczecin_render_contact_form(); ?>
                </div>

            </div>
        </div>
    </section>

</main>

<style>
.contact-page-grid {
    display: grid;
    gap: var(--space-12);
}

@media (min-width: 1024px) {
    .contact-page-grid {
        grid-template-columns: 1fr 1.5fr;
        gap: var(--space-16);
    }
}

.contact-info h2 {
    margin-bottom: var(--space-4);
}

.contact-info__intro {
    color: var(--color-gray-600);
    margin-bottom: var(--space-8);
}

.contact-info__details {
    display: flex;
    flex-direction: column;
    gap: var(--space-4);
    margin-bottom: var(--space-8);
}

.contact-info__item {
    display: flex;
    gap: var(--space-4);
    align-items: flex-start;
}

.contact-info__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background-color: var(--color-primary);
    color: var(--color-white);
    border-radius: var(--radius-lg);
    flex-shrink: 0;
}

.contact-info__icon svg {
    width: 24px;
    height: 24px;
}

.contact-info__item strong {
    display: block;
    margin-bottom: var(--space-1);
}

.contact-info__item a {
    color: var(--color-primary);
}

.contact-info__social h3 {
    font-size: var(--text-base);
    margin-bottom: var(--space-4);
}

.contact-info__social-links {
    display: flex;
    flex-wrap: wrap;
    gap: var(--space-3);
}

.contact-info__social-link {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-2) var(--space-4);
    background-color: var(--color-gray-100);
    border-radius: var(--radius-lg);
    color: var(--color-gray-700);
    font-weight: var(--font-medium);
    font-size: var(--text-sm);
    text-decoration: none;
    transition: all var(--transition-fast);
}

.contact-info__social-link:hover {
    background-color: var(--color-primary);
    color: var(--color-white);
}

.contact-info__social-link svg {
    width: 20px;
    height: 20px;
}

.contact-form-wrapper {
    background-color: var(--color-gray-50);
    padding: var(--space-8);
    border-radius: var(--radius-xl);
}

.contact-form-wrapper h2 {
    margin-bottom: var(--space-6);
}
</style>

<?php
get_footer();

