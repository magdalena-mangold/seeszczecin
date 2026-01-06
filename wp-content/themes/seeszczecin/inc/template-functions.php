<?php
/**
 * Template Functions and Helpers
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Custom pagination
 */
function seeszczecin_pagination(): void {
    global $wp_query;

    if ($wp_query->max_num_pages <= 1) {
        return;
    }

    $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;

    echo '<nav class="pagination" aria-label="' . esc_attr__('Nawigacja stron', 'seeszczecin') . '">';
    
    echo paginate_links([
        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format'    => '?paged=%#%',
        'current'   => $paged,
        'total'     => $wp_query->max_num_pages,
        'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>',
        'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>',
    ]);

    echo '</nav>';
}

/**
 * Fallback menu if no menu is assigned
 */
function seeszczecin_fallback_menu(): void {
    ?>
    <ul class="site-nav__list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Start', 'seeszczecin'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/atrakcje')); ?>"><?php esc_html_e('Atrakcje', 'seeszczecin'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/informator')); ?>"><?php esc_html_e('Informator Turysty', 'seeszczecin'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/blog')); ?>"><?php esc_html_e('Blog', 'seeszczecin'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>"><?php esc_html_e('Kontakt', 'seeszczecin'); ?></a></li>
    </ul>
    <?php
}

/**
 * Get estimated reading time
 */
function seeszczecin_reading_time(): string {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Assuming 200 words per minute

    return sprintf(
        /* translators: %d: Number of minutes */
        _n('%d min czytania', '%d min czytania', $reading_time, 'seeszczecin'),
        $reading_time
    );
}

/**
 * Get attraction categories for display
 */
function seeszczecin_get_attraction_categories(int $post_id = 0): array {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $terms = get_the_terms($post_id, 'kategoria_atrakcji');

    if (is_wp_error($terms) || empty($terms)) {
        return [];
    }

    return $terms;
}

/**
 * Get attraction meta data
 */
function seeszczecin_get_attraction_meta(int $post_id = 0): array {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    return [
        'czas_zwiedzania' => get_post_meta($post_id, '_atrakcja_czas_zwiedzania', true),
        'czy_platne'      => get_post_meta($post_id, '_atrakcja_czy_platne', true),
        'adres'           => get_post_meta($post_id, '_atrakcja_adres', true),
        'godziny'         => get_post_meta($post_id, '_atrakcja_godziny', true),
        'bilet_info'      => get_post_meta($post_id, '_atrakcja_bilet_info', true),
        'lat'             => get_post_meta($post_id, '_atrakcja_lat', true),
        'lng'             => get_post_meta($post_id, '_atrakcja_lng', true),
        'website'         => get_post_meta($post_id, '_atrakcja_website', true),
    ];
}

/**
 * Check if attraction is free
 */
function seeszczecin_is_attraction_free(int $post_id = 0): bool {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $czy_platne = get_post_meta($post_id, '_atrakcja_czy_platne', true);
    
    return empty($czy_platne) || $czy_platne === '0';
}

/**
 * Get related attractions by category
 */
function seeszczecin_get_related_attractions(int $post_id = 0, int $count = 4): WP_Query {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $terms = get_the_terms($post_id, 'kategoria_atrakcji');
    $term_ids = [];

    if (!is_wp_error($terms) && !empty($terms)) {
        $term_ids = wp_list_pluck($terms, 'term_id');
    }

    $args = [
        'post_type'      => 'atrakcja',
        'posts_per_page' => $count,
        'post__not_in'   => [$post_id],
        'orderby'        => 'rand',
    ];

    if (!empty($term_ids)) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'kategoria_atrakcji',
                'field'    => 'term_id',
                'terms'    => $term_ids,
            ],
        ];
    }

    return new WP_Query($args);
}

/**
 * Get random attractions for blog single
 */
function seeszczecin_get_random_attractions(int $count = 4): WP_Query {
    return new WP_Query([
        'post_type'      => 'atrakcja',
        'posts_per_page' => $count,
        'orderby'        => 'rand',
    ]);
}

/**
 * Get related posts
 */
function seeszczecin_get_related_posts(int $post_id = 0, int $count = 3): WP_Query {
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    $categories = get_the_category($post_id);
    $category_ids = [];

    if (!empty($categories)) {
        $category_ids = wp_list_pluck($categories, 'term_id');
    }

    $args = [
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'post__not_in'   => [$post_id],
        'orderby'        => 'rand',
    ];

    if (!empty($category_ids)) {
        $args['category__in'] = $category_ids;
    }

    return new WP_Query($args);
}

/**
 * Get latest blog posts
 */
function seeszczecin_get_latest_posts(int $count = 6): WP_Query {
    return new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
    ]);
}

/**
 * Get top attractions
 */
function seeszczecin_get_top_attractions(int $count = 12): WP_Query {
    return new WP_Query([
        'post_type'      => 'atrakcja',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
}

/**
 * Get all attraction categories
 */
function seeszczecin_get_all_attraction_categories(): array {
    $terms = get_terms([
        'taxonomy'   => 'kategoria_atrakcji',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    if (is_wp_error($terms)) {
        return [];
    }

    return $terms;
}

/**
 * Get category icon SVG
 */
function seeszczecin_get_category_icon(string $slug): string {
    $icons = [
        'klasyki' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>',
        'natura' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
        'rodzinnie' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'na-deszcz' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M16 14v6"/><path d="M8 14v6"/><path d="M12 16v6"/></svg>',
        'zima' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="2" y1="12" x2="22" y2="12"/><line x1="12" y1="2" x2="12" y2="22"/><path d="m20 16-4-4 4-4"/><path d="m4 8 4 4-4 4"/><path d="m16 4-4 4-4-4"/><path d="m8 20 4-4 4 4"/></svg>',
    ];

    return $icons[$slug] ?? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';
}

/**
 * Get service icon SVG
 */
function seeszczecin_get_service_icon(string $service): string {
    $icons = [
        'noclegi' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>',
        'wycieczki' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
        'rowery' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/></svg>',
        'karaoke' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="22"/></svg>',
    ];

    return $icons[$service] ?? '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>';
}

/**
 * Output SVG icon
 */
function seeszczecin_icon(string $name, array $attrs = []): void {
    $icons = [
        'clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'map-pin' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'ticket' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>',
        'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'globe' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'chevron-down' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
        'check' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'x' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'search' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'car' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>',
        'parking' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>',
        'bus' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>',
        'baby' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h.01"/><path d="M15 12h.01"/><path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M19 6.3a9 9 0 0 1 1.8 3.9 2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/></svg>',
        'free' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    ];

    $svg = $icons[$name] ?? '';
    
    if ($svg && !empty($attrs)) {
        $attr_string = '';
        foreach ($attrs as $key => $value) {
            $attr_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
        }
        $svg = str_replace('<svg ', '<svg ' . $attr_string . ' ', $svg);
    }

    echo $svg;
}

/**
 * Get page ID by slug
 */
function seeszczecin_get_page_id_by_slug(string $slug): int {
    $page = get_page_by_path($slug);
    return $page ? $page->ID : 0;
}

/**
 * Check if current page is a specific template
 */
function seeszczecin_is_template(string $template): bool {
    return is_page_template('templates/template-' . $template . '.php');
}

/**
 * Output breadcrumbs
 */
function seeszczecin_breadcrumbs(): void {
    if (is_front_page()) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__('Nawigacja okruszkowa', 'seeszczecin') . '">';
    echo '<ol class="breadcrumbs__list">';
    
    // Home
    echo '<li class="breadcrumbs__item">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Start', 'seeszczecin') . '</a>';
    echo '</li>';

    if (is_singular('atrakcja')) {
        echo '<li class="breadcrumbs__item">';
        echo '<a href="' . esc_url(get_post_type_archive_link('atrakcja')) . '">' . esc_html__('Atrakcje', 'seeszczecin') . '</a>';
        echo '</li>';
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>';
        echo '</li>';
    } elseif (is_post_type_archive('atrakcja')) {
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html__('Atrakcje', 'seeszczecin') . '</span>';
        echo '</li>';
    } elseif (is_tax('kategoria_atrakcji')) {
        echo '<li class="breadcrumbs__item">';
        echo '<a href="' . esc_url(get_post_type_archive_link('atrakcja')) . '">' . esc_html__('Atrakcje', 'seeszczecin') . '</a>';
        echo '</li>';
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html(single_term_title('', false)) . '</span>';
        echo '</li>';
    } elseif (is_singular('post')) {
        $blog_page_id = get_option('page_for_posts');
        if ($blog_page_id) {
            echo '<li class="breadcrumbs__item">';
            echo '<a href="' . esc_url(get_permalink($blog_page_id)) . '">' . esc_html__('Blog', 'seeszczecin') . '</a>';
            echo '</li>';
        }
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>';
        echo '</li>';
    } elseif (is_page()) {
        $ancestors = get_post_ancestors(get_the_ID());
        if ($ancestors) {
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor_id) {
                echo '<li class="breadcrumbs__item">';
                echo '<a href="' . esc_url(get_permalink($ancestor_id)) . '">' . esc_html(get_the_title($ancestor_id)) . '</a>';
                echo '</li>';
            }
        }
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html(get_the_title()) . '</span>';
        echo '</li>';
    } elseif (is_category()) {
        $blog_page_id = get_option('page_for_posts');
        if ($blog_page_id) {
            echo '<li class="breadcrumbs__item">';
            echo '<a href="' . esc_url(get_permalink($blog_page_id)) . '">' . esc_html__('Blog', 'seeszczecin') . '</a>';
            echo '</li>';
        }
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html(single_cat_title('', false)) . '</span>';
        echo '</li>';
    } elseif (is_search()) {
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html__('Wyniki wyszukiwania', 'seeszczecin') . '</span>';
        echo '</li>';
    } elseif (is_404()) {
        echo '<li class="breadcrumbs__item breadcrumbs__item--current">';
        echo '<span aria-current="page">' . esc_html__('Strona nie znaleziona', 'seeszczecin') . '</span>';
        echo '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}

