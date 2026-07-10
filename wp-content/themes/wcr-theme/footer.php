<footer id="wcr-footer">
    <div class="container">
        <div class="wcr-footer-top">

            <!-- Brand & Social -->
            <div class="wcr-footer-brand">
                <div class="wcr-footer-logo">
                    WCR
                    <span><?php esc_html_e( '(Wardrobe Costume Rental)', 'wcr-theme' ); ?></span>
                </div>

                <div class="wcr-footer-social-label"><?php esc_html_e( 'Social Media', 'wcr-theme' ); ?></div>
                <div class="wcr-footer-socials">
                    <?php
                    $socials = [
                        'facebook' => get_theme_mod( 'wcr_facebook_url', '#' ),
                        'twitter'  => get_theme_mod( 'wcr_twitter_url', '#' ),
                        'instagram'=> get_theme_mod( 'wcr_instagram_url', '#' ),
                    ];
                    $icons = [
                        'facebook'  => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.05C16 3.6 12.4 0 8 0S0 3.6 0 8.05c0 4 2.9 7.35 6.75 7.95v-5.65h-2v-2.3h2V6.27c0-2 1.2-3.1 3-3.1.85 0 1.55.06 1.75.1v2.05h-1.2c-1 0-1.2.5-1.2 1.2v1.55h2.3l-.3 2.3H9.1V16c4-.6 6.9-3.95 6.9-7.95z"/></svg>',
                        'twitter'   => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M5.03 13.5c5.75 0 9.2-4.8 9.2-9.4v-.4c.65-.45 1.2-1.05 1.65-1.7-.6.25-1.25.45-1.95.55.7-.4 1.25-1.1 1.5-1.9-.65.4-1.4.65-2.15.8a3.4 3.4 0 0 0-5.8 3.1A9.6 9.6 0 0 1 1.6 1.4a3.4 3.4 0 0 0 1.05 4.5 3.4 3.4 0 0 1-1.5-.4 3.4 3.4 0 0 0 2.7 3.35 3.4 3.4 0 0 1-1.5.05 3.4 3.4 0 0 0 3.15 2.35 6.8 6.8 0 0 1-5 1.4A9.6 9.6 0 0 0 5.03 13.5z"/></svg>',
                        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.83 0 5.55.01 4.7.05c-.85.04-1.43.17-1.94.37-.53.2-.98.48-1.4.9-.42.42-.7.87-.9 1.4-.2.5-.33 1.09-.37 1.94C.01 5.55 0 5.83 0 8s.01 2.45.05 3.3c.04.85.17 1.43.37 1.94.2.53.48.98.9 1.4.42.42.87.7 1.4.9.5.2 1.09.33 1.94.37.85.04 1.13.05 3.3.05s2.45-.01 3.3-.05c.85-.04 1.43-.17 1.94-.37.53-.2.98-.48 1.4-.9.42-.42.7-.87.9-1.4.2-.5.33-1.09.37-1.94.04-.85.05-1.13.05-3.3s-.01-2.45-.05-3.3c-.04-.85-.17-1.43-.37-1.94-.2-.53-.48-.98-.9-1.4-.42-.42-.87-.7-1.4-.9-.5-.2-1.09-.33-1.94-.37C10.45.01 10.17 0 8 0zm0 1.44c2.14 0 2.4.01 3.23.05.78.04 1.2.16 1.48.27.37.14.64.32.92.6.28.28.45.55.6.92.1.28.23.7.27 1.48.04.83.05 1.09.05 3.23s-.01 2.4-.05 3.23c-.04.78-.16 1.2-.27 1.48-.14.37-.32.64-.6.92-.28.28-.55.45-.92.6-.28.1-.7.23-1.48.27-.83.04-1.09.05-3.23.05s-2.4-.01-3.23-.05c-.78-.04-1.2-.16-1.48-.27-.37-.14-.64-.32-.92-.6-.28-.28-.45-.55-.6-.92-.1-.28-.23-.7-.27-1.48-.04-.83-.05-1.09-.05-3.23s.01-2.4.05-3.23c.04-.78.16-1.2.27-1.48.14-.37.32-.64.6-.92.28-.28.55-.45.92-.6.28-.1.7-.23 1.48-.27.83-.04 1.09-.05 3.23-.05zM8 3.9a4.1 4.1 0 1 0 0 8.2 4.1 4.1 0 0 0 0-8.2zm0 6.76a2.66 2.66 0 1 1 0-5.32 2.66 2.66 0 0 1 0 5.32zm5.22-6.93a.96.96 0 1 1-1.92 0 .96.96 0 0 1 1.92 0z"/></svg>',
                    ];
                    foreach ( $socials as $key => $url ) :
                        ?>
                        <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $key ) ); ?>">
                            <?php echo $icons[ $key ]; // phpcs:ignore -- static safe SVG ?>
                        </a>
                        <?php
                    endforeach;
                    ?>
                </div>
            </div>

            <!-- Shop Column -->
            <div class="wcr-footer-col">
                <h4><?php esc_html_e( 'Shop', 'wcr-theme' ); ?></h4>
                <?php
                if ( has_nav_menu( 'footer-shop' ) ) {
                    wp_nav_menu([
                        'theme_location' => 'footer-shop',
                        'container'      => false,
                        'items_wrap'     => '<ul>%3$s</ul>',
                    ]);
                } else { ?>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/produk' ) ); ?>"><?php esc_html_e( 'Products', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/overview' ) ); ?>"><?php esc_html_e( 'Overview', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/harga' ) ); ?>"><?php esc_html_e( 'Pricing', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/rilis' ) ); ?>"><?php esc_html_e( 'Releases', 'wcr-theme' ); ?></a></li>
                    </ul>
                <?php } ?>
            </div>

            <!-- Company Column -->
            <div class="wcr-footer-col">
                <h4><?php esc_html_e( 'Company', 'wcr-theme' ); ?></h4>
                <?php
                if ( has_nav_menu( 'footer-company' ) ) {
                    wp_nav_menu([
                        'theme_location' => 'footer-company',
                        'container'      => false,
                        'items_wrap'     => '<ul>%3$s</ul>',
                    ]);
                } else { ?>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/tentang-kami' ) ); ?>"><?php esc_html_e( 'About Us', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/kontak' ) ); ?>"><?php esc_html_e( 'Contact', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/berita' ) ); ?>"><?php esc_html_e( 'News', 'wcr-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/dukungan' ) ); ?>"><?php esc_html_e( 'Support', 'wcr-theme' ); ?></a></li>
                    </ul>
                <?php } ?>
            </div>

            <!-- Newsletter -->
            <div class="wcr-footer-newsletter">
                <h4><?php esc_html_e( 'Stay Up To Date', 'wcr-theme' ); ?></h4>
                <form class="wcr-newsletter-form" id="wcr-newsletter-form">
                    <input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'wcr-theme' ); ?>" required>
                    <button type="submit"><?php esc_html_e( 'SUBMIT', 'wcr-theme' ); ?></button>
                </form>
                <p class="wcr-newsletter-message" style="font-size:12px;margin-top:8px;min-height:16px;"></p>
            </div>

        </div>

        <div class="wcr-footer-bottom">
            <a href="<?php echo esc_url( home_url( '/syarat-ketentuan' ) ); ?>"><?php esc_html_e( 'Terms', 'wcr-theme' ); ?></a>
            <a href="<?php echo esc_url( home_url( '/kebijakan-privasi' ) ); ?>"><?php esc_html_e( 'Privacy', 'wcr-theme' ); ?></a>
            <a href="<?php echo esc_url( home_url( '/cookies' ) ); ?>"><?php esc_html_e( 'Cookies', 'wcr-theme' ); ?></a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
