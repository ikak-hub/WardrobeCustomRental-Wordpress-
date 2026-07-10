<?php
/**
 * Single Post Template (Artikel)
 */
get_header();
?>

<div class="container" style="padding: 50px 0; max-width: 800px;">

    <?php while ( have_posts() ) : the_post(); ?>

        <article <?php post_class(); ?>>

            <p style="font-size:13px;color:var(--wcr-gray-sub);margin-bottom:8px;">
                <?php echo esc_html( get_the_date() ); ?> &middot; <?php the_author(); ?>
            </p>

            <h1 style="font-size:32px; font-weight:800; margin-bottom:20px; line-height:1.3;">
                <?php the_title(); ?>
            </h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div style="border-radius:12px; overflow:hidden; margin-bottom:30px; aspect-ratio:16/9;">
                    <?php the_post_thumbnail( 'wcr-artikel', [ 'style' => 'width:100%;height:100%;object-fit:cover;' ] ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content" style="font-size:16px; line-height:1.8; color:var(--wcr-gray-text);">
                <?php the_content(); ?>
            </div>

            <div style="margin-top:40px; padding-top:20px; border-top:1px solid var(--wcr-gray-mid);">
                <?php
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    echo '<p style="font-size:13px;color:var(--wcr-gray-sub);">' . esc_html__( 'Kategori:', 'wcr-theme' ) . ' ';
                    $cat_links = [];
                    foreach ( $categories as $cat ) {
                        $cat_links[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '" style="color:var(--wcr-blue);">' . esc_html( $cat->name ) . '</a>';
                    }
                    echo implode( ', ', $cat_links );
                    echo '</p>';
                }
                ?>
            </div>

            <div style="margin-top:30px;">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>" style="font-size:14px;font-weight:600;color:var(--wcr-blue);">
                    &larr; <?php esc_html_e( 'Kembali ke Artikel', 'wcr-theme' ); ?>
                </a>
            </div>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <div style="margin-top:50px;">
                    <?php comments_template(); ?>
                </div>
            <?php endif; ?>

        </article>

    <?php endwhile; ?>

</div>

<?php get_footer(); ?>
