<?php
/**
 * Small helpers the templates use to print the editable content.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

/** The saved value of a home-page field, or its default. */
function xa( $key ) {
	$index   = xagencia_field_index();
	$default = isset( $index[ $key ] ) ? $index[ $key ][2] : '';
	$value   = get_theme_mod( 'xa_' . $key, $default );
	return is_string( $value ) ? $value : $default;
}

/** Print a plain field, escaped. */
function xa_e( $key ) {
	echo esc_html( xa( $key ) );
}

/**
 * Turn the heading marks into markup: *words* crimson gradient, _words_ highlight, [X] brand X.
 * Everything else is escaped.
 */
function xa_heading( $text ) {
	$html = esc_html( $text );
	$html = str_replace( '[X]', '<span class="xw">X</span>', $html );
	$html = preg_replace( '/\*([^*]+)\*/', '<span class="grad">$1</span>', $html );
	$html = preg_replace( '/(^|\s)_([^_]+)_(?=\s|$|[.,!?])/', '$1<span class="hl">$2</span>', $html );
	return $html;
}

/** Print a heading field with its marks. */
function xa_h( $key ) {
	echo xa_heading( xa( $key ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in xa_heading().
}

/** A textarea field as a list of non-empty lines. */
function xa_lines( $key ) {
	$lines = preg_split( '/\r\n|\r|\n/', xa( $key ) );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/** A textarea field as paragraphs (split on blank lines). */
function xa_paras( $key ) {
	$parts = preg_split( '/(\r\n|\r|\n)\s*(\r\n|\r|\n)/', trim( xa( $key ) ) );
	return array_values( array_filter( array_map( 'trim', $parts ), 'strlen' ) );
}

/** URL of a file shipped with the theme, under assets/. */
function xa_asset( $rel ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $rel, '/' );
}

/**
 * An image: the picture chosen in the Customizer if there is one, otherwise the theme's own.
 *
 * @param string $key   Field key (image type) or '' for a fixed theme picture.
 * @param array  $def   array( relative path, alt, width, height ).
 * @param array  $attrs Extra attributes (class, loading, data-depth ...).
 */
function xa_img( $key, $def, $attrs = array() ) {
	$attrs = wp_parse_args( $attrs, array( 'loading' => 'lazy' ) );
	$id    = $key ? absint( get_theme_mod( 'xa_' . $key ) ) : 0;
	if ( $id && wp_attachment_is_image( $id ) ) {
		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		if ( '' === $alt ) {
			$alt = $def[1];
		}
		$attrs['alt'] = $alt;
		echo wp_get_attachment_image( $id, 'large', false, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	$out = sprintf(
		'<img src="%s" alt="%s" width="%d" height="%d"',
		esc_url( xa_asset( $def[0] ) ),
		esc_attr( $def[1] ),
		(int) $def[2],
		(int) $def[3]
	);
	foreach ( $attrs as $name => $value ) {
		$out .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	echo $out . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
}

/** Link to a section of the home page; a plain #anchor on the home page itself. */
function xa_anchor( $id ) {
	return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}

/** The site logo: the one set in Customize > Site Identity, or the theme's lockup. */
function xa_logo( $class = '', $loading = '' ) {
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( $id && wp_attachment_is_image( $id ) ) {
		$attrs = array( 'alt' => get_bloginfo( 'name' ) );
		if ( $class ) {
			$attrs['class'] = $class;
		}
		if ( $loading ) {
			$attrs['loading'] = $loading;
		}
		echo wp_get_attachment_image( $id, 'full', false, $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	printf(
		'<img%s src="%s" alt="%s" width="3522" height="942"%s>',
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		esc_url( xa_asset( 'brand/xagencia-lockup.svg' ) ),
		esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Xagencia' ),
		$loading ? ' loading="' . esc_attr( $loading ) . '"' : ''
	);
}

/** The default menu (used until a menu is assigned to "Main menu"). */
function xa_default_menu() {
	return array(
		'about'    => 'About',
		'services' => 'Services',
		'approach' => 'Approach',
		'work'     => 'Work',
		'clients'  => 'Clients',
		'where'    => 'Offices',
	);
}

/** Print menu links with a given class, from the assigned menu or the default one. */
function xa_menu_links( $location, $link_class, $wrap_li = true ) {
	$locations = get_nav_menu_locations();
	$items     = array();
	if ( ! empty( $locations[ $location ] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations[ $location ] );
		foreach ( (array) $menu_items as $item ) {
			if ( empty( $item->menu_item_parent ) ) {
				$url = $item->url;
				// "#about" style links work from every page.
				if ( 0 === strpos( $url, '#' ) && ! is_front_page() ) {
					$url = home_url( '/' . $url );
				}
				$items[] = array( $url, $item->title );
			}
		}
	} else {
		foreach ( xa_default_menu() as $id => $label ) {
			$items[] = array( xa_anchor( $id ), $label );
		}
	}
	foreach ( $items as $item ) {
		$link = sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $link_class ), esc_url( $item[0] ), esc_html( $item[1] ) );
		echo $wrap_li ? '<li>' . $link . '</li>' : $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
