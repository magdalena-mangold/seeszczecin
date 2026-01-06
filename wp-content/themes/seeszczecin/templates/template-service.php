<?php
/**
 * Template Name: Strona usługi
 * 
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();

// Get page slug for service-specific content
$page_slug = get_post_field('post_name', get_the_ID());

// Service-specific data
$services_data = [
    'noclegi' => [
        'title'       => __('Noclegi w Szczecinie', 'seeszczecin'),
        'subtitle'    => __('Znajdź idealne miejsce na nocleg', 'seeszczecin'),
        'description' => __('Od luksusowych hoteli po przytulne apartamenty - Szczecin oferuje szeroki wybór noclegów dla każdego podróżnika.', 'seeszczecin'),
        'highlights'  => [
            ['title' => __('Hotele', 'seeszczecin'), 'desc' => __('Komfortowe hotele w różnych standardach', 'seeszczecin')],
            ['title' => __('Apartamenty', 'seeszczecin'), 'desc' => __('Samodzielne apartamenty dla rodzin', 'seeszczecin')],
            ['title' => __('Hostele', 'seeszczecin'), 'desc' => __('Budżetowe opcje dla backpackerów', 'seeszczecin')],
            ['title' => __('B&B', 'seeszczecin'), 'desc' => __('Przytulne pensjonaty ze śniadaniem', 'seeszczecin')],
        ],
        'steps' => [
            ['title' => __('Wybierz termin', 'seeszczecin'), 'desc' => __('Określ daty pobytu i liczbę osób', 'seeszczecin')],
            ['title' => __('Porównaj oferty', 'seeszczecin'), 'desc' => __('Przejrzyj dostępne noclegi', 'seeszczecin')],
            ['title' => __('Zarezerwuj', 'seeszczecin'), 'desc' => __('Dokonaj rezerwacji online', 'seeszczecin')],
        ],
        'faq' => [
            ['q' => __('Kiedy najlepiej rezerwować nocleg?', 'seeszczecin'), 'a' => __('Zalecamy rezerwację z wyprzedzeniem 2-4 tygodni, szczególnie w sezonie letnim i podczas wydarzeń w mieście.', 'seeszczecin')],
            ['q' => __('Czy są noclegi przyjazne zwierzętom?', 'seeszczecin'), 'a' => __('Tak, wiele hoteli i apartamentów akceptuje zwierzęta. Sprawdź szczegóły przy rezerwacji.', 'seeszczecin')],
            ['q' => __('Jak daleko od centrum?', 'seeszczecin'), 'a' => __('Polecamy noclegi w obrębie 2-3 km od centrum - dobra komunikacja i bliskość atrakcji.', 'seeszczecin')],
        ],
    ],
    'wycieczki' => [
        'title'       => __('Wycieczki po Szczecinie', 'seeszczecin'),
        'subtitle'    => __('Odkryj miasto z przewodnikiem', 'seeszczecin'),
        'description' => __('Zorganizowane wycieczki to najlepszy sposób na poznanie historii i sekretów Szczecina. Nasi przewodnicy pokażą Ci miejsca, których nie znajdziesz w przewodnikach.', 'seeszczecin'),
        'highlights'  => [
            ['title' => __('Wycieczki piesze', 'seeszczecin'), 'desc' => __('Klasyczne spacery po centrum', 'seeszczecin')],
            ['title' => __('Rejsy po Odrze', 'seeszczecin'), 'desc' => __('Miasto widziane z wody', 'seeszczecin')],
            ['title' => __('Wycieczki tematyczne', 'seeszczecin'), 'desc' => __('Historia, architektura, kulinaria', 'seeszczecin')],
            ['title' => __('Wycieczki rowerowe', 'seeszczecin'), 'desc' => __('Aktywne zwiedzanie na dwóch kółkach', 'seeszczecin')],
        ],
        'steps' => [
            ['title' => __('Wybierz trasę', 'seeszczecin'), 'desc' => __('Sprawdź dostępne wycieczki', 'seeszczecin')],
            ['title' => __('Zarezerwuj termin', 'seeszczecin'), 'desc' => __('Wybierz dogodną datę i godzinę', 'seeszczecin')],
            ['title' => __('Ciesz się zwiedzaniem', 'seeszczecin'), 'desc' => __('Poznaj Szczecin z ekspertem', 'seeszczecin')],
        ],
        'faq' => [
            ['q' => __('Jak długo trwają wycieczki?', 'seeszczecin'), 'a' => __('Standardowe wycieczki trwają 2-3 godziny. Dostępne są też dłuższe trasy całodniowe.', 'seeszczecin')],
            ['q' => __('Czy wycieczki są prowadzone po polsku?', 'seeszczecin'), 'a' => __('Tak, większość wycieczek jest po polsku. Na zamówienie dostępni są przewodnicy w innych językach.', 'seeszczecin')],
            ['q' => __('Czy można zamówić prywatną wycieczkę?', 'seeszczecin'), 'a' => __('Oczywiście! Oferujemy wycieczki indywidualne dla grup rodzinnych i firmowych.', 'seeszczecin')],
        ],
    ],
    'rowery' => [
        'title'       => __('Rowery w Szczecinie', 'seeszczecin'),
        'subtitle'    => __('Odkryj miasto na dwóch kółkach', 'seeszczecin'),
        'description' => __('Szczecin to miasto przyjazne rowerzystom. Rozbudowana sieć ścieżek rowerowych i płaski teren sprawiają, że jazda na rowerze to przyjemność.', 'seeszczecin'),
        'highlights'  => [
            ['title' => __('Wypożyczalnie', 'seeszczecin'), 'desc' => __('Rowery miejskie i turystyczne', 'seeszczecin')],
            ['title' => __('Bike S', 'seeszczecin'), 'desc' => __('Miejski system rowerów publicznych', 'seeszczecin')],
            ['title' => __('Trasy rowerowe', 'seeszczecin'), 'desc' => __('Oznakowane szlaki po mieście', 'seeszczecin')],
            ['title' => __('Serwis', 'seeszczecin'), 'desc' => __('Stacje naprawy i obsługi', 'seeszczecin')],
        ],
        'steps' => [
            ['title' => __('Wypożycz rower', 'seeszczecin'), 'desc' => __('Z wypożyczalni lub stacji Bike S', 'seeszczecin')],
            ['title' => __('Wybierz trasę', 'seeszczecin'), 'desc' => __('Sprawdź nasze polecane szlaki', 'seeszczecin')],
            ['title' => __('Wyruszaj!', 'seeszczecin'), 'desc' => __('Zwiedzaj miasto w swoim tempie', 'seeszczecin')],
        ],
        'faq' => [
            ['q' => __('Jak działa Bike S?', 'seeszczecin'), 'a' => __('Bike S to miejski system rowerów publicznych. Zarejestruj się w aplikacji, wypożycz rower ze stacji i zwróć go na dowolnej innej stacji.', 'seeszczecin')],
            ['q' => __('Czy są foteliki dla dzieci?', 'seeszczecin'), 'a' => __('Tak, wiele wypożyczalni oferuje rowery z fotelikami dziecięcymi.', 'seeszczecin')],
            ['q' => __('Jakie są trasy polecane?', 'seeszczecin'), 'a' => __('Polecamy trasę wzdłuż Odry, przez Jasne Błonia i Park Kasprowicza oraz szlak do Jeziora Szmaragdowego.', 'seeszczecin')],
        ],
    ],
    'karaoke' => [
        'title'       => __('Karaoke w Szczecinie', 'seeszczecin'),
        'subtitle'    => __('Wieczorna rozrywka w najlepszym wydaniu', 'seeszczecin'),
        'description' => __('Szczecin oferuje świetne lokale karaoke na każdą okazję - od kameralnych spotkań po imprezy firmowe.', 'seeszczecin'),
        'highlights'  => [
            ['title' => __('Kluby karaoke', 'seeszczecin'), 'desc' => __('Profesjonalne lokale z systemami karaoke', 'seeszczecin')],
            ['title' => __('Pokoje VIP', 'seeszczecin'), 'desc' => __('Prywatne pokoje dla grup', 'seeszczecin')],
            ['title' => __('Imprezy tematyczne', 'seeszczecin'), 'desc' => __('Specjalne wieczory karaoke', 'seeszczecin')],
            ['title' => __('Eventy firmowe', 'seeszczecin'), 'desc' => __('Organizacja imprez integracyjnych', 'seeszczecin')],
        ],
        'steps' => [
            ['title' => __('Wybierz lokal', 'seeszczecin'), 'desc' => __('Sprawdź dostępne miejsca', 'seeszczecin')],
            ['title' => __('Zarezerwuj', 'seeszczecin'), 'desc' => __('Umów się na konkretny termin', 'seeszczecin')],
            ['title' => __('Baw się!', 'seeszczecin'), 'desc' => __('Śpiewaj swoje ulubione hity', 'seeszczecin')],
        ],
        'faq' => [
            ['q' => __('Czy trzeba rezerwować?', 'seeszczecin'), 'a' => __('W weekendy zdecydowanie polecamy rezerwację. W tygodniu często można przyjść bez umówienia.', 'seeszczecin')],
            ['q' => __('Czy są utwory po polsku?', 'seeszczecin'), 'a' => __('Tak, wszystkie lokale mają bogatą bazę polskich i zagranicznych utworów.', 'seeszczecin')],
            ['q' => __('Od jakiego wieku?', 'seeszczecin'), 'a' => __('Większość lokali jest dla osób pełnoletnich. Niektóre organizują popołudniowe sesje dla młodzieży.', 'seeszczecin')],
        ],
    ],
];

// Get current service data or default
$service = $services_data[$page_slug] ?? $services_data['noclegi'];
?>

<main id="main-content" class="site-main">

    <?php // Hero Section ?>
    <header class="page-hero" style="background-color: var(--color-primary);">
        <div class="page-hero__overlay" style="background: linear-gradient(135deg, rgba(26, 95, 122, 0.95), rgba(26, 95, 122, 0.85));"></div>
        <div class="container">
            <div class="page-hero__content">
                <h1 class="page-hero__title"><?php echo esc_html($service['title']); ?></h1>
                <p style="color: rgba(255,255,255,0.9); font-size: var(--text-lg); margin-top: var(--space-4);">
                    <?php echo esc_html($service['subtitle']); ?>
                </p>
            </div>
        </div>
    </header>

    <?php // Intro Section ?>
    <section class="section">
        <div class="container container--narrow">
            <div class="text-center">
                <p style="font-size: var(--text-xl); color: var(--color-gray-600);">
                    <?php echo esc_html($service['description']); ?>
                </p>
            </div>
        </div>
    </section>

    <?php // Highlights Section ?>
    <section class="section section--alt">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Co oferujemy', 'seeszczecin'); ?></h2>
            </header>

            <div class="services-grid">
                <?php foreach ($service['highlights'] as $highlight) : ?>
                    <div class="service-card" style="cursor: default;">
                        <h3 class="service-card__title"><?php echo esc_html($highlight['title']); ?></h3>
                        <p class="service-card__description"><?php echo esc_html($highlight['desc']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php // How it Works Section ?>
    <section class="section">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Jak to działa', 'seeszczecin'); ?></h2>
            </header>

            <div class="steps">
                <?php $step_num = 1; ?>
                <?php foreach ($service['steps'] as $step) : ?>
                    <div class="step">
                        <span class="step__number"><?php echo esc_html($step_num++); ?></span>
                        <h3 class="step__title"><?php echo esc_html($step['title']); ?></h3>
                        <p class="step__description"><?php echo esc_html($step['desc']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php // FAQ Section ?>
    <section class="section section--alt">
        <div class="container container--narrow">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Najczęściej zadawane pytania', 'seeszczecin'); ?></h2>
            </header>

            <div class="faq-list">
                <?php foreach ($service['faq'] as $item) : ?>
                    <div class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false">
                            <span><?php echo esc_html($item['q']); ?></span>
                            <svg class="faq-question__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="faq-answer">
                            <p><?php echo esc_html($item['a']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php // CTA Section ?>
    <section class="section">
        <div class="container">
            <div class="text-center">
                <h2><?php esc_html_e('Masz pytania?', 'seeszczecin'); ?></h2>
                <p style="font-size: var(--text-lg); color: var(--color-gray-600); margin-bottom: var(--space-6); max-width: 500px; margin-left: auto; margin-right: auto;">
                    <?php esc_html_e('Skontaktuj się z nami, chętnie pomożemy w planowaniu Twojego pobytu.', 'seeszczecin'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn--primary btn--lg">
                    <?php esc_html_e('Skontaktuj się', 'seeszczecin'); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();

