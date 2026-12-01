<?php
/**
 * Blog, archives, search: posts as cards.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" tabindex="-1">
  <section class="band page-head">
    <div class="wrap">
      <h1 class="h2">
        <?php
        if ( is_search() ) {
            /* translators: %s: search terms. */
            printf( esc_html__( 'Results for "%s"', 'xagencia' ), esc_html( get_search_query() ) );
        } elseif ( is_archive() ) {
            echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
        } elseif ( is_home() && get_option( 'page_for_posts' ) ) {
            echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) );
        } else {
            esc_html_e( 'News', 'xagencia' );
        }
        ?>
      </h1>
    </div>
  </section>
  <section class="band">
    <div class="wrap">
      <?php if ( have_posts() ) : ?>
      <ul class="post-list">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
        <li class="post-card">
          <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail( 'large' ); ?>
            <div class="post-card__body">
              <h2 class="post-card__title"><?php the_title(); ?></h2>
              <p class="post-card__text"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
            </div>
          </a>
        </li>
        <?php endwhile; ?>
      </ul>
          <?php the_posts_pagination(); ?>
      <?php else : ?>
      <p class="band__note"><?php esc_html_e( 'Nothing here yet.', 'xagencia' ); ?></p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php
get_footer();
