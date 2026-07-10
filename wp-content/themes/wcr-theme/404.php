<?php
/**
 * 404 Not Found Template
 */
get_header();
?>

<div class="container" style="padding: 100px 0; text-align:center;">
    <h1 style="font-size:80px; font-weight:900; color:var(--wcr-blue); margin-bottom:10px;">404</h1>
    <h2 style="font-size:24px; margin-bottom:16px;"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'wcr-theme' ); ?></h2>
    <p style="color:var(--wcr-gray-sub); margin-bottom:30px;">
        <?php esc_html_e( 'Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.', 'wcr-theme' ); ?>
    </p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="background:var(--wcr-blue); color:#fff; padding:12px 28px; border-radius:6px; font-weight:600; display:inline-block;">
        <?php esc_html_e( 'Kembali ke Beranda', 'wcr-theme' ); ?>
    </a>
</div>

<?php get_footer(); ?>
