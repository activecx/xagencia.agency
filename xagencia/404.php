<?php
/**
 * Page not found.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" tabindex="-1">
  <section class="band page-head">
    <div class="wrap">
      <h1 class="h2"><?php echo xa_heading( __( 'This page is *not here*', 'xagencia' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
      <p class="band__note"><?php esc_html_e( 'The link may be old, or the page has moved.', 'xagencia' ); ?></p>
      <div class="actions">
        <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'xagencia' ); ?></a>
        <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php xa_e( 'hero_cta1' ); ?></a>
      </div>
    </div>
  </section>
</main>
<?php
get_footer();
