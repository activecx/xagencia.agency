<?php
/**
 * A single page or post.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" tabindex="-1">
<?php
while ( have_posts() ) :
    the_post();
    ?>
  <article <?php post_class(); ?>>
    <section class="band page-head">
      <div class="wrap">
        <h1 class="h2"><?php the_title(); ?></h1>
        <?php if ( is_singular( 'post' ) ) : ?>
        <p class="page-meta"><?php echo esc_html( get_the_date() ); ?></p>
        <?php endif; ?>
      </div>
    </section>
    <section class="band">
      <div class="wrap">
        <?php if ( has_post_thumbnail() && is_singular( 'post' ) ) : ?>
        <figure class="entry"><?php the_post_thumbnail( 'large' ); ?></figure>
        <?php endif; ?>
        <div class="entry">
          <?php
          the_content();
          wp_link_pages();
          ?>
        </div>
        <?php if ( is_singular( 'post' ) ) : ?>
            <?php
            the_post_navigation(
                array(
                    'prev_text' => '← %title',
                    'next_text' => '%title →',
                )
            );
            ?>
        <?php endif; ?>
      </div>
    </section>
  </article>
<?php endwhile; ?>
</main>
<?php
get_footer();
