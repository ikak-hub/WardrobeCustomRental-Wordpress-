<?php
/**
 * Search Results Template
 */
get_header();
?>

<div class="container" style="padding: 50px 0;">

    <h1 class="section-title" style="text-align:left; margin-bottom: 10px;">
        <?php esc_html_e( 'Hasil Pencarian', 'wcr-theme' ); ?>
    </h1>
    <p style="color:var(--wcr-gray-sub); margin-bottom:30px;">
        <?php printf( esc_html__( 'Menampilkan hasil untuk: "%s"', 'wcr-theme' ), esc_html( get_search_query() ) ); ?>
    </p>

    <?php if ( have_posts() ) : ?>

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:28px;">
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
                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '...' ) ); ?></p>
                </a>
            <?php endwhile; ?>
        </div>

        <div style="margin-top:40px; display:flex; justify-content:center; gap:12px;">
            <?php the_posts_pagination(); ?>
        </div>

    <?php else : ?>
        <p><?php esc_html_e( 'Tidak ditemukan hasil yang sesuai dengan pencarian Anda.', 'wcr-theme' ); ?></p>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
