<?php
/**
 * Front Page Template
 * WCR - Where Imagination Meets Craft
 */
get_header();
?>

<!-- ============================
     HERO SECTION
     ============================ -->
<section id="wcr-hero">
    <div class="container">
        <div class="wcr-hero-inner">

            <div class="wcr-hero-text">
                <h1><?php echo wp_kses_post( get_theme_mod( 'wcr_hero_title', 'Where Imagination Meets Craft' ) ); ?></h1>
                <blockquote>
                    <?php echo wp_kses_post( get_theme_mod( 'wcr_hero_quote', '&ldquo;Wujudkan karakter dan imajinasi Anda melalui koleksi kostum premium kami, dirancang untuk memperindah setiap momen, memperkuat tema acara, dan menambah kesan tak terlupakan.&rdquo;' ) ); ?>
                </blockquote>
            </div>

            <div class="wcr-hero-images">
                <?php
                $hero_img_1 = get_theme_mod( 'wcr_hero_image_1' );
                $hero_img_2 = get_theme_mod( 'wcr_hero_image_2' );
                ?>
                <div class="wcr-hero-img-wrap">
                    <?php if ( $hero_img_1 ) :
                        echo wp_get_attachment_image( $hero_img_1, 'wcr-hero', false, [ 'alt' => 'Kostum Penari Adat' ] );
                    else : ?>
                        <div class="wcr-hero-placeholder"><?php esc_html_e( 'Hero Image 1', 'wcr-theme' ); ?></div>
                    <?php endif; ?>
                </div>
                <div class="wcr-hero-img-wrap">
                    <?php if ( $hero_img_2 ) :
                        echo wp_get_attachment_image( $hero_img_2, 'wcr-hero', false, [ 'alt' => 'Kostum Penari Adat' ] );
                    else : ?>
                        <div class="wcr-hero-placeholder"><?php esc_html_e( 'Hero Image 2', 'wcr-theme' ); ?></div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================
     NEW COLLECTION SECTION
     ============================ -->
<section id="wcr-new-collection">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html( get_theme_mod( 'wcr_collection_title', 'NEW COLLECTION' ) ); ?></h2>
        <p class="section-subtitle"><?php echo esc_html( get_theme_mod( 'wcr_collection_subtitle', 'Check Our New Collections' ) ); ?></p>

        <div class="wcr-collection-grid">
            <?php
            $collection_query = new WP_Query([
                'post_type'      => 'wcr_koleksi',
                'posts_per_page' => 3,
                'meta_key'       => 'is_new_collection',
                'meta_value'     => '1',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);

            if ( $collection_query->have_posts() ) :
                while ( $collection_query->have_posts() ) : $collection_query->the_post();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="wcr-collection-card">
                        <?php if ( has_post_thumbnail() ) :
                            the_post_thumbnail( 'wcr-collection', [ 'alt' => get_the_title() ] );
                        else : ?>
                            <div class="wcr-hero-placeholder"><?php the_title(); ?></div>
                        <?php endif; ?>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Fallback placeholders matching the design (3 cards)
                $placeholders = [
                    'Gaun Pesta Pink',
                    'Cosplay Anime',
                    'Busana Muslim Formal',
                ];
                foreach ( $placeholders as $label ) : ?>
                    <div class="wcr-collection-card">
                        <div class="wcr-hero-placeholder"><?php echo esc_html( $label ); ?></div>
                    </div>
                <?php endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<!-- ============================
     KATEGORI BAJU SECTION
     ============================ -->
<section id="wcr-kategori">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'KATEGORI BAJU', 'wcr-theme' ); ?></h2>

        <div class="wcr-kategori-grid">
            <?php
            $kategori_terms = get_terms([
                'taxonomy'   => 'wcr_kategori',
                'hide_empty' => false,
                'number'     => 4,
            ]);

            if ( ! is_wp_error( $kategori_terms ) && ! empty( $kategori_terms ) ) :
                foreach ( $kategori_terms as $term ) :
                    $thumb_id  = get_term_meta( $term->term_id, 'kategori_thumbnail', true );
                    $term_link = get_term_link( $term );
                    ?>
                    <a href="<?php echo esc_url( $term_link ); ?>" class="wcr-kategori-card">
                        <div class="wcr-kategori-img">
                            <?php if ( $thumb_id ) :
                                echo wp_get_attachment_image( $thumb_id, 'wcr-kategori', false, [ 'alt' => $term->name ] );
                            else : ?>
                                <div class="wcr-hero-placeholder"><?php echo esc_html( $term->name ); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="wcr-kategori-label"><?php echo esc_html( $term->name ); ?></div>
                    </a>
                    <?php
                endforeach;
            else :
                // Fallback matching design exactly: MC, Wisuda, Adat, Cosplay
                $default_categories = [
                    'Baju MC / Penyanyi',
                    'Baju Wisuda',
                    'Baju Adat',
                    'Cosplay',
                ];
                foreach ( $default_categories as $label ) : ?>
                    <div class="wcr-kategori-card">
                        <div class="wcr-kategori-img">
                            <div class="wcr-hero-placeholder"><?php echo esc_html( $label ); ?></div>
                        </div>
                        <div class="wcr-kategori-label"><?php echo esc_html( $label ); ?></div>
                    </div>
                <?php endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<!-- ============================
     ARTIKEL SECTION
     ============================ -->
<section id="wcr-artikel">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'ARTIKEL', 'wcr-theme' ); ?></h2>

        <div class="wcr-artikel-wrapper">
            <div class="wcr-artikel-grid">
                <?php
                $artikel_query = new WP_Query([
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ]);

                if ( $artikel_query->have_posts() ) :
                    while ( $artikel_query->have_posts() ) : $artikel_query->the_post();
                        ?>
                        <a href="<?php the_permalink(); ?>" class="wcr-artikel-card">
                            <div class="wcr-artikel-card-img">
                                <?php if ( has_post_thumbnail() ) :
                                    the_post_thumbnail( 'wcr-artikel', [ 'alt' => get_the_title() ] );
                                else : ?>
                                    <div class="wcr-hero-placeholder"><?php esc_html_e( 'Gambar Artikel', 'wcr-theme' ); ?></div>
                                <?php endif; ?>
                            </div>
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28, '...' ) ); ?></p>
                        </a>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Fallback content matching the design exactly
                    $fallback_articles = [
                        [
                            'title'   => 'Banyuwangi Batik Festival 2025 Angkat Motif Wader Kesit di Peragaan Busana',
                            'excerpt' => 'Motif batik lokal "Wader Kesit" diangkat dalam peragaan busana Banyuwangi Batik Festival 2025. Kolaborasi desainer dan pengrajin lokal menghasilkan 60 pakaian batik yang menonjolkan kearifan lokal.',
                        ],
                        [
                            'title'   => 'Universitas Terbuka bawa semangat Hari Pahlawan dalam wisuda 2025',
                            'excerpt' => 'Universitas Terbuka menggelar wisuda Tahun Akademik 2025/2026 di UT Convention Center, Tangerang Selatan pada 10-11 November 2025. Rektor UT mengajak wisudawan agar menjadi "pahlawan masa kini" yang menyebarkan manfaat, solusi, dan perubahan positif di masyarakat. Dalam prosesi tersebut, tercatat 1.764 wisudawan yang hadir dalam upacara.',
                        ],
                        [
                            'title'   => 'Japan World',
                            'excerpt' => 'Himpunan Mahasiswa Studi Kejepangan Fakultas Ilmu Budaya (FIB) Universitas Airlangga kembali menggelar Japanese World (JW) pada 20-21 Juli 2019 bertempat di FIB UNAIR.',
                        ],
                    ];
                    foreach ( $fallback_articles as $article ) : ?>
                        <div class="wcr-artikel-card">
                            <div class="wcr-artikel-card-img">
                                <div class="wcr-hero-placeholder"><?php esc_html_e( 'Gambar Artikel', 'wcr-theme' ); ?></div>
                            </div>
                            <h3><?php echo esc_html( $article['title'] ); ?></h3>
                            <p><?php echo esc_html( $article['excerpt'] ); ?></p>
                        </div>
                    <?php endforeach;
                endif;
                ?>
            </div>

            <div class="wcr-artikel-see-more">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/artikel' ) ); ?>">
                    <?php echo esc_html__( 'See More...', 'wcr-theme' ) . ' >'; ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
