<?php
/**
 * Contact Form Handler
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Process contact form submission
 */
function seeszczecin_process_contact_form(): void {
    // Check if form was submitted
    if (!isset($_POST['seeszczecin_contact_submit'])) {
        return;
    }

    // Verify nonce
    if (!isset($_POST['seeszczecin_contact_nonce']) || 
        !wp_verify_nonce($_POST['seeszczecin_contact_nonce'], 'seeszczecin_contact_form')) {
        wp_die(__('Błąd bezpieczeństwa. Spróbuj ponownie.', 'seeszczecin'));
    }

    // Honeypot check (spam prevention)
    if (!empty($_POST['seeszczecin_website_url'])) {
        // This is likely a bot
        wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
        exit;
    }

    // Sanitize and validate input
    $name = isset($_POST['contact_name']) ? sanitize_text_field($_POST['contact_name']) : '';
    $email = isset($_POST['contact_email']) ? sanitize_email($_POST['contact_email']) : '';
    $topic = isset($_POST['contact_topic']) ? sanitize_text_field($_POST['contact_topic']) : '';
    $message = isset($_POST['contact_message']) ? sanitize_textarea_field($_POST['contact_message']) : '';
    $privacy = isset($_POST['contact_privacy']) ? true : false;

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = __('Imię i nazwisko jest wymagane.', 'seeszczecin');
    }

    if (empty($email) || !is_email($email)) {
        $errors[] = __('Podaj poprawny adres e-mail.', 'seeszczecin');
    }

    if (empty($topic)) {
        $errors[] = __('Wybierz temat wiadomości.', 'seeszczecin');
    }

    if (empty($message)) {
        $errors[] = __('Treść wiadomości jest wymagana.', 'seeszczecin');
    }

    if (strlen($message) < 10) {
        $errors[] = __('Wiadomość musi zawierać co najmniej 10 znaków.', 'seeszczecin');
    }

    if (!$privacy) {
        $errors[] = __('Musisz zaakceptować politykę prywatności.', 'seeszczecin');
    }

    // If errors, store in transient and redirect back
    if (!empty($errors)) {
        set_transient('seeszczecin_contact_errors_' . session_id(), $errors, 60);
        set_transient('seeszczecin_contact_data_' . session_id(), [
            'name'    => $name,
            'email'   => $email,
            'topic'   => $topic,
            'message' => $message,
        ], 60);
        
        wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
        exit;
    }

    // Prepare email
    $to = get_option('admin_email');
    
    $topic_labels = seeszczecin_get_contact_topics();
    $topic_label = $topic_labels[$topic] ?? $topic;

    $subject = sprintf(
        /* translators: 1: Topic, 2: Site name */
        __('[%2$s] Nowa wiadomość: %1$s', 'seeszczecin'),
        $topic_label,
        get_bloginfo('name')
    );

    $body = sprintf(
        __('Nowa wiadomość z formularza kontaktowego na stronie %s', 'seeszczecin'),
        get_bloginfo('name')
    );
    $body .= "\n\n";
    $body .= "-------------------------------------------\n\n";
    $body .= __('Imię i nazwisko:', 'seeszczecin') . ' ' . $name . "\n";
    $body .= __('E-mail:', 'seeszczecin') . ' ' . $email . "\n";
    $body .= __('Temat:', 'seeszczecin') . ' ' . $topic_label . "\n\n";
    $body .= __('Wiadomość:', 'seeszczecin') . "\n" . $message . "\n\n";
    $body .= "-------------------------------------------\n";
    $body .= __('Wysłano z:', 'seeszczecin') . ' ' . home_url() . "\n";
    $body .= __('Data:', 'seeszczecin') . ' ' . current_time('d.m.Y H:i') . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . $to . '>',
        'Reply-To: ' . $name . ' <' . $email . '>',
    ];

    // Send email
    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        // Clear any stored form data
        delete_transient('seeszczecin_contact_errors_' . session_id());
        delete_transient('seeszczecin_contact_data_' . session_id());
        
        wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
    } else {
        set_transient('seeszczecin_contact_errors_' . session_id(), [
            __('Wystąpił błąd podczas wysyłania wiadomości. Spróbuj ponownie później.', 'seeszczecin')
        ], 60);
        
        wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
    }
    
    exit;
}
add_action('template_redirect', 'seeszczecin_process_contact_form');

/**
 * Get contact form topics
 */
function seeszczecin_get_contact_topics(): array {
    return [
        'general'     => __('Pytanie ogólne', 'seeszczecin'),
        'cooperation' => __('Współpraca', 'seeszczecin'),
        'correction'  => __('Zgłoszenie poprawki danych', 'seeszczecin'),
        'bug'         => __('Zgłoszenie błędu', 'seeszczecin'),
        'other'       => __('Inne', 'seeszczecin'),
    ];
}

/**
 * Get contact form errors
 */
function seeszczecin_get_contact_errors(): array {
    $errors = get_transient('seeszczecin_contact_errors_' . session_id());
    delete_transient('seeszczecin_contact_errors_' . session_id());
    
    return is_array($errors) ? $errors : [];
}

/**
 * Get previously submitted form data
 */
function seeszczecin_get_contact_form_data(): array {
    $data = get_transient('seeszczecin_contact_data_' . session_id());
    delete_transient('seeszczecin_contact_data_' . session_id());
    
    return is_array($data) ? $data : [];
}

/**
 * Check if form was successfully submitted
 */
function seeszczecin_contact_form_success(): bool {
    return isset($_GET['contact']) && $_GET['contact'] === 'success';
}

/**
 * Start session for form handling
 */
function seeszczecin_start_session(): void {
    if (!session_id() && !headers_sent()) {
        session_start();
    }
}
add_action('init', 'seeszczecin_start_session', 1);

/**
 * Render contact form
 */
function seeszczecin_render_contact_form(): void {
    $errors = seeszczecin_get_contact_errors();
    $data = seeszczecin_get_contact_form_data();
    $topics = seeszczecin_get_contact_topics();
    $success = seeszczecin_contact_form_success();

    if ($success) : ?>
        <div class="alert alert--success">
            <p><?php esc_html_e('Dziękujemy za wiadomość! Odpowiemy najszybciej jak to możliwe.', 'seeszczecin'); ?></p>
        </div>
    <?php endif;

    if (!empty($errors)) : ?>
        <div class="alert alert--error">
            <ul>
                <?php foreach ($errors as $error) : ?>
                    <li><?php echo esc_html($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" class="contact-form" novalidate>
        <?php wp_nonce_field('seeszczecin_contact_form', 'seeszczecin_contact_nonce'); ?>
        
        <!-- Honeypot field - hidden from users, visible to bots -->
        <div style="position: absolute; left: -9999px;" aria-hidden="true">
            <label for="seeszczecin_website_url">
                <?php esc_html_e('Nie wypełniaj tego pola', 'seeszczecin'); ?>
            </label>
            <input type="text" name="seeszczecin_website_url" id="seeszczecin_website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-group">
            <label for="contact_name" class="form-label form-label--required">
                <?php esc_html_e('Imię i nazwisko', 'seeszczecin'); ?>
            </label>
            <input 
                type="text" 
                id="contact_name" 
                name="contact_name" 
                class="form-input" 
                value="<?php echo esc_attr($data['name'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="contact_email" class="form-label form-label--required">
                <?php esc_html_e('Adres e-mail', 'seeszczecin'); ?>
            </label>
            <input 
                type="email" 
                id="contact_email" 
                name="contact_email" 
                class="form-input" 
                value="<?php echo esc_attr($data['email'] ?? ''); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="contact_topic" class="form-label form-label--required">
                <?php esc_html_e('Temat', 'seeszczecin'); ?>
            </label>
            <select id="contact_topic" name="contact_topic" class="form-select" required>
                <option value=""><?php esc_html_e('Wybierz temat...', 'seeszczecin'); ?></option>
                <?php foreach ($topics as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected($data['topic'] ?? '', $value); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="contact_message" class="form-label form-label--required">
                <?php esc_html_e('Wiadomość', 'seeszczecin'); ?>
            </label>
            <textarea 
                id="contact_message" 
                name="contact_message" 
                class="form-textarea" 
                rows="6"
                required
            ><?php echo esc_textarea($data['message'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
            <div class="form-checkbox">
                <input type="checkbox" id="contact_privacy" name="contact_privacy" value="1" required>
                <label for="contact_privacy">
                    <?php
                    printf(
                        /* translators: %s: Privacy policy link */
                        esc_html__('Akceptuję %s i wyrażam zgodę na przetwarzanie moich danych osobowych w celu udzielenia odpowiedzi na wiadomość.', 'seeszczecin'),
                        '<a href="' . esc_url(get_privacy_policy_url()) . '" target="_blank">' . esc_html__('politykę prywatności', 'seeszczecin') . '</a>'
                    );
                    ?>
                </label>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" name="seeszczecin_contact_submit" class="btn btn--primary btn--lg">
                <?php esc_html_e('Wyślij wiadomość', 'seeszczecin'); ?>
            </button>
        </div>
    </form>
    <?php
}

