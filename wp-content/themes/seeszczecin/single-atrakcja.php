<?php
/**
 * Single Template for Atrakcja CPT
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();

$meta = seeszczecin_get_attraction_meta();
$categories = seeszczecin_get_attraction_categories();
$is_free = seeszczecin_is_attraction_free();
?>

<main id="main-content" class="site-main">

    <?php while (have_posts()) : the_post(); ?>

        <article id="atrakcja-<?php the_ID(); ?>" <?php post_class('single-attraction'); ?>>

            <?php // Breadcrumbs ?>
            <div class="container" style="padding-top: var(--space-4);">
                <?php seeszczecin_breadcrumbs(); ?>
            </div>

            <?php // Hero Section ?>
            <header class="single-attraction__hero">
                <div class="container">
                    <div class="single-attraction__hero-content">
                        
                        <?php // Categories ?>
                        <?php if (!empty($categories)) : ?>
                            <div class="single-attraction__categories">
                                <?php foreach ($categories as $category) : ?>
                                    <a href="<?php echo esc_url(get_term_link($category)); ?>" class="single-attraction__category">
                                        <?php echo esc_html($category->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <h1 class="single-attraction__title"><?php the_title(); ?></h1>

                        <?php // Quick Facts ?>
                        <div class="single-attraction__quick-facts">
                            <?php if (!empty($meta['czas_zwiedzania'])) : ?>
                                <span class="single-attraction__fact">
                                    <?php seeszczecin_icon('clock', ['width' => '18', 'height' => '18']); ?>
                                    <?php echo esc_html($meta['czas_zwiedzania']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <span class="single-attraction__fact single-attraction__fact--<?php echo $is_free ? 'free' : 'paid'; ?>">
                                <?php seeszczecin_icon('ticket', ['width' => '18', 'height' => '18']); ?>
                                <?php echo $is_free ? esc_html__('Bezpłatne', 'seeszczecin') : esc_html__('Płatne', 'seeszczecin'); ?>
                            </span>

                            <?php if (!empty($meta['adres'])) : ?>
                                <span class="single-attraction__fact">
                                    <?php seeszczecin_icon('map-pin', ['width' => '18', 'height' => '18']); ?>
                                    <?php echo esc_html($meta['adres']); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </header>

            <?php // Featured Image ?>
            <?php if (has_post_thumbnail()) : ?>
                <div class="single-attraction__image">
                    <div class="container">
                        <?php the_post_thumbnail('large', ['class' => 'single-attraction__featured-image']); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php // Content ?>
            <div class="section">
                <div class="container">
                    <div class="single-attraction__grid">
                        
                        <?php // Main Content ?>
                        <div class="single-attraction__content">
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>

                            <?php // Map Placeholder ?>
                            <?php if (!empty($meta['lat']) && !empty($meta['lng'])) : ?>
                                <div class="single-attraction__map">
                                    <h3><?php esc_html_e('Lokalizacja', 'seeszczecin'); ?></h3>
                                    <div class="map-container" 
                                         data-lat="<?php echo esc_attr($meta['lat']); ?>" 
                                         data-lng="<?php echo esc_attr($meta['lng']); ?>">
                                        <div class="map-container__placeholder">
                                            <?php seeszczecin_icon('map-pin', ['width' => '48', 'height' => '48']); ?>
                                            <p><?php esc_html_e('Mapa zostanie załadowana', 'seeszczecin'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php // Sidebar - Practical Info ?>
                        <aside class="single-attraction__sidebar">
                            <div class="info-box">
                                <h3 class="info-box__title"><?php esc_html_e('Informacje praktyczne', 'seeszczecin'); ?></h3>
                                <div class="info-box__list">
                                    
                                    <?php if (!empty($meta['adres'])) : ?>
                                        <div class="info-box__item">
                                            <span class="info-box__icon">
                                                <?php seeszczecin_icon('map-pin'); ?>
                                            </span>
                                            <div>
                                                <span class="info-box__label"><?php esc_html_e('Adres', 'seeszczecin'); ?></span>
                                                <span class="info-box__value"><?php echo esc_html($meta['adres']); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($meta['godziny'])) : ?>
                                        <div class="info-box__item">
                                            <span class="info-box__icon">
                                                <?php seeszczecin_icon('clock'); ?>
                                            </span>
                                            <div>
                                                <span class="info-box__label"><?php esc_html_e('Godziny otwarcia', 'seeszczecin'); ?></span>
                                                <span class="info-box__value"><?php echo nl2br(esc_html($meta['godziny'])); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($meta['czas_zwiedzania'])) : ?>
                                        <div class="info-box__item">
                                            <span class="info-box__icon">
                                                <?php seeszczecin_icon('calendar'); ?>
                                            </span>
                                            <div>
                                                <span class="info-box__label"><?php esc_html_e('Czas zwiedzania', 'seeszczecin'); ?></span>
                                                <span class="info-box__value"><?php echo esc_html($meta['czas_zwiedzania']); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="info-box__item">
                                        <span class="info-box__icon">
                                            <?php seeszczecin_icon('ticket'); ?>
                                        </span>
                                        <div>
                                            <span class="info-box__label"><?php esc_html_e('Wstęp', 'seeszczecin'); ?></span>
                                            <span class="info-box__value">
                                                <?php 
                                                if ($is_free) {
                                                    esc_html_e('Bezpłatny', 'seeszczecin');
                                                } elseif (!empty($meta['bilet_info'])) {
                                                    echo nl2br(esc_html($meta['bilet_info']));
                                                } else {
                                                    esc_html_e('Płatny', 'seeszczecin');
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>

                                    <?php if (!empty($meta['website'])) : ?>
                                        <div class="info-box__item">
                                            <span class="info-box__icon">
                                                <?php seeszczecin_icon('globe'); ?>
                                            </span>
                                            <div>
                                                <span class="info-box__label"><?php esc_html_e('Strona www', 'seeszczecin'); ?></span>
                                                <span class="info-box__value">
                                                    <a href="<?php echo esc_url($meta['website']); ?>" target="_blank" rel="noopener noreferrer">
                                                        <?php esc_html_e('Odwiedź stronę', 'seeszczecin'); ?>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </aside>

                    </div>
                </div>
            </div>

        </article>

        <?php // Related Attractions ?>
        <?php
        $related = seeszczecin_get_related_attractions(get_the_ID(), 4);
        if ($related->have_posts()) :
        ?>
        <section class="section section--alt">
            <div class="container">
                <header class="section__header">
                    <h2 class="section__title"><?php esc_html_e('Podobne atrakcje', 'seeszczecin'); ?></h2>
                </header>

                <div class="cards-grid cards-grid--4">
                    <?php while ($related->have_posts()) : $related->the_post(); ?>
                        <?php get_template_part('template-parts/cards/card', 'attraction'); ?>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php
        wp_reset_postdata();
        endif;
        ?>

    <?php endwhile; ?>

</main>

<?php
get_footer();

