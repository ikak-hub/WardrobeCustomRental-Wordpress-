<?php
/**
 * WCR Theme Functions
 * Wardrobe Costume Rental - Where Imagination Meets Craft
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WCR_VERSION', '1.0.0' );
define( 'WCR_DIR', get_template_directory() );
define( 'WCR_URI', get_template_directory_uri() );

/* ============================
   THEME SETUP
   ============================ */
function wcr_setup() {
    load_theme_textdomain( 'wcr-theme', WCR_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 140,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support( 'woocommerce' );

    // Image sizes
    add_image_size( 'wcr-hero',       800, 600, true );
    add_image_size( 'wcr-collection', 480, 600, true );
    add_image_size( 'wcr-kategori',   400, 400, true );
    add_image_size( 'wcr-artikel',    640, 360, true );

    // Register nav menus
    register_nav_menus([
        'primary'        => __( 'Menu Utama', 'wcr-theme' ),
        'footer-shop'    => __( 'Footer Shop', 'wcr-theme' ),
        'footer-company' => __( 'Footer Company', 'wcr-theme' ),
    ]);
}
add_action( 'after_setup_theme', 'wcr_setup' );

/* ============================
   ENQUEUE ASSETS
   ============================ */
function wcr_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'wcr-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style( 'wcr-style', get_stylesheet_uri(), [ 'wcr-fonts' ], WCR_VERSION );

    // Main JS
    wp_enqueue_script( 'wcr-main', WCR_URI . '/assets/js/main.js', [ 'jquery' ], WCR_VERSION, true );

    wp_localize_script( 'wcr-main', 'wcr_ajax', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'wcr_nonce' ),
    ]);
}
add_action( 'wp_enqueue_scripts', 'wcr_enqueue_assets' );

/* ============================
   CUSTOM POST TYPE: KOLEKSI
   ============================ */
function wcr_register_post_types() {
    // Koleksi (Costumes)
    register_post_type( 'wcr_koleksi', [
        'labels' => [
            'name'               => __( 'Koleksi', 'wcr-theme' ),
            'singular_name'      => __( 'Koleksi', 'wcr-theme' ),
            'add_new_item'       => __( 'Tambah Koleksi Baru', 'wcr-theme' ),
            'edit_item'          => __( 'Edit Koleksi', 'wcr-theme' ),
            'new_item'           => __( 'Koleksi Baru', 'wcr-theme' ),
            'view_item'          => __( 'Lihat Koleksi', 'wcr-theme' ),
            'search_items'       => __( 'Cari Koleksi', 'wcr-theme' ),
            'not_found'          => __( 'Koleksi tidak ditemukan', 'wcr-theme' ),
        ],
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => [ 'title', 'thumbnail', 'excerpt', 'custom-fields' ],
        'menu_icon'    => 'dashicons-shirt',
        'rewrite'      => [ 'slug' => 'koleksi' ],
    ]);

    // Kategori Baju taxonomy
    register_taxonomy( 'wcr_kategori', 'wcr_koleksi', [
        'labels' => [
            'name'          => __( 'Kategori Baju', 'wcr-theme' ),
            'singular_name' => __( 'Kategori', 'wcr-theme' ),
            'add_new_item'  => __( 'Tambah Kategori', 'wcr-theme' ),
        ],
        'hierarchical' => true,
        'public'       => true,
        'show_in_rest' => true,
        'rewrite'      => [ 'slug' => 'kategori' ],
    ]);
}
add_action( 'init', 'wcr_register_post_types' );

/* ============================
   WIDGETS
   ============================ */
function wcr_register_widgets() {
    register_sidebar([
        'name'          => __( 'Sidebar Utama', 'wcr-theme' ),
        'id'            => 'sidebar-main',
        'description'   => __( 'Widget sidebar utama', 'wcr-theme' ),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action( 'widgets_init', 'wcr_register_widgets' );

/* ============================
   NEWSLETTER AJAX
   ============================ */
function wcr_newsletter_subscribe() {
    check_ajax_referer( 'wcr_nonce', 'nonce' );
    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => __( 'Email tidak valid.', 'wcr-theme' ) ] );
    }
    // Save to options as simple list (replace with MailChimp/etc. integration)
    $subscribers = get_option( 'wcr_newsletter_subscribers', [] );
    if ( in_array( $email, $subscribers ) ) {
        wp_send_json_error( [ 'message' => __( 'Email sudah terdaftar.', 'wcr-theme' ) ] );
    }
    $subscribers[] = $email;
    update_option( 'wcr_newsletter_subscribers', $subscribers );
    wp_send_json_success( [ 'message' => __( 'Terima kasih! Anda telah berlangganan.', 'wcr-theme' ) ] );
}
add_action( 'wp_ajax_wcr_newsletter', 'wcr_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_wcr_newsletter', 'wcr_newsletter_subscribe' );

/* ============================
   EXCERPT LENGTH
   ============================ */
function wcr_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'wcr_excerpt_length' );

function wcr_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'wcr_excerpt_more' );

/* ============================
   CUSTOMIZER OPTIONS
   ============================ */
function wcr_customizer( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'wcr_hero', [
        'title'    => __( 'Hero Section', 'wcr-theme' ),
        'priority' => 30,
    ]);

    $wp_customize->add_setting( 'wcr_hero_title', [
        'default'           => 'Where Imagination Meets Craft',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control( 'wcr_hero_title', [
        'label'   => __( 'Hero Title', 'wcr-theme' ),
        'section' => 'wcr_hero',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting( 'wcr_hero_quote', [
        'default'           => '"Wujudkan karakter dan imajinasi Anda melalui koleksi kostum premium kami, dirancang untuk memperindah setiap momen, memperkuat tema acara, dan menambah kesan tak terlupakan."',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control( 'wcr_hero_quote', [
        'label'   => __( 'Hero Quote', 'wcr-theme' ),
        'section' => 'wcr_hero',
        'type'    => 'textarea',
    ]);

    // Hero Images
    $wp_customize->add_setting( 'wcr_hero_image_1', [ 'sanitize_callback' => 'absint' ] );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'wcr_hero_image_1', [
        'label'     => __( 'Hero Image 1', 'wcr-theme' ),
        'section'   => 'wcr_hero',
        'mime_type' => 'image',
    ]));

    $wp_customize->add_setting( 'wcr_hero_image_2', [ 'sanitize_callback' => 'absint' ] );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'wcr_hero_image_2', [
        'label'     => __( 'Hero Image 2', 'wcr-theme' ),
        'section'   => 'wcr_hero',
        'mime_type' => 'image',
    ]));

    // Collection Section Title
    $wp_customize->add_section( 'wcr_collection', [
        'title'    => __( 'New Collection Section', 'wcr-theme' ),
        'priority' => 31,
    ]);
    $wp_customize->add_setting( 'wcr_collection_title', [
        'default'           => 'NEW COLLECTION',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control( 'wcr_collection_title', [
        'label'   => __( 'Collection Title', 'wcr-theme' ),
        'section' => 'wcr_collection',
        'type'    => 'text',
    ]);
    $wp_customize->add_setting( 'wcr_collection_subtitle', [
        'default'           => 'Check Our New Collections',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control( 'wcr_collection_subtitle', [
        'label'   => __( 'Collection Subtitle', 'wcr-theme' ),
        'section' => 'wcr_collection',
        'type'    => 'text',
    ]);
}
add_action( 'customize_register', 'wcr_customizer' );

/* ============================
   HELPER: GET ATTACHMENT URL
   ============================ */
function wcr_get_attachment_url( $attachment_id, $size = 'full' ) {
    if ( ! $attachment_id ) return '';
    return wp_get_attachment_image_url( $attachment_id, $size );
}

/* ============================
   WALKER: CUSTOM NAV MENU
   ============================ */
class WCR_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? [] : (array) $item->classes;
        $is_active = in_array( 'current-menu-item', $classes ) || in_array( 'current_page_item', $classes );
        $login_url = wp_login_url();
        $is_login  = ( strpos( $item->url, 'login' ) !== false || strpos( $item->title, 'Login' ) !== false || strpos( $item->title, 'Masuk' ) !== false );

        $class_str = $is_login ? ' wcr-login-btn' : '';
        $active_str = $is_active ? ' current-menu-item' : '';

        $output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( trim( $class_str . $active_str ) ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }
}
