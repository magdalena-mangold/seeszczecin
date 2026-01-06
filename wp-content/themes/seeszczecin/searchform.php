<?php
/**
 * Custom Search Form
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

$unique_id = wp_unique_id('search-');
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="<?php echo esc_attr($unique_id); ?>" class="sr-only">
        <?php esc_html_e('Szukaj:', 'seeszczecin'); ?>
    </label>
    <div class="search-form__wrapper">
        <input 
            type="search" 
            id="<?php echo esc_attr($unique_id); ?>"
            class="search-form__input" 
            placeholder="<?php esc_attr_e('Czego szukasz?', 'seeszczecin'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s"
        >
        <button type="submit" class="search-form__submit" aria-label="<?php esc_attr_e('Szukaj', 'seeszczecin'); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
        </button>
    </div>
</form>

