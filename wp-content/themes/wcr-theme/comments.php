<?php
/**
 * Comments Template
 */
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="wcr-comments">

    <?php if ( have_comments() ) : ?>
        <h3 style="font-size:20px; font-weight:700; margin-bottom:20px;">
            <?php
            $comment_count = get_comments_number();
            printf(
                esc_html( _n( '%s Komentar', '%s Komentar', $comment_count, 'wcr-theme' ) ),
                number_format_i18n( $comment_count )
            );
            ?>
        </h3>

        <ul style="list-style:none; padding:0;">
            <?php
            wp_list_comments([
                'style'       => 'ul',
                'short_ping'  => true,
                'avatar_size' => 44,
            ]);
            ?>
        </ul>

        <?php
        the_comments_pagination([
            'prev_text' => __( '&laquo; Sebelumnya', 'wcr-theme' ),
            'next_text' => __( 'Selanjutnya &raquo;', 'wcr-theme' ),
        ]);
        ?>
    <?php endif; ?>

    <?php if ( comments_open() ) : ?>
        <?php
        comment_form([
            'class_submit' => 'wcr-comment-submit',
            'comment_field' => '<p class="comment-form-comment"><textarea id="comment" name="comment" rows="5" required placeholder="' . esc_attr__( 'Tulis komentar Anda...', 'wcr-theme' ) . '" style="width:100%;padding:12px;border:1px solid var(--wcr-gray-mid);border-radius:8px;font-family:inherit;"></textarea></p>',
        ]);
        ?>
    <?php else : ?>
        <p><?php esc_html_e( 'Komentar ditutup.', 'wcr-theme' ); ?></p>
    <?php endif; ?>

</div>
