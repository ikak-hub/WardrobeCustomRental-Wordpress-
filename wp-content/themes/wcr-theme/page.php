<?php
/**
 * Page Template (generic)
 */
get_header();
?>

<div class="container" style="padding: 50px 0; max-width: 900px;">

    <?php while ( have_posts() ) : the_post(); ?>

        <article <?php post_class(); ?>>

            <h1 style="font-size:32px; font-weight:800; margin-bottom:24px;">
                <?php the_title(); ?>
            </h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div style="border-radius:12px; overflow:hidden; margin-bottom:30px;">
                    <?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;' ] ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content" style="font-size:16px; line-height:1.8; color:var(--wcr-gray-text);">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</div>

<?php get_footer(); ?>
