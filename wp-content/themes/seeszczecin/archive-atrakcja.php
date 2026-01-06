<?php
/**
 * Archive Template for Atrakcje CPT
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php // Archive Header ?>
    <header class="archive-header">
        <div class="container">
            <?php if (is_tax('kategoria_atrakcji')) : ?>
                <h1 class="archive-header__title"><?php single_term_title(); ?></h1>
                <?php the_archive_description('<div class="archive-header__description">', '</div>'); ?>
            <?php elseif (is_tax('dzielnica')) : ?>
                <h1 class="archive-header__title">
                    <?php
                    printf(
                        /* translators: %s: District name */
                        esc_html__('Atrakcje: %s', 'seeszczecin'),
                        single_term_title('', false)
                    );
                    ?>
                </h1>
            <?php else : ?>
                <h1 class="archive-header__title"><?php esc_html_e('Atrakcje Szczecina', 'seeszczecin'); ?></h1>
                <div class="archive-header__description">
                    <p><?php esc_html_e('Odkryj najciekawsze miejsca w Szczecinie - od historycznych zabytków po nowoczesne atrakcje.', 'seeszczecin'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <div class="section">
        <div class="container">

            <?php // Filters ?>
            <div class="attractions-filters">
                <form class="attractions-filters__form" id="attractions-filter-form" method="get">
                    
                    <div class="attractions-filters__search">
                        <svg class="attractions-filters__search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input 
                            type="text" 
                            name="szukaj" 
                            class="form-input" 
                            placeholder="<?php esc_attr_e('Szukaj atrakcji...', 'seeszczecin'); ?>"
                            value="<?php echo esc_attr($_GET['szukaj'] ?? ''); ?>"
                            id="attractions-search"
                        >
                    </div>

                    <div class="form-group mb-0">
                        <label for="kategoria" class="sr-only"><?php esc_html_e('Kategoria', 'seeszczecin'); ?></label>
                        <select name="kategoria" id="kategoria" class="form-select">
                            <option value=""><?php esc_html_e('Wszystkie kategorie', 'seeszczecin'); ?></option>
                            <?php
                            $categories = seeszczecin_get_all_attraction_categories();
                            $current_category = $_GET['kategoria'] ?? '';
                            foreach ($categories as $category) :
                            ?>
                                <option value="<?php echo esc_attr($category->slug); ?>" <?php selected($current_category, $category->slug); ?>>
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="attractions-filters__toggle">
                        <span class="attractions-filters__toggle-label"><?php esc_html_e('Tylko darmowe', 'seeszczecin'); ?></span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="darmowe" value="1" <?php checked(!empty($_GET['darmowe'])); ?> id="filter-free">
                            <span class="toggle-switch__slider"></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn--primary">
                        <?php esc_html_e('Filtruj', 'seeszczecin'); ?>
                    </button>
                </form>
            </div>

            <?php // Category Pills ?>
            <?php if (!is_tax()) : ?>
                <div class="archive-filters" style="margin-bottom: var(--space-6);">
                    <div class="archive-filters__categories">
                        <a href="<?php echo esc_url(get_post_type_archive_link('atrakcja')); ?>" 
                           class="archive-filters__category <?php echo !is_tax() && empty($_GET['kategoria']) ? 'is-active' : ''; ?>">
                            <?php esc_html_e('Wszystkie', 'seeszczecin'); ?>
                        </a>
                        <?php foreach ($categories as $category) : ?>
                            <a href="<?php echo esc_url(get_term_link($category)); ?>" 
                               class="archive-filters__category <?php echo (is_tax('kategoria_atrakcji', $category->slug) || ($current_category === $category->slug)) ? 'is-active' : ''; ?>">
                                <?php echo esc_html($category->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php // Attractions Grid ?>
            <?php if (have_posts()) : ?>
                
                <div class="cards-grid" id="attractions-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/cards/card', 'attraction'); ?>
                    <?php endwhile; ?>
                </div>

                <?php seeszczecin_pagination(); ?>

            <?php else : ?>
                
                <div class="no-results">
                    <svg class="no-results__icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/>
                    </svg>
                    <h2><?php esc_html_e('Brak atrakcji', 'seeszczecin'); ?></h2>
                    <p><?php esc_html_e('Nie znaleziono atrakcji spełniających wybrane kryteria.', 'seeszczecin'); ?></p>
                    <a href="<?php echo esc_url(get_post_type_archive_link('atrakcja')); ?>" class="btn btn--primary">
                        <?php esc_html_e('Zobacz wszystkie atrakcje', 'seeszczecin'); ?>
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <?php // CTA Section ?>
    <section class="section section--alt">
        <div class="container">
            <div class="teaser teaser--reverse">
                <div class="teaser__content">
                    <h2 class="teaser__title"><?php esc_html_e('Potrzebujesz pomocy w planowaniu?', 'seeszczecin'); ?></h2>
                    <p class="teaser__description">
                        <?php esc_html_e('Sprawdź nasz Informator Turysty - znajdziesz tam wszystkie praktyczne informacje o Szczecinie.', 'seeszczecin'); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/informator')); ?>" class="btn btn--primary btn--lg">
                        <?php esc_html_e('Informator Turysty', 'seeszczecin'); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
                <div class="teaser__image">
                    <img src="<?php echo esc_url(SEESZCZECIN_URI . '/assets/img/informator-placeholder.jpg'); ?>" 
                         alt="<?php esc_attr_e('Informator Turysty', 'seeszczecin'); ?>"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();

