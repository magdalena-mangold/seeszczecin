<?php
/**
 * Template Part: Post Card
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

$categories = get_the_category();
?>

<article <?php post_class('card'); ?>>
    
    <a href="<?php the_permalink(); ?>" class="card__thumbnail">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('card-thumbnail'); ?>
        <?php else : ?>
            <div class="card__thumbnail--placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
        <?php endif; ?>
    </a>

    <div class="card__content">
        
        <?php if (!empty($categories)) : ?>
            <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="card__category">
                <?php echo esc_html($categories[0]->name); ?>
            </a>
        <?php endif; ?>

        <h3 class="card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if (has_excerpt()) : ?>
            <p class="card__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php else : ?>
            <p class="card__excerpt"><?php echo esc_html(wp_trim_words(get_the_content(), 20, '...')); ?></p>
        <?php endif; ?>

        <div class="card__meta">
            <span class="card__meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <?php echo esc_html(get_the_date()); ?>
            </span>
            
            <?php if (function_exists('seeszczecin_reading_time')) : ?>
                <span class="card__meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?php echo esc_html(seeszczecin_reading_time()); ?>
                </span>
            <?php endif; ?>
        </div>

    </div>

</article>

