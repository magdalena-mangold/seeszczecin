<?php
/**
 * Template Part: Attraction Card
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

$meta = seeszczecin_get_attraction_meta();
$categories = seeszczecin_get_attraction_categories();
$is_free = seeszczecin_is_attraction_free();
?>

<article <?php post_class('card'); ?>>
    
    <a href="<?php the_permalink(); ?>" class="card__thumbnail">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('card-thumbnail'); ?>
        <?php else : ?>
            <div class="card__thumbnail--placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                </svg>
            </div>
        <?php endif; ?>
        
        <?php if ($is_free) : ?>
            <span class="card__badge"><?php esc_html_e('Bezpłatne', 'seeszczecin'); ?></span>
        <?php endif; ?>
    </a>

    <div class="card__content">
        
        <?php if (!empty($categories)) : ?>
            <a href="<?php echo esc_url(get_term_link($categories[0])); ?>" class="card__category">
                <?php echo esc_html($categories[0]->name); ?>
            </a>
        <?php endif; ?>

        <h3 class="card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if (has_excerpt()) : ?>
            <p class="card__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>

        <div class="card__meta">
            <?php if (!empty($meta['czas_zwiedzania'])) : ?>
                <span class="card__meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?php echo esc_html($meta['czas_zwiedzania']); ?>
                </span>
            <?php endif; ?>
            
            <span class="card__meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/></svg>
                <?php echo $is_free ? esc_html__('Bezpłatne', 'seeszczecin') : esc_html__('Płatne', 'seeszczecin'); ?>
            </span>
        </div>

    </div>

</article>

