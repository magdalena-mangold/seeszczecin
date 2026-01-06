<?php
/**
 * Template Part: Related Attractions Section (for blog single)
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

// Only show on single posts
if (!is_singular('post')) {
    return;
}

$attractions = seeszczecin_get_random_attractions(4);

if (!$attractions->have_posts()) {
    return;
}
?>

<section class="section section--alt related-attractions">
    <div class="container">
        <header class="section__header">
            <h2 class="section__title"><?php esc_html_e('Odkryj atrakcje', 'seeszczecin'); ?></h2>
            <p class="section__subtitle"><?php esc_html_e('Miejsca warte odwiedzenia w Szczecinie', 'seeszczecin'); ?></p>
        </header>

        <div class="cards-grid cards-grid--4">
            <?php while ($attractions->have_posts()) : $attractions->the_post(); ?>
                <?php get_template_part('template-parts/cards/card', 'attraction'); ?>
            <?php endwhile; ?>
        </div>

        <div class="text-center mt-8">
            <a href="<?php echo esc_url(get_post_type_archive_link('atrakcja')); ?>" class="btn btn--outline">
                <?php esc_html_e('Zobacz wszystkie atrakcje', 'seeszczecin'); ?>
            </a>
        </div>
    </div>
</section>

<?php wp_reset_postdata(); ?>

