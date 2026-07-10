<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'wcr-theme' ); ?></a>

<header id="wcr-header">
    <div class="container">
        <nav class="wcr-navbar" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'wcr-theme' ); ?>">

            <!-- Search Form -->
            <form class="wcr-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search"
                       name="s"
                       placeholder="<?php esc_attr_e( 'Cari', 'wcr-theme' ); ?>"
                       value="<?php echo esc_attr( get_search_query() ); ?>"
                       aria-label="<?php esc_attr_e( 'Cari kostum', 'wcr-theme' ); ?>">
                <button type="submit" aria-label="<?php esc_attr_e( 'Cari', 'wcr-theme' ); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zm-5.242 1.656a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
                    </svg>
                </button>
            </form>

            <!-- Navigation Links -->
            <?php
            wp_nav_menu([
                'theme_location'  => 'primary',
                'container'       => 'div',
                'container_class' => 'wcr-nav-links',
                'container_id'    => 'wcr-nav-links',
                'fallback_cb'     => 'wcr_default_nav',
                'items_wrap'      => '%3$s',
                'walker'          => new WCR_Nav_Walker(),
            ]);
            ?>

            <!-- User Avatar -->
            <a href="<?php echo esc_url( is_user_logged_in() ? get_edit_profile_url() : wp_login_url() ); ?>"
               class="wcr-user-avatar"
               aria-label="<?php esc_attr_e( 'Akun pengguna', 'wcr-theme' ); ?>">
                <?php if ( is_user_logged_in() ) :
                    $current_user = wp_get_current_user();
                    echo get_avatar( $current_user->ID, 38 );
                else : ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                <?php endif; ?>
            </a>

            <!-- Mobile Hamburger -->
            <button class="wcr-hamburger" id="wcr-hamburger" aria-label="<?php esc_attr_e( 'Buka menu', 'wcr-theme' ); ?>" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </nav>
    </div>
</header>

<main id="main-content">
<?php
// Fallback nav if no menu assigned
function wcr_default_nav() {
    $pages = [
        home_url('/')           => 'Home',
        home_url('/katalog')    => 'Katalog',
        home_url('/artikel')    => 'Artikel',
        wp_login_url()          => 'Login',
    ];
    foreach ( $pages as $url => $label ) {
        $class = ( $label === 'Login' ) ? ' wcr-login-btn' : '';
        echo '<a href="' . esc_url( $url ) . '" class="' . esc_attr( trim( $class ) ) . '">' . esc_html( $label ) . '</a>';
    }
}
