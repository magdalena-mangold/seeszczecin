<?php
/**
 * Custom Post Types Registration
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Type: Atrakcje
 */
function seeszczecin_register_atrakcje_cpt(): void {
    $labels = [
        'name'                  => _x('Atrakcje', 'Post Type General Name', 'seeszczecin'),
        'singular_name'         => _x('Atrakcja', 'Post Type Singular Name', 'seeszczecin'),
        'menu_name'             => __('Atrakcje', 'seeszczecin'),
        'name_admin_bar'        => __('Atrakcja', 'seeszczecin'),
        'archives'              => __('Archiwum atrakcji', 'seeszczecin'),
        'attributes'            => __('Atrybuty atrakcji', 'seeszczecin'),
        'parent_item_colon'     => __('Nadrzędna atrakcja:', 'seeszczecin'),
        'all_items'             => __('Wszystkie atrakcje', 'seeszczecin'),
        'add_new_item'          => __('Dodaj nową atrakcję', 'seeszczecin'),
        'add_new'               => __('Dodaj nową', 'seeszczecin'),
        'new_item'              => __('Nowa atrakcja', 'seeszczecin'),
        'edit_item'             => __('Edytuj atrakcję', 'seeszczecin'),
        'update_item'           => __('Zaktualizuj atrakcję', 'seeszczecin'),
        'view_item'             => __('Zobacz atrakcję', 'seeszczecin'),
        'view_items'            => __('Zobacz atrakcje', 'seeszczecin'),
        'search_items'          => __('Szukaj atrakcji', 'seeszczecin'),
        'not_found'             => __('Nie znaleziono', 'seeszczecin'),
        'not_found_in_trash'    => __('Nie znaleziono w koszu', 'seeszczecin'),
        'featured_image'        => __('Zdjęcie wyróżniające', 'seeszczecin'),
        'set_featured_image'    => __('Ustaw zdjęcie wyróżniające', 'seeszczecin'),
        'remove_featured_image' => __('Usuń zdjęcie wyróżniające', 'seeszczecin'),
        'use_featured_image'    => __('Użyj jako zdjęcie wyróżniające', 'seeszczecin'),
        'insert_into_item'      => __('Wstaw do atrakcji', 'seeszczecin'),
        'uploaded_to_this_item' => __('Przesłane do tej atrakcji', 'seeszczecin'),
        'items_list'            => __('Lista atrakcji', 'seeszczecin'),
        'items_list_navigation' => __('Nawigacja listy atrakcji', 'seeszczecin'),
        'filter_items_list'     => __('Filtruj listę atrakcji', 'seeszczecin'),
    ];

    $args = [
        'label'               => __('Atrakcja', 'seeszczecin'),
        'description'         => __('Atrakcje turystyczne Szczecina', 'seeszczecin'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'],
        'taxonomies'          => ['kategoria_atrakcji', 'dzielnica'],
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-location-alt',
        'show_in_admin_bar'   => true,
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => 'atrakcje',
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => [
            'slug'       => 'atrakcje',
            'with_front' => false,
        ],
    ];

    register_post_type('atrakcja', $args);
}
add_action('init', 'seeszczecin_register_atrakcje_cpt', 0);

/**
 * Register Taxonomy: Kategoria Atrakcji (hierarchical)
 */
function seeszczecin_register_kategoria_taxonomy(): void {
    $labels = [
        'name'                       => _x('Kategorie atrakcji', 'Taxonomy General Name', 'seeszczecin'),
        'singular_name'              => _x('Kategoria', 'Taxonomy Singular Name', 'seeszczecin'),
        'menu_name'                  => __('Kategorie', 'seeszczecin'),
        'all_items'                  => __('Wszystkie kategorie', 'seeszczecin'),
        'parent_item'                => __('Kategoria nadrzędna', 'seeszczecin'),
        'parent_item_colon'          => __('Kategoria nadrzędna:', 'seeszczecin'),
        'new_item_name'              => __('Nazwa nowej kategorii', 'seeszczecin'),
        'add_new_item'               => __('Dodaj nową kategorię', 'seeszczecin'),
        'edit_item'                  => __('Edytuj kategorię', 'seeszczecin'),
        'update_item'                => __('Zaktualizuj kategorię', 'seeszczecin'),
        'view_item'                  => __('Zobacz kategorię', 'seeszczecin'),
        'separate_items_with_commas' => __('Oddziel kategorie przecinkami', 'seeszczecin'),
        'add_or_remove_items'        => __('Dodaj lub usuń kategorie', 'seeszczecin'),
        'choose_from_most_used'      => __('Wybierz z najczęściej używanych', 'seeszczecin'),
        'popular_items'              => __('Popularne kategorie', 'seeszczecin'),
        'search_items'               => __('Szukaj kategorii', 'seeszczecin'),
        'not_found'                  => __('Nie znaleziono', 'seeszczecin'),
        'no_terms'                   => __('Brak kategorii', 'seeszczecin'),
        'items_list'                 => __('Lista kategorii', 'seeszczecin'),
        'items_list_navigation'      => __('Nawigacja listy kategorii', 'seeszczecin'),
    ];

    $args = [
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => false,
        'show_in_rest'      => true,
        'rewrite'           => [
            'slug'         => 'atrakcje/kategoria',
            'with_front'   => false,
            'hierarchical' => true,
        ],
    ];

    register_taxonomy('kategoria_atrakcji', ['atrakcja'], $args);
}
add_action('init', 'seeszczecin_register_kategoria_taxonomy', 0);

/**
 * Register Taxonomy: Dzielnica (non-hierarchical / tag-like)
 */
function seeszczecin_register_dzielnica_taxonomy(): void {
    $labels = [
        'name'                       => _x('Dzielnice', 'Taxonomy General Name', 'seeszczecin'),
        'singular_name'              => _x('Dzielnica', 'Taxonomy Singular Name', 'seeszczecin'),
        'menu_name'                  => __('Dzielnice', 'seeszczecin'),
        'all_items'                  => __('Wszystkie dzielnice', 'seeszczecin'),
        'new_item_name'              => __('Nazwa nowej dzielnicy', 'seeszczecin'),
        'add_new_item'               => __('Dodaj nową dzielnicę', 'seeszczecin'),
        'edit_item'                  => __('Edytuj dzielnicę', 'seeszczecin'),
        'update_item'                => __('Zaktualizuj dzielnicę', 'seeszczecin'),
        'view_item'                  => __('Zobacz dzielnicę', 'seeszczecin'),
        'separate_items_with_commas' => __('Oddziel dzielnice przecinkami', 'seeszczecin'),
        'add_or_remove_items'        => __('Dodaj lub usuń dzielnice', 'seeszczecin'),
        'choose_from_most_used'      => __('Wybierz z najczęściej używanych', 'seeszczecin'),
        'popular_items'              => __('Popularne dzielnice', 'seeszczecin'),
        'search_items'               => __('Szukaj dzielnic', 'seeszczecin'),
        'not_found'                  => __('Nie znaleziono', 'seeszczecin'),
        'no_terms'                   => __('Brak dzielnic', 'seeszczecin'),
        'items_list'                 => __('Lista dzielnic', 'seeszczecin'),
        'items_list_navigation'      => __('Nawigacja listy dzielnic', 'seeszczecin'),
    ];

    $args = [
        'labels'            => $labels,
        'hierarchical'      => false,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => true,
        'show_in_rest'      => true,
        'rewrite'           => [
            'slug'       => 'atrakcje/dzielnica',
            'with_front' => false,
        ],
    ];

    register_taxonomy('dzielnica', ['atrakcja'], $args);
}
add_action('init', 'seeszczecin_register_dzielnica_taxonomy', 0);

/**
 * Register custom meta fields for Atrakcja CPT
 */
function seeszczecin_register_atrakcja_meta(): void {
    $meta_fields = [
        '_atrakcja_czas_zwiedzania' => [
            'type'         => 'string',
            'description'  => __('Szacowany czas zwiedzania', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_czy_platne' => [
            'type'         => 'boolean',
            'description'  => __('Czy atrakcja jest płatna', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
            'default'      => false,
        ],
        '_atrakcja_adres' => [
            'type'         => 'string',
            'description'  => __('Adres atrakcji', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_godziny' => [
            'type'         => 'string',
            'description'  => __('Godziny otwarcia', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_bilet_info' => [
            'type'         => 'string',
            'description'  => __('Informacje o biletach', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_lat' => [
            'type'         => 'number',
            'description'  => __('Szerokość geograficzna', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_lng' => [
            'type'         => 'number',
            'description'  => __('Długość geograficzna', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
        '_atrakcja_website' => [
            'type'         => 'string',
            'description'  => __('Strona internetowa', 'seeszczecin'),
            'single'       => true,
            'show_in_rest' => true,
        ],
    ];

    foreach ($meta_fields as $meta_key => $args) {
        register_post_meta('atrakcja', $meta_key, $args);
    }
}
add_action('init', 'seeszczecin_register_atrakcja_meta');

/**
 * Flush rewrite rules on theme activation
 */
function seeszczecin_flush_rewrite_rules(): void {
    seeszczecin_register_atrakcje_cpt();
    seeszczecin_register_kategoria_taxonomy();
    seeszczecin_register_dzielnica_taxonomy();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'seeszczecin_flush_rewrite_rules');

