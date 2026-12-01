<?php
/**
 * Footer.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="footer">
  <div class="wrap footer__inner">
    <div>
      <?php xa_logo( 'footer__lockup', 'lazy' ); ?>
      <p class="footer__line"><?php xa_e( 'footer_line' ); ?></p>
    </div>
    <nav class="footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'xagencia' ); ?>">
      <?php
      $xagencia_locations = get_nav_menu_locations();
      if ( ! empty( $xagencia_locations['footer'] ) ) {
          xa_menu_links( 'footer', '', false );
      } else {
          $xagencia_links = array(
              'about'      => 'About',
              'services'   => 'Services',
              'approach'   => 'Approach',
              'industries' => 'Industries',
              'work'       => 'Work',
              'clients'    => 'Clients',
              'where'      => 'Offices',
          );
          foreach ( $xagencia_links as $xagencia_id => $xagencia_label ) {
              printf( '<a href="%s">%s</a>', esc_url( xa_anchor( $xagencia_id ) ), esc_html( $xagencia_label ) );
          }
          printf( '<a href="%s">%s</a>', esc_url( xa_anchor( 'contact' ) ), esc_html( xa( 'hero_cta1' ) ) );
      }
      ?>
    </nav>
    <p class="footer__legal"><?php echo esc_html( str_replace( '{year}', gmdate( 'Y' ), xa( 'footer_legal' ) ) ); ?></p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
