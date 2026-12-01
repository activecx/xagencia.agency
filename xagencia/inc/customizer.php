<?php
/**
 * Appearance > Customize > Xagencia home page: one section per part of the page.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', 'xagencia_customize_register' );

function xagencia_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'xagencia_home',
		array(
			'title'       => __( 'Xagencia home page', 'xagencia' ),
			'description' => __( 'Every text and picture on the home page. In headings, *words* turn crimson, _words_ are highlighted and [X] is the brand X.', 'xagencia' ),
			'priority'    => 30,
		)
	);

	$priority = 10;
	foreach ( xagencia_fields() as $section_id => $section ) {
		$section_key = 'xagencia_' . $section_id;
		$wp_customize->add_section(
			$section_key,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'xagencia_home',
				'priority'    => $priority,
			)
		);
		$priority += 10;

		foreach ( $section['fields'] as $key => $field ) {
			list( $label, $type, $default ) = $field;
			$setting = 'xa_' . $key;

			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $type ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'email' === $type ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $type ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'image' === $type ) {
				$sanitize = 'absint';
			}

			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => $default,
					'type'              => 'theme_mod',
					'capability'        => 'edit_theme_options',
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);

			if ( 'image' === $type ) {
				$wp_customize->add_control(
					new WP_Customize_Media_Control(
						$wp_customize,
						$setting,
						array(
							'label'       => $label,
							'description' => __( 'Leave empty to keep the picture that comes with the theme.', 'xagencia' ),
							'section'     => $section_key,
							'mime_type'   => 'image',
						)
					)
				);
			} else {
				$wp_customize->add_control(
					$setting,
					array(
						'label'   => $label,
						'section' => $section_key,
						'type'    => 'textarea' === $type ? 'textarea' : ( 'email' === $type ? 'email' : ( 'url' === $type ? 'url' : 'text' ) ),
					)
				);
			}
		}
	}
}
