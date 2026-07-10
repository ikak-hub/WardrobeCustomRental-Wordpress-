<?php
/**
 * Main Template File (fallback for all templates)
 */
get_header();
?>

<div class="container" style="padding: 60px 0;">

    <?php if ( have_posts() ) : ?>

        <?php if ( is_home() && ! is_front_page() ) : ?>
            <h1 class="section-title" style="text-align:left;"><?php single_post_title(); ?></h1>
        <?php endif; ?>

        <div class="wcr-artikel-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:28px;margin-top:30px;">
            <?php while ( have_posts() ) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="wcr-artikel-card">
                    <div class="wcr-artikel-card-img">
                        <?php if ( has_post_thumbnail() ) :
                            the_post_thumbnail( 'wcr-artikel', [ 'alt' => get_the_title() ] );
                        else : ?>
                            <div class="wcr-hero-placeholder"><?php esc_html_e( 'Tidak ada gambar', 'wcr-theme' ); ?></div>
                        <?php endif; ?>
                    </div>
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '...' ) ); ?></p>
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

        <div style="text-align:center; padding: 60px 0;">
            <h2><?php esc_html_e( 'Tidak ada konten ditemukan', 'wcr-theme' ); ?></h2>
            <p><?php esc_html_e( 'Maaf, konten yang Anda cari tidak tersedia.', 'wcr-theme' ); ?></p>
        </div>

    <?php endif; ?>

</div>

<?php get_footer(); ?>
