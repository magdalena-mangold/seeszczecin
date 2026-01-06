<?php
/**
 * Meta Boxes for Atrakcja CPT
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add meta boxes for Atrakcja post type
 */
function seeszczecin_add_atrakcja_meta_boxes(): void {
    add_meta_box(
        'seeszczecin_atrakcja_details',
        __('Szczegóły atrakcji', 'seeszczecin'),
        'seeszczecin_atrakcja_details_callback',
        'atrakcja',
        'normal',
        'high'
    );

    add_meta_box(
        'seeszczecin_atrakcja_location',
        __('Lokalizacja', 'seeszczecin'),
        'seeszczecin_atrakcja_location_callback',
        'atrakcja',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'seeszczecin_add_atrakcja_meta_boxes');

/**
 * Details meta box callback
 */
function seeszczecin_atrakcja_details_callback(WP_Post $post): void {
    wp_nonce_field('seeszczecin_atrakcja_meta', 'seeszczecin_atrakcja_nonce');

    $czas_zwiedzania = get_post_meta($post->ID, '_atrakcja_czas_zwiedzania', true);
    $czy_platne = get_post_meta($post->ID, '_atrakcja_czy_platne', true);
    $godziny = get_post_meta($post->ID, '_atrakcja_godziny', true);
    $bilet_info = get_post_meta($post->ID, '_atrakcja_bilet_info', true);
    $website = get_post_meta($post->ID, '_atrakcja_website', true);
    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="atrakcja_czas_zwiedzania">
                    <?php esc_html_e('Czas zwiedzania', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <input type="text" 
                       id="atrakcja_czas_zwiedzania" 
                       name="atrakcja_czas_zwiedzania" 
                       value="<?php echo esc_attr($czas_zwiedzania); ?>" 
                       class="regular-text"
                       placeholder="<?php esc_attr_e('np. 1-2 godziny', 'seeszczecin'); ?>">
                <p class="description">
                    <?php esc_html_e('Szacowany czas potrzebny na zwiedzanie.', 'seeszczecin'); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <?php esc_html_e('Czy płatne?', 'seeszczecin'); ?>
            </th>
            <td>
                <label for="atrakcja_czy_platne">
                    <input type="checkbox" 
                           id="atrakcja_czy_platne" 
                           name="atrakcja_czy_platne" 
                           value="1" 
                           <?php checked($czy_platne, '1'); ?>>
                    <?php esc_html_e('Atrakcja jest płatna', 'seeszczecin'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="atrakcja_godziny">
                    <?php esc_html_e('Godziny otwarcia', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <textarea id="atrakcja_godziny" 
                          name="atrakcja_godziny" 
                          rows="3" 
                          class="large-text"
                          placeholder="<?php esc_attr_e('np. Pn-Pt: 9:00-17:00, Sb-Nd: 10:00-16:00', 'seeszczecin'); ?>"><?php echo esc_textarea($godziny); ?></textarea>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="atrakcja_bilet_info">
                    <?php esc_html_e('Informacje o biletach', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <textarea id="atrakcja_bilet_info" 
                          name="atrakcja_bilet_info" 
                          rows="3" 
                          class="large-text"
                          placeholder="<?php esc_attr_e('np. Normalny: 20 zł, Ulgowy: 10 zł', 'seeszczecin'); ?>"><?php echo esc_textarea($bilet_info); ?></textarea>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="atrakcja_website">
                    <?php esc_html_e('Strona internetowa', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <input type="url" 
                       id="atrakcja_website" 
                       name="atrakcja_website" 
                       value="<?php echo esc_url($website); ?>" 
                       class="regular-text"
                       placeholder="https://">
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Location meta box callback
 */
function seeszczecin_atrakcja_location_callback(WP_Post $post): void {
    $adres = get_post_meta($post->ID, '_atrakcja_adres', true);
    $lat = get_post_meta($post->ID, '_atrakcja_lat', true);
    $lng = get_post_meta($post->ID, '_atrakcja_lng', true);
    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="atrakcja_adres">
                    <?php esc_html_e('Adres', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <input type="text" 
                       id="atrakcja_adres" 
                       name="atrakcja_adres" 
                       value="<?php echo esc_attr($adres); ?>" 
                       class="large-text"
                       placeholder="<?php esc_attr_e('ul. Przykładowa 1, 70-001 Szczecin', 'seeszczecin'); ?>">
            </td>
        </tr>
        <tr>
            <th scope="row">
                <?php esc_html_e('Współrzędne GPS', 'seeszczecin'); ?>
            </th>
            <td>
                <div style="display: flex; gap: 20px;">
                    <div>
                        <label for="atrakcja_lat">
                            <?php esc_html_e('Szerokość (Lat)', 'seeszczecin'); ?>
                        </label><br>
                        <input type="number" 
                               step="any" 
                               id="atrakcja_lat" 
                               name="atrakcja_lat" 
                               value="<?php echo esc_attr($lat); ?>" 
                               class="regular-text"
                               placeholder="53.4289">
                    </div>
                    <div>
                        <label for="atrakcja_lng">
                            <?php esc_html_e('Długość (Lng)', 'seeszczecin'); ?>
                        </label><br>
                        <input type="number" 
                               step="any" 
                               id="atrakcja_lng" 
                               name="atrakcja_lng" 
                               value="<?php echo esc_attr($lng); ?>" 
                               class="regular-text"
                               placeholder="14.5530">
                    </div>
                </div>
                <p class="description">
                    <?php esc_html_e('Współrzędne do wyświetlenia na mapie.', 'seeszczecin'); ?>
                </p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save meta box data
 */
function seeszczecin_save_atrakcja_meta(int $post_id): void {
    // Check nonce
    if (!isset($_POST['seeszczecin_atrakcja_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['seeszczecin_atrakcja_nonce'], 'seeszczecin_atrakcja_meta')) {
        return;
    }

    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save fields
    $fields = [
        'atrakcja_czas_zwiedzania' => '_atrakcja_czas_zwiedzania',
        'atrakcja_adres'           => '_atrakcja_adres',
        'atrakcja_godziny'         => '_atrakcja_godziny',
        'atrakcja_bilet_info'      => '_atrakcja_bilet_info',
        'atrakcja_website'         => '_atrakcja_website',
    ];

    foreach ($fields as $field_name => $meta_key) {
        if (isset($_POST[$field_name])) {
            $value = sanitize_text_field($_POST[$field_name]);
            update_post_meta($post_id, $meta_key, $value);
        }
    }

    // Handle textarea fields
    $textarea_fields = ['atrakcja_godziny', 'atrakcja_bilet_info'];
    foreach ($textarea_fields as $field_name) {
        if (isset($_POST[$field_name])) {
            $meta_key = '_' . $field_name;
            $value = sanitize_textarea_field($_POST[$field_name]);
            update_post_meta($post_id, $meta_key, $value);
        }
    }

    // Handle checkbox
    $czy_platne = isset($_POST['atrakcja_czy_platne']) ? '1' : '0';
    update_post_meta($post_id, '_atrakcja_czy_platne', $czy_platne);

    // Handle URL
    if (isset($_POST['atrakcja_website'])) {
        $website = esc_url_raw($_POST['atrakcja_website']);
        update_post_meta($post_id, '_atrakcja_website', $website);
    }

    // Handle coordinates
    if (isset($_POST['atrakcja_lat'])) {
        $lat = floatval($_POST['atrakcja_lat']);
        update_post_meta($post_id, '_atrakcja_lat', $lat);
    }

    if (isset($_POST['atrakcja_lng'])) {
        $lng = floatval($_POST['atrakcja_lng']);
        update_post_meta($post_id, '_atrakcja_lng', $lng);
    }
}
add_action('save_post_atrakcja', 'seeszczecin_save_atrakcja_meta');

/**
 * Add meta box for page meta description
 */
function seeszczecin_add_page_meta_boxes(): void {
    add_meta_box(
        'seeszczecin_page_seo',
        __('SEO', 'seeszczecin'),
        'seeszczecin_page_seo_callback',
        ['page', 'post', 'atrakcja'],
        'normal',
        'low'
    );
}
add_action('add_meta_boxes', 'seeszczecin_add_page_meta_boxes');

/**
 * SEO meta box callback
 */
function seeszczecin_page_seo_callback(WP_Post $post): void {
    wp_nonce_field('seeszczecin_page_seo', 'seeszczecin_page_seo_nonce');

    $meta_description = get_post_meta($post->ID, '_seeszczecin_meta_description', true);
    ?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="seeszczecin_meta_description">
                    <?php esc_html_e('Meta opis', 'seeszczecin'); ?>
                </label>
            </th>
            <td>
                <textarea id="seeszczecin_meta_description" 
                          name="seeszczecin_meta_description" 
                          rows="3" 
                          class="large-text"
                          maxlength="160"
                          placeholder="<?php esc_attr_e('Krótki opis strony dla wyszukiwarek (max. 160 znaków)', 'seeszczecin'); ?>"><?php echo esc_textarea($meta_description); ?></textarea>
                <p class="description">
                    <?php
                    printf(
                        /* translators: %s: Character count */
                        esc_html__('Znaków: %s / 160', 'seeszczecin'),
                        '<span id="meta-desc-count">' . strlen($meta_description) . '</span>'
                    );
                    ?>
                </p>
            </td>
        </tr>
    </table>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var textarea = document.getElementById('seeszczecin_meta_description');
        var counter = document.getElementById('meta-desc-count');
        if (textarea && counter) {
            textarea.addEventListener('input', function() {
                counter.textContent = this.value.length;
            });
        }
    });
    </script>
    <?php
}

/**
 * Save SEO meta box data
 */
function seeszczecin_save_page_seo_meta(int $post_id): void {
    if (!isset($_POST['seeszczecin_page_seo_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['seeszczecin_page_seo_nonce'], 'seeszczecin_page_seo')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['seeszczecin_meta_description'])) {
        $meta_description = sanitize_text_field($_POST['seeszczecin_meta_description']);
        update_post_meta($post_id, '_seeszczecin_meta_description', $meta_description);
    }
}
add_action('save_post', 'seeszczecin_save_page_seo_meta');

