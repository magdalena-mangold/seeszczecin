<?php
/**
 * Template Name: Współpraca
 * 
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php // Hero Section ?>
    <header class="page-hero" style="background-color: var(--color-primary);">
        <div class="page-hero__overlay" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.95), rgba(26, 95, 122, 0.85));"></div>
        <div class="container">
            <div class="page-hero__content">
                <h1 class="page-hero__title"><?php esc_html_e('Współpraca', 'seeszczecin'); ?></h1>
                <p style="color: rgba(255,255,255,0.9); font-size: var(--text-lg); margin-top: var(--space-4);">
                    <?php esc_html_e('Dołącz do SeeSzczecin i promuj swoją ofertę', 'seeszczecin'); ?>
                </p>
            </div>
        </div>
    </header>

    <?php // Intro Section ?>
    <section class="section">
        <div class="container container--narrow">
            <div class="text-center">
                <p style="font-size: var(--text-xl); color: var(--color-gray-600);">
                    <?php esc_html_e('SeeSzczecin to platforma turystyczna docierająca do tysięcy osób planujących wizytę w Szczecinie. Współpracujemy z lokalnymi przedsiębiorcami i instytucjami kulturalnymi.', 'seeszczecin'); ?>
                </p>
            </div>
        </div>
    </section>

    <?php // Benefits Section ?>
    <section class="section section--alt">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Korzyści ze współpracy', 'seeszczecin'); ?></h2>
            </header>

            <div class="services-grid">
                <div class="service-card" style="cursor: default;">
                    <span class="service-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <h3 class="service-card__title"><?php esc_html_e('Zasięg', 'seeszczecin'); ?></h3>
                    <p class="service-card__description"><?php esc_html_e('Docieramy do turystów planujących wizytę w Szczecinie - zarówno z Polski, jak i zagranicy.', 'seeszczecin'); ?></p>
                </div>
                <div class="service-card" style="cursor: default;">
                    <span class="service-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </span>
                    <h3 class="service-card__title"><?php esc_html_e('Wiarygodność', 'seeszczecin'); ?></h3>
                    <p class="service-card__description"><?php esc_html_e('Starannie dobieramy partnerów, co gwarantuje wysoki standard i zaufanie użytkowników.', 'seeszczecin'); ?></p>
                </div>
                <div class="service-card" style="cursor: default;">
                    <span class="service-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                    <h3 class="service-card__title"><?php esc_html_e('Elastyczność', 'seeszczecin'); ?></h3>
                    <p class="service-card__description"><?php esc_html_e('Oferujemy różne modele współpracy dopasowane do Twoich potrzeb i budżetu.', 'seeszczecin'); ?></p>
                </div>
                <div class="service-card" style="cursor: default;">
                    <span class="service-card__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                    </span>
                    <h3 class="service-card__title"><?php esc_html_e('Widoczność', 'seeszczecin'); ?></h3>
                    <p class="service-card__description"><?php esc_html_e('Twoja oferta będzie widoczna w kontekście atrakcji turystycznych - tam gdzie szukają jej klienci.', 'seeszczecin'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <?php // Cooperation Models Section ?>
    <section class="section">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Modele współpracy', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Wybierz formę współpracy odpowiednią dla Twojego biznesu', 'seeszczecin'); ?></p>
            </header>

            <div class="cooperation-models">
                <div class="cooperation-model">
                    <h3><?php esc_html_e('Bilety i vouchery', 'seeszczecin'); ?></h3>
                    <p><?php esc_html_e('Sprzedawaj bilety do swojej atrakcji lub vouchery na usługi przez naszą platformę. Docieraj do turystów planujących wizytę w mieście.', 'seeszczecin'); ?></p>
                    <ul>
                        <li><?php esc_html_e('Własna podstrona z opisem oferty', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Integracja z systemem rezerwacji', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Prowizja tylko od sprzedaży', 'seeszczecin'); ?></li>
                    </ul>
                </div>

                <div class="cooperation-model">
                    <h3><?php esc_html_e('Promocja i reklama', 'seeszczecin'); ?></h3>
                    <p><?php esc_html_e('Wyróżnij swoją ofertę w wynikach wyszukiwania i na stronach kategorii. Dotrzyj do klientów w momencie planowania wycieczki.', 'seeszczecin'); ?></p>
                    <ul>
                        <li><?php esc_html_e('Wyróżnienie w listach atrakcji', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Banery i boksy reklamowe', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Wpisy sponsorowane na blogu', 'seeszczecin'); ?></li>
                    </ul>
                </div>

                <div class="cooperation-model">
                    <h3><?php esc_html_e('Partnerstwo', 'seeszczecin'); ?></h3>
                    <p><?php esc_html_e('Długoterminowa współpraca dla instytucji kulturalnych, hoteli i organizatorów wycieczek.', 'seeszczecin'); ?></p>
                    <ul>
                        <li><?php esc_html_e('Wspólne działania marketingowe', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Ekskluzywne treści i promocje', 'seeszczecin'); ?></li>
                        <li><?php esc_html_e('Priorytetowe wsparcie', 'seeszczecin'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php // Contact Form Section ?>
    <section class="section section--alt">
        <div class="container container--narrow">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Zapytaj o współpracę', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Wypełnij formularz, a skontaktujemy się z Tobą w ciągu 2 dni roboczych', 'seeszczecin'); ?></p>
            </header>

            <div class="contact-form-wrapper">
                <?php seeszczecin_render_contact_form(); ?>
            </div>
        </div>
    </section>

</main>

<style>
.cooperation-models {
    display: grid;
    gap: var(--space-6);
}

@media (min-width: 768px) {
    .cooperation-models {
        grid-template-columns: repeat(3, 1fr);
    }
}

.cooperation-model {
    background-color: var(--color-white);
    padding: var(--space-6);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
}

.cooperation-model h3 {
    color: var(--color-primary);
    margin-bottom: var(--space-3);
}

.cooperation-model p {
    color: var(--color-gray-600);
    font-size: var(--text-sm);
    margin-bottom: var(--space-4);
}

.cooperation-model ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.cooperation-model li {
    position: relative;
    padding-left: var(--space-6);
    margin-bottom: var(--space-2);
    font-size: var(--text-sm);
    color: var(--color-gray-700);
}

.cooperation-model li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.5em;
    width: 8px;
    height: 8px;
    background-color: var(--color-secondary);
    border-radius: 50%;
}

.contact-form-wrapper {
    background-color: var(--color-white);
    padding: var(--space-8);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
}
</style>

<?php
get_footer();

