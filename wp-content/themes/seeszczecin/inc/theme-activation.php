<?php
/**
 * Theme Activation - Auto-create pages and setup
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Setup theme on activation
 */
function seeszczecin_theme_activation(): void {
    // Create pages
    seeszczecin_create_pages();
    
    // Create default category terms
    seeszczecin_create_default_terms();
    
    // Set front page and posts page
    seeszczecin_set_front_page();
    
    // Create primary menu
    seeszczecin_create_menus();
    
    // Flush rewrite rules
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'seeszczecin_theme_activation');

/**
 * Create required pages
 */
function seeszczecin_create_pages(): void {
    $pages = [
        [
            'title'    => __('Informator Turysty', 'seeszczecin'),
            'slug'     => 'informator',
            'template' => 'templates/template-informator.php',
            'content'  => '',
        ],
        [
            'title'    => __('Kontakt', 'seeszczecin'),
            'slug'     => 'kontakt',
            'template' => 'templates/template-kontakt.php',
            'content'  => '',
        ],
        [
            'title'    => __('Blog', 'seeszczecin'),
            'slug'     => 'blog',
            'template' => '',
            'content'  => '',
        ],
        [
            'title'    => __('Noclegi', 'seeszczecin'),
            'slug'     => 'noclegi',
            'template' => 'templates/template-service.php',
            'content'  => '',
        ],
        [
            'title'    => __('Wycieczki', 'seeszczecin'),
            'slug'     => 'wycieczki',
            'template' => 'templates/template-service.php',
            'content'  => '',
        ],
        [
            'title'    => __('Rowery', 'seeszczecin'),
            'slug'     => 'rowery',
            'template' => 'templates/template-service.php',
            'content'  => '',
        ],
        [
            'title'    => __('Karaoke', 'seeszczecin'),
            'slug'     => 'karaoke',
            'template' => 'templates/template-service.php',
            'content'  => '',
        ],
        [
            'title'    => __('Współpraca', 'seeszczecin'),
            'slug'     => 'wspolpraca',
            'template' => 'templates/template-wspolpraca.php',
            'content'  => '',
        ],
    ];

    foreach ($pages as $page_data) {
        // Check if page already exists
        $existing_page = get_page_by_path($page_data['slug']);
        
        if ($existing_page) {
            continue;
        }

        // Create page
        $page_id = wp_insert_post([
            'post_title'   => $page_data['title'],
            'post_name'    => $page_data['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => $page_data['content'],
        ]);

        // Set page template if specified
        if ($page_id && !is_wp_error($page_id) && !empty($page_data['template'])) {
            update_post_meta($page_id, '_wp_page_template', $page_data['template']);
        }
    }
}

/**
 * Create default category terms for Atrakcje
 */
function seeszczecin_create_default_terms(): void {
    $categories = [
        [
            'name' => __('Klasyki', 'seeszczecin'),
            'slug' => 'klasyki',
            'description' => __('Klasyczne atrakcje, które musisz zobaczyć w Szczecinie.', 'seeszczecin'),
        ],
        [
            'name' => __('Natura', 'seeszczecin'),
            'slug' => 'natura',
            'description' => __('Parki, lasy, jeziora i inne atrakcje przyrodnicze.', 'seeszczecin'),
        ],
        [
            'name' => __('Rodzinnie', 'seeszczecin'),
            'slug' => 'rodzinnie',
            'description' => __('Atrakcje idealne dla rodzin z dziećmi.', 'seeszczecin'),
        ],
        [
            'name' => __('Na deszcz', 'seeszczecin'),
            'slug' => 'na-deszcz',
            'description' => __('Atrakcje, które warto odwiedzić gdy pogoda nie dopisuje.', 'seeszczecin'),
        ],
        [
            'name' => __('Zimą', 'seeszczecin'),
            'slug' => 'zima',
            'description' => __('Atrakcje dostępne i warte odwiedzenia zimą.', 'seeszczecin'),
        ],
    ];

    foreach ($categories as $category) {
        if (!term_exists($category['slug'], 'kategoria_atrakcji')) {
            wp_insert_term(
                $category['name'],
                'kategoria_atrakcji',
                [
                    'slug'        => $category['slug'],
                    'description' => $category['description'],
                ]
            );
        }
    }

    // Create some districts
    $districts = [
        'srodmiescie'   => __('Śródmieście', 'seeszczecin'),
        'niebuszewo'    => __('Niebuszewo', 'seeszczecin'),
        'lekno'         => __('Łękno', 'seeszczecin'),
        'pogodno'       => __('Pogodno', 'seeszczecin'),
        'dabie'         => __('Dąbie', 'seeszczecin'),
        'warszewo'      => __('Warszewo', 'seeszczecin'),
        'skolwin'       => __('Skolwin', 'seeszczecin'),
        'zdroje'        => __('Zdroje', 'seeszczecin'),
    ];

    foreach ($districts as $slug => $name) {
        if (!term_exists($slug, 'dzielnica')) {
            wp_insert_term($name, 'dzielnica', ['slug' => $slug]);
        }
    }
}

/**
 * Set front page and posts page
 */
function seeszczecin_set_front_page(): void {
    // Set reading settings to static front page
    update_option('show_on_front', 'page');

    // Get or create front page
    $front_page = get_page_by_path('start');
    
    if (!$front_page) {
        $front_page_id = wp_insert_post([
            'post_title'   => __('Start', 'seeszczecin'),
            'post_name'    => 'start',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ]);
    } else {
        $front_page_id = $front_page->ID;
    }

    // Set front page
    if ($front_page_id && !is_wp_error($front_page_id)) {
        update_option('page_on_front', $front_page_id);
    }

    // Set posts page (blog)
    $blog_page = get_page_by_path('blog');
    
    if ($blog_page) {
        update_option('page_for_posts', $blog_page->ID);
    }
}

/**
 * Create navigation menus
 */
function seeszczecin_create_menus(): void {
    // Check if primary menu exists
    $menu_name = __('Menu główne', 'seeszczecin');
    $menu_exists = wp_get_nav_menu_object($menu_name);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menu_name);

        if (!is_wp_error($menu_id)) {
            // Add menu items
            $menu_items = [
                [
                    'title' => __('Start', 'seeszczecin'),
                    'url'   => home_url('/'),
                ],
                [
                    'title' => __('Atrakcje', 'seeszczecin'),
                    'url'   => home_url('/atrakcje'),
                ],
                [
                    'title' => __('Informator Turysty', 'seeszczecin'),
                    'url'   => home_url('/informator'),
                ],
                [
                    'title' => __('Blog', 'seeszczecin'),
                    'url'   => home_url('/blog'),
                ],
                [
                    'title' => __('Kontakt', 'seeszczecin'),
                    'url'   => home_url('/kontakt'),
                ],
            ];

            $position = 0;
            foreach ($menu_items as $item) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'   => $item['title'],
                    'menu-item-url'     => $item['url'],
                    'menu-item-status'  => 'publish',
                    'menu-item-position' => ++$position,
                ]);
            }

            // Set menu location
            $locations = get_theme_mod('nav_menu_locations');
            $locations['primary'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }

    // Create footer menu
    $footer_menu_name = __('Menu stopki', 'seeszczecin');
    $footer_menu_exists = wp_get_nav_menu_object($footer_menu_name);

    if (!$footer_menu_exists) {
        $footer_menu_id = wp_create_nav_menu($footer_menu_name);

        if (!is_wp_error($footer_menu_id)) {
            $footer_items = [
                [
                    'title' => __('Polityka prywatności', 'seeszczecin'),
                    'url'   => get_privacy_policy_url() ?: home_url('/polityka-prywatnosci'),
                ],
                [
                    'title' => __('Regulamin', 'seeszczecin'),
                    'url'   => home_url('/regulamin'),
                ],
            ];

            $position = 0;
            foreach ($footer_items as $item) {
                wp_update_nav_menu_item($footer_menu_id, 0, [
                    'menu-item-title'   => $item['title'],
                    'menu-item-url'     => $item['url'],
                    'menu-item-status'  => 'publish',
                    'menu-item-position' => ++$position,
                ]);
            }

            // Set menu location
            $locations = get_theme_mod('nav_menu_locations');
            $locations['footer'] = $footer_menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }
}

/**
 * Admin notice for demo content
 */
function seeszczecin_admin_demo_content_notice(): void {
    // Only show on themes page
    $screen = get_current_screen();
    if ($screen->id !== 'themes') {
        return;
    }

    // Check if demo content has been imported
    if (get_option('seeszczecin_demo_imported')) {
        return;
    }

    // Check if there are any attractions
    $attractions = get_posts([
        'post_type'      => 'atrakcja',
        'posts_per_page' => 1,
    ]);

    if (!empty($attractions)) {
        return;
    }

    ?>
    <div class="notice notice-info is-dismissible">
        <p>
            <?php
            printf(
                /* translators: %s: Link to import demo content */
                esc_html__('Motyw SeeSzczecin został aktywowany. %s aby zobaczyć przykładowe treści.', 'seeszczecin'),
                '<a href="' . esc_url(admin_url('themes.php?page=seeszczecin-demo')) . '">' . esc_html__('Zaimportuj demo', 'seeszczecin') . '</a>'
            );
            ?>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'seeszczecin_admin_demo_content_notice');

/**
 * Register demo import page
 */
function seeszczecin_register_demo_page(): void {
    add_theme_page(
        __('Importuj demo', 'seeszczecin'),
        __('Importuj demo', 'seeszczecin'),
        'manage_options',
        'seeszczecin-demo',
        'seeszczecin_demo_page_callback'
    );
}
add_action('admin_menu', 'seeszczecin_register_demo_page');

/**
 * Demo page callback
 */
function seeszczecin_demo_page_callback(): void {
    // Handle import action
    if (isset($_POST['seeszczecin_import_demo']) && 
        check_admin_referer('seeszczecin_import_demo_nonce')) {
        seeszczecin_import_demo_content();
        echo '<div class="notice notice-success"><p>' . esc_html__('Demo zostało zaimportowane pomyślnie!', 'seeszczecin') . '</p></div>';
    }

    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Importuj demo - SeeSzczecin', 'seeszczecin'); ?></h1>
        
        <div class="card" style="max-width: 600px; padding: 20px;">
            <h2><?php esc_html_e('Przykładowe treści', 'seeszczecin'); ?></h2>
            <p><?php esc_html_e('Kliknij poniżej, aby zaimportować przykładowe treści:', 'seeszczecin'); ?></p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><?php esc_html_e('10 przykładowych atrakcji', 'seeszczecin'); ?></li>
                <li><?php esc_html_e('3 przykładowe wpisy na blogu', 'seeszczecin'); ?></li>
                <li><?php esc_html_e('Kategorie atrakcji', 'seeszczecin'); ?></li>
            </ul>
            
            <form method="post" style="margin-top: 20px;">
                <?php wp_nonce_field('seeszczecin_import_demo_nonce'); ?>
                <button type="submit" name="seeszczecin_import_demo" class="button button-primary">
                    <?php esc_html_e('Importuj demo', 'seeszczecin'); ?>
                </button>
            </form>
        </div>
    </div>
    <?php
}

/**
 * Import demo content
 */
function seeszczecin_import_demo_content(): void {
    // Get category term IDs
    $klasyki = get_term_by('slug', 'klasyki', 'kategoria_atrakcji');
    $natura = get_term_by('slug', 'natura', 'kategoria_atrakcji');
    $rodzinnie = get_term_by('slug', 'rodzinnie', 'kategoria_atrakcji');
    $na_deszcz = get_term_by('slug', 'na-deszcz', 'kategoria_atrakcji');
    $zima = get_term_by('slug', 'zima', 'kategoria_atrakcji');

    // Sample attractions
    $attractions = [
        [
            'title'   => 'Wały Chrobrego',
            'excerpt' => 'Monumentalny taras widokowy nad Odrą, symbol Szczecina z początku XX wieku.',
            'content' => '<p>Wały Chrobrego to jeden z najbardziej rozpoznawalnych symboli Szczecina. Ten monumentalny taras widokowy powstał w latach 1902-1921 na miejscu dawnych fortyfikacji miejskich.</p><p>Z promenady rozciąga się wspaniały widok na Odrę, port i wyspę Łasztownię. Kompleks obejmuje reprezentacyjne budynki, w tym gmach Muzeum Narodowego i dawne Ziemstwo Pomorskie.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '30-60 min',
                '_atrakcja_czy_platne'      => '0',
                '_atrakcja_adres'           => 'Wały Chrobrego, 70-500 Szczecin',
                '_atrakcja_godziny'         => 'Dostępne całą dobę',
                '_atrakcja_lat'             => 53.4265,
                '_atrakcja_lng'             => 14.5536,
            ],
            'categories' => [$klasyki ? $klasyki->term_id : 0],
        ],
        [
            'title'   => 'Zamek Książąt Pomorskich',
            'excerpt' => 'Renesansowa rezydencja książęca, obecnie centrum kultury i muzeum.',
            'content' => '<p>Zamek Książąt Pomorskich to historyczna siedziba dynastii Gryfitów. Obecny kształt nadano mu w XVI wieku, gdy przebudowano go w stylu renesansowym.</p><p>Dziś zamek pełni funkcję centrum kulturalnego. Odbywają się tu koncerty, wystawy i wydarzenia. Na dziedzińcu znajduje się słynna studnia z żelazną kratą, a wieża oferuje panoramiczny widok na miasto.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-2 godz.',
                '_atrakcja_czy_platne'      => '1',
                '_atrakcja_adres'           => 'ul. Korsarzy 34, 70-540 Szczecin',
                '_atrakcja_godziny'         => 'Wt-Nd: 10:00-18:00',
                '_atrakcja_bilet_info'      => 'Normalny: 15 zł, Ulgowy: 10 zł',
                '_atrakcja_lat'             => 53.4234,
                '_atrakcja_lng'             => 14.5572,
            ],
            'categories' => [$klasyki ? $klasyki->term_id : 0, $na_deszcz ? $na_deszcz->term_id : 0],
        ],
        [
            'title'   => 'Park Kasprowicza',
            'excerpt' => 'Największy park miejski Szczecina z malowniczymi alejami i stawami.',
            'content' => '<p>Park Kasprowicza to zielone serce Szczecina. Założony w XIX wieku, zachwyca malowniczymi alejami, stawami i bogatą roślinnością.</p><p>Na terenie parku znajduje się Amfiteatr im. Jana Kiepury, gdzie odbywają się letnie koncerty i festiwale. Park jest idealnym miejscem na spacery, jogging i pikniki.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-3 godz.',
                '_atrakcja_czy_platne'      => '0',
                '_atrakcja_adres'           => 'al. Papieża Jana Pawła II, 70-453 Szczecin',
                '_atrakcja_godziny'         => 'Dostępny całą dobę',
                '_atrakcja_lat'             => 53.4350,
                '_atrakcja_lng'             => 14.5420,
            ],
            'categories' => [$natura ? $natura->term_id : 0, $rodzinnie ? $rodzinnie->term_id : 0],
        ],
        [
            'title'   => 'Filharmonia Szczecińska',
            'excerpt' => 'Nowoczesny budynek filharmonii wyróżniony nagrodą Miesa van der Rohe.',
            'content' => '<p>Filharmonia im. Mieczysława Karłowicza to architektoniczny klejnot Szczecina. Nowy budynek, oddany do użytku w 2014 roku, zaprojektowało hiszpańskie studio Barozzi Veiga.</p><p>Obiekt zdobył prestiżową nagrodę Miesa van der Rohe dla najlepszej europejskiej architektury. Oferuje doskonałą akustykę i nowoczesne zaplecze dla koncertów symfonicznych.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '2-3 godz.',
                '_atrakcja_czy_platne'      => '1',
                '_atrakcja_adres'           => 'ul. Małopolska 48, 70-515 Szczecin',
                '_atrakcja_godziny'         => 'Wg harmonogramu wydarzeń',
                '_atrakcja_bilet_info'      => 'Ceny zależne od wydarzenia',
                '_atrakcja_lat'             => 53.4289,
                '_atrakcja_lng'             => 14.5570,
                '_atrakcja_website'         => 'https://filharmonia.szczecin.pl',
            ],
            'categories' => [$klasyki ? $klasyki->term_id : 0, $na_deszcz ? $na_deszcz->term_id : 0],
        ],
        [
            'title'   => 'Jasne Błonia',
            'excerpt' => 'Rozległa łąka parkowa idealna na spacery i rekreację.',
            'content' => '<p>Jasne Błonia to rozległa, otwarta przestrzeń zielona w centrum Szczecina. Ten popularny teren rekreacyjny jest ulubionym miejscem mieszkańców na spacery, jogging i pikniki.</p><p>Od strony ul. Piastów znajduje się pomnik Czynu Polaków, a całość otacza aleja z ławkami. To idealne miejsce na aktywny wypoczynek w każdą pogodę.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '30-60 min',
                '_atrakcja_czy_platne'      => '0',
                '_atrakcja_adres'           => 'al. Wojska Polskiego, 70-471 Szczecin',
                '_atrakcja_godziny'         => 'Dostępne całą dobę',
                '_atrakcja_lat'             => 53.4320,
                '_atrakcja_lng'             => 14.5380,
            ],
            'categories' => [$natura ? $natura->term_id : 0, $rodzinnie ? $rodzinnie->term_id : 0],
        ],
        [
            'title'   => 'Centrum Dialogu Przełomy',
            'excerpt' => 'Nowoczesne muzeum poświęcone historii Szczecina i regionu.',
            'content' => '<p>Centrum Dialogu Przełomy to interaktywne muzeum opowiadające o najważniejszych momentach w historii Szczecina i Pomorza Zachodniego.</p><p>Wystawa koncentruje się na przełomowych wydarzeniach: Grudniu 1970, Sierpniu 1980 i przemianach po 1989 roku. Nowoczesna ekspozycja wykorzystuje multimedia i autentyczne przedmioty.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-2 godz.',
                '_atrakcja_czy_platne'      => '1',
                '_atrakcja_adres'           => 'pl. Solidarności 1, 70-515 Szczecin',
                '_atrakcja_godziny'         => 'Wt-Nd: 10:00-18:00',
                '_atrakcja_bilet_info'      => 'Normalny: 12 zł, Ulgowy: 8 zł',
                '_atrakcja_lat'             => 53.4278,
                '_atrakcja_lng'             => 14.5552,
            ],
            'categories' => [$na_deszcz ? $na_deszcz->term_id : 0, $zima ? $zima->term_id : 0],
        ],
        [
            'title'   => 'Ogród Różany',
            'excerpt' => 'Zabytkowy ogród z setkami odmian róż i piękną architekturą.',
            'content' => '<p>Ogród Różany w Szczecinie to jedno z najpiękniejszych miejsc w mieście. Założony na początku XX wieku, zachwyca kolekcją kilkuset odmian róż.</p><p>Najlepszą porą na wizytę jest okres od maja do września, gdy róże są w pełni kwitnienia. Ogród oferuje też zabytkową architekturę, fontanny i malownicze alejki.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-2 godz.',
                '_atrakcja_czy_platne'      => '0',
                '_atrakcja_adres'           => 'ul. Ogrodowa, 71-073 Szczecin',
                '_atrakcja_godziny'         => 'Dostępny całą dobę',
                '_atrakcja_lat'             => 53.4420,
                '_atrakcja_lng'             => 14.5280,
            ],
            'categories' => [$natura ? $natura->term_id : 0],
        ],
        [
            'title'   => 'Muzeum Techniki i Komunikacji',
            'excerpt' => 'Fascynująca kolekcja zabytkowych tramwajów, autobusów i pojazdów.',
            'content' => '<p>Muzeum Techniki i Komunikacji mieści się w zabytkowej zajezdni tramwajowej. Ekspozycja prezentuje historię transportu miejskiego w Szczecinie.</p><p>Można tu zobaczyć zabytkowe tramwaje, autobusy i samochody. Muzeum organizuje też przejazdy historycznymi pojazdami po mieście.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-2 godz.',
                '_atrakcja_czy_platne'      => '1',
                '_atrakcja_adres'           => 'ul. Niemierzyńska 18a, 71-441 Szczecin',
                '_atrakcja_godziny'         => 'Wt-Nd: 10:00-16:00',
                '_atrakcja_bilet_info'      => 'Normalny: 10 zł, Ulgowy: 5 zł',
                '_atrakcja_lat'             => 53.4380,
                '_atrakcja_lng'             => 14.5650,
            ],
            'categories' => [$rodzinnie ? $rodzinnie->term_id : 0, $na_deszcz ? $na_deszcz->term_id : 0],
        ],
        [
            'title'   => 'Jezioro Szmaragdowe',
            'excerpt' => 'Malownicze jezioro o intensywnie zielonym kolorze wody.',
            'content' => '<p>Jezioro Szmaragdowe to unikalna atrakcja przyrodnicza Szczecina. Swoją nazwę zawdzięcza niezwykłemu, szmaragdowemu kolorowi wody.</p><p>Wokół jeziora prowadzą ścieżki spacerowe, a w pobliżu znajdują się pozostałości XIX-wiecznej sztolni. To idealne miejsce na krótki wypad za miasto.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-2 godz.',
                '_atrakcja_czy_platne'      => '0',
                '_atrakcja_adres'           => 'Jezioro Szmaragdowe, 71-001 Szczecin',
                '_atrakcja_godziny'         => 'Dostępne całą dobę',
                '_atrakcja_lat'             => 53.4520,
                '_atrakcja_lng'             => 14.5120,
            ],
            'categories' => [$natura ? $natura->term_id : 0],
        ],
        [
            'title'   => 'Lodowisko Floating Arena',
            'excerpt' => 'Nowoczesne lodowisko na wodzie - idealne na zimową rozrywkę.',
            'content' => '<p>Floating Arena to unikalne lodowisko usytuowane na pontonach na Odrze. Zimą oferuje ślizgawkę z widokiem na Wały Chrobrego.</p><p>Obiekt posiada wypożyczalnię łyżew, kawiarenkę i ogrzewane zaplecze. To idealne miejsce na aktywne spędzenie czasu zimą.</p>',
            'meta'    => [
                '_atrakcja_czas_zwiedzania' => '1-3 godz.',
                '_atrakcja_czy_platne'      => '1',
                '_atrakcja_adres'           => 'Bulwar Gdyński, 70-660 Szczecin',
                '_atrakcja_godziny'         => 'Sezon zimowy: 10:00-21:00',
                '_atrakcja_bilet_info'      => 'Wstęp + wypożyczenie łyżew: 25 zł',
                '_atrakcja_lat'             => 53.4250,
                '_atrakcja_lng'             => 14.5550,
            ],
            'categories' => [$zima ? $zima->term_id : 0, $rodzinnie ? $rodzinnie->term_id : 0],
        ],
    ];

    foreach ($attractions as $attraction) {
        // Check if already exists
        $existing = get_page_by_title($attraction['title'], OBJECT, 'atrakcja');
        if ($existing) {
            continue;
        }

        $post_id = wp_insert_post([
            'post_title'   => $attraction['title'],
            'post_excerpt' => $attraction['excerpt'],
            'post_content' => $attraction['content'],
            'post_status'  => 'publish',
            'post_type'    => 'atrakcja',
        ]);

        if ($post_id && !is_wp_error($post_id)) {
            // Add meta
            foreach ($attraction['meta'] as $key => $value) {
                update_post_meta($post_id, $key, $value);
            }

            // Add categories
            $category_ids = array_filter($attraction['categories']);
            if (!empty($category_ids)) {
                wp_set_object_terms($post_id, $category_ids, 'kategoria_atrakcji');
            }
        }
    }

    // Create sample blog posts
    $blog_posts = [
        [
            'title'   => 'Top 10 atrakcji Szczecina, które musisz zobaczyć',
            'excerpt' => 'Odkryj najważniejsze miejsca w Szczecinie - od historycznych zabytków po nowoczesne obiekty kulturalne.',
            'content' => '<p>Szczecin to miasto pełne niespodzianek. Oto lista 10 atrakcji, które musisz odwiedzić podczas pobytu w stolicy Pomorza Zachodniego.</p><h2>1. Wały Chrobrego</h2><p>Monumentalny taras widokowy nad Odrą to bez wątpienia symbol miasta. Spacer promenadą o zachodzie słońca to niezapomniane przeżycie.</p><h2>2. Zamek Książąt Pomorskich</h2><p>Historyczna siedziba dynastii Gryfitów zachwyca renesansową architekturą i bogatą ofertą kulturalną.</p><p>Lista to dopiero początek - Szczecin ma znacznie więcej do zaoferowania!</p>',
        ],
        [
            'title'   => 'Szczecin z dziećmi - najlepsze atrakcje dla rodzin',
            'excerpt' => 'Planujesz rodzinny wypad do Szczecina? Sprawdź nasze propozycje na aktywny weekend z dziećmi.',
            'content' => '<p>Szczecin to doskonały kierunek na rodzinny weekend. Miasto oferuje wiele atrakcji przyjaznych dzieciom.</p><h2>Parki i tereny zielone</h2><p>Park Kasprowicza z placami zabaw, Jasne Błonia idealne na piknik, a latem - kąpieliska nad jeziorami.</p><h2>Muzea i edukacja</h2><p>Muzeum Techniki i Komunikacji zachwyci małych miłośników pojazdów, a Centrum Dialogu Przełomy to interaktywna lekcja historii.</p>',
        ],
        [
            'title'   => 'Spacer architektoniczny po Szczecinie',
            'excerpt' => 'Szczecin to skarbnica architektury - od gotyku po nagradzaną współczesność. Zabieramy was na spacer.',
            'content' => '<p>Architektura Szczecina to fascynująca mieszanka stylów i epok. Od średniowiecznych kościołów po nagrodzoną Filharmonię.</p><h2>Secesja i modernizm</h2><p>Dzielnica Pogodno zachwyca willami z początku XX wieku, a Wały Chrobrego reprezentują monumentalny historyzm.</p><h2>Współczesność</h2><p>Filharmonia Szczecińska zdobyła nagrodę Miesa van der Rohe, a Centrum Dialogu Przełomy wpisuje się w krajobraz Placu Solidarności.</p>',
        ],
    ];

    // Create blog category if not exists
    $blog_category = get_term_by('slug', 'przewodnik', 'category');
    if (!$blog_category) {
        $result = wp_insert_term(__('Przewodnik', 'seeszczecin'), 'category', ['slug' => 'przewodnik']);
        $blog_category_id = is_wp_error($result) ? 0 : $result['term_id'];
    } else {
        $blog_category_id = $blog_category->term_id;
    }

    foreach ($blog_posts as $post) {
        $existing = get_page_by_title($post['title'], OBJECT, 'post');
        if ($existing) {
            continue;
        }

        $post_id = wp_insert_post([
            'post_title'   => $post['title'],
            'post_excerpt' => $post['excerpt'],
            'post_content' => $post['content'],
            'post_status'  => 'publish',
            'post_type'    => 'post',
        ]);

        if ($post_id && !is_wp_error($post_id) && $blog_category_id) {
            wp_set_object_terms($post_id, [$blog_category_id], 'category');
        }
    }

    // Mark demo as imported
    update_option('seeszczecin_demo_imported', true);
}

