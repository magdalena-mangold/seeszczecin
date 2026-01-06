<?php
/**
 * SeeSzczecin Theme Functions
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// Theme version
define('SEESZCZECIN_VERSION', '1.0.0');
define('SEESZCZECIN_DIR', get_template_directory());
define('SEESZCZECIN_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function seeszczecin_setup(): void {
    // Load text domain for translations
    load_theme_textdomain('seeszczecin', SEESZCZECIN_DIR . '/languages');

    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');

    // Custom image sizes
    add_image_size('card-thumbnail', 400, 300, true);
    add_image_size('card-large', 600, 400, true);
    add_image_size('hero-image', 1920, 800, true);
    add_image_size('attraction-gallery', 800, 600, true);

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Menu główne', 'seeszczecin'),
        'footer'  => __('Menu stopki', 'seeszczecin'),
    ]);
}
add_action('after_setup_theme', 'seeszczecin_setup');

/**
 * Enqueue styles and scripts
 */
function seeszczecin_scripts(): void {
    // Google Fonts - Outfit and DM Sans
    wp_enqueue_style(
        'seeszczecin-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Outfit:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'seeszczecin-style',
        get_stylesheet_uri(),
        ['seeszczecin-fonts'],
        SEESZCZECIN_VERSION
    );

    // Additional CSS
    wp_enqueue_style(
        'seeszczecin-main',
        SEESZCZECIN_URI . '/assets/css/main.css',
        ['seeszczecin-style'],
        SEESZCZECIN_VERSION
    );

    // Single attraction CSS
    if (is_singular('atrakcja')) {
        wp_enqueue_style(
            'seeszczecin-single-attraction',
            SEESZCZECIN_URI . '/assets/css/single-attraction.css',
            ['seeszczecin-main'],
            SEESZCZECIN_VERSION
        );
    }

    // Main JavaScript
    wp_enqueue_script(
        'seeszczecin-main',
        SEESZCZECIN_URI . '/assets/js/main.js',
        [],
        SEESZCZECIN_VERSION,
        true
    );

    // Localize script for AJAX
    wp_localize_script('seeszczecin-main', 'seeszczecin', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('seeszczecin_nonce'),
        'strings' => [
            'loading'      => __('Ładowanie...', 'seeszczecin'),
            'error'        => __('Wystąpił błąd. Spróbuj ponownie.', 'seeszczecin'),
            'noResults'    => __('Brak wyników', 'seeszczecin'),
            'menuOpen'     => __('Otwórz menu', 'seeszczecin'),
            'menuClose'    => __('Zamknij menu', 'seeszczecin'),
        ],
    ]);

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'seeszczecin_scripts');

/**
 * Include additional functionality files
 */
require_once SEESZCZECIN_DIR . '/inc/custom-post-types.php';
require_once SEESZCZECIN_DIR . '/inc/meta-boxes.php';
require_once SEESZCZECIN_DIR . '/inc/template-functions.php';
require_once SEESZCZECIN_DIR . '/inc/contact-form.php';
require_once SEESZCZECIN_DIR . '/inc/theme-activation.php';

/**
 * Custom excerpt length
 */
function seeszczecin_excerpt_length(int $length): int {
    return 25;
}
add_filter('excerpt_length', 'seeszczecin_excerpt_length');

/**
 * Custom excerpt more
 */
function seeszczecin_excerpt_more(string $more): string {
    return '...';
}
add_filter('excerpt_more', 'seeszczecin_excerpt_more');

/**
 * Add custom image sizes to media selector
 */
function seeszczecin_image_size_names(array $sizes): array {
    return array_merge($sizes, [
        'card-thumbnail'     => __('Miniatura karty', 'seeszczecin'),
        'card-large'         => __('Duża karta', 'seeszczecin'),
        'hero-image'         => __('Obrazek hero', 'seeszczecin'),
        'attraction-gallery' => __('Galeria atrakcji', 'seeszczecin'),
    ]);
}
add_filter('image_size_names_choose', 'seeszczecin_image_size_names');

/**
 * Disable WordPress emoji
 */
function seeszczecin_disable_emojis(): void {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'seeszczecin_disable_emojis');

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Add defer attribute to scripts
 */
function seeszczecin_defer_scripts(string $tag, string $handle): string {
    $defer_scripts = ['seeszczecin-main'];
    
    if (in_array($handle, $defer_scripts, true)) {
        return str_replace(' src', ' defer src', $tag);
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'seeszczecin_defer_scripts', 10, 2);

/**
 * Modify archive title
 */
function seeszczecin_archive_title(string $title): string {
    if (is_post_type_archive('atrakcja')) {
        return __('Atrakcje Szczecina', 'seeszczecin');
    }
    
    if (is_tax('kategoria_atrakcji')) {
        return single_term_title('', false);
    }
    
    if (is_category()) {
        return single_cat_title('', false);
    }
    
    if (is_tag()) {
        return single_tag_title('', false);
    }
    
    return $title;
}
add_filter('get_the_archive_title', 'seeszczecin_archive_title');

/**
 * Body classes
 */
function seeszczecin_body_classes(array $classes): array {
    // Add class for singular pages
    if (is_singular()) {
        $classes[] = 'is-singular';
    }
    
    // Add class for pages with no sidebar
    $classes[] = 'no-sidebar';
    
    // Add class for front page
    if (is_front_page()) {
        $classes[] = 'is-front-page';
    }
    
    return $classes;
}
add_filter('body_class', 'seeszczecin_body_classes');

/**
 * Widget areas
 */
function seeszczecin_widgets_init(): void {
    register_sidebar([
        'name'          => __('Stopka - Kolumna 1', 'seeszczecin'),
        'id'            => 'footer-1',
        'description'   => __('Widżety wyświetlane w pierwszej kolumnie stopki.', 'seeszczecin'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget__title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Stopka - Kolumna 2', 'seeszczecin'),
        'id'            => 'footer-2',
        'description'   => __('Widżety wyświetlane w drugiej kolumnie stopki.', 'seeszczecin'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget__title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Stopka - Kolumna 3', 'seeszczecin'),
        'id'            => 'footer-3',
        'description'   => __('Widżety wyświetlane w trzeciej kolumnie stopki.', 'seeszczecin'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget__title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'seeszczecin_widgets_init');

