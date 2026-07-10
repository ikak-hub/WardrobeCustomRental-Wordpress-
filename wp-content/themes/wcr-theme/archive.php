<?php
/**
 * Archive Template (Kategori Baju, Koleksi, Artikel archives)
 */
get_header();
?>

<div class="container" style="padding: 50px 0;">

    <h1 class="section-title" style="text-align:left; margin-bottom: 30px;">
        <?php
        if ( is_tax( 'wcr_kategori' ) ) {
            single_term_title();
        } elseif ( is_post_type_archive( 'wcr_koleksi' ) ) {
            esc_html_e( 'Katalog Kostum', 'wcr-theme' );
        } else {
            the_archive_title();
        }
        ?>
    </h1>

    <?php if ( have_posts() ) : ?>

        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:24px;">
            <?php while ( have_posts() ) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="wcr-kategori-card">
                    <div class="wcr-kategori-img">
                        <?php if ( has_post_thumbnail() ) :
                            the_post_thumbnail( 'wcr-kategori', [ 'alt' => get_the_title() ] );
                        else : ?>
                            <div class="wcr-hero-placeholder"><?php esc_html_e( 'Tidak ada gambar', 'wcr-theme' ); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="wcr-kategori-label"><?php the_title(); ?></div>
                </a>
            <?php endwhile; ?>
        </div>

        <div style="margin-top:40px; display:flex; justify-content:center; gap:12px;">
            <?php the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => __( '&laquo; Sebelumnya', 'wcr-theme' ),
                'next_text' => __( 'Selanjutnya &raquo;', 'wcr-theme' ),
            ]); ?>
        </div>

    <?php else : ?>
        <p><?php esc_html_e( 'Belum ada item dalam kategori ini.', 'wcr-theme' ); ?></p>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
