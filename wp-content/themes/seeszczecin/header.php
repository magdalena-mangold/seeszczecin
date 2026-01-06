<?php
/**
 * Theme Header
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <?php // Meta description placeholder - can be enhanced with custom fields ?>
    <?php if (is_singular() && $meta_desc = get_post_meta(get_the_ID(), '_seeszczecin_meta_description', true)) : ?>
        <meta name="description" content="<?php echo esc_attr($meta_desc); ?>">
    <?php elseif (is_front_page()) : ?>
        <meta name="description" content="<?php echo esc_attr__('SeeSzczecin - Twój przewodnik po Szczecinie. Odkryj atrakcje turystyczne, zaplanuj wycieczki i poznaj miasto.', 'seeszczecin'); ?>">
    <?php endif; ?>

    <?php // Open Graph placeholders ?>
    <meta property="og:locale" content="pl_PL">
    <meta property="og:type" content="<?php echo is_singular() ? 'article' : 'website'; ?>">
    <meta property="og:site_name" content="<?php bloginfo('name'); ?>">
    <?php if (is_singular() && has_post_thumbnail()) : ?>
        <meta property="og:image" content="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>">
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">
    <?php esc_html_e('Przejdź do treści', 'seeszczecin'); ?>
</a>

<header class="site-header" id="site-header">
    <div class="container">
        <div class="site-header__inner">
            
            <?php // Site logo/branding ?>
            <div class="site-header__brand">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-header__logo" rel="home">
                        <span class="site-header__logo-text">
                            <span class="site-header__logo-see">See</span><span class="site-header__logo-szczecin">Szczecin</span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>

            <?php // Primary navigation ?>
            <nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e('Menu główne', 'seeszczecin'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'menu_class'     => 'site-nav__list',
                    'container'      => false,
                    'fallback_cb'    => 'seeszczecin_fallback_menu',
                    'depth'          => 2,
                ]);
                ?>
            </nav>

            <?php // Mobile menu toggle ?>
            <button 
                class="site-header__menu-toggle" 
                id="menu-toggle"
                type="button"
                aria-controls="site-nav"
                aria-expanded="false"
                aria-label="<?php esc_attr_e('Otwórz menu', 'seeszczecin'); ?>"
            >
                <span class="site-header__menu-toggle-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

        </div>
    </div>
</header>

