<?php
/**
 * Search Results Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

get_header();
?>

<main id="main-content" class="site-main">

    <header class="search-header">
        <div class="container">
            <h1 class="search-header__title">
                <?php
                printf(
                    /* translators: %s: Search query */
                    esc_html__('Wyniki wyszukiwania dla: %s', 'seeszczecin'),
                    '<span>"' . get_search_query() . '"</span>'
                );
                ?>
            </h1>
            
            <div class="search-header__form">
                <?php get_search_form(); ?>
            </div>
        </div>
    </header>

    <div class="section">
        <div class="container">

            <?php if (have_posts()) : ?>
                
                <p class="search-results__count">
                    <?php
                    global $wp_query;
                    printf(
                        /* translators: %d: Number of results */
                        esc_html(_n('Znaleziono %d wynik', 'Znaleziono %d wyników', $wp_query->found_posts, 'seeszczecin')),
                        intval($wp_query->found_posts)
                    );
                    ?>
                </p>

                <div class="search-results">
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article <?php post_class('search-result'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="search-result__thumbnail">
                                    <?php the_post_thumbnail('card-thumbnail'); ?>
                                </a>
                            <?php endif; ?>
                            
                            <div class="search-result__content">
                                <span class="search-result__type">
                                    <?php
                                    $post_type = get_post_type();
                                    $post_type_obj = get_post_type_object($post_type);
                                    echo esc_html($post_type_obj->labels->singular_name);
                                    ?>
                                </span>
                                
                                <h2 class="search-result__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="search-result__excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <a href="<?php the_permalink(); ?>" class="search-result__link">
                                    <?php esc_html_e('Czytaj więcej', 'seeszczecin'); ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </article>

                    <?php endwhile; ?>
                </div>

                <?php seeszczecin_pagination(); ?>

            <?php else : ?>
                
                <div class="no-results">
                    <svg class="no-results__icon" xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <h2><?php esc_html_e('Nic nie znaleziono', 'seeszczecin'); ?></h2>
                    <p><?php esc_html_e('Niestety, nie znaleźliśmy niczego pasującego do Twojego zapytania. Spróbuj użyć innych słów kluczowych.', 'seeszczecin'); ?></p>
                    
                    <div class="no-results__suggestions">
                        <h3><?php esc_html_e('Sugestie:', 'seeszczecin'); ?></h3>
                        <ul>
                            <li><?php esc_html_e('Sprawdź pisownię wpisanych słów', 'seeszczecin'); ?></li>
                            <li><?php esc_html_e('Użyj innych słów kluczowych', 'seeszczecin'); ?></li>
                            <li><?php esc_html_e('Spróbuj wpisać bardziej ogólne hasło', 'seeszczecin'); ?></li>
                        </ul>
                    </div>

                    <div class="no-results__actions">
                        <a href="<?php echo esc_url(home_url('/atrakcje')); ?>" class="btn btn--primary">
                            <?php esc_html_e('Przeglądaj atrakcje', 'seeszczecin'); ?>
                        </a>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--outline">
                            <?php esc_html_e('Strona główna', 'seeszczecin'); ?>
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>

</main>

<?php
get_footer();

