<?php
/**
 * Blog Home Template (Posts Page)
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php // Page Header ?>
    <header class="archive-header">
        <div class="container">
            <h1 class="archive-header__title"><?php esc_html_e('Blog', 'seeszczecin'); ?></h1>
            <div class="archive-header__description">
                <p><?php esc_html_e('Inspiracje, porady i ciekawostki o Szczecinie.', 'seeszczecin'); ?></p>
            </div>
        </div>
    </header>

    <div class="section">
        <div class="container">

            <?php // Category filter ?>
            <?php
            $categories = get_categories([
                'orderby' => 'name',
                'order'   => 'ASC',
                'hide_empty' => true,
            ]);
            
            if ($categories) : ?>
                <div class="archive-filters">
                    <div class="archive-filters__categories">
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" 
                           class="archive-filters__category <?php echo !is_category() ? 'is-active' : ''; ?>">
                            <?php esc_html_e('Wszystkie', 'seeszczecin'); ?>
                        </a>
                        <?php foreach ($categories as $category) : ?>
                            <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" 
                               class="archive-filters__category <?php echo is_category($category->term_id) ? 'is-active' : ''; ?>">
                                <?php echo esc_html($category->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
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
                    <p><?php esc_html_e('Na blogu nie ma jeszcze żadnych wpisów.', 'seeszczecin'); ?></p>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <?php // CTA Section ?>
    <section class="section section--alt">
        <div class="container">
            <div class="teaser">
                <div class="teaser__content">
                    <h2 class="teaser__title"><?php esc_html_e('Odkryj atrakcje Szczecina', 'seeszczecin'); ?></h2>
                    <p class="teaser__description">
                        <?php esc_html_e('Przeglądaj miejsca warte odwiedzenia i zaplanuj swoją podróż po mieście.', 'seeszczecin'); ?>
                    </p>
                    <a href="<?php echo esc_url(get_post_type_archive_link('atrakcja')); ?>" class="btn btn--primary btn--lg">
                        <?php esc_html_e('Zobacz atrakcje', 'seeszczecin'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
                <div class="teaser__image">
                    <img src="<?php echo esc_url(SEESZCZECIN_URI . '/assets/img/atrakcje-placeholder.jpg'); ?>" 
                         alt="<?php esc_attr_e('Atrakcje Szczecina', 'seeszczecin'); ?>"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();

