<?php
/**
 * Default Page Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php while (have_posts()) : the_post(); ?>

        <article id="page-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
            
            <?php if (has_post_thumbnail()) : ?>
                <div class="page-hero">
                    <div class="page-hero__image">
                        <?php the_post_thumbnail('hero-image'); ?>
                    </div>
                    <div class="page-hero__overlay"></div>
                    <div class="container">
                        <div class="page-hero__content">
                            <h1 class="page-hero__title"><?php the_title(); ?></h1>
                        </div>
                    </div>
                </div>
            <?php else : ?>
                <header class="page-header">
                    <div class="container">
                        <h1 class="page-header__title"><?php the_title(); ?></h1>
                    </div>
                </header>
            <?php endif; ?>

            <div class="section">
                <div class="container container--narrow">
                    <div class="page-content__body entry-content">
                        <?php the_content(); ?>
                    </div>

                    <?php
                    wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Strony:', 'seeszczecin'),
                        'after'  => '</div>',
                    ]);
                    ?>
                </div>
            </div>

        </article>

        <?php
        // If comments are open or there are comments, load comment template
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        ?>

    <?php endwhile; ?>

</main>

<?php
get_footer();

