<?php
/**
 * Header: brand, menu, call to action, phone menu.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'xagencia' ); ?></a>

<div class="backdrop" aria-hidden="true">
  <div class="backdrop__aurora"></div>
  <div class="backdrop__arrows"></div>
  <div class="backdrop__x"></div>
  <div class="backdrop__glow" data-glow></div>
</div>
<div class="progress" aria-hidden="true"><span data-progress></span></div>

<header class="header">
  <div class="wrap header__inner">
    <a class="brand" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ', ' . ( is_front_page() ? __( 'back to top', 'xagencia' ) : __( 'home', 'xagencia' ) ) ); ?>">
      <?php xa_logo(); ?>
    </a>
    <nav class="nav" aria-label="<?php esc_attr_e( 'Main', 'xagencia' ); ?>">
      <ul class="nav__list">
        <?php xa_menu_links( 'primary', 'nav__link' ); ?>
      </ul>
    </nav>
    <a class="header__cta" href="<?php echo esc_url( xa_anchor( 'contact' ) ); ?>"><?php xa_e( 'hero_cta1' ); ?></a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-btn><?php esc_html_e( 'Menu', 'xagencia' ); ?></button>
  </div>
  <div id="mobile-menu" class="mobile" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'xagencia' ); ?>" hidden data-menu>
    <div class="wrap mobile__inner">
      <ul class="mobile__list">
        <?php xa_menu_links( 'primary', 'mobile__link' ); ?>
        <li><a class="mobile__link mobile__link--cta" href="<?php echo esc_url( xa_anchor( 'contact' ) ); ?>"><?php xa_e( 'hero_cta1' ); ?></a></li>
      </ul>
    </div>
  </div>
</header>
