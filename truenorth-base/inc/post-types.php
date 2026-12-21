<?php
/************************
*   Custom Post Types   *
************************/

defined( 'ABSPATH' ) || exit;

/*
 * Team: one post per guide or staff member. The About page lists them in Order.
 * Title = name (may include <sup>®</sup>), featured image = photo.
 */
add_action( 'init', function () {
	register_post_type( 'team_member', array(
		'labels'        => array(
			'name'               => 'Team',
			'singular_name'      => 'Team Member',
			'add_new_item'       => 'Add Team Member',
			'edit_item'          => 'Edit Team Member',
			'all_items'          => 'All Team Members',
			'not_found'          => 'No team members found.',
			'featured_image'     => 'Photo',
			'set_featured_image' => 'Set photo',
		),
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'menu_position' => 21,
		'menu_icon'     => 'dashicons-groups',
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
} );

add_filter( 'enter_title_here', function ( $text, $post ) {
	return 'team_member' === $post->post_type ? 'Name with credentials, e.g. Bryan Vowels, CFP<sup>&reg;</sup>' : $text;
}, 10, 2 );

// Team fields, registered in PHP so they travel with the theme.
add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$list = function ( $name, $label ) {
		return array(
			'key'          => 'field_tn_team_' . $name,
			'name'         => $name,
			'label'        => $label,
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => 'Add Line',
			'sub_fields'   => array( array( 'key' => 'field_tn_team_' . $name . '_text', 'name' => 'text', 'label' => 'Text', 'type' => 'text' ) ),
		);
	};
	acf_add_local_field_group( array(
		'key'      => 'group_tn_team',
		'title'    => 'Team Member',
		'position' => 'acf_after_title',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_tn_team_job_title', 'name' => 'job_title', 'label' => 'Title', 'type' => 'textarea', 'rows' => 2, 'new_lines' => 'br', 'instructions' => 'One role per line, e.g. Financial Guide / Founding Partner, CEO.' ),
			array( 'key' => 'field_tn_team_bio', 'name' => 'bio', 'label' => 'Bio', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
			$list( 'credentials', 'Credentials' ),
			$list( 'experience', 'Experience' ),
			array( 'key' => 'field_tn_team_disclaimer', 'name' => 'disclaimer', 'label' => 'Disclaimer (small print)', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
		),
	) );
} );

// Team list: photo and title columns.
add_filter( 'manage_team_member_posts_columns', function ( $cols ) {
	return array_slice( $cols, 0, 1, true ) + array( 'tn_photo' => 'Photo' ) + array_slice( $cols, 1, 1, true ) + array( 'tn_title' => 'Title' ) + array_slice( $cols, 2, null, true );
} );
add_action( 'manage_team_member_posts_custom_column', function ( $col, $id ) {
	if ( 'tn_photo' === $col ) {
		echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'width:48px;height:48px;object-fit:cover;border-radius:4px' ) );
	} elseif ( 'tn_title' === $col ) {
		echo wp_kses( str_replace( "\n", '<br>', (string) get_post_meta( $id, 'job_title', true ) ), array( 'br' => array() ) );
	}
}, 10, 2 );

/**
 * Team members for the About page as plain arrays (same shape for Team posts and
 * for the old About-page repeater, which is used until the team has been copied).
 */
function tn_team_members( $page_id = null ) {
	$out   = array();
	$posts = get_posts( array( 'post_type' => 'team_member', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	$lines = function ( $rows ) {
		return array_values( array_filter( array_map( function ( $row ) {
			return is_array( $row ) && isset( $row['text'] ) ? $row['text'] : '';
		}, (array) $rows ) ) );
	};
	foreach ( $posts as $post ) {
		$out[] = array(
			'id'          => 'team-' . $post->ID,
			'name'        => $post->post_title,
			'title'       => function_exists( 'get_field' ) ? (string) get_field( 'job_title', $post->ID ) : '',
			'photo'       => (int) get_post_thumbnail_id( $post ),
			'text'        => function_exists( 'get_field' ) ? (string) get_field( 'bio', $post->ID ) : '',
			'credentials' => function_exists( 'get_field' ) ? $lines( get_field( 'credentials', $post->ID ) ) : array(),
			'experience'  => function_exists( 'get_field' ) ? $lines( get_field( 'experience', $post->ID ) ) : array(),
			'disclaimer'  => function_exists( 'get_field' ) ? (string) get_field( 'disclaimer', $post->ID ) : '',
		);
	}
	if ( $out || ! function_exists( 'get_field' ) ) {
		return $out;
	}
	// Fallback: the old repeater on the About page.
	foreach ( (array) get_field( 'team_members', $page_id ) as $i => $row ) {
		$details = isset( $row['details'] ) ? (array) $row['details'] : array();
		$photo   = isset( $row['photo'] ) ? $row['photo'] : 0;
		$out[]   = array(
			'id'          => 'team-row-' . $i,
			'name'        => isset( $details['name'] ) ? $details['name'] : '',
			'title'       => isset( $details['title'] ) ? $details['title'] : '',
			'photo'       => is_array( $photo ) ? (int) $photo['ID'] : (int) $photo,
			'text'        => isset( $details['text'] ) ? $details['text'] : '',
			'credentials' => isset( $details['credentials'] ) ? $lines( $details['credentials'] ) : array(),
			'experience'  => isset( $details['experience'] ) ? $lines( $details['experience'] ) : array(),
			'disclaimer'  => isset( $details['disclaimer'] ) ? $details['disclaimer'] : '',
		);
	}
	return $out;
}

/*
 * Tools > Copy Team to Posts: one click turns the About page's old Team Members
 * repeater into Team posts (photos, bios, credentials and all). Safe to run again.
 */
add_action( 'admin_menu', function () {
	add_management_page( 'Copy Team to Posts', 'Copy Team to Posts', 'manage_options', 'tn-team-copy', 'tn_team_copy_screen' );
} );

function tn_team_about_pages() {
	return get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_wp_page_template', 'meta_value' => 'template-about.php' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

function tn_team_copy_screen() {
	$done = isset( $_GET['tn_copied'] ) ? (int) $_GET['tn_copied'] : -1; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1>Copy Team to Posts</h1>
		<?php if ( $done >= 0 ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( sprintf( 'Copied %d team member(s). Edit them under Team.', $done ) ); ?></p></div>
		<?php endif; ?>
		<p>Team members now live under <strong>Team</strong> in the admin menu, one post each, so they can be added, reordered and edited without opening the About page.</p>
		<p>This copies the old <em>Team Members</em> rows from the About page into Team posts. People who already have a Team post with the same name are skipped, and the About page fields are left untouched.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tn_team_copy">
			<?php wp_nonce_field( 'tn_team_copy' ); ?>
			<?php submit_button( 'Copy the team' ); ?>
		</form>
	</div>
	<?php
}

function tn_team_copy() {
	if ( ! function_exists( 'get_field' ) ) {
		return 0;
	}
	$made = 0;
	foreach ( tn_team_about_pages() as $page_id ) {
		foreach ( (array) get_field( 'team_members', $page_id ) as $order => $row ) {
			$details = isset( $row['details'] ) ? (array) $row['details'] : array();
			$name    = isset( $details['name'] ) ? trim( $details['name'] ) : '';
			if ( '' === $name || get_posts( array( 'post_type' => 'team_member', 'post_status' => 'any', 'title' => $name, 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'team_member', 'post_status' => 'publish', 'post_title' => $name, 'menu_order' => $order ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			$photo = isset( $row['photo'] ) ? $row['photo'] : 0;
			$photo = is_array( $photo ) ? (int) $photo['ID'] : (int) $photo;
			if ( $photo ) {
				set_post_thumbnail( $id, $photo );
			}
			$rows = function ( $list ) {
				return array_values( array_map( function ( $r ) {
					return array( 'text' => isset( $r['text'] ) ? $r['text'] : '' );
				}, (array) $list ) );
			};
			update_field( 'field_tn_team_job_title', isset( $details['title'] ) ? preg_replace( '#<br\s*/?>#i', "\n", $details['title'] ) : '', $id );
			update_field( 'field_tn_team_bio', isset( $details['text'] ) ? $details['text'] : '', $id );
			update_field( 'field_tn_team_credentials', isset( $details['credentials'] ) ? $rows( $details['credentials'] ) : array(), $id );
			update_field( 'field_tn_team_experience', isset( $details['experience'] ) ? $rows( $details['experience'] ) : array(), $id );
			update_field( 'field_tn_team_disclaimer', isset( $details['disclaimer'] ) ? $details['disclaimer'] : '', $id );
			$made++;
		}
	}
	return $made;
}

add_action( 'admin_post_tn_team_copy', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You are not allowed to do that.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'tn_team_copy' );
	$made = tn_team_copy();
	wp_safe_redirect( admin_url( 'tools.php?page=tn-team-copy&tn_copied=' . $made ) );
	exit;
} );
