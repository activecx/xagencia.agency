<?php
/**
 * Work and Clients in the admin menu, the enquiries inbox, and the import of the
 * pictures that come with the theme.
 *
 * Until Work (or Clients) has at least one published item, the home page shows the
 * pictures bundled with the theme. Tools > Xagencia content copies those bundled
 * pictures into the Media Library as Work and Clients items, so they can be edited,
 * re-ordered or removed one by one.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

/** The three gallery tabs. Slug => default label. */
function xagencia_kinds() {
	return array(
		'design'      => 'Design',
		'branding'    => 'Branding',
		'photography' => 'Photography',
	);
}

add_action( 'init', 'xagencia_register_content' );

function xagencia_register_content() {
	register_post_type(
		'xa_work',
		array(
			'labels'        => array(
				'name'               => __( 'Work', 'xagencia' ),
				'singular_name'      => __( 'Work item', 'xagencia' ),
				'add_new'            => __( 'Add work', 'xagencia' ),
				'add_new_item'       => __( 'Add a work item', 'xagencia' ),
				'edit_item'          => __( 'Edit work item', 'xagencia' ),
				'all_items'          => __( 'All work', 'xagencia' ),
				'featured_image'     => __( 'Picture', 'xagencia' ),
				'set_featured_image' => __( 'Set the picture', 'xagencia' ),
				'not_found'          => __( 'No work yet. Add some, or import the pictures that come with the theme under Tools > Xagencia content.', 'xagencia' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-format-gallery',
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'xa_kind',
		'xa_work',
		array(
			'labels'            => array(
				'name'          => __( 'Gallery tab', 'xagencia' ),
				'singular_name' => __( 'Gallery tab', 'xagencia' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'meta_box_cb'       => false,
		)
	);

	register_post_type(
		'xa_client',
		array(
			'labels'        => array(
				'name'               => __( 'Clients', 'xagencia' ),
				'singular_name'      => __( 'Client', 'xagencia' ),
				'add_new'            => __( 'Add client', 'xagencia' ),
				'add_new_item'       => __( 'Add a client', 'xagencia' ),
				'edit_item'          => __( 'Edit client', 'xagencia' ),
				'all_items'          => __( 'All clients', 'xagencia' ),
				'featured_image'     => __( 'Logo', 'xagencia' ),
				'set_featured_image' => __( 'Set the logo', 'xagencia' ),
				'not_found'          => __( 'No clients yet. Add some, or import the logos that come with the theme under Tools > Xagencia content.', 'xagencia' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_position' => 22,
			'menu_icon'     => 'dashicons-groups',
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'xa_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'xagencia' ),
				'singular_name' => __( 'Enquiry', 'xagencia' ),
				'edit_item'     => __( 'Enquiry', 'xagencia' ),
				'all_items'     => __( 'Enquiries', 'xagencia' ),
				'not_found'     => __( 'No enquiries yet. Messages sent from the home page form appear here as well as by email.', 'xagencia' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 23,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	foreach ( xagencia_kinds() as $slug => $label ) {
		if ( ! term_exists( $slug, 'xa_kind' ) ) {
			wp_insert_term( $label, 'xa_kind', array( 'slug' => $slug ) );
		}
	}

	add_image_size( 'xa-thumb', 640, 0, false );
}

/* ---------- Admin fields for Work ---------- */

add_action( 'add_meta_boxes', 'xagencia_meta_boxes' );

function xagencia_meta_boxes() {
	add_meta_box( 'xa_work_details', __( 'Where it shows', 'xagencia' ), 'xagencia_work_box', 'xa_work', 'side', 'high' );
}

function xagencia_work_box( $post ) {
	wp_nonce_field( 'xa_work_save', 'xa_work_nonce' );
	$terms   = wp_get_object_terms( $post->ID, 'xa_kind', array( 'fields' => 'slugs' ) );
	$current = $terms ? $terms[0] : 'design';
	$sector  = get_post_meta( $post->ID, '_xa_sector', true );
	echo '<p><label for="xa_kind"><strong>' . esc_html__( 'Gallery tab', 'xagencia' ) . '</strong></label><br><select id="xa_kind" name="xa_kind" style="width:100%">';
	foreach ( xagencia_kinds() as $slug => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $slug ), selected( $current, $slug, false ), esc_html( xa( 'work_' . $slug ) ? xa( 'work_' . $slug ) : $label ) );
	}
	echo '</select></p>';
	printf(
		'<p><label for="xa_sector"><strong>%s</strong></label><br><input id="xa_sector" name="xa_sector" type="text" value="%s" style="width:100%%" placeholder="%s"><br><span class="description">%s</span></p>',
		esc_html__( 'Sector', 'xagencia' ),
		esc_attr( $sector ),
		esc_attr__( 'e.g. Food & Beverage', 'xagencia' ),
		esc_html__( 'Shown on the picture. The title is used as its description for screen readers.', 'xagencia' )
	);
	echo '<p class="description">' . esc_html__( 'Set the picture with "Set the picture" below. "Order" under Attributes sets its place (lower comes first).', 'xagencia' ) . '</p>';
}

add_action( 'save_post_xa_work', 'xagencia_save_work' );

function xagencia_save_work( $post_id ) {
	if ( ! isset( $_POST['xa_work_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['xa_work_nonce'] ), 'xa_work_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$kind = isset( $_POST['xa_kind'] ) ? sanitize_key( $_POST['xa_kind'] ) : 'design';
	if ( isset( xagencia_kinds()[ $kind ] ) ) {
		wp_set_object_terms( $post_id, $kind, 'xa_kind' );
	}
	if ( isset( $_POST['xa_sector'] ) ) {
		update_post_meta( $post_id, '_xa_sector', sanitize_text_field( wp_unslash( $_POST['xa_sector'] ) ) );
	}
}

/* Picture column in the Work and Clients lists. */
foreach ( array( 'xa_work', 'xa_client' ) as $xagencia_type ) {
	add_filter(
		"manage_{$xagencia_type}_posts_columns",
		function ( $cols ) {
			return array_slice( $cols, 0, 1, true ) + array( 'xa_pic' => '' ) + array_slice( $cols, 1, null, true );
		}
	);
	add_action(
		"manage_{$xagencia_type}_posts_custom_column",
		function ( $col, $post_id ) {
			if ( 'xa_pic' === $col ) {
				echo get_the_post_thumbnail( $post_id, array( 60, 60 ), array( 'style' => 'width:60px;height:60px;object-fit:contain;background:#111' ) );
			}
		},
		10,
		2
	);
}

/* ---------- What the home page shows ---------- */

/** Bundled data from assets/data. */
function xagencia_bundled( $name ) {
	$file = get_template_directory() . '/assets/data/' . $name . '.json';
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $data ) ? $data : array();
}

/** Work items for the gallery script. */
function xagencia_work_items() {
	$posts = get_posts(
		array(
			'post_type'      => 'xa_work',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		)
	);
	if ( ! $posts || xagencia_import_in_progress( 'work' ) ) {
		$base = xa_asset( 'work/' );
		return array_map(
			function ( $item ) use ( $base ) {
				$item['thumb'] = $base . 'thumb/' . $item['id'] . '.webp';
				$item['full']  = $base . 'full/' . $item['id'] . '.webp';
				return $item;
			},
			xagencia_bundled( 'work' )
		);
	}
	$items = array();
	foreach ( $posts as $post ) {
		$pic = (int) get_post_thumbnail_id( $post );
		if ( ! $pic ) {
			continue;
		}
		$full  = wp_get_attachment_image_src( $pic, 'large' );
		$thumb = wp_get_attachment_image_src( $pic, 'xa-thumb' );
		if ( ! $full ) {
			continue;
		}
		$terms   = wp_get_object_terms( $post->ID, 'xa_kind', array( 'fields' => 'slugs' ) );
		$items[] = array(
			'id'     => 'p' . $post->ID,
			'kind'   => $terms ? $terms[0] : 'design',
			'sector' => (string) get_post_meta( $post->ID, '_xa_sector', true ),
			'alt'    => get_the_title( $post ),
			'w'      => (int) $full[1],
			'h'      => (int) $full[2],
			'thumb'  => $thumb ? $thumb[0] : $full[0],
			'full'   => $full[0],
		);
	}
	return $items;
}

/** Client logos for the logo rows. */
function xagencia_client_items() {
	$posts = get_posts(
		array(
			'post_type'      => 'xa_client',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		)
	);
	if ( ! $posts || xagencia_import_in_progress( 'clients' ) ) {
		$base = xa_asset( 'clients/' );
		return array_map(
			function ( $item ) use ( $base ) {
				$item['src'] = $base . $item['id'] . '.webp';
				return $item;
			},
			xagencia_bundled( 'clients' )
		);
	}
	$items = array();
	foreach ( $posts as $post ) {
		$pic = (int) get_post_thumbnail_id( $post );
		$src = $pic ? wp_get_attachment_image_src( $pic, 'medium' ) : false;
		if ( $src ) {
			$items[] = array(
				'id'   => 'p' . $post->ID,
				'name' => get_the_title( $post ),
				'src'  => $src[0],
			);
		}
	}
	return $items;
}

/* ---------- Tools > Xagencia content: import the bundled pictures ---------- */

add_action( 'admin_menu', 'xagencia_tools_page' );

function xagencia_tools_page() {
	add_management_page( __( 'Xagencia content', 'xagencia' ), __( 'Xagencia content', 'xagencia' ), 'manage_options', 'xagencia-content', 'xagencia_tools_render' );
}

/** How many bundled items are already in WordPress. */
function xagencia_import_counts() {
	global $wpdb;
	$out = array();
	foreach ( array( 'work' => 'xa_work', 'clients' => 'xa_client' ) as $name => $type ) {
		$out[ $name ] = array(
			'total' => count( xagencia_bundled( $name ) ),
			'done'  => (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$wpdb->prepare(
					"SELECT COUNT(DISTINCT pm.meta_value) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_xa_source' AND p.post_type = %s AND p.post_status <> 'trash'",
					$type
				)
			),
		);
	}
	return $out;
}

function xagencia_tools_render() {
	$counts  = xagencia_import_counts();
	$pending = ( $counts['work']['total'] - $counts['work']['done'] ) + ( $counts['clients']['total'] - $counts['clients']['done'] );
	$running = isset( $_GET['xa_running'] ) && $pending > 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<div class="wrap"><h1>' . esc_html__( 'Xagencia content', 'xagencia' ) . '</h1>';
	echo '<p>' . esc_html__( 'The theme comes with the work pictures and client logos from the company profile. Importing copies them into the Media Library as Work and Clients items, so each one can be edited, re-ordered or removed, and new ones added. Until then the home page shows the bundled set.', 'xagencia' ) . '</p>';
	printf(
		'<p><strong>%s</strong> %d / %d<br><strong>%s</strong> %d / %d</p>',
		esc_html__( 'Work pictures imported:', 'xagencia' ),
		(int) $counts['work']['done'],
		(int) $counts['work']['total'],
		esc_html__( 'Client logos imported:', 'xagencia' ),
		(int) $counts['clients']['done'],
		(int) $counts['clients']['total']
	);
	if ( $pending > 0 ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" id="xa-import">';
		wp_nonce_field( 'xa_import' );
		echo '<input type="hidden" name="action" value="xa_import">';
		submit_button( $running ? __( 'Importing… keep this page open', 'xagencia' ) : __( 'Import the bundled pictures', 'xagencia' ), 'primary', 'xa_go', false, $running ? array( 'disabled' => 'disabled' ) : array() );
		echo '</form>';
		if ( $running ) {
			// Each round imports a small batch, then the page sends the next round by itself.
			echo '<script>setTimeout(function(){HTMLFormElement.prototype.submit.call(document.getElementById("xa-import"));},300);</script>';
		}
	} else {
		echo '<p>' . esc_html__( 'Everything is imported. Manage the pictures under Work and Clients in the admin menu.', 'xagencia' ) . '</p>';
	}
	echo '</div>';
}

add_action( 'admin_post_xa_import', 'xagencia_import_handler' );

function xagencia_import_handler() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'xagencia' ) );
	}
	check_admin_referer( 'xa_import' );
	xagencia_import_batch( 8 );
	wp_safe_redirect( admin_url( 'tools.php?page=xagencia-content&xa_running=1' ) );
	exit;
}

/**
 * Import up to $limit bundled items that are not in WordPress yet.
 *
 * @return int How many were imported.
 */
function xagencia_import_batch( $limit = 8 ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	update_option( 'xa_import_started', 1, false );
	$done = 0;
	$sets = array(
		'work'    => array( 'xa_work', 'work/full/%s.webp' ),
		'clients' => array( 'xa_client', 'clients/%s.webp' ),
	);
	foreach ( $sets as $name => $set ) {
		list( $type, $pattern ) = $set;
		$existing               = get_posts(
			array(
				'post_type'      => $type,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_xa_source', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$have = array();
		foreach ( $existing as $id ) {
			$have[ get_post_meta( $id, '_xa_source', true ) ] = true;
		}
		foreach ( xagencia_bundled( $name ) as $order => $item ) {
			if ( $done >= $limit ) {
				return $done;
			}
			if ( isset( $have[ $item['id'] ] ) ) {
				continue;
			}
			$file = get_template_directory() . '/assets/' . sprintf( $pattern, $item['id'] );
			if ( ! file_exists( $file ) ) {
				continue;
			}
			$tmp = wp_tempnam( $item['id'] . '.webp' );
			copy( $file, $tmp );
			$title = 'work' === $name ? $item['alt'] : ( '' !== $item['name'] ? $item['name'] : 'Client logo' );
			$att   = media_handle_sideload(
				array(
					'name'     => 'xagencia-' . $item['id'] . '.webp',
					'tmp_name' => $tmp,
				),
				0,
				$title
			);
			if ( is_wp_error( $att ) ) {
				wp_delete_file( $tmp );
				continue;
			}
			update_post_meta( $att, '_wp_attachment_image_alt', 'work' === $name ? $item['alt'] : $item['name'] );
			$post_id = wp_insert_post(
				array(
					'post_type'   => $type,
					'post_status' => 'publish',
					'post_title'  => $title,
					'menu_order'  => $order + 1,
				)
			);
			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}
			set_post_thumbnail( $post_id, $att );
			wp_update_post(
				array(
					'ID'          => $att,
					'post_parent' => $post_id,
				)
			);
			update_post_meta( $post_id, '_xa_source', $item['id'] );
			if ( 'work' === $name ) {
				wp_set_object_terms( $post_id, $item['kind'], 'xa_kind' );
				update_post_meta( $post_id, '_xa_sector', $item['sector'] );
			}
			++$done;
		}
		// Reached the end of this set within the limit: it is complete.
		update_option( 'xa_import_done_' . $name, 1, false );
	}
	return $done;
}

/** True while an import has started but this set is not finished: keep showing the full bundled set. */
function xagencia_import_in_progress( $name ) {
	return get_option( 'xa_import_started' ) && ! get_option( 'xa_import_done_' . $name );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Import the bundled work pictures and client logos: `wp xagencia import`.
	 */
	WP_CLI::add_command(
		'xagencia import',
		function () {
			$total = 0;
			do {
				$n      = xagencia_import_batch( 20 );
				$total += $n;
				WP_CLI::log( "Imported {$total}" );
			} while ( $n > 0 );
			WP_CLI::success( "Done. {$total} items imported." );
		}
	);
}

/* Admin lists of Work and Clients follow the site's order (the Order box), not the date. */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() && $query->is_main_query() && in_array( $query->get( 'post_type' ), array( 'xa_work', 'xa_client' ), true ) && ! $query->get( 'orderby' ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'ID'         => 'ASC',
				)
			);
		}
	}
);
