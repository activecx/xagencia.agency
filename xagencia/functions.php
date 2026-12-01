<?php
/**
 * Xagencia theme.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

define( 'XAGENCIA_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/fields.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/contact.php';

add_action( 'after_setup_theme', 'xagencia_setup' );

function xagencia_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 942,
			'width'       => 3522,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'xagencia' ),
			'footer'  => __( 'Footer menu', 'xagencia' ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'xagencia_assets' );

function xagencia_assets() {
	wp_enqueue_style( 'xagencia-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700;1,800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'xagencia', get_template_directory_uri() . '/assets/css/site.css', array( 'xagencia-fonts' ), XAGENCIA_VERSION );
	wp_enqueue_style( 'xagencia-wp', get_template_directory_uri() . '/assets/css/wordpress.css', array( 'xagencia' ), XAGENCIA_VERSION );

	wp_enqueue_script( 'xagencia', get_template_directory_uri() . '/assets/js/site.js', array(), XAGENCIA_VERSION, true );

	$config = array(
		'ajax'  => admin_url( 'admin-ajax.php' ),
		'email' => xa( 'email' ),
		'kinds' => array(),
		'words' => array(),
	);
	foreach ( xagencia_kinds() as $slug => $label ) {
		$config['kinds'][ $slug ] = xa( 'work_' . $slug ) ? xa( 'work_' . $slug ) : $label;
	}
	$words = array();
	foreach ( xagencia_services() as $i => $s ) {
		$words[ $s['hero'] ] = array(
			'word'  => xa( "svc{$i}_name" ),
			'note'  => xa( "svc{$i}_note" ),
			'shape' => $s['shape'],
		);
	}
	ksort( $words );
	$config['words'] = array_values( $words );

	$data = 'window.XA_CONFIG=' . wp_json_encode( $config ) . ';';
	if ( is_front_page() ) {
		$data .= 'window.XA_WORK=' . wp_json_encode( xagencia_work_items() ) . ';';
		$data .= 'window.XA_CLIENTS=' . wp_json_encode( xagencia_client_items() ) . ';';
	}
	wp_add_inline_script( 'xagencia', $data, 'before' );
}

add_action( 'wp_head', 'xagencia_head', 1 );

function xagencia_head() {
	echo '<meta name="theme-color" content="#050002">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( xa_asset( 'brand/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
	}
	// Leave the description to an SEO plugin when one is active.
	if ( is_front_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) && ! defined( 'AIOSEO_VERSION' ) ) {
		$desc = xa( 'meta_description' );
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

/* The home page title: "Xagencia | More than a marketing agency". */
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/* Excerpts on blog lists stay short. */
add_filter(
	'excerpt_length',
	function () {
		return 32;
	}
);
