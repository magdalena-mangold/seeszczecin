<?php
/**
 * Comments Template
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

// Don't load if password required or not used
if (post_password_required()) {
    return;
}
?>

<section id="comments" class="comments-section section">
    <div class="container container--narrow">

        <?php if (have_comments()) : ?>
            
            <h2 class="comments-title">
                <?php
                $comment_count = get_comments_number();
                printf(
                    /* translators: 1: Comment count, 2: Post title */
                    esc_html(_n(
                        '%1$s komentarz do &ldquo;%2$s&rdquo;',
                        '%1$s komentarzy do &ldquo;%2$s&rdquo;',
                        $comment_count,
                        'seeszczecin'
                    )),
                    number_format_i18n($comment_count),
                    get_the_title()
                );
                ?>
            </h2>

            <ol class="comment-list">
                <?php
                wp_list_comments([
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 60,
                    'callback'    => 'seeszczecin_comment_callback',
                ]);
                ?>
            </ol>

            <?php
            the_comments_navigation([
                'prev_text' => __('&larr; Starsze komentarze', 'seeszczecin'),
                'next_text' => __('Nowsze komentarze &rarr;', 'seeszczecin'),
            ]);
            ?>

        <?php endif; ?>

        <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
            <p class="no-comments"><?php esc_html_e('Komentowanie jest wyłączone.', 'seeszczecin'); ?></p>
        <?php endif; ?>

        <?php
        comment_form([
            'title_reply'          => __('Dodaj komentarz', 'seeszczecin'),
            'title_reply_to'       => __('Odpowiedz na komentarz użytkownika %s', 'seeszczecin'),
            'cancel_reply_link'    => __('Anuluj odpowiedź', 'seeszczecin'),
            'label_submit'         => __('Wyślij komentarz', 'seeszczecin'),
            'comment_notes_before' => '',
            'comment_field'        => '<div class="form-group"><label for="comment" class="form-label">' . __('Komentarz', 'seeszczecin') . '</label><textarea id="comment" name="comment" class="form-textarea" rows="5" required></textarea></div>',
            'class_form'           => 'comment-form',
            'class_submit'         => 'btn btn--primary',
            'submit_button'        => '<button type="submit" name="%1$s" id="%2$s" class="%3$s">%4$s</button>',
        ]);
        ?>

    </div>
</section>

<?php
/**
 * Custom comment callback
 */
function seeszczecin_comment_callback($comment, $args, $depth) {
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment-item'); ?>>
        <article class="comment-body">
            <header class="comment-meta">
                <div class="comment-author vcard">
                    <?php echo get_avatar($comment, $args['avatar_size'], '', '', ['class' => 'comment-avatar']); ?>
                    <div class="comment-author-info">
                        <span class="fn"><?php echo get_comment_author_link(); ?></span>
                        <time datetime="<?php echo esc_attr(get_comment_date('c')); ?>" class="comment-date">
                            <?php
                            printf(
                                /* translators: 1: Date, 2: Time */
                                esc_html__('%1$s o %2$s', 'seeszczecin'),
                                get_comment_date(),
                                get_comment_time()
                            );
                            ?>
                        </time>
                    </div>
                </div>
            </header>

            <div class="comment-content">
                <?php if ('0' === $comment->comment_approved) : ?>
                    <p class="comment-awaiting-moderation">
                        <?php esc_html_e('Twój komentarz oczekuje na moderację.', 'seeszczecin'); ?>
                    </p>
                <?php endif; ?>

                <?php comment_text(); ?>
            </div>

            <footer class="comment-footer">
                <?php
                comment_reply_link(array_merge($args, [
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<span class="reply">',
                    'after'     => '</span>',
                ]));
                ?>
                
                <?php edit_comment_link(__('Edytuj', 'seeszczecin'), '<span class="edit-link">', '</span>'); ?>
            </footer>
        </article>
    <?php
}

