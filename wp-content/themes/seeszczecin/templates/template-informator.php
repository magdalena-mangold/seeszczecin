<?php
/**
 * Template Name: Informator Turysty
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
                <h1 class="page-hero__title"><?php esc_html_e('Informator Turysty', 'seeszczecin'); ?></h1>
                <p style="color: rgba(255,255,255,0.9); font-size: var(--text-lg); margin-top: var(--space-4);">
                    <?php esc_html_e('Wszystko, co musisz wiedzieć przed wizytą w Szczecinie', 'seeszczecin'); ?>
                </p>
            </div>
        </div>
    </header>

    <?php // Quick Navigation Tiles ?>
    <section class="section">
        <div class="container">
            <div class="quick-tiles">
                <a href="#dojazd" class="quick-tile">
                    <span class="quick-tile__icon"><?php seeszczecin_icon('car'); ?></span>
                    <span class="quick-tile__name"><?php esc_html_e('Dojazd', 'seeszczecin'); ?></span>
                </a>
                <a href="#parking" class="quick-tile">
                    <span class="quick-tile__icon"><?php seeszczecin_icon('parking'); ?></span>
                    <span class="quick-tile__name"><?php esc_html_e('Parking', 'seeszczecin'); ?></span>
                </a>
                <a href="#komunikacja" class="quick-tile">
                    <span class="quick-tile__icon"><?php seeszczecin_icon('bus'); ?></span>
                    <span class="quick-tile__name"><?php esc_html_e('Komunikacja', 'seeszczecin'); ?></span>
                </a>
                <a href="#dla-rodzin" class="quick-tile">
                    <span class="quick-tile__icon"><?php seeszczecin_icon('baby'); ?></span>
                    <span class="quick-tile__name"><?php esc_html_e('Dla rodzin', 'seeszczecin'); ?></span>
                </a>
                <a href="#darmowe" class="quick-tile">
                    <span class="quick-tile__icon"><?php seeszczecin_icon('free'); ?></span>
                    <span class="quick-tile__name"><?php esc_html_e('Darmowe', 'seeszczecin'); ?></span>
                </a>
            </div>
        </div>
    </section>

    <?php // Dojazd Section ?>
    <section class="section section--alt" id="dojazd">
        <div class="container container--narrow">
            <h2><?php esc_html_e('Jak dojechać do Szczecina', 'seeszczecin'); ?></h2>
            <div class="entry-content">
                <p><?php esc_html_e('Szczecin jest dobrze skomunikowany z resztą Polski i Europy. Do miasta można dojechać samochodem, pociągiem, autobusem lub samolotem.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Samochodem', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('Szczecin leży przy autostradzie A6 (z kierunku Berlin) oraz drogach ekspresowych S3 (z kierunku Zielona Góra) i S10 (z kierunku Piła). Z Warszawy podróż trwa około 5 godzin, z Poznania około 2,5 godziny.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Pociągiem', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('Szczecin Główny to główna stacja kolejowa w mieście. PKP Intercity oferuje połączenia z Warszawą, Poznaniem, Wrocławiem i innymi dużymi miastami. Do Berlina można dojechać pociągiem w około 2 godziny.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Samolotem', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('Port lotniczy Szczecin-Goleniów (SZZ) obsługuje loty krajowe i międzynarodowe. Lotnisko położone jest około 45 km od centrum miasta.', 'seeszczecin'); ?></p>
            </div>
        </div>
    </section>

    <?php // Parking Section ?>
    <section class="section" id="parking">
        <div class="container container--narrow">
            <h2><?php esc_html_e('Parkowanie w Szczecinie', 'seeszczecin'); ?></h2>
            <div class="entry-content">
                <p><?php esc_html_e('W centrum Szczecina obowiązuje Strefa Płatnego Parkowania (SPP). Opłaty obowiązują od poniedziałku do piątku w godzinach 8:00-17:00.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Strefy parkingowe', 'seeszczecin'); ?></h3>
                <ul>
                    <li><?php esc_html_e('Strefa A (czerwona) - centrum ścisłe, najwyższe stawki', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Strefa B (zielona) - obrzeża centrum, niższe stawki', 'seeszczecin'); ?></li>
                </ul>
                
                <h3><?php esc_html_e('Parkingi wielopoziomowe', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('W centrum dostępnych jest kilka parkingów wielopoziomowych, m.in. przy Galerii Kaskada i CH Galaxy.', 'seeszczecin'); ?></p>
            </div>
        </div>
    </section>

    <?php // Komunikacja Section ?>
    <section class="section section--alt" id="komunikacja">
        <div class="container container--narrow">
            <h2><?php esc_html_e('Komunikacja miejska', 'seeszczecin'); ?></h2>
            <div class="entry-content">
                <p><?php esc_html_e('Szczecin posiada rozbudowaną sieć tramwajów i autobusów. Komunikację miejską obsługuje ZDiTM Szczecin.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Rodzaje biletów', 'seeszczecin'); ?></h3>
                <ul>
                    <li><?php esc_html_e('Bilet jednorazowy - ważny na jedną podróż', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Bilet czasowy - 24h, 48h, 72h', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Bilet weekendowy - ważny od pt 19:00 do pn 4:00', 'seeszczecin'); ?></li>
                </ul>
                
                <h3><?php esc_html_e('Gdzie kupić bilety', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('Bilety można kupić w automatach biletowych, u kierowców (drożej), w kioskach oraz przez aplikację mobilną.', 'seeszczecin'); ?></p>
            </div>
        </div>
    </section>

    <?php // Dla rodzin Section ?>
    <section class="section" id="dla-rodzin">
        <div class="container container--narrow">
            <h2><?php esc_html_e('Szczecin dla rodzin z dziećmi', 'seeszczecin'); ?></h2>
            <div class="entry-content">
                <p><?php esc_html_e('Szczecin oferuje wiele atrakcji przyjaznych rodzinom z dziećmi.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Polecane atrakcje', 'seeszczecin'); ?></h3>
                <ul>
                    <li><?php esc_html_e('Park Kasprowicza - duży park z placami zabaw', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Muzeum Techniki i Komunikacji - zabytkowe tramwaje i pojazdy', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Ogród Dendrologiczny w Glinniku', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Arkonka - kompleks basenów w lecie', 'seeszczecin'); ?></li>
                </ul>
                
                <h3><?php esc_html_e('Praktyczne udogodnienia', 'seeszczecin'); ?></h3>
                <p><?php esc_html_e('Większość restauracji i kawiarni posiada krzesełka dla dzieci. W galeriach handlowych dostępne są pokoje dla rodzin.', 'seeszczecin'); ?></p>
            </div>
        </div>
    </section>

    <?php // Darmowe Section ?>
    <section class="section section--alt" id="darmowe">
        <div class="container container--narrow">
            <h2><?php esc_html_e('Darmowe atrakcje', 'seeszczecin'); ?></h2>
            <div class="entry-content">
                <p><?php esc_html_e('Szczecin oferuje wiele bezpłatnych atrakcji i możliwości spędzenia czasu.', 'seeszczecin'); ?></p>
                
                <h3><?php esc_html_e('Bezpłatne miejsca', 'seeszczecin'); ?></h3>
                <ul>
                    <li><?php esc_html_e('Wały Chrobrego - promenada z widokiem na Odrę', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Park Kasprowicza i Jasne Błonia', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Stare Miasto i spacer po centrum', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Ogród Różany (sezonowo)', 'seeszczecin'); ?></li>
                    <li><?php esc_html_e('Jezioro Szmaragdowe', 'seeszczecin'); ?></li>
                </ul>
                
                <p>
                    <a href="<?php echo esc_url(add_query_arg('darmowe', '1', get_post_type_archive_link('atrakcja'))); ?>" class="btn btn--primary">
                        <?php esc_html_e('Zobacz wszystkie darmowe atrakcje', 'seeszczecin'); ?>
                    </a>
                </p>
            </div>
        </div>
    </section>

    <?php // Services Preview ?>
    <section class="section">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Zaplanuj pobyt', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Skorzystaj z naszych usług, by w pełni cieszyć się wizytą', 'seeszczecin'); ?></p>
            </header>

            <div class="services-grid">
                <?php
                $services = [
                    [
                        'slug'        => 'noclegi',
                        'title'       => __('Noclegi', 'seeszczecin'),
                        'description' => __('Hotele, apartamenty i inne opcje noclegowe w Szczecinie.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'wycieczki',
                        'title'       => __('Wycieczki', 'seeszczecin'),
                        'description' => __('Zorganizowane wycieczki z przewodnikiem.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'rowery',
                        'title'       => __('Rowery', 'seeszczecin'),
                        'description' => __('Wypożyczalnie rowerów i trasy rowerowe.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'karaoke',
                        'title'       => __('Karaoke', 'seeszczecin'),
                        'description' => __('Rozrywka wieczorowa i kluby karaoke.', 'seeszczecin'),
                    ],
                ];

                foreach ($services as $service) :
                ?>
                    <a href="<?php echo esc_url(home_url('/' . $service['slug'])); ?>" class="service-card">
                        <span class="service-card__icon">
                            <?php echo seeszczecin_get_service_icon($service['slug']); ?>
                        </span>
                        <h3 class="service-card__title"><?php echo esc_html($service['title']); ?></h3>
                        <p class="service-card__description"><?php echo esc_html($service['description']); ?></p>
                        <span class="service-card__link">
                            <?php esc_html_e('Sprawdź', 'seeszczecin'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php // Cooperation CTA ?>
    <section class="section section--alt">
        <div class="container">
            <div class="teaser">
                <div class="teaser__content">
                    <h2 class="teaser__title"><?php esc_html_e('Chcesz współpracować?', 'seeszczecin'); ?></h2>
                    <p class="teaser__description">
                        <?php esc_html_e('Jesteś właścicielem atrakcji, hotelu lub oferujesz usługi turystyczne? Dołącz do naszej platformy!', 'seeszczecin'); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/wspolpraca')); ?>" class="btn btn--primary btn--lg">
                        <?php esc_html_e('Dowiedz się więcej', 'seeszczecin'); ?>
                    </a>
                </div>
                <div class="teaser__image">
                    <img src="<?php echo esc_url(SEESZCZECIN_URI . '/assets/img/cooperation-placeholder.jpg'); ?>" 
                         alt="<?php esc_attr_e('Współpraca', 'seeszczecin'); ?>"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();

