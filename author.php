<?php
/**
 * Author archive: profile (from ACF user fields when available) and the author's posts.
 * Posts come from WordPress's main query (6 per page, set in functions.php), so pagination
 * and 404s for pages past the end work like any other archive.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$author    = get_queried_object();
$author_id = ( $author instanceof WP_User ) ? (int) $author->ID : 0;

/** ACF user field, or plain user meta when ACF isn't active. */
$field = function ( $name ) use ( $author_id ) {
    return function_exists( 'get_field' ) ? get_field( $name, 'user_' . $author_id ) : get_user_meta( $author_id, $name, true );
};

get_header();
?>
<main id="content" class="author-page site-main">
<?php if ( ! $author_id ) : ?>
    <p>Forfatteren blev ikke fundet.</p>
<?php else :
    $name          = get_the_author_meta( 'display_name', $author_id );
    $job_title     = $field( 'job_title' );
    $short_bio     = $field( 'short_bio' );
    $long_bio      = $field( 'long_bio' );
    $phone         = $field( 'phone' );
    $linkedin      = $field( 'linkedin' );
    $profile_image = (int) $field( 'profile_image' );
    $image_alt     = $profile_image ? get_post_meta( $profile_image, '_wp_attachment_image_alt', true ) : '';
    $image_alt     = $image_alt ? $image_alt : $name;
    ?>
    <section class="about-author">
        <div class="author-hero">
            <div class="author-hero__media">
                <?php if ( $profile_image ) : ?>
                    <?php echo wp_get_attachment_image( $profile_image, 'medium', false, array( 'alt' => $image_alt, 'class' => 'author-profile-image' ) ); ?>
                <?php else : ?>
                    <img class="author-profile-image" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/person-fallback.svg' ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" width="200" height="200" />
                <?php endif; ?>
            </div>

            <div class="author-hero__meta">
                <h1 class="author-name"><?php echo esc_html( $name ); ?></h1>
                <?php if ( $job_title ) : ?>
                    <p class="author-job"><?php echo esc_html( $job_title ); ?></p>
                <?php endif; ?>
                <?php if ( $short_bio ) : ?>
                    <p class="author-short-bio"><?php echo esc_html( $short_bio ); ?></p>
                <?php endif; ?>

                <?php if ( $phone || $linkedin ) : ?>
                    <ul class="author-contact" aria-label="Kontaktoplysninger">
                        <?php if ( $phone ) : ?>
                            <li class="author-phone">Tlf.: <a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
                        <?php endif; ?>
                        <?php if ( $linkedin ) : ?>
                            <li class="author-linkedin"><a href="<?php echo esc_url( $linkedin ); ?>" rel="noopener noreferrer" target="_blank">LinkedIn-profil</a></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <?php $bio = $long_bio ? $long_bio : get_the_author_meta( 'description', $author_id ); ?>
        <?php if ( $bio ) : ?>
            <div class="author-bio">
                <h2>Mere om forfatteren</h2>
                <div class="author-bio__content"><?php echo wp_kses_post( wpautop( $bio ) ); ?></div>
            </div>
        <?php endif; ?>
    </section>

    <section class="author-posts" aria-labelledby="author-posts-title">
        <h2 id="author-posts-title">Indlæg fra <?php echo esc_html( $name ); ?></h2>

        <?php if ( have_posts() ) : ?>
            <ul class="author-posts__grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <li class="author-post-card">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a class="author-post-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail( 'medium_large' ); ?>
                            </a>
                        <?php endif; ?>
                        <div class="author-post-content">
                            <h3 class="author-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <time class="author-post-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>

            <?php the_posts_pagination( array(
                'mid_size'           => 1,
                'prev_text'          => '←<span class="screen-reader-text"> Forrige side</span>',
                'next_text'          => '<span class="screen-reader-text">Næste side </span>→',
                'screen_reader_text' => 'Flere indlæg',
            ) ); ?>
        <?php else : ?>
            <p>Der er ingen indlæg endnu.</p>
        <?php endif; ?>
    </section>
<?php endif; ?>
</main>
<?php
get_footer();
