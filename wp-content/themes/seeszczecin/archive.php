<?php
/**
 * Archive Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <header class="archive-header">
        <div class="container">
            <?php the_archive_title('<h1 class="archive-header__title">', '</h1>'); ?>
            <?php the_archive_description('<div class="archive-header__description">', '</div>'); ?>
        </div>
    </header>

    <div class="section">
        <div class="container">

            <?php if (have_posts()) : ?>
                
                <?php // Category filter for blog archive ?>
                <?php if (is_home() || is_category()) : ?>
                    <div class="archive-filters">
                        <?php
                        $categories = get_categories([
                            'orderby' => 'name',
                            'order'   => 'ASC',
                            'hide_empty' => true,
                        ]);
                        
                        if ($categories) : ?>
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
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="posts-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/cards/card', 'post'); ?>
                    <?php endwhile; ?>
                </div>

                <?php seeszczecin_pagination(); ?>

            <?php else : ?>
                
                <div class="no-results">
                    <h2><?php esc_html_e('Brak wpisów', 'seeszczecin'); ?></h2>
                    <p><?php esc_html_e('W tej kategorii nie ma jeszcze żadnych wpisów.', 'seeszczecin'); ?></p>
                </div>

            <?php endif; ?>

        </div>
    </div>

</main>

<?php
get_footer();

