<?php
/**
 * Main Index Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <?php if (is_home() && !is_front_page()) : ?>
            <header class="page-header">
                <h1 class="page-header__title"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/cards/card', 'post'); ?>
                <?php endwhile; ?>
            </div>

            <?php seeszczecin_pagination(); ?>

        <?php else : ?>
            
            <div class="no-results">
                <h2><?php esc_html_e('Brak wpisów', 'seeszczecin'); ?></h2>
                <p><?php esc_html_e('Nie znaleziono żadnych wpisów spełniających kryteria wyszukiwania.', 'seeszczecin'); ?></p>
                
                <?php if (is_search()) : ?>
                    <p><?php esc_html_e('Spróbuj wyszukać z innymi słowami kluczowymi.', 'seeszczecin'); ?></p>
                    <?php get_search_form(); ?>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php
get_footer();

