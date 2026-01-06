<?php
/**
 * Template Part: Related Posts Section
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

// Only show on single posts
if (!is_singular('post')) {
    return;
}

$related = seeszczecin_get_related_posts(get_the_ID(), 3);

if (!$related->have_posts()) {
    return;
}
?>

<section class="section related-posts">
    <div class="container">
        <header class="section__header">
            <h2 class="section__title"><?php esc_html_e('Podobne artykuły', 'seeszczecin'); ?></h2>
        </header>

        <div class="posts-grid">
            <?php while ($related->have_posts()) : $related->the_post(); ?>
                <?php get_template_part('template-parts/cards/card', 'post'); ?>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php wp_reset_postdata(); ?>

