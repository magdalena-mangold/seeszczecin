<?php
/**
 * Single Post Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            
            <?php // Post header ?>
            <header class="single-post__header">
                <div class="container container--narrow">
                    
                    <?php // Categories ?>
                    <?php if (has_category()) : ?>
                        <div class="single-post__categories">
                            <?php the_category(' '); ?>
                        </div>
                    <?php endif; ?>

                    <h1 class="single-post__title"><?php the_title(); ?></h1>

                    <div class="single-post__meta">
                        <time class="single-post__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                            <?php echo esc_html(get_the_date()); ?>
                        </time>
                        <span class="single-post__author">
                            <?php
                            printf(
                                /* translators: %s: Author name */
                                esc_html__('przez %s', 'seeszczecin'),
                                '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a>'
                            );
                            ?>
                        </span>
                        <?php if (function_exists('seeszczecin_reading_time')) : ?>
                            <span class="single-post__reading-time">
                                <?php echo esc_html(seeszczecin_reading_time()); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                </div>
            </header>

            <?php // Featured image ?>
            <?php if (has_post_thumbnail()) : ?>
                <div class="single-post__thumbnail">
                    <div class="container">
                        <?php the_post_thumbnail('large', ['class' => 'single-post__image']); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php // Post content ?>
            <div class="single-post__content">
                <div class="container container--narrow">
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Strony:', 'seeszczecin'),
                        'after'  => '</div>',
                    ]);
                    ?>

                    <?php // Tags ?>
                    <?php if (has_tag()) : ?>
                        <div class="single-post__tags">
                            <span class="single-post__tags-label"><?php esc_html_e('Tagi:', 'seeszczecin'); ?></span>
                            <?php the_tags('', '', ''); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php // Author box ?>
            <div class="single-post__author-box">
                <div class="container container--narrow">
                    <div class="author-box">
                        <div class="author-box__avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                        </div>
                        <div class="author-box__content">
                            <h4 class="author-box__name">
                                <?php the_author(); ?>
                            </h4>
                            <?php if (get_the_author_meta('description')) : ?>
                                <p class="author-box__bio">
                                    <?php echo esc_html(get_the_author_meta('description')); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </article>

        <?php // Related attractions section ?>
        <?php get_template_part('template-parts/sections/related', 'attractions'); ?>

        <?php // Related posts section ?>
        <?php get_template_part('template-parts/sections/related', 'posts'); ?>

        <?php // Post navigation ?>
        <nav class="post-navigation section">
            <div class="container container--narrow">
                <div class="post-navigation__inner">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    
                    <?php if ($prev_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="post-navigation__link post-navigation__link--prev">
                            <span class="post-navigation__label"><?php esc_html_e('Poprzedni wpis', 'seeszczecin'); ?></span>
                            <span class="post-navigation__title"><?php echo esc_html(get_the_title($prev_post)); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($next_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="post-navigation__link post-navigation__link--next">
                            <span class="post-navigation__label"><?php esc_html_e('Następny wpis', 'seeszczecin'); ?></span>
                            <span class="post-navigation__title"><?php echo esc_html(get_the_title($next_post)); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <?php
        // Comments
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        ?>

    <?php endwhile; ?>

</main>

<?php
get_footer();

