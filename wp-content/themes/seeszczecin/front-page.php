<?php
/**
 * Front Page Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php // Hero Section ?>
    <section class="hero">
        <div class="hero__background">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('hero-image'); ?>
            <?php endif; ?>
        </div>
        <div class="hero__overlay"></div>
        <div class="container">
            <div class="hero__content">
                <span class="hero__subtitle"><?php esc_html_e('Twój przewodnik po', 'seeszczecin'); ?></span>
                <h1 class="hero__title"><?php esc_html_e('Poznaj Szczecin', 'seeszczecin'); ?></h1>
                <p class="hero__description">
                    <?php esc_html_e('Odkryj atrakcje turystyczne, zaplanuj wycieczki i poznaj miasto od najlepszej strony.', 'seeszczecin'); ?>
                </p>
                <div class="hero__actions">
                    <a href="<?php echo esc_url(home_url('/atrakcje')); ?>" class="btn btn--secondary btn--lg">
                        <?php esc_html_e('Zobacz atrakcje', 'seeszczecin'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/informator')); ?>" class="btn btn--white btn--lg">
                        <?php esc_html_e('Informator Turysty', 'seeszczecin'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php // Category Tiles Section ?>
    <section class="section">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Odkrywaj według kategorii', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Znajdź atrakcje dopasowane do Twoich zainteresowań', 'seeszczecin'); ?></p>
            </header>

            <div class="category-tiles">
                <?php
                $categories = seeszczecin_get_all_attraction_categories();
                foreach ($categories as $category) :
                    $count = $category->count;
                    ?>
                    <a href="<?php echo esc_url(get_term_link($category)); ?>" class="category-tile">
                        <span class="category-tile__icon">
                            <?php echo seeszczecin_get_category_icon($category->slug); ?>
                        </span>
                        <span class="category-tile__name"><?php echo esc_html($category->name); ?></span>
                        <span class="category-tile__count">
                            <?php
                            printf(
                                /* translators: %d: Number of attractions */
                                esc_html(_n('%d atrakcja', '%d atrakcji', $count, 'seeszczecin')),
                                $count
                            );
                            ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php // Top Attractions Section ?>
    <section class="section section--alt">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Top atrakcje Szczecina', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Miejsca, które musisz zobaczyć', 'seeszczecin'); ?></p>
            </header>

            <?php
            $attractions = seeszczecin_get_top_attractions(12);
            if ($attractions->have_posts()) :
            ?>
                <div class="cards-grid">
                    <?php while ($attractions->have_posts()) : $attractions->the_post(); ?>
                        <?php get_template_part('template-parts/cards/card', 'attraction'); ?>
                    <?php endwhile; ?>
                </div>
                
                <div class="text-center mt-8">
                    <a href="<?php echo esc_url(get_post_type_archive_link('atrakcja')); ?>" class="btn btn--primary btn--lg">
                        <?php esc_html_e('Zobacz wszystkie atrakcje', 'seeszczecin'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            <?php
            wp_reset_postdata();
            endif;
            ?>
        </div>
    </section>

    <?php // Informator Teaser Section ?>
    <section class="section">
        <div class="container">
            <div class="teaser">
                <div class="teaser__image">
                    <img src="<?php echo esc_url(SEESZCZECIN_URI . '/assets/img/informator-placeholder.jpg'); ?>" 
                         alt="<?php esc_attr_e('Informator Turysty', 'seeszczecin'); ?>"
                         loading="lazy">
                </div>
                <div class="teaser__content">
                    <h2 class="teaser__title"><?php esc_html_e('Informator Turysty', 'seeszczecin'); ?></h2>
                    <p class="teaser__description">
                        <?php esc_html_e('Wszystko, czego potrzebujesz, by zaplanować idealną wizytę w Szczecinie. Dojazd, parking, komunikacja miejska, atrakcje dla rodzin i wiele więcej.', 'seeszczecin'); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/informator')); ?>" class="btn btn--primary btn--lg">
                        <?php esc_html_e('Przejdź do informatora', 'seeszczecin'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php // Latest Blog Posts Section ?>
    <?php
    $latest_posts = seeszczecin_get_latest_posts(6);
    if ($latest_posts->have_posts()) :
    ?>
    <section class="section section--alt">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Z naszego bloga', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Inspiracje, porady i ciekawostki o Szczecinie', 'seeszczecin'); ?></p>
            </header>

            <div class="posts-grid">
                <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                    <?php get_template_part('template-parts/cards/card', 'post'); ?>
                <?php endwhile; ?>
            </div>
            
            <div class="text-center mt-8">
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn btn--outline btn--lg">
                    <?php esc_html_e('Wszystkie wpisy', 'seeszczecin'); ?>
                </a>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
    endif;
    ?>

    <?php // Services Section ?>
    <section class="section">
        <div class="container">
            <header class="section__header">
                <h2 class="section__title"><?php esc_html_e('Nasze usługi w Szczecinie', 'seeszczecin'); ?></h2>
                <p class="section__subtitle"><?php esc_html_e('Zaplanuj pobyt z pomocą naszych partnerów', 'seeszczecin'); ?></p>
            </header>

            <div class="services-grid">
                <?php
                $services = [
                    [
                        'slug'        => 'noclegi',
                        'title'       => __('Noclegi', 'seeszczecin'),
                        'description' => __('Znajdź idealne miejsce na nocleg - od hoteli po apartamenty.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'wycieczki',
                        'title'       => __('Wycieczki', 'seeszczecin'),
                        'description' => __('Zorganizowane wycieczki z przewodnikiem po Szczecinie i okolicach.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'rowery',
                        'title'       => __('Rowery', 'seeszczecin'),
                        'description' => __('Wypożycz rower i odkryj miasto na dwóch kółkach.', 'seeszczecin'),
                    ],
                    [
                        'slug'        => 'karaoke',
                        'title'       => __('Karaoke', 'seeszczecin'),
                        'description' => __('Rozrywka i imprezy karaoke w najlepszych lokalizacjach.', 'seeszczecin'),
                    ],
                ];

                foreach ($services as $service) :
                ?>
                    <a href="<?php echo esc_url(home_url('/' . $service['slug'])); ?>" class="service-card">
                        <span class="service-card__icon">
                            <?php echo seeszczecin_get_service_icon($service['slug']); ?>
                        </span>
                        <h3 class="service-card__title"><?php echo esc_html($service['title']); ?></h3>
                        <p class="service-card__description"><?php echo esc_html($service['description']); ?></p>
                        <span class="service-card__link">
                            <?php esc_html_e('Dowiedz się więcej', 'seeszczecin'); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();

