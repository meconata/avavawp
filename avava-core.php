<?php
/**
 * Plugin Name: AVAVA Theme Core
 * Plugin URI: https://github.com/meconata/avavawp
 * Description: Core functionality for the AVAVA Wave Radio theme. Handles Custom Post Types, Meta Boxes, and AJAX functions.
 * Version: 1.0.0
 * Author: meconata
 * Author URI: https://github.com/meconata
 * License: GPLv2 or later
 * Text Domain: avava
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Register Custom Post Types (CPT)
 */
function avava_register_cpts() {
	// Analog Radio CPT
	$analog_labels = array(
		'name'                  => _x( 'Analog Radio', 'Post type general name', 'avava' ),
		'singular_name'         => _x( 'Analog Radio', 'Post type singular name', 'avava' ),
		'menu_name'             => _x( 'Analog Radio', 'Admin Menu text', 'avava' ),
		'name_admin_bar'        => _x( 'Analog Radio', 'Add New on Toolbar', 'avava' ),
		'add_new'               => __( 'Add New', 'avava' ),
		'add_new_item'          => __( 'Add New Analog Radio', 'avava' ),
		'new_item'              => __( 'New Analog Radio', 'avava' ),
		'edit_item'             => __( 'Edit Analog Radio', 'avava' ),
		'view_item'             => __( 'View Analog Radio', 'avava' ),
		'all_items'             => __( 'All Analog Radios', 'avava' ),
		'search_items'          => __( 'Search Analog Radios', 'avava' ),
		'not_found'             => __( 'No analog radios found.', 'avava' ),
		'not_found_in_trash'    => __( 'No analog radios found in Trash.', 'avava' ),
	);

	$analog_args = array(
		'labels'             => $analog_labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'analog-radio' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 4,
		'menu_icon'          => 'dashicons-radio',
		'supports'           => array( 'title', 'thumbnail' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'analog_radio', $analog_args );

	// Stations CPT
	$labels = array(
		'name'                  => _x( 'Stations', 'Post type general name', 'avava' ),
		'singular_name'         => _x( 'Station', 'Post type singular name', 'avava' ),
		'menu_name'             => _x( 'Stations', 'Admin Menu text', 'avava' ),
		'name_admin_bar'        => _x( 'Station', 'Add New on Toolbar', 'avava' ),
		'add_new'               => __( 'Add New', 'avava' ),
		'add_new_item'          => __( 'Add New Station', 'avava' ),
		'new_item'              => __( 'New Station', 'avava' ),
		'edit_item'             => __( 'Edit Station', 'avava' ),
		'view_item'             => __( 'View Station', 'avava' ),
		'all_items'             => __( 'All Stations', 'avava' ),
		'search_items'          => __( 'Search Stations', 'avava' ),
		'not_found'             => __( 'No stations found.', 'avava' ),
		'not_found_in_trash'    => __( 'No stations found in Trash.', 'avava' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'stations-archive' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-format-audio',
		'supports'           => array( 'title', 'thumbnail' ),
		'show_in_rest'       => true,
	);

	register_post_type( 'station', $args );

	// Popular Songs CPT
	$song_labels = array(
		'name'                  => _x( 'Popular Songs', 'Post type general name', 'avava' ),
		'singular_name'         => _x( 'Popular Song', 'Post type singular name', 'avava' ),
		'menu_name'             => _x( 'Popular Songs', 'Admin Menu text', 'avava' ),
		'name_admin_bar'        => _x( 'Popular Song', 'Add New on Toolbar', 'avava' ),
		'add_new'               => __( 'Add New Song', 'avava' ),
		'add_new_item'          => __( 'Add New Popular Song', 'avava' ),
		'new_item'              => __( 'New Popular Song', 'avava' ),
		'edit_item'             => __( 'Edit Popular Song', 'avava' ),
		'view_item'             => __( 'View Popular Song', 'avava' ),
		'all_items'             => __( 'All Popular Songs', 'avava' ),
		'search_items'          => __( 'Search Popular Songs', 'avava' ),
		'not_found'             => __( 'No popular songs found.', 'avava' ),
		'not_found_in_trash'    => __( 'No popular songs found in Trash.', 'avava' ),
	);

	$song_args = array(
		'labels'             => $song_labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'popular-song' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 7,
		'menu_icon'          => 'dashicons-format-audio',
		'supports'           => array( 'title', 'thumbnail' ),
		'show_in_rest'       => false,
	);

	register_post_type( 'popular_song', $song_args );

	// Team Members CPT
	$team_labels = array(
		'name'                  => _x( 'Team Members', 'Post type general name', 'avava' ),
		'singular_name'         => _x( 'Team Member', 'Post type singular name', 'avava' ),
		'menu_name'             => _x( 'Team Members', 'Admin Menu text', 'avava' ),
		'name_admin_bar'        => _x( 'Team Member', 'Add New on Toolbar', 'avava' ),
		'add_new'               => __( 'Add New Member', 'avava' ),
		'add_new_item'          => __( 'Add New Team Member', 'avava' ),
		'new_item'              => __( 'New Team Member', 'avava' ),
		'edit_item'             => __( 'Edit Team Member', 'avava' ),
		'view_item'             => __( 'View Team Member', 'avava' ),
		'all_items'             => __( 'All Team Members', 'avava' ),
		'search_items'          => __( 'Search Team Members', 'avava' ),
		'not_found'             => __( 'No team members found.', 'avava' ),
		'not_found_in_trash'    => __( 'No team members found in Trash.', 'avava' ),
	);

	$team_args = array(
		'labels'             => $team_labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'team-member' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 8,
		'menu_icon'          => 'dashicons-groups',
		'supports'           => array( 'title', 'thumbnail', 'editor' ),
		'show_in_rest'       => false,
	);

	register_post_type( 'team_member', $team_args );
}
add_action( 'init', 'avava_register_cpts' );

/**
 * AJAX handler to update active listener count dynamically
 */
function avava_update_listener() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_update_listener_nonce' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}

	$station_id = isset( $_POST['station_id'] ) ? intval( $_POST['station_id'] ) : 0;
	$status     = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : '';

	if ( $station_id > 0 ) {
		$current = intval( get_post_meta( $station_id, 'active_listeners', true ) );
		if ( 'play' === $status ) {
			$new = $current + 1;
		} else {
			$new = max( 0, $current - 1 );
		}
		update_post_meta( $station_id, 'active_listeners', $new );
		wp_send_json_success( array( 'listeners' => $new ) );
	}
	wp_send_json_error( 'Invalid station ID' );
}
add_action( 'wp_ajax_avava_update_listener', 'avava_update_listener' );
add_action( 'wp_ajax_nopriv_avava_update_listener', 'avava_update_listener' );

/**
 * Add Predefined Fields (Native Meta Box) for Analog Radio Settings
 */
function avava_add_analog_radio_meta_box() {
	add_meta_box(
		'avava_analog_radio_settings',
		__( 'Analog Radio Settings', 'avava' ),
		'avava_render_analog_radio_meta_box',
		'analog_radio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'avava_add_analog_radio_meta_box' );

/**
 * Render the Analog Radio Settings meta box fields
 */
function avava_render_analog_radio_meta_box( $post ) {
	$frequency    = get_post_meta( $post->ID, 'frequency', true );
	$stream_url   = get_post_meta( $post->ID, 'stream_url', true );
	$api_logo_url = get_post_meta( $post->ID, 'api_logo_url', true );

	wp_nonce_field( 'avava_save_analog_radio_meta', 'avava_analog_radio_nonce' );
	?>
	<div class="avava-meta-wrapper">
		<div class="avava-meta-search-section">
			<label style="font-weight: 600; display: block; margin-bottom: 8px; font-size: 13px; color: #1d2327;">
				<?php esc_html_e( 'Search & Select from Global Radio Database', 'avava' ); ?>
			</label>
			<div style="display: flex; gap: 8px; max-width: 600px; margin-bottom: 10px;">
				<input type="text" id="avava_analog_radio_api_search" style="flex: 1; padding: 6px 10px; font-size: 13px;" placeholder="<?php esc_attr_e( 'Type genre or station name (e.g. Jazz, Pop, Rock, BBC)...', 'avava' ); ?>" autocomplete="off" />
				<button type="button" id="avava_analog_radio_api_search_btn" class="button button-secondary" style="height: 32px;"><?php esc_html_e( 'Search Database', 'avava' ); ?></button>
			</div>
			<div class="avava-search-source-select" style="margin-bottom: 15px; font-size: 13px; display: flex; align-items: center; gap: 15px; color: #1d2327;">
				<span style="font-weight: 600;"><?php esc_html_e( 'Search Source:', 'avava' ); ?></span>
				<label style="cursor: pointer; display: flex; align-items: center; gap: 4px;">
					<input type="radio" name="search_source" value="free" checked style="margin: 0;" />
					<?php esc_html_e( 'Free (Radio-Browser)', 'avava' ); ?>
				</label>
				<label style="display: flex; align-items: center; gap: 4px; <?php echo empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ? 'color: #888; cursor: not-allowed;' : 'cursor: pointer;'; ?>">
					<input type="radio" name="search_source" value="premium" <?php disabled( empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ); ?> style="margin: 0;" />
					<?php esc_html_e( 'Premium (50K Radio Stations)', 'avava' ); ?>
				</label>
				<?php if ( empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ) : ?>
					<span style="color: #646970; font-size: 11px;">
						(<?php printf( __( 'Please <a href="%s" target="_blank">configure API Key</a> first', 'avava' ), esc_url( admin_url( 'customize.php?autofocus[section]=avava_premium_api_section' ) ) ); ?>)
					</span>
				<?php endif; ?>
			</div>
			<div id="avava_analog_radio_search_results" class="avava-search-results-dropdown" style="max-width: 600px;"></div>
		</div>

		<style>
			.avava-meta-table { width: 100%; border-spacing: 0 12px; margin-top: 15px; border-top: 1px solid #f0f0f1; padding-top: 15px; }
			.avava-meta-table th { text-align: left; width: 180px; font-weight: 600; padding: 0; vertical-align: middle; }
			.avava-meta-table td { padding: 0; }
			.avava-meta-table input[type="text"], .avava-meta-table input[type="url"] { width: 100%; padding: 8px; font-size: 14px; border: 1px solid #ccc; border-radius: 4px; }
		</style>
		<table class="avava-meta-table">
			<tr>
				<th><label for="avava_frequency"><?php esc_html_e( 'Frequency (e.g. 94.1)', 'avava' ); ?></label></th>
				<td>
					<input type="text" name="frequency" id="avava_frequency" value="<?php echo esc_attr( $frequency ); ?>" placeholder="94.1" />
				</td>
			</tr>
			<tr>
				<th><label for="avava_stream_url"><?php esc_html_e( 'Stream URL', 'avava' ); ?></label></th>
				<td>
					<div style="display: flex; gap: 8px; align-items: center; max-width: 600px;">
						<input type="url" name="stream_url" id="avava_stream_url" value="<?php echo esc_url( $stream_url ); ?>" placeholder="https://..." style="flex: 1; margin: 0;" />
						<button type="button" id="avava_stream_play_btn" class="button button-secondary">
							<span class="dashicons dashicons-controls-play"></span>
							<span class="play-text"><?php esc_html_e( 'Play', 'avava' ); ?></span>
						</button>
					</div>
				</td>
			</tr>
			<tr>
				<th><label for="avava_api_logo_url"><?php esc_html_e( 'API Logo URL (Fallback)', 'avava' ); ?></label></th>
				<td>
					<input type="url" name="api_logo_url" id="avava_api_logo_url" value="<?php echo esc_url( $api_logo_url ); ?>" placeholder="https://..." style="width: 100%; max-width: 600px;" />
					<div style="margin-top: 8px;">
						<img id="avava_api_logo_preview" src="<?php echo esc_url( $api_logo_url ); ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 1px solid #ccc; <?php echo $api_logo_url ? '' : 'display: none;'; ?>" />
					</div>
				</td>
			</tr>
		</table>
	</div>
	<?php
}

/**
 * Save Analog Radio meta box data
 */
function avava_save_analog_radio_meta( $post_id ) {
	if ( ! isset( $_POST['avava_analog_radio_nonce'] ) || ! wp_verify_nonce( $_POST['avava_analog_radio_nonce'], 'avava_save_analog_radio_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['frequency'] ) ) {
		update_post_meta( $post_id, 'frequency', sanitize_text_field( $_POST['frequency'] ) );
	}
	if ( isset( $_POST['stream_url'] ) ) {
		update_post_meta( $post_id, 'stream_url', esc_url_raw( $_POST['stream_url'] ) );
	}
	if ( isset( $_POST['api_logo_url'] ) ) {
		update_post_meta( $post_id, 'api_logo_url', esc_url_raw( $_POST['api_logo_url'] ) );
	}

	// Calculate and save circular/square flag
	$thumbnail_url = get_the_post_thumbnail_url( $post_id, 'full' );
	$api_logo_url = isset( $_POST['api_logo_url'] ) ? esc_url_raw( $_POST['api_logo_url'] ) : get_post_meta( $post_id, 'api_logo_url', true );
	$image_to_check = $thumbnail_url ? $thumbnail_url : $api_logo_url;
	if ( $image_to_check ) {
		$is_circular = avava_is_image_url_circular( $image_to_check );
		update_post_meta( $post_id, 'is_logo_circular', $is_circular );
	} else {
		update_post_meta( $post_id, 'is_logo_circular', '0' );
	}
}
add_action( 'save_post', 'avava_save_analog_radio_meta' );

/**
 * Add Predefined Fields (Native Meta Box) for Stations Settings
 */
function avava_add_station_meta_box() {
	add_meta_box(
		'avava_station_settings',
		__( 'Station Settings', 'avava' ),
		'avava_render_station_meta_box',
		'station',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'avava_add_station_meta_box' );

/**
 * Render the Station Settings meta box fields
 */
function avava_render_station_meta_box( $post ) {
	$title        = get_post_meta( $post->ID, 'station_title', true );
	$subtitle     = get_post_meta( $post->ID, 'station_subtitle', true );
	if ( ! $subtitle ) {
		$subtitle = get_post_meta( $post->ID, 'station_tagline', true );
	}
	$stream_url   = get_post_meta( $post->ID, 'stream_url', true );
	$api_logo_url = get_post_meta( $post->ID, 'api_logo_url', true );
	$show_on_home = get_post_meta( $post->ID, 'show_on_home', true );

	wp_nonce_field( 'avava_save_station_meta', 'avava_station_nonce' );
	?>
	<div class="avava-meta-wrapper">
		<div class="avava-meta-search-section">
			<label style="font-weight: 600; display: block; margin-bottom: 8px; font-size: 13px; color: #1d2327;">
				<?php esc_html_e( 'Search & Select from Global Radio Database', 'avava' ); ?>
			</label>
			<div style="display: flex; gap: 8px; max-width: 600px; margin-bottom: 10px;">
				<input type="text" id="avava_station_api_search" style="flex: 1; padding: 6px 10px; font-size: 13px;" placeholder="<?php esc_attr_e( 'Type genre or station name (e.g. Jazz, Pop, Rock, BBC)...', 'avava' ); ?>" autocomplete="off" />
				<button type="button" id="avava_station_api_search_btn" class="button button-secondary" style="height: 32px;"><?php esc_html_e( 'Search Database', 'avava' ); ?></button>
			</div>
			<div class="avava-search-source-select" style="margin-bottom: 15px; font-size: 13px; display: flex; align-items: center; gap: 15px; color: #1d2327;">
				<span style="font-weight: 600;"><?php esc_html_e( 'Search Source:', 'avava' ); ?></span>
				<label style="cursor: pointer; display: flex; align-items: center; gap: 4px;">
					<input type="radio" name="search_source" value="free" checked style="margin: 0;" />
					<?php esc_html_e( 'Free (Radio-Browser)', 'avava' ); ?>
				</label>
				<label style="display: flex; align-items: center; gap: 4px; <?php echo empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ? 'color: #888; cursor: not-allowed;' : 'cursor: pointer;'; ?>">
					<input type="radio" name="search_source" value="premium" <?php disabled( empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ); ?> style="margin: 0;" />
					<?php esc_html_e( 'Premium (50K Radio Stations)', 'avava' ); ?>
				</label>
				<?php if ( empty( get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' ) ) ) : ?>
					<span style="color: #646970; font-size: 11px;">
						(<?php printf( __( 'Please <a href="%s" target="_blank">configure API Key</a> first', 'avava' ), esc_url( admin_url( 'customize.php?autofocus[section]=avava_premium_api_section' ) ) ); ?>)
					</span>
				<?php endif; ?>
			</div>
			<div id="avava_station_search_results" class="avava-search-results-dropdown" style="max-width: 600px;"></div>
		</div>

		<style>
			.avava-meta-table { width: 100%; border-spacing: 0 12px; margin-top: 15px; border-top: 1px solid #f0f0f1; padding-top: 15px; }
			.avava-meta-table th { text-align: left; width: 180px; font-weight: 600; padding: 0; vertical-align: middle; }
			.avava-meta-table td { padding: 0; }
			.avava-meta-table input[type="text"], .avava-meta-table input[type="url"] { width: 100%; padding: 8px; font-size: 14px; border: 1px solid #ccc; border-radius: 4px; }
		</style>
		<table class="avava-meta-table">
			<tr>
				<th><label for="avava_show_on_home"><?php esc_html_e( 'Show on Homepage', 'avava' ); ?></label></th>
				<td>
					<label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; font-size: 13px; color: #1d2327;">
						<input type="checkbox" name="show_on_home" id="avava_show_on_home" value="1" <?php checked( $show_on_home, '1' ); ?> style="margin: 0; width: 18px; height: 18px;" />
						<?php esc_html_e( 'Show this station in the Homepage Explore grid (max 4, randomized fallback if unchecked)', 'avava' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><label for="avava_station_title"><?php esc_html_e( 'Visual Station Title', 'avava' ); ?></label></th>
				<td>
					<input type="text" name="station_title" id="avava_station_title" value="<?php echo esc_attr( $title ); ?>" placeholder="e.g. Classical Music" />
				</td>
			</tr>
			<tr>
				<th><label for="avava_station_subtitle"><?php esc_html_e( 'Visual Station Subtitle', 'avava' ); ?></label></th>
				<td>
					<input type="text" name="station_subtitle" id="avava_station_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" placeholder="e.g. Relax & Unwind" />
				</td>
			</tr>
			<tr>
				<th><label for="avava_station_stream_url"><?php esc_html_e( 'Stream URL', 'avava' ); ?></label></th>
				<td>
					<div style="display: flex; gap: 8px; align-items: center; max-width: 600px;">
						<input type="url" name="station_url" id="avava_station_stream_url" value="<?php echo esc_url( $stream_url ); ?>" placeholder="https://..." style="flex: 1; margin: 0;" />
						<button type="button" id="avava_stream_play_btn" class="button button-secondary">
							<span class="dashicons dashicons-controls-play"></span>
							<span class="play-text"><?php esc_html_e( 'Play', 'avava' ); ?></span>
						</button>
					</div>
				</td>
			</tr>
			<tr>
				<th><label for="avava_api_logo_url"><?php esc_html_e( 'API Logo URL (Fallback)', 'avava' ); ?></label></th>
				<td>
					<input type="url" name="api_logo_url" id="avava_api_logo_url" value="<?php echo esc_url( $api_logo_url ); ?>" placeholder="https://..." style="width: 100%; max-width: 600px;" />
					<div style="margin-top: 8px;">
						<img id="avava_api_logo_preview" src="<?php echo esc_url( $api_logo_url ); ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 1px solid #ccc; <?php echo $api_logo_url ? '' : 'display: none;'; ?>" />
					</div>
				</td>
			</tr>
		</table>
	</div>
	<?php
}

/**
 * Save Station meta box data
 */
function avava_save_station_meta( $post_id ) {
	if ( ! isset( $_POST['avava_station_nonce'] ) || ! wp_verify_nonce( $_POST['avava_station_nonce'], 'avava_save_station_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['station_title'] ) ) {
		update_post_meta( $post_id, 'station_title', sanitize_text_field( $_POST['station_title'] ) );
	}
	if ( isset( $_POST['station_subtitle'] ) ) {
		update_post_meta( $post_id, 'station_subtitle', sanitize_text_field( $_POST['station_subtitle'] ) );
		update_post_meta( $post_id, 'station_tagline', sanitize_text_field( $_POST['station_subtitle'] ) );
	}
	if ( isset( $_POST['station_url'] ) ) {
		update_post_meta( $post_id, 'stream_url', esc_url_raw( $_POST['station_url'] ) );
	}
	if ( isset( $_POST['api_logo_url'] ) ) {
		update_post_meta( $post_id, 'api_logo_url', esc_url_raw( $_POST['api_logo_url'] ) );
	}

	$show_on_home = isset( $_POST['show_on_home'] ) ? '1' : '0';
	update_post_meta( $post_id, 'show_on_home', $show_on_home );

	// Calculate and save circular/square flag
	$thumbnail_url = get_the_post_thumbnail_url( $post_id, 'full' );
	$api_logo_url = isset( $_POST['api_logo_url'] ) ? esc_url_raw( $_POST['api_logo_url'] ) : get_post_meta( $post_id, 'api_logo_url', true );
	$image_to_check = $thumbnail_url ? $thumbnail_url : $api_logo_url;
	if ( $image_to_check ) {
		$is_circular = avava_is_image_url_circular( $image_to_check );
		update_post_meta( $post_id, 'is_logo_circular', $is_circular );
	} else {
		update_post_meta( $post_id, 'is_logo_circular', '0' );
	}
}
add_action( 'save_post', 'avava_save_station_meta' );

/**
 * Determine if an image URL is circular (corners are transparent) using GD library
 */
if ( ! function_exists( 'avava_is_image_url_circular' ) ) {
	function avava_is_image_url_circular( $image_url ) {
		if ( empty( $image_url ) ) {
			return '0';
		}

		$transient_key = 'av_circ_' . md5( $image_url );
		$cached = get_transient( $transient_key );
		if ( false !== $cached ) {
			return $cached;
		}

		$is_circular = '0';
		$image_data = null;
		$local_path = '';

		// Get theme paths and upload paths
		$theme_url = get_template_directory_uri();
		$theme_dir = get_template_directory();
		$upload_dir = wp_upload_dir();

		if ( strpos( $image_url, $theme_url ) === 0 ) {
			$local_path = str_replace( $theme_url, $theme_dir, $image_url );
		} elseif ( strpos( $image_url, $upload_dir['baseurl'] ) === 0 ) {
			$local_path = str_replace( $upload_dir['baseurl'], $upload_dir['basedir'], $image_url );
		} elseif ( strpos( $image_url, '/' ) === 0 || strpos( $image_url, 'http' ) !== 0 ) {
			$local_path = $theme_dir . '/' . ltrim( $image_url, '/' );
		}

		if ( ! empty( $local_path ) && file_exists( $local_path ) ) {
			$image_data = file_get_contents( $local_path );
		} else {
			$response = wp_safe_remote_get( $image_url, array( 'timeout' => 5 ) );
			if ( ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200 ) {
				$image_data = wp_remote_retrieve_body( $response );
			}
		}

		if ( $image_data && function_exists( 'imagecreatefromstring' ) ) {
			$img = @imagecreatefromstring( $image_data );
			if ( $img ) {
				$width  = imagesx( $img );
				$height = imagesy( $img );

				if ( $width > 0 && $height > 0 ) {
					$corners = array(
						array( 0, 0 ),
						array( $width - 1, 0 ),
						array( 0, $height - 1 ),
						array( $width - 1, $height - 1 ),
					);

					$transparent_count = 0;
					foreach ( $corners as $coords ) {
						$color_index = imagecolorat( $img, $coords[0], $coords[1] );
						if ( imageistruecolor( $img ) ) {
							$alpha = ($color_index & 0x7F000000) >> 24;
						} else {
							$transparent_index = imagecolortransparent( $img );
							if ( $color_index === $transparent_index ) {
								$alpha = 127;
							} else {
								$colors = imagecolorsforindex( $img, $color_index );
								$alpha  = isset( $colors['alpha'] ) ? $colors['alpha'] : 0;
							}
						}

						// GD alpha is 0 (opaque) to 127 (fully transparent)
						if ( $alpha > 100 ) {
							$transparent_count++;
						}
					}

					if ( 4 === $transparent_count ) {
						$is_circular = '1';
					}
				}
				imagedestroy( $img );
			}
		}

		set_transient( $transient_key, $is_circular, 30 * DAY_IN_SECONDS );
		return $is_circular;
	}
}


/**
 * Enqueue native WordPress Media Library assets for Popular Songs edit screen
 */
function avava_admin_media_enqueue( $hook ) {
	global $post;
	if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && isset( $post->post_type ) && 'popular_song' === $post->post_type ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'avava_admin_media_enqueue' );

/**
 * Add Predefined Fields (Native Meta Box) for Popular Songs Settings
 */
function avava_add_popular_song_meta_box() {
	add_meta_box(
		'avava_popular_song_settings',
		__( 'Song Details', 'avava' ),
		'avava_render_popular_song_meta_box',
		'popular_song',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'avava_add_popular_song_meta_box' );

/**
 * Render Popular Song Settings Meta Box
 */
function avava_render_popular_song_meta_box( $post ) {
	$song_artist   = get_post_meta( $post->ID, 'song_artist', true );
	$song_genre    = get_post_meta( $post->ID, 'song_genre', true );
	$song_duration = get_post_meta( $post->ID, 'song_duration', true );
	$song_plays    = get_post_meta( $post->ID, 'song_plays', true );
	$song_url      = get_post_meta( $post->ID, 'song_url', true );

	if ( '' === $song_plays ) {
		$song_plays = 0;
	}

	wp_nonce_field( 'avava_save_popular_song_meta', 'avava_popular_song_nonce' );
	?>
	<table class="form-table" style="width: 100%;">
		<tr>
			<th style="width: 200px;"><label for="avava_song_artist"><?php esc_html_e( 'Artist/Singer', 'avava' ); ?></label></th>
			<td>
				<input type="text" name="song_artist" id="avava_song_artist" value="<?php echo esc_attr( $song_artist ); ?>" required placeholder="e.g. Jack & Lora" style="width: 100%; max-width: 400px;" />
			</td>
		</tr>
		<tr>
			<th><label for="avava_song_genre"><?php esc_html_e( 'Genre', 'avava' ); ?></label></th>
			<td>
				<input type="text" name="song_genre" id="avava_song_genre" value="<?php echo esc_attr( $song_genre ); ?>" placeholder="e.g. Pop" style="width: 100%; max-width: 400px;" />
			</td>
		</tr>
		<tr>
			<th><label for="avava_song_duration"><?php esc_html_e( 'Duration', 'avava' ); ?></label></th>
			<td>
				<input type="text" name="song_duration" id="avava_song_duration" value="<?php echo esc_attr( $song_duration ); ?>" placeholder="e.g. 3:45" style="width: 100%; max-width: 400px;" />
				<p class="description"><?php esc_html_e( 'Calculated automatically from the audio file. You can leave it empty to auto-detect.', 'avava' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="avava_song_plays"><?php esc_html_e( 'Plays Count', 'avava' ); ?></label></th>
			<td>
				<input type="number" name="song_plays" id="avava_song_plays" value="<?php echo esc_attr( $song_plays ); ?>" min="0" style="width: 100%; max-width: 200px;" />
				<p class="description"><?php esc_html_e( 'Tracks how many times visitors clicked play on the homepage. You can manually adjust this.', 'avava' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="avava_song_url"><?php esc_html_e( 'Audio Stream/File URL', 'avava' ); ?></label></th>
			<td>
				<div style="display: flex; gap: 10px; align-items: center; max-width: 600px;">
					<input type="url" name="song_url" id="avava_song_url" value="<?php echo esc_url( $song_url ); ?>" required placeholder="e.g. https://.../song.mp3" style="flex: 1; margin: 0;" />
					<button type="button" id="avava_song_url_upload_btn" class="button button-secondary" style="display: inline-flex; align-items: center; vertical-align: middle; line-height: 1;">
						<span class="dashicons dashicons-format-audio" style="line-height: 1 !important; margin-top: 0; margin-right: 4px;"></span>
						<?php esc_html_e( 'Upload Audio', 'avava' ); ?>
					</button>
				</div>
				<p class="description" style="margin-top: 8px;">
					<?php esc_html_e( 'Either paste a direct audio stream URL (MP3/AAC) above, or click "Upload Audio" to upload and select an MP3 file directly from your computer.', 'avava' ); ?>
				</p>
			</td>
		</tr>
	</table>

	<script>
	jQuery(document).ready(function($){
		function autoDetectDuration(url) {
			if (!url) return;
			var $durationInput = $('#avava_song_duration');
			var originalPlaceholder = $durationInput.attr('placeholder') || '';
			$durationInput.attr('placeholder', 'Calculating duration...');
			
			var audio = new Audio();
			audio.src = url;
			audio.addEventListener('loadedmetadata', function() {
				var minutes = Math.floor(audio.duration / 60);
				var seconds = Math.floor(audio.duration % 60).toString().padStart(2, '0');
				var formatted = minutes + ':' + seconds;
				$durationInput.val(formatted);
				$durationInput.attr('placeholder', originalPlaceholder);
			});
			audio.addEventListener('error', function() {
				$durationInput.attr('placeholder', originalPlaceholder);
			});
		}

		$('#avava_song_url').on('change input', function() {
			autoDetectDuration($(this).val());
		});

		$('#avava_song_url_upload_btn').click(function(e) {
			e.preventDefault();
			var file_frame = wp.media.frames.file_frame = wp.media({
				title: '<?php echo esc_js( __( 'Select or Upload Audio File', 'avava' ) ); ?>',
				library: {
					type: 'audio'
				},
				button: {
					text: '<?php echo esc_js( __( 'Use this Audio file', 'avava' ) ); ?>'
				},
				multiple: false
			});

			file_frame.on('select', function() {
				var attachment = file_frame.state().get('selection').first().toJSON();
				$('#avava_song_url').val(attachment.url).trigger('change');
				
				// Extract metadata from the attachment
				if (attachment.meta) {
					if (attachment.meta.artist && !$('#avava_song_artist').val()) {
						$('#avava_song_artist').val(attachment.meta.artist);
					}
					if (attachment.meta.genre && !$('#avava_song_genre').val()) {
						$('#avava_song_genre').val(attachment.meta.genre);
					}
					if (attachment.meta.length_formatted) {
						$('#avava_song_duration').val(attachment.meta.length_formatted);
					}
				}
			});

			file_frame.open();
		});
	});
	</script>
	<?php
}

/**
 * Save Popular Song Meta Box Data
 */
function avava_save_popular_song_meta( $post_id ) {
	if ( ! isset( $_POST['avava_popular_song_nonce'] ) || ! wp_verify_nonce( $_POST['avava_popular_song_nonce'], 'avava_save_popular_song_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['song_artist'] ) ) {
		update_post_meta( $post_id, 'song_artist', sanitize_text_field( $_POST['song_artist'] ) );
	}
	if ( isset( $_POST['song_genre'] ) ) {
		update_post_meta( $post_id, 'song_genre', sanitize_text_field( $_POST['song_genre'] ) );
	}
	
	$song_url = '';
	if ( isset( $_POST['song_url'] ) ) {
		$song_url = esc_url_raw( $_POST['song_url'] );
		update_post_meta( $post_id, 'song_url', $song_url );
	}

	$duration = isset( $_POST['song_duration'] ) ? sanitize_text_field( $_POST['song_duration'] ) : '';

	// Backend fallback: auto-detect from WordPress Media Library metadata if empty
	if ( empty( $duration ) && ! empty( $song_url ) ) {
		$attachment_id = attachment_url_to_postid( $song_url );
		if ( $attachment_id ) {
			$meta = wp_get_attachment_metadata( $attachment_id );
			if ( ! empty( $meta['length_formatted'] ) ) {
				$duration = $meta['length_formatted'];
			} elseif ( ! empty( $meta['length'] ) ) {
				$length = intval( $meta['length'] );
				$mins = floor( $length / 60 );
				$secs = str_pad( $length % 60, 2, '0', STR_PAD_LEFT );
				$duration = $mins . ':' . $secs;
			}
		}
	}

	update_post_meta( $post_id, 'song_duration', $duration );

	if ( isset( $_POST['song_plays'] ) ) {
		update_post_meta( $post_id, 'song_plays', intval( $_POST['song_plays'] ) );
	}
}
add_action( 'save_post', 'avava_save_popular_song_meta' );

/**
 * AJAX handler to increment song play count
 */
function avava_increment_song_plays() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_increment_song_plays_nonce' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}

	$song_id = isset( $_POST['song_id'] ) ? sanitize_text_field( $_POST['song_id'] ) : '';

	if ( ! empty( $song_id ) ) {
		if ( strpos( $song_id, 'default-' ) !== false ) {
			// Mock track for default songs using options
			$default_plays = get_option( 'avava_default_song_plays', array() );
			$current = isset( $default_plays[ $song_id ] ) ? intval( $default_plays[ $song_id ] ) : 0;
			if ( $current === 0 ) {
				$starting_values = array( 1205, 340, 892, 567 );
				$idx = intval( str_replace( 'default-', '', $song_id ) );
				$current = isset( $starting_values[ $idx ] ) ? $starting_values[ $idx ] : 100;
			}
			$new = $current + 1;
			$default_plays[ $song_id ] = $new;
			update_option( 'avava_default_song_plays', $default_plays );
			wp_send_json_success( array( 
				'plays' => number_format( $new ),
				'raw' => $new 
			) );
		} else {
			$post_id = intval( $song_id );
			if ( $post_id > 0 && 'popular_song' === get_type_custom_or_cpt_check( $post_id ) ) { // Wait, let's use get_post_type!
				$current = intval( get_post_meta( $post_id, 'song_plays', true ) );
				$new = $current + 1;
				update_post_meta( $post_id, 'song_plays', $new );
				wp_send_json_success( array( 
					'plays' => number_format( $new ),
					'raw' => $new 
				) );
			}
		}
	}
	
	wp_send_json_error( 'Invalid song ID' );
}
// Helper check since we need get_post_type
function get_type_custom_or_cpt_check( $post_id ) {
	return get_post_type( $post_id );
}
add_action( 'wp_ajax_avava_increment_song_plays', 'avava_increment_song_plays' );
add_action( 'wp_ajax_nopriv_avava_increment_song_plays', 'avava_increment_song_plays' );

/**
 * AJAX handler to get a page of popular songs
 */
function avava_get_popular_songs_page() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_get_popular_songs_page_nonce' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}

	$page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
	if ( $page < 1 ) {
		$page = 1;
	}

	$song_args = array(
		'post_type'      => 'popular_song',
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'paged'          => $page,
		'orderby'        => 'date',
		'order'          => 'DESC'
	);
	$song_query = new WP_Query( $song_args );
	$html = '';

	if ( $song_query->have_posts() ) {
		$idx = ( ( $page - 1 ) * 4 ) + 1;
		while ( $song_query->have_posts() ) {
			$song_query->the_post();
			$song_id   = get_the_ID();
			$artist    = get_post_meta( $song_id, 'song_artist', true );
			$genre     = get_post_meta( $song_id, 'song_genre', true );
			$duration  = get_post_meta( $song_id, 'song_duration', true );
			$plays     = get_post_meta( $song_id, 'song_plays', true );
			$stream_url = get_post_meta( $song_id, 'song_url', true );
			$avatar_url = get_the_post_thumbnail_url( $song_id, 'thumbnail' );

			if ( '' === $plays ) {
				$plays = 0;
			}

			if ( empty( $avatar_url ) ) {
				$avatar_url = get_template_directory_uri() . '/images/jazz.png';
			}

			$html .= '<tr class="song-item" data-song-id="' . esc_attr( $song_id ) . '">';
			$html .= '<td class="col-index">' . esc_html( $idx ) . '</td>';
			$html .= '<td class="col-title">';
			$html .= '<div class="song-title-wrap">';
			$html .= '<img class="song-avatar" src="' . esc_url( $avatar_url ) . '" alt="' . esc_attr( get_the_title() ) . '" />';
			$html .= '<span class="song-title-text">' . esc_html( get_the_title() ) . '</span>';
			$html .= '</div>';
			$html .= '</td>';
			$html .= '<td class="col-artist">' . esc_html( $artist ) . '</td>';
			$html .= '<td class="col-genre">';
			if ( ! empty( $genre ) ) {
				$html .= '<span class="genre-badge">' . esc_html( $genre ) . '</span>';
			}
			$html .= '</td>';
			$html .= '<td class="col-duration">' . esc_html( $duration ) . '</td>';
			$html .= '<td class="col-plays">';
			$html .= '<span class="song-plays-count">' . esc_html( number_format( intval( $plays ) ) ) . '</span>';
			$html .= '</td>';
			$html .= '<td class="col-play">';
			$html .= '<button class="card-play-btn song-play-btn" data-stream-url="' . esc_url( $stream_url ) . '" data-station-id="song-' . esc_attr( $song_id ) . '">';
			$html .= '<i class="fa-solid fa-play"></i> <span class="play-text">PLAY</span>';
			$html .= '</button>';
			$html .= '</td>';
			$html .= '</tr>';

			$idx++;
		}
		wp_reset_postdata();
	}

	$total_posts = $song_query->found_posts;
	$total_pages = ceil( $total_posts / 4 );

	wp_send_json_success( array(
		'html'        => $html,
		'total_pages' => $total_pages,
		'current_page'=> $page
	) );
}
add_action( 'wp_ajax_avava_get_popular_songs_page', 'avava_get_popular_songs_page' );
add_action( 'wp_ajax_nopriv_avava_get_popular_songs_page', 'avava_get_popular_songs_page' );

/**
 * Add Predefined Fields (Native Meta Box) for Team Member Details
 */
function avava_add_team_member_meta_box() {
	add_meta_box(
		'avava_team_member_settings',
		__( 'Team Member Details', 'avava' ),
		'avava_render_team_member_meta_box',
		'team_member',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'avava_add_team_member_meta_box' );

/**
 * Render Team Member Settings Meta Box
 */
function avava_render_team_member_meta_box( $post ) {
	$member_role     = get_post_meta( $post->ID, '_team_member_role', true );
	$member_linkedin = get_post_meta( $post->ID, '_team_member_linkedin', true );
	$member_twitter  = get_post_meta( $post->ID, '_team_member_twitter', true );

	wp_nonce_field( 'avava_save_team_member_meta', 'avava_team_member_nonce' );
	?>
	<table class="form-table" style="width: 100%;">
		<tr>
			<th style="width: 200px;"><label for="avava_team_member_role"><?php esc_html_e( 'Role / Position', 'avava' ); ?></label></th>
			<td>
				<input type="text" name="team_member_role" id="avava_team_member_role" value="<?php echo esc_attr( $member_role ); ?>" placeholder="e.g. FOUNDER & CEO" style="width: 100%; max-width: 400px;" />
				<p class="description"><?php esc_html_e( 'The role displayed below the member name on the about page.', 'avava' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="avava_team_member_linkedin"><?php esc_html_e( 'LinkedIn URL', 'avava' ); ?></label></th>
			<td>
				<input type="url" name="team_member_linkedin" id="avava_team_member_linkedin" value="<?php echo esc_url( $member_linkedin ); ?>" placeholder="e.g. https://linkedin.com/in/username" style="width: 100%; max-width: 400px;" />
			</td>
		</tr>
		<tr>
			<th><label for="avava_team_member_twitter"><?php esc_html_e( 'Twitter/X URL', 'avava' ); ?></label></th>
			<td>
				<input type="url" name="team_member_twitter" id="avava_team_member_twitter" value="<?php echo esc_url( $member_twitter ); ?>" placeholder="e.g. https://twitter.com/username" style="width: 100%; max-width: 400px;" />
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save Team Member Meta Box Data
 */
function avava_save_team_member_meta( $post_id ) {
	if ( ! isset( $_POST['avava_team_member_nonce'] ) || ! wp_verify_nonce( $_POST['avava_team_member_nonce'], 'avava_save_team_member_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['team_member_role'] ) ) {
		update_post_meta( $post_id, '_team_member_role', sanitize_text_field( $_POST['team_member_role'] ) );
	}
	
	if ( isset( $_POST['team_member_linkedin'] ) ) {
		update_post_meta( $post_id, '_team_member_linkedin', esc_url_raw( $_POST['team_member_linkedin'] ) );
	}
	
	if ( isset( $_POST['team_member_twitter'] ) ) {
		update_post_meta( $post_id, '_team_member_twitter', esc_url_raw( $_POST['team_member_twitter'] ) );
	}
}
add_action( 'save_post_team_member', 'avava_save_team_member_meta' );

/**
 * AJAX handler to send contact form message securely
 */
function avava_send_contact_message() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_send_contact_message' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security verification failed. Please refresh the page and try again.', 'avava' ) ) );
	}

	// Validate and sanitize inputs
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( $_POST['subject'] ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

	if ( empty( $name ) || empty( $email ) || empty( $subject ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill out all required fields.', 'avava' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please provide a valid email address.', 'avava' ) ) );
	}

	// Prepare email parameters
	$to          = get_option( 'admin_email' );
	$email_subject = sprintf( '[AVAVA Contact Form] %s', $subject );
	$headers     = array(
		'Content-Type: text/html; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	// Construct message body HTML
	$body  = '<h2>New Message from AVAVA Contact Form</h2>';
	$body .= '<p><strong>Name:</strong> ' . esc_html( $name ) . '</p>';
	$body .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
	$body .= '<p><strong>Subject:</strong> ' . esc_html( $subject ) . '</p>';
	$body .= '<p><strong>Message:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';

	// Send email
	$sent = wp_mail( $to, $email_subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => __( 'Your message has been sent successfully. Thank you!', 'avava' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to send your message. Please try again later or contact the administrator directly.', 'avava' ) ) );
	}
}
add_action( 'wp_ajax_avava_send_contact_message', 'avava_send_contact_message' );
add_action( 'wp_ajax_nopriv_avava_send_contact_message', 'avava_send_contact_message' );

/**
 * AJAX handler to search stations (Free Radio-Browser or Premium RapidAPI) securely
 */
function avava_admin_search_stations() {
	// Check permissions
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied', 'avava' ) ) );
	}

	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_admin_search_stations_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$query  = isset( $_POST['query'] ) ? sanitize_text_field( $_POST['query'] ) : '';
	$source = isset( $_POST['source'] ) ? sanitize_text_field( $_POST['source'] ) : 'free';

	if ( empty( $query ) ) {
		wp_send_json_success( array() );
	}

	$results = array();

	if ( 'premium' === $source ) {
		// Premium Search (RapidAPI)
		$api_key  = get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' );
		$api_host = get_theme_mod( 'avava_premium_api_host', '60k-radio-stations.p.rapidapi.com' );

		if ( empty( $api_key ) ) {
			wp_send_json_error( array( 'message' => __( 'RapidAPI Key is not configured. Please set it in Customizer.', 'avava' ) ) );
		}

		$url = 'https://' . $api_host . '/radios?name=' . urlencode( $query ) . '&limit=15';
		$args = array(
			'headers' => array(
				'X-RapidAPI-Key'  => $api_key,
				'X-RapidAPI-Host' => $api_host,
			),
			'timeout' => 15,
		);

		$response = wp_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => $response->get_error_message() ) );
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		if ( 200 !== $code ) {
			$error_data = json_decode( $body, true );
			$error_msg = isset( $error_data['message'] ) ? $error_data['message'] : __( 'API Request Failed', 'avava' );
			wp_send_json_error( array( 'message' => 'RapidAPI Error (' . $code . '): ' . $error_msg ) );
		}

		$data = json_decode( $body, true );
		if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			foreach ( $data['data'] as $item ) {
				$name       = isset( $item['name'] ) ? $item['name'] : '';
				$stream_url = isset( $item['streams'][0]['url'] ) ? $item['streams'][0]['url'] : '';
				$favicon    = isset( $item['logo'] ) ? $item['logo'] : '';
				$country    = '';
				if ( ! empty( $item['location']['countryName'] ) ) {
					$country = $item['location']['countryName'];
				} elseif ( ! empty( $item['location']['countryCode'] ) ) {
					$country = $item['location']['countryCode'];
				} elseif ( ! empty( $item['country'] ) && is_string( $item['country'] ) ) {
					$country = $item['country'];
				}

				$genre      = '';
				if ( ! empty( $item['genre']['text'] ) ) {
					$genre = $item['genre']['text'];
				} elseif ( ! empty( $item['genre'] ) && is_string( $item['genre'] ) ) {
					$genre = $item['genre'];
				}
				
				$tagline = array();
				if ( ! empty( $country ) ) {
					$tagline[] = $country;
				}
				if ( ! empty( $genre ) ) {
					$tagline[] = $genre;
				}
				$tagline_str = ! empty( $tagline ) ? implode( ' | ', $tagline ) : 'Radio';

				$results[] = array(
					'name'    => $name,
					'url'     => $stream_url,
					'favicon' => $favicon,
					'tagline' => $tagline_str,
				);
			}
		}
	} else {
		// Free Search (Radio-Browser)
		$base_url = 'https://de1.api.radio-browser.info';
		$servers_response = wp_safe_remote_get( 'https://all.api.radio-browser.info/json/servers', array( 'timeout' => 5 ) );
		if ( ! is_wp_error( $servers_response ) && 200 === wp_remote_retrieve_response_code( $servers_response ) ) {
			$servers = json_decode( wp_remote_retrieve_body( $servers_response ), true );
			if ( ! empty( $servers ) && isset( $servers[0]['name'] ) ) {
				$base_url = 'https://' . $servers[0]['name'];
			}
		}

		$url      = $base_url . '/json/stations/search?name=' . urlencode( $query ) . '&limit=15&hidebroken=true';
		$response = wp_safe_remote_get( $url, array( 'timeout' => 10 ) );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => $response->get_error_message() ) );
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( is_array( $data ) ) {
			foreach ( $data as $item ) {
				$name       = isset( $item['name'] ) ? $item['name'] : '';
				$stream_url = isset( $item['url_resolved'] ) ? $item['url_resolved'] : ( isset( $item['url'] ) ? $item['url'] : '' );
				$favicon    = isset( $item['favicon'] ) ? $item['favicon'] : '';
				$country    = isset( $item['country'] ) ? $item['country'] : '';
				$tags       = isset( $item['tags'] ) ? $item['tags'] : '';
				
				$tagline = array();
				if ( ! empty( $country ) ) {
					$tagline[] = $country;
				}
				if ( ! empty( $tags ) ) {
					$tagline_arr = explode( ',', $tags );
					$tagline[]   = trim( $tagline_arr[0] );
				}
				$tagline_str = ! empty( $tagline ) ? implode( ' | ', $tagline ) : 'Radio';

				$results[] = array(
					'name'    => $name,
					'url'     => $stream_url,
					'favicon' => $favicon,
					'tagline' => $tagline_str,
				);
			}
		}
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_avava_admin_search_stations', 'avava_admin_search_stations' );

/**
 * AJAX handler to search stations (Free Radio-Browser or Premium RapidAPI) securely for public frontend
 */
function avava_public_search_stations() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_public_search_stations_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$query  = isset( $_POST['query'] ) ? sanitize_text_field( $_POST['query'] ) : '';
	$source = isset( $_POST['source'] ) ? sanitize_text_field( $_POST['source'] ) : 'free';

	if ( empty( $query ) ) {
		wp_send_json_success( array() );
	}

	$results = array();

	if ( 'premium' === $source ) {
		// Premium Search (RapidAPI)
		$api_key  = get_theme_mod( 'avava_premium_api_key', '4ad2232572mshbf32e8b6b3e9e63p19865fjsn407f183de667' );
		$api_host = get_theme_mod( 'avava_premium_api_host', '60k-radio-stations.p.rapidapi.com' );

		if ( empty( $api_key ) ) {
			wp_send_json_error( array( 'message' => __( 'Premium database is not fully configured.', 'avava' ) ) );
		}

		$url = 'https://' . $api_host . '/radios?name=' . urlencode( $query ) . '&limit=15';
		$args = array(
			'headers' => array(
				'X-RapidAPI-Key'  => $api_key,
				'X-RapidAPI-Host' => $api_host,
			),
			'timeout' => 15,
		);

		$response = wp_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => $response->get_error_message() ) );
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		if ( 200 !== $code ) {
			$error_data = json_decode( $body, true );
			$error_msg = isset( $error_data['message'] ) ? $error_data['message'] : __( 'API Request Failed', 'avava' );
			wp_send_json_error( array( 'message' => 'Error (' . $code . '): ' . $error_msg ) );
		}

		$data = json_decode( $body, true );
		if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			foreach ( $data['data'] as $item ) {
				$name       = isset( $item['name'] ) ? $item['name'] : '';
				$stream_url = isset( $item['streams'][0]['url'] ) ? $item['streams'][0]['url'] : '';
				$favicon    = isset( $item['logo'] ) ? $item['logo'] : '';
				$country    = '';
				if ( ! empty( $item['location']['countryName'] ) ) {
					$country = $item['location']['countryName'];
				} elseif ( ! empty( $item['location']['countryCode'] ) ) {
					$country = $item['location']['countryCode'];
				} elseif ( ! empty( $item['country'] ) && is_string( $item['country'] ) ) {
					$country = $item['country'];
				}

				$genre      = '';
				if ( ! empty( $item['genre']['text'] ) ) {
					$genre = $item['genre']['text'];
				} elseif ( ! empty( $item['genre'] ) && is_string( $item['genre'] ) ) {
					$genre = $item['genre'];
				}
				
				$tagline = array();
				if ( ! empty( $country ) ) {
					$tagline[] = $country;
				}
				if ( ! empty( $genre ) ) {
					$tagline[] = $genre;
				}
				$tagline_str = ! empty( $tagline ) ? implode( ' | ', $tagline ) : 'Radio';

				$results[] = array(
					'name'    => $name,
					'url'     => $stream_url,
					'favicon' => $favicon,
					'tagline' => $tagline_str,
				);
			}
		}
	} else {
		// Free Search (Radio-Browser)
		$base_url = 'https://de1.api.radio-browser.info';
		$servers_response = wp_safe_remote_get( 'https://all.api.radio-browser.info/json/servers', array( 'timeout' => 5 ) );
		if ( ! is_wp_error( $servers_response ) && 200 === wp_remote_retrieve_response_code( $servers_response ) ) {
			$servers = json_decode( wp_remote_retrieve_body( $servers_response ), true );
			if ( ! empty( $servers ) && isset( $servers[0]['name'] ) ) {
				$base_url = 'https://' . $servers[0]['name'];
			}
		}

		$url      = $base_url . '/json/stations/search?name=' . urlencode( $query ) . '&limit=15&hidebroken=true';
		$response = wp_safe_remote_get( $url, array( 'timeout' => 10 ) );

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( array( 'message' => $response->get_error_message() ) );
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( is_array( $data ) ) {
			foreach ( $data as $item ) {
				$name       = isset( $item['name'] ) ? $item['name'] : '';
				$stream_url = isset( $item['url_resolved'] ) ? $item['url_resolved'] : ( isset( $item['url'] ) ? $item['url'] : '' );
				$favicon    = isset( $item['favicon'] ) ? $item['favicon'] : '';
				$country    = isset( $item['country'] ) ? $item['country'] : '';
				$tags       = isset( $item['tags'] ) ? $item['tags'] : '';
				
				$tagline = array();
				if ( ! empty( $country ) ) {
					$tagline[] = $country;
				}
				if ( ! empty( $tags ) ) {
					$tagline_arr = explode( ',', $tags );
					$tagline[]   = trim( $tagline_arr[0] );
				}
				$tagline_str = ! empty( $tagline ) ? implode( ' | ', $tagline ) : 'Radio';

				$results[] = array(
					'name'    => $name,
					'url'     => $stream_url,
					'favicon' => $favicon,
					'tagline' => $tagline_str,
				);
			}
		}
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_avava_public_search_stations', 'avava_public_search_stations' );
add_action( 'wp_ajax_nopriv_avava_public_search_stations', 'avava_public_search_stations' );

/**
 * AJAX user login handler
 */
function avava_ajax_login() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_auth_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$username = isset( $_POST['log'] ) ? sanitize_text_field( $_POST['log'] ) : '';
	$password = isset( $_POST['pwd'] ) ? $_POST['pwd'] : '';
	$remember = isset( $_POST['rememberme'] ) && 'forever' === $_POST['rememberme'] ? true : false;

	if ( empty( $username ) || empty( $password ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter both username/email and password.', 'avava' ) ) );
	}

	$creds = array(
		'user_login'    => $username,
		'user_password' => $password,
		'remember'      => $remember,
	);

	$user = wp_signon( $creds, false );

	if ( is_wp_error( $user ) ) {
		wp_send_json_error( array( 'message' => $user->get_error_message() ) );
	}

	wp_send_json_success( array( 'message' => __( 'Login successful! Redirecting...', 'avava' ) ) );
}
add_action( 'wp_ajax_avava_ajax_login', 'avava_ajax_login' );
add_action( 'wp_ajax_nopriv_avava_ajax_login', 'avava_ajax_login' );

/**
 * AJAX user registration handler
 */
function avava_ajax_register() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_auth_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$username     = isset( $_POST['user_login'] ) ? sanitize_user( $_POST['user_login'] ) : '';
	$email        = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';
	$display_name = isset( $_POST['display_name'] ) ? sanitize_text_field( $_POST['display_name'] ) : '';
	$password     = isset( $_POST['user_password'] ) ? $_POST['user_password'] : '';
	$confirm_pwd  = isset( $_POST['confirm_password'] ) ? $_POST['confirm_password'] : '';

	if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in all required fields.', 'avava' ) ) );
	}

	if ( ! validate_username( $username ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid username. Please use only alphanumeric characters and spaces.', 'avava' ) ) );
	}

	if ( username_exists( $username ) ) {
		wp_send_json_error( array( 'message' => __( 'Username already exists.', 'avava' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'avava' ) ) );
	}

	if ( email_exists( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Email address already registered.', 'avava' ) ) );
	}

	if ( $password !== $confirm_pwd ) {
		wp_send_json_error( array( 'message' => __( 'Passwords do not match.', 'avava' ) ) );
	}

	if ( strlen( $password ) < 6 ) {
		wp_send_json_error( array( 'message' => __( 'Password must be at least 6 characters long.', 'avava' ) ) );
	}

	$userdata = array(
		'user_login'   => $username,
		'user_email'   => $email,
		'user_pass'    => $password,
		'display_name' => ! empty( $display_name ) ? $display_name : $username,
		'role'         => 'subscriber',
	);

	$user_id = wp_insert_user( $userdata );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
	}

	// Automatically sign the user in
	$creds = array(
		'user_login'    => $username,
		'user_password' => $password,
		'remember'      => true,
	);
	$user = wp_signon( $creds, false );

	wp_send_json_success( array( 'message' => __( 'Registration successful! Redirecting...', 'avava' ) ) );
}
add_action( 'wp_ajax_avava_ajax_register', 'avava_ajax_register' );
add_action( 'wp_ajax_nopriv_avava_ajax_register', 'avava_ajax_register' );

/**
 * AJAX user profile update handler
 */
function avava_ajax_update_profile() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be logged in to update your profile.', 'avava' ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_auth_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$user_id      = get_current_user_id();
	$display_name = isset( $_POST['display_name'] ) ? sanitize_text_field( $_POST['display_name'] ) : '';
	$email        = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';
	$password     = isset( $_POST['user_password'] ) ? $_POST['user_password'] : '';
	$confirm_pwd  = isset( $_POST['confirm_password'] ) ? $_POST['confirm_password'] : '';

	if ( empty( $display_name ) || empty( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Display name and email are required.', 'avava' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'avava' ) ) );
	}

	// Check if email is already used by another user
	$existing_user = get_user_by( 'email', $email );
	if ( $existing_user && $existing_user->ID !== $user_id ) {
		wp_send_json_error( array( 'message' => __( 'Email address already in use by another account.', 'avava' ) ) );
	}

	$userdata = array(
		'ID'           => $user_id,
		'display_name' => $display_name,
		'user_email'   => $email,
	);

	if ( ! empty( $password ) ) {
		if ( $password !== $confirm_pwd ) {
			wp_send_json_error( array( 'message' => __( 'Passwords do not match.', 'avava' ) ) );
		}
		if ( strlen( $password ) < 6 ) {
			wp_send_json_error( array( 'message' => __( 'Password must be at least 6 characters long.', 'avava' ) ) );
		}
		$userdata['user_pass'] = $password;
	}

	$update_id = wp_update_user( $userdata );

	if ( is_wp_error( $update_id ) ) {
		wp_send_json_error( array( 'message' => $update_id->get_error_message() ) );
	}

	wp_send_json_success( array( 'message' => __( 'Profile updated successfully!', 'avava' ) ) );
}
add_action( 'wp_ajax_avava_ajax_update_profile', 'avava_ajax_update_profile' );

/**
 * AJAX user left profile save handler (includes avatar upload and email)
 */
function avava_ajax_save_left_profile() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be logged in to update your profile.', 'avava' ) ) );
	}

	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'avava_auth_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid security token', 'avava' ) ) );
	}

	$user_id = get_current_user_id();
	$email   = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';

	if ( empty( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Email address is required.', 'avava' ) ) );
	}

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'avava' ) ) );
	}

	// Check if email is already used by another user
	$existing_user = get_user_by( 'email', $email );
	if ( $existing_user && $existing_user->ID !== $user_id ) {
		wp_send_json_error( array( 'message' => __( 'Email address already in use by another account.', 'avava' ) ) );
	}

	// Update email address
	$userdata = array(
		'ID'         => $user_id,
		'user_email' => $email,
	);

	$update_id = wp_update_user( $userdata );

	if ( is_wp_error( $update_id ) ) {
		wp_send_json_error( array( 'message' => $update_id->get_error_message() ) );
	}

	// Check for avatar file upload
	$avatar_url = '';
	if ( isset( $_FILES['avatar_file'] ) && ! empty( $_FILES['avatar_file']['name'] ) ) {
		$file = $_FILES['avatar_file'];

		// Require file handler libraries if not loaded
		require_once( ABSPATH . 'wp-admin/includes/image.php' );
		require_once( ABSPATH . 'wp-admin/includes/file.php' );
		require_once( ABSPATH . 'wp-admin/includes/media.php' );

		// Validate file size and type
		$allowed_types = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp' );
		if ( ! in_array( $file['type'], $allowed_types ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid image format. Allowed formats: JPG, PNG, GIF, WEBP.', 'avava' ) ) );
		}

		if ( $file['size'] > 2 * 1024 * 1024 ) { // 2MB limit
			wp_send_json_error( array( 'message' => __( 'Image size exceeds 2MB limit.', 'avava' ) ) );
		}

		$overrides     = array( 'test_form' => false );
		$uploaded_file = wp_handle_upload( $file, $overrides );

		if ( isset( $uploaded_file['error'] ) ) {
			wp_send_json_error( array( 'message' => $uploaded_file['error'] ) );
		}

		update_user_meta( $user_id, 'avava_custom_avatar', $uploaded_file['url'] );
		$avatar_url = $uploaded_file['url'];
	}

	wp_send_json_success( array(
		'message'    => __( 'Profile saved successfully!', 'avava' ),
		'avatar_url' => $avatar_url ? $avatar_url : get_avatar_url( $user_id, array( 'size' => 120 ) )
	) );
}
add_action( 'wp_ajax_avava_ajax_save_left_profile', 'avava_ajax_save_left_profile' );

/**
 * Override default avatar URL with custom uploaded avatar if set
 */
function avava_custom_user_avatar_url( $url, $id_or_email, $args ) {
	$user_id = 0;
	if ( is_numeric( $id_or_email ) ) {
		$user_id = (int) $id_or_email;
	} elseif ( is_string( $id_or_email ) && ( $user = get_user_by( 'email', $id_or_email ) ) ) {
		$user_id = $user->ID;
	} elseif ( is_object( $id_or_email ) && isset( $id_or_email->user_id ) && $id_or_email->user_id ) {
		$user_id = (int) $id_or_email->user_id;
	} elseif ( is_object( $id_or_email ) && isset( $id_or_email->ID ) && $id_or_email->ID ) {
		$user_id = (int) $id_or_email->ID;
	}

	if ( $user_id ) {
		$custom_avatar = get_user_meta( $user_id, 'avava_custom_avatar', true );
		if ( $custom_avatar ) {
			return $custom_avatar;
		}
	}
	return $url;
}
add_filter( 'get_avatar_url', 'avava_custom_user_avatar_url', 10, 3 );

/**
 * Save favorite station for logged-in user
 */
function avava_ajax_save_favorite_station() {
	check_ajax_referer( 'avava_save_favorite_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be logged in to save stations.', 'avava' ) ) );
	}

	$user_id = get_current_user_id();

	// Sanitize and validate inputs
	$id      = isset( $_POST['id'] ) ? sanitize_text_field( $_POST['id'] ) : '';
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
	$tagline = isset( $_POST['tagline'] ) ? sanitize_text_field( $_POST['tagline'] ) : '';
	$url     = isset( $_POST['url'] ) ? esc_url_raw( $_POST['url'] ) : '';
	$image   = isset( $_POST['image'] ) ? esc_url_raw( $_POST['image'] ) : '';
	$source  = isset( $_POST['source'] ) ? sanitize_text_field( $_POST['source'] ) : 'free';

	if ( empty( $name ) || empty( $url ) ) {
		wp_send_json_error( array( 'message' => __( 'Station name and streaming URL are required.', 'avava' ) ) );
	}

	// Generate a unique ID if not provided
	if ( empty( $id ) ) {
		$id = md5( $url );
	}

	// Load existing favorites
	$saved_stations = get_user_meta( $user_id, 'avava_my_stations', true );
	if ( ! is_array( $saved_stations ) ) {
		$saved_stations = array();
	}

	// Check if already exists in array (by checking URL or ID)
	$exists = false;
	foreach ( $saved_stations as $station ) {
		if ( $station['url'] === $url || $station['id'] === $id ) {
			$exists = true;
			break;
		}
	}

	if ( ! $exists ) {
		// Default fallback image if empty
		if ( empty( $image ) ) {
			$image = get_template_directory_uri() . '/images/speak-radio.png';
		}
		
		$new_station = array(
			'id'      => $id,
			'name'    => $name,
			'tagline' => $tagline,
			'url'     => $url,
			'image'   => $image,
			'source'  => $source,
		);
		$saved_stations[] = $new_station;
		update_user_meta( $user_id, 'avava_my_stations', $saved_stations );
		wp_send_json_success( array( 
			'message' => __( 'Station saved to favorites.', 'avava' ),
			'station' => $new_station
		) );
	} else {
		wp_send_json_success( array( 'message' => __( 'Station is already in favorites.', 'avava' ) ) );
	}
}
add_action( 'wp_ajax_avava_save_favorite_station', 'avava_ajax_save_favorite_station' );

/**
 * Remove favorite station for logged-in user
 */
function avava_ajax_remove_favorite_station() {
	check_ajax_referer( 'avava_remove_favorite_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be logged in to remove stations.', 'avava' ) ) );
	}

	$user_id = get_current_user_id();
	$id      = isset( $_POST['id'] ) ? sanitize_text_field( $_POST['id'] ) : '';

	if ( empty( $id ) ) {
		wp_send_json_error( array( 'message' => __( 'Station ID is required.', 'avava' ) ) );
	}

	$saved_stations = get_user_meta( $user_id, 'avava_my_stations', true );
	if ( ! is_array( $saved_stations ) ) {
		$saved_stations = array();
	}

	$updated_stations = array();
	$found = false;

	foreach ( $saved_stations as $station ) {
		if ( $station['id'] === $id ) {
			$found = true;
			continue;
		}
		$updated_stations[] = $station;
	}

	if ( $found ) {
		update_user_meta( $user_id, 'avava_my_stations', $updated_stations );
		wp_send_json_success( array( 'message' => __( 'Station removed from favorites.', 'avava' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Station not found in favorites.', 'avava' ) ) );
	}
}
add_action( 'wp_ajax_avava_remove_favorite_station', 'avava_ajax_remove_favorite_station' );

/**
 * Clear all favorite stations for logged-in user
 */
function avava_ajax_clear_favorite_stations() {
	check_ajax_referer( 'avava_clear_favorites_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => __( 'You must be logged in to clear stations.', 'avava' ) ) );
	}

	$user_id = get_current_user_id();
	update_user_meta( $user_id, 'avava_my_stations', array() );
	wp_send_json_success( array( 'message' => __( 'All favorite stations cleared.', 'avava' ) ) );
}
add_action( 'wp_ajax_avava_clear_favorite_stations', 'avava_ajax_clear_favorite_stations' );


/**
 * ============================================================================
 * AVAVA DUAL-THEME BRIDGE WRAPPERS
 * ============================================================================
 */
function avava_core_get_stations() {
	if ( function_exists( 'avava_fse_get_stations' ) ) {
		return avava_fse_get_stations();
	} elseif ( function_exists( 'avava_get_stations' ) ) {
		return avava_get_stations();
	}
	return array();
}

function avava_core_get_analog_stations() {
	if ( function_exists( 'avava_fse_get_analog_stations' ) ) {
		return avava_fse_get_analog_stations();
	} elseif ( function_exists( 'avava_get_analog_stations' ) ) {
		return avava_get_analog_stations();
	}
	return array();
}

function avava_core_get_homepage_stations() {
	if ( function_exists( 'avava_fse_get_homepage_stations' ) ) {
		return avava_fse_get_homepage_stations();
	} elseif ( function_exists( 'avava_get_homepage_stations' ) ) {
		return avava_get_homepage_stations();
	}
	return array();
}

function avava_core_get_active_listeners( $post_id ) {
	if ( function_exists( 'avava_fse_get_active_listeners' ) ) {
		return avava_fse_get_active_listeners( $post_id );
	} elseif ( function_exists( 'avava_get_active_listeners' ) ) {
		return avava_get_active_listeners( $post_id );
	}
	return 0;
}

function avava_core_get_read_time() {
	if ( function_exists( 'avava_fse_get_read_time' ) ) {
		return avava_fse_get_read_time();
	} elseif ( function_exists( 'avava_get_read_time' ) ) {
		return avava_get_read_time();
	}
	return '1 min read';
}

/**
 * Register custom block category for AVAVA blocks
 */
function avava_core_register_block_categories( $categories ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'avava',
				'title' => __( 'AVAVA Blocks', 'avava-core' ),
				'icon'  => 'format-audio',
			),
		)
	);
}
add_filter( 'block_categories_all', 'avava_core_register_block_categories', 10, 1 );

/**
 * ============================================================================
 * GUTENBERG DYNAMIC BLOCK REGISTRATION
 * ============================================================================
 */
function avava_core_register_gutenberg_blocks() {
	$blocks = array(
		'hero-banner',
		'explore-stations',
		'live-lineup',
		'app-banner',
		'logo',
		'header-navigation',
		'user-navigation',
		'listen-live-button',
		'radio-scale',
		'footer-logo-socials',
		'footer-quick-links',
		'footer-support-links',
		'newsletter-form',
		'footer-bottom',
		'mobile-menu',
		'auth-modals',
		'about-page-content',
		'contact-page-content',
		'stations-search-list',
		'my-stations-list',
		'user-profile',
		'post-meta',
		'blog-sidebar',
		'blog-feed',
	);

	foreach ( $blocks as $block ) {
		$title = 'AVAVA ' . ucwords( str_replace( '-', ' ', $block ) );
		register_block_type( 'avava-core/' . $block, array(
			'title'           => $title,
			'category'        => 'avava',
			'icon'            => 'format-audio',
			'render_callback' => 'avava_core_render_block_' . str_replace( '-', '_', $block ),
		) );
	}
}
add_action( 'init', 'avava_core_register_gutenberg_blocks' );

/**
 * Enqueue Gutenberg block editor assets
 */
function avava_core_enqueue_block_editor_assets() {
	wp_enqueue_script(
		'avava-core-editor-blocks',
		plugins_url( 'assets/js/editor-blocks.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render' ),
		'1.0.0',
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'avava_core_enqueue_block_editor_assets' );

/**
 * ============================================================================
 * BLOCK RENDER CALLBACKS
 * ============================================================================
 */

function avava_core_render_block_logo() {
	ob_start();
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		$logo_title    = get_theme_mod( 'avava_logo_title', __( 'AVAVA', 'avava' ) );
		$logo_subtitle = get_theme_mod( 'avava_logo_subtitle', __( 'RADIO ONLINE', 'avava' ) );
		?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
			<div class="logo-subtitle"><?php echo esc_html( $logo_subtitle ); ?></div>
			<i class="custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
			<div class="logo-title"><?php echo esc_html( $logo_title ); ?></div>
		</a>
		<?php
	}
	return ob_get_clean();
}

function avava_core_render_block_header_navigation() {
	ob_start();
	if ( function_exists( 'avava_default_menu' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'items_wrap'     => '%3$s',
			'fallback_cb'    => 'avava_default_menu',
			'walker'         => class_exists( 'AVAVA_Nav_Walker' ) ? new AVAVA_Nav_Walker() : null,
		) );
	} else {
		// Custom FSE Menu Walker fallback
		$home_active = ( is_front_page() ) ? ' active' : '';
		echo '<div class="menu-item' . esc_attr( $home_active ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'HOME', 'avava' ) . '</a></div>';
		echo '<div class="menu-item"><a href="' . esc_url( home_url( '/stations/' ) ) . '">' . esc_html__( 'STATIONS', 'avava' ) . '</a></div>';
		echo '<div class="menu-item"><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'ABOUT', 'avava' ) . '</a></div>';
		echo '<div class="menu-item"><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'BLOG', 'avava' ) . '</a></div>';
		echo '<div class="menu-item"><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'CONTACT', 'avava' ) . '</a></div>';
	}
	return ob_get_clean();
}

function avava_core_render_block_user_navigation() {
	ob_start();
	if ( is_user_logged_in() ) {
		$current_user = wp_get_current_user();
		$profile_url  = home_url( '/profile/' );
		$stations_url = home_url( '/my-stations/' );
		$logout_url   = wp_logout_url( home_url( '/' ) );
		?>
		<div class="menu-item user-avatar-container">
			<a href="<?php echo esc_url( $profile_url ); ?>" class="avatar-link">
				<?php echo get_avatar( $current_user->ID, 40 ); ?>
			</a>
			<div class="avatar-dropdown-menu">
				<a href="<?php echo esc_url( $profile_url ); ?>"><i class="fa-solid fa-user-gear"></i> <?php esc_html_e( 'Profile', 'avava' ); ?></a>
				<a href="<?php echo esc_url( $stations_url ); ?>"><i class="fa-solid fa-radio"></i> <?php esc_html_e( 'My Stations', 'avava' ); ?></a>
				<a href="<?php echo esc_url( $logout_url ); ?>" class="dropdown-logout"><i class="fa-solid fa-right-from-bracket"></i> <?php esc_html_e( 'Logout', 'avava' ); ?></a>
			</div>
		</div>
		<?php
	} else {
		?>
		<div class="menu-item auth-links">
			<a href="#" class="btn-sign-in"><?php esc_html_e( 'Sign In', 'avava' ); ?></a>
			<span class="auth-separator">/</span>
			<a href="#" class="btn-sign-up"><?php esc_html_e( 'Sign Up', 'avava' ); ?></a>
		</div>
		<?php
	}
	return ob_get_clean();
}

function avava_core_render_block_listen_live_button() {
	ob_start();
	?>
	<button class="listen-live-button">
		<span class="btn-text"><?php esc_html_e( 'LISTEN LIVE', 'avava' ); ?></span>
		<i class="custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
		<div class="css-waveform">
			<span></span><span></span><span></span><span></span><span></span>
		</div>
	</button>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_radio_scale() {
	ob_start();
	$analog_stations = avava_core_get_analog_stations();
	$is_profile_page = is_page() && ( get_page_template_slug() === 'templates/page-profile.html' || is_page_template( 'template-profile.php' ) );
	
	if ( ! empty( $analog_stations ) && ! $is_profile_page ) :
		?>
		<div class="radio-shkala-box">
			<svg class="close-radio-shkala" width="35" height="35" viewBox="0 0 35 35" fill="none"
				xmlns="http://www.w3.org/2000/svg">
				<circle cx="17.5" cy="17.5" r="16.5" fill="var(--bg-main)" stroke="currentColor" stroke-width="1" />
				<path d="M12.5 12.5L22.5 22.5M22.5 12.5L12.5 22.5" stroke="currentColor" stroke-width="1"
					stroke-linecap="round" />
			</svg>
			<img class="rectangle" src="<?php echo esc_url( get_template_directory_uri() . '/images/classical.png' ); ?>" />
			<div class="scale-wrapper">
				<div class="arrow-left-from" id="btn-scale-left"><i
						class="fa-solid fa-chevron-left"></i></div>
				<div class="scale-container">
					<img class="radio-scale-svg" src="<?php echo esc_url( get_template_directory_uri() . '/images/rdio-lines.svg' ); ?>" alt="Radio Scale" />
					<div class="img-wrapper" id="radio-needle"><img class="vector-4"
							src="<?php echo esc_url( get_template_directory_uri() . '/images/radio-devider-vertical.svg' ); ?>" /></div>
				</div>
				<div class="arrow-right-from" id="btn-scale-right"><i
						class="fa-solid fa-chevron-right"></i></div>
			</div>
			<button class="radio-play-btn">
				<i class="fa-solid fa-play"></i>
			</button>
		</div>
		<?php
	endif;
	return ob_get_clean();
}

function avava_core_render_block_hero_banner() {
	ob_start();
	$hero_image       = get_theme_mod( 'avava_hero_image', '' );
	$hero_tagline     = get_theme_mod( 'avava_hero_tagline', __( 'LIVE. LOAD. REAL.', 'avava' ) );
	$hero_title_1     = get_theme_mod( 'avava_hero_title_1', __( 'YOUR', 'avava' ) );
	$hero_title_2     = get_theme_mod( 'avava_hero_title_2', __( 'SOUND.', 'avava' ) );
	$hero_title_3     = get_theme_mod( 'avava_hero_title_3', __( 'YOUR', 'avava' ) );
	$hero_title_4     = get_theme_mod( 'avava_hero_title_4', __( 'WAVE.', 'avava' ) );
	$hero_description = get_theme_mod( 'avava_hero_description', __( 'Thousands of stations.<br />The best shows.', 'avava' ) );
	$hero_btn_text    = get_theme_mod( 'avava_hero_btn_text', __( 'LISTEN NOW', 'avava' ) );

	if ( empty( $hero_image ) ) {
		// Use placeholder if none configured
		$theme_version = wp_get_theme()->get( 'Version' );
		$hero_image    = get_template_directory_uri() . '/images/banner-fallback.png?v=' . $theme_version;
	}
	?>
	<?php if ( ! empty( $hero_image ) ) : ?>
		<img class="slide active" src="<?php echo esc_url( $hero_image ); ?>" />
	<?php endif; ?>

	<div class="hero-container">
		<div class="vertical-line">
			<div class="line-top"></div>
			<div class="scroll-text"><?php esc_html_e( 'SCROLL DOWN', 'avava' ); ?></div>
			<i class="fa-solid fa-arrow-down-long arrow-bottom"></i>
		</div>

		<div class="hero-content">
			<div class="hero-title">
				<div class="tagline"><?php echo esc_html( $hero_tagline ); ?></div>
				<div class="title-word your-1"><?php echo esc_html( $hero_title_1 ); ?></div>
				<div class="title-word sound"><?php echo esc_html( $hero_title_2 ); ?></div>
				<div class="title-word your-2"><?php echo esc_html( $hero_title_3 ); ?></div>
				<div class="title-word wave"><?php echo esc_html( $hero_title_4 ); ?></div>
			</div>

			<div class="hero-bottom-info">
				<div class="subtitle">
					<p class="thousands-of"><?php echo wp_kses_post( $hero_description ); ?></p>
				</div>

				<div class="hero-actions">
					<button class="listen-now">
						<i class="fa-solid fa-play"></i>
						<span><?php echo esc_html( $hero_btn_text ); ?></span>
					</button>
					<a href="<?php echo esc_url( home_url( '/stations/' ) ); ?>" class="browse-stations-wrapper">
						<span class="browse-stations-text"><?php esc_html_e( 'BROWSE STATIONS', 'avava' ); ?></span>
						<i class="browse-arrow fa-solid fa-arrow-right-long"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_explore_stations() {
	ob_start();
	$display_stations = avava_core_get_homepage_stations();
	if ( ! empty( $display_stations ) ) :
		?>
		<!-- Explore Stations Section -->
		<section class="stations-section">
			<div class="stations-header">
				<div class="box-title">
					<span class="subtitle"><?php esc_html_e( 'LISTEN YOUR WAY', 'avava' ); ?></span>
					<h2 class="title"><?php esc_html_e( 'EXPLORE STATIONS', 'avava' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/stations/' ) ); ?>" class="view-all-link">
					<?php esc_html_e( 'VIEW ALL STATIONS', 'avava' ); ?>
					<i class="fa-solid fa-arrow-right-long"></i>
				</a>
			</div>

			<div class="stations-grid">
				<?php
				foreach ( $display_stations as $station ) :
					$station_id = isset( $station['id'] ) ? $station['id'] : '';
					?>
					<div class="station-card" data-station-id="<?php echo esc_attr( $station_id ); ?>">
						<div class="card-text">
							<h3><?php echo esc_html( $station['name'] ); ?></h3>
							<p><?php echo esc_html( $station['tagline'] ); ?></p>
						</div>
						<div class="card-stats">
							<button class="card-play-btn" data-stream-url="<?php echo esc_url( $station['url'] ); ?>" data-station-id="<?php echo esc_attr( $station_id ); ?>">
								<i class="fa-solid fa-play"></i>
							</button>
							<div class="listening-info">
								<span class="listening-count" data-station-id="<?php echo esc_attr( $station_id ); ?>">
									<?php
									$listeners = ! empty( $station_id ) ? avava_core_get_active_listeners( $station_id ) : 0;
									echo esc_html( $listeners . ' LISTENING' );
									?>
								</span>
								<i class="waveform-icon custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
								<div class="css-waveform">
									<span></span><span></span><span></span><span></span><span></span>
								</div>
							</div>
						</div>
						<img class="station-img" src="<?php echo esc_url( $station['image'] ); ?>" alt="<?php echo esc_attr( $station['name'] ); ?>" />
					</div>
					<?php
				endforeach;
				?>
			</div>
		</section>
		<?php
	else :
		?>
		<!-- Explore Stations Placeholder -->
		<section class="stations-section placeholder-section" style="padding: 40px 20px; text-align: center; background: rgba(0,0,0,0.03); border: 2px dashed #ccc; border-radius: 8px; margin: 20px 0;">
			<h3 style="margin-bottom: 10px; color: #666;"><?php esc_html_e( 'AVAVA Explore Stations', 'avava' ); ?></h3>
			<p style="color: #888; font-size: 14px; margin-bottom: 15px;">
				<?php esc_html_e( 'No stations found. Create some Station posts with the option "Show on Home" enabled to display them in this section.', 'avava' ); ?>
			</p>
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=station' ) ); ?>" class="button button-primary" style="background: var(--wp--preset--color--primary-orange, #ec5501); border-color: var(--wp--preset--color--primary-orange, #ec5501); color: #fff; padding: 6px 16px; text-decoration: none; border-radius: 4px; display: inline-block; font-size: 14px; font-weight: bold;">
				<?php esc_html_e( 'Add New Station', 'avava' ); ?>
			</a>
		</section>
		<?php
	endif;
	return ob_get_clean();
}

function avava_core_render_block_live_lineup() {
	ob_start();
	$live_embed   = get_theme_mod( 'avava_live_embed', '' );
	$live_name    = get_theme_mod( 'avava_live_title', esc_html__( 'RADIO ART - JAZZ TRIOS', 'avava' ) );
	$live_tagline = get_theme_mod( 'avava_live_tagline', esc_html__( 'Greece | jazz', 'avava' ) );
	$live_url     = get_theme_mod( 'avava_live_url', '' );
	$live_img     = get_theme_mod( 'avava_live_image', '' );
	$live_time    = get_theme_mod( 'avava_live_time', '02:45' );

	$show_live = ! empty( $live_url ) || ! empty( $live_embed );

	$song_args = array(
		'post_type'      => 'popular_song',
		'posts_per_page' => 4,
		'post_status'    => 'publish',
	);
	$song_query = new WP_Query( $song_args );
	$has_songs  = $song_query->have_posts();

	if ( $show_live || $has_songs ) :
		?>
		<!-- Live & Lineup Section -->
		<section class="live-section">
			<div class="stations-header">
				<div class="box-title">
					<span class="subtitle"><?php esc_html_e( 'ON AIR NOW', 'avava' ); ?></span>
					<h2 class="title"><?php esc_html_e( 'LIVE ON WAVE', 'avava' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( home_url( '/stations/' ) ); ?>" class="view-all-link">
					<?php esc_html_e( 'VIEW ALL STATIONS', 'avava' ); ?>
					<i class="fa-solid fa-arrow-right-long"></i>
				</a>
			</div>

			<div class="stations-grid two-cards<?php echo ! $show_live ? ' no-live-card' : ''; ?>">
				<!-- Live Stream Card -->
				<?php if ( $show_live ) : ?>
				<div class="station-card live-card-wrap<?php echo empty( $live_img ) ? ' no-live-image' : ''; ?>">
					<?php if ( ! empty( $live_embed ) ) : ?>
						<div class="live-embed-container" style="width: 100%; height: 100%; min-height: 200px; display: flex; align-items: center; justify-content: center;">
							<?php
							$allowed_html = array(
								'iframe' => array(
									'src'             => true,
									'width'           => true,
									'height'          => true,
									'frameborder'     => true,
									'scrolling'       => true,
									'allow'           => true,
									'style'           => true,
									'class'           => true,
									'id'              => true,
									'allowfullscreen' => true,
								),
								'script' => array(
									'src'   => true,
									'type'  => true,
									'async' => true,
									'defer' => true,
								),
							);
							echo wp_kses( $live_embed, $allowed_html );
							?>
						</div>
					<?php else : ?>
						<?php if ( ! empty( $live_img ) ) : ?>
						<div class="live-left">
							<img class="live-img" src="<?php echo esc_url( $live_img ); ?>" alt="<?php echo esc_attr( $live_name ); ?>" />
						</div>
						<?php endif; ?>
						<div class="live-info">
							<div class="live-badge"><span class="dot"></span> <?php esc_html_e( 'LIVE', 'avava' ); ?></div>
							<div class="track-info">
								<h3><?php echo esc_html( $live_name ); ?></h3>
								<p><?php echo esc_html( $live_tagline ); ?></p>
							</div>
							<div class="play-wave-wrapper">
								<button class="card-play-btn" data-stream-url="<?php echo esc_url( $live_url ); ?>" data-station-id="live">
									<i class="fa-solid fa-play"></i>
								</button>
								<div class="waveforms">
									<i class="custom-waveform-lines live-waveform"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
									<i class="custom-waveform-lines live-waveform"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
									<i class="custom-waveform-lines live-waveform"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
									<div class="css-waveform">
										<span></span><span></span><span></span><span></span><span></span>
									</div>
								</div>
							</div>
							<div class="live-time"><?php echo esc_html( $live_time ); ?></div>
						</div>
					<?php endif; ?>
				</div>
				<?php endif; ?>

				<!-- Popular Music Playlist Card -->
				<div class="station-card schedule-card popular-songs-card">
					<div class="schedule-header">
						<h3><i class="fa-solid fa-music"></i> <?php esc_html_e( 'Popular Music', 'avava' ); ?></h3>
						<a href="<?php echo esc_url( home_url( '/stations/' ) ); ?>"><?php esc_html_e( 'All popular songs', 'avava' ); ?> <i class="fa-solid fa-arrow-right"></i></a>
					</div>
					<div class="popular-songs-table-container">
						<table class="popular-songs-table">
							<thead>
								<tr>
									<th class="col-index">#</th>
									<th class="col-title"><?php esc_html_e( 'TITLE', 'avava' ); ?></th>
									<th class="col-artist"><?php esc_html_e( 'ARTIST', 'avava' ); ?></th>
									<th class="col-genre"><?php esc_html_e( 'GENRE', 'avava' ); ?></th>
									<th class="col-duration"><?php esc_html_e( 'DURATION', 'avava' ); ?></th>
									<th class="col-plays"><?php esc_html_e( 'PLAYS', 'avava' ); ?></th>
									<th class="col-play"></th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ( $song_query->have_posts() ) :
									$idx = 1;
									while ( $song_query->have_posts() ) :
										$song_query->the_post();
										$song_id   = get_the_ID();
										$artist    = get_post_meta( $song_id, 'song_artist', true );
										$genre     = get_post_meta( $song_id, 'song_genre', true );
										$duration  = get_post_meta( $song_id, 'song_duration', true );
										$plays     = get_post_meta( $song_id, 'song_plays', true );
										$stream_url = get_post_meta( $song_id, 'song_url', true );
										$avatar_url = get_the_post_thumbnail_url( $song_id, 'thumbnail' );

										if ( '' === $plays ) {
											$plays = 0;
										}

										if ( empty( $avatar_url ) ) {
											$avatar_url = get_template_directory_uri() . '/images/jazz.png';
										}
										?>
										<tr class="song-item" data-song-id="<?php echo esc_attr( $song_id ); ?>">
											<td class="col-index"><?php echo esc_html( $idx ); ?></td>
											<td class="col-title">
												<div class="song-title-wrap">
													<img class="song-avatar" src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
													<span class="song-title-text"><?php the_title(); ?></span>
												</div>
											</td>
											<td class="col-artist"><?php echo esc_html( $artist ); ?></td>
											<td class="col-genre">
												<?php if ( ! empty( $genre ) ) : ?>
													<span class="genre-badge"><?php echo esc_html( $genre ); ?></span>
												<?php endif; ?>
											</td>
											<td class="col-duration"><?php echo esc_html( $duration ); ?></td>
											<td class="col-plays">
												<span class="song-plays-count"><?php echo esc_html( number_format( intval( $plays ) ) ); ?></span>
											</td>
											<td class="col-play">
												<button class="card-play-btn song-play-btn" data-stream-url="<?php echo esc_url( $stream_url ); ?>" data-station-id="song-<?php echo esc_attr( $song_id ); ?>">
													<i class="fa-solid fa-play"></i> <span class="play-text">PLAY</span>
												</button>
											</td>
										</tr>
										<?php
										$idx++;
									endwhile;
									wp_reset_postdata();
								else :
									?>
									<tr class="no-songs-row">
										<td colspan="7" style="text-align: center; padding: 40px 0; color: #b0b0b0; font-size: 16px;">
											<?php esc_html_e( 'No popular songs found. Please add popular songs in the WordPress dashboard.', 'avava' ); ?>
										</td>
									</tr>
									<?php
								endif;
								?>
							</tbody>
						</table>
					</div>
					
					<!-- Pagination -->
					<?php
					$song_count_query = new WP_Query( array(
						'post_type'      => 'popular_song',
						'post_status'    => 'publish',
						'posts_per_page' => -1,
					) );
					$total_songs = $song_count_query->post_count;
					$total_pages = ceil( $total_songs / 4 );
					
					if ( $total_pages > 1 ) :
						?>
						<div class="popular-songs-pagination" data-total-pages="<?php echo esc_attr( $total_pages ); ?>" data-current-page="1">
							<button class="page-btn prev-page disabled" disabled><i class="fa-solid fa-angle-left"></i></button>
							<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
								<button class="page-btn page-num <?php echo ( 1 === $i ) ? 'current' : ''; ?>" data-page="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></button>
							<?php endfor; ?>
							<button class="page-btn next-page"><i class="fa-solid fa-angle-right"></i></button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	else :
		?>
		<!-- Live & Lineup Placeholder -->
		<section class="live-section placeholder-section" style="padding: 40px 20px; text-align: center; background: rgba(0,0,0,0.03); border: 2px dashed #ccc; border-radius: 8px; margin: 20px 0;">
			<h3 style="margin-bottom: 10px; color: #666;"><?php esc_html_e( 'AVAVA Live & Lineup', 'avava' ); ?></h3>
			<p style="color: #888; font-size: 14px; margin-bottom: 15px;">
				<?php esc_html_e( 'To display the live stream and popular songs, configure your Live Stream URL in the Customizer and add some Popular Song posts.', 'avava' ); ?>
			</p>
			<div style="display: flex; gap: 10px; justify-content: center;">
				<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=avava_live_section' ) ); ?>" class="button button-secondary" style="border: 1px solid #999; color: #333; padding: 6px 16px; text-decoration: none; border-radius: 4px; display: inline-block; font-size: 14px;">
					<?php esc_html_e( 'Configure Live Stream', 'avava' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=popular_song' ) ); ?>" class="button button-primary" style="background: var(--wp--preset--color--primary-orange, #ec5501); border-color: var(--wp--preset--color--primary-orange, #ec5501); color: #fff; padding: 6px 16px; text-decoration: none; border-radius: 4px; display: inline-block; font-size: 14px; font-weight: bold;">
					<?php esc_html_e( 'Add Popular Song', 'avava' ); ?>
				</a>
			</div>
		</section>
		<?php
	endif;
	return ob_get_clean();
}

function avava_core_render_block_app_banner() {
	ob_start();
	$app_banner_title_1 = get_theme_mod( 'avava_app_banner_title_1', __( 'TAKE WAVE', 'avava' ) );
	$app_banner_title_2 = get_theme_mod( 'avava_app_banner_title_2', __( 'everywhere', 'avava' ) );
	$app_banner_desc    = get_theme_mod( 'avava_app_banner_desc', __( "Stream your favorite live shows, exclusive DJ sets, and top hits 24/7.", 'avava' ) );
	$appstore_url       = get_theme_mod( 'avava_app_banner_appstore_url', '#' );
	$googleplay_url     = get_theme_mod( 'avava_app_banner_googleplay_url', '#' );
	
	$section_class = 'app-banner-section';
	$template_slug = get_page_template_slug();
	if ( is_page_template( 'template-stations.php' ) || ( $template_slug && strpos( $template_slug, 'stations' ) !== false ) ) {
		$section_class = 'app-station-banner-section';
	}
	?>
	<!-- Mobile App Banner Section -->
	<section class="<?php echo esc_attr( $section_class ); ?>">
		<div class="app-banner">
			<div class="banner-text">
				<h2><?php echo esc_html( $app_banner_title_1 ); ?></h2>
				<div class="title-with-apps">
					<h2 class="script-title"><?php echo esc_html( $app_banner_title_2 ); ?></h2>
					<div class="banner-apps">
						<?php if ( ! empty( $appstore_url ) ) : ?>
							<a href="<?php echo esc_url( $appstore_url ); ?>" class="app-btn-apple">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/images/app-store.svg' ); ?>" alt="<?php esc_attr_e( 'Download on the App Store', 'avava' ); ?>">
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $googleplay_url ) ) : ?>
							<a href="<?php echo esc_url( $googleplay_url ); ?>" class="app-btn-google">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/images/google-play.svg' ); ?>" alt="<?php esc_attr_e( 'Get it on Google Play', 'avava' ); ?>">
							</a>
						<?php endif; ?>
					</div>
				</div>
				<p><?php echo esc_html( $app_banner_desc ); ?></p>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_footer_logo_socials() {
	ob_start();
	$logo_title    = get_theme_mod( 'avava_logo_title', __( 'AVAVA', 'avava' ) );
	$logo_subtitle = get_theme_mod( 'avava_logo_subtitle', __( 'RADIO ONLINE', 'avava' ) );
	$footer_tagline = get_theme_mod( 'avava_footer_tagline', __( 'Live. Loud. Real.<br>Your sound. Your wave.', 'avava' ) );
	$fb_url        = get_theme_mod( 'avava_footer_fb_url', '#' );
	$ig_url        = get_theme_mod( 'avava_footer_ig_url', '#' );
	$tt_url        = get_theme_mod( 'avava_footer_tt_url', '#' );
	$yt_url        = get_theme_mod( 'avava_footer_yt_url', '#' );
	?>
	<div class="footer-col footer-col-logo">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
				<div class="logo-subtitle"><?php echo esc_html( $logo_subtitle ); ?></div>
				<i class="custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
				<div class="logo-title"><?php echo esc_html( $logo_title ); ?></div>
			</a>
		<?php endif; ?>
		<p class="footer-tagline"><?php echo wp_kses_post( $footer_tagline ); ?></p>
		<div class="social-icons">
			<?php if ( ! empty( $fb_url ) ) : ?>
				<a href="<?php echo esc_url( $fb_url ); ?>" class="social-btn fb-icon"><svg viewBox="0 0 320 512" width="20" height="20" fill="currentColor"><path d="M279.1 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.4 0 225.4 0c-73.22 0-121.1 44.38-121.1 124.7v70.62H22.89V288h81.39v224h100.2V288z" /></svg></a>
			<?php endif; ?>
			<?php if ( ! empty( $ig_url ) ) : ?>
				<a href="<?php echo esc_url( $ig_url ); ?>" class="social-btn ig-icon"><svg viewBox="0 0 448 512" width="20" height="20" fill="currentColor"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" /></svg></a>
			<?php endif; ?>
			<?php if ( ! empty( $tt_url ) ) : ?>
				<a href="<?php echo esc_url( $tt_url ); ?>" class="social-btn tt-icon"><svg viewBox="0 0 512 512" width="20" height="20" fill="currentColor"><path d="M459.4 151.7c.3 4.5 .3 9.1 .3 13.6 0 138.7-105.6 298.6-298.6 298.6-59.5 0-114.7-17.2-161.1-47.1 8.4 1 16.6 1.3 25.3 1.3 49.1 0 94.2-16.6 130.3-44.8-46.1-1-84.8-31.2-98.1-72.8 6.5 1 13 1.6 19.8 1.6 9.4 0 18.8-1.3 27.6-3.6-48.1-9.7-84.1-52-84.1-103v-1.3c14 7.8 30.2 12.7 47.4 13.3-28.3-18.8-46.8-51-46.8-87.4 0-19.5 5.2-37.4 14.3-53 51.7 63.7 129.3 105.3 216.4 109.8-1.6-7.8-2.6-15.9-2.6-24 0-57.8 46.8-104.9 104.9-104.9 30.2 0 57.5 12.7 76.7 33.1 23.7-4.5 46.5-13.3 66.6-25.3-7.8 24.4-24.4 44.8-46.1 57.8 21.1-2.3 41.6-8.1 60.4-16.2-14.3 20.8-32.2 39.3-52.6 54.3z" /></svg></a>
			<?php endif; ?>
			<?php if ( ! empty( $yt_url ) ) : ?>
				<a href="<?php echo esc_url( $yt_url ); ?>" class="social-btn yt-icon"><svg viewBox="0 0 576 512" width="20" height="20" fill="currentColor"><path d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z" /></svg></a>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_footer_quick_links() {
	ob_start();
	$title = get_theme_mod( 'avava_footer_quick_links_title', __( 'QUICK LINKS', 'avava' ) );
	?>
	<div class="footer-col footer-col-links">
		<h4><?php echo esc_html( $title ); ?></h4>
		<?php if ( has_nav_menu( 'footer_quick_links' ) ) : ?>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer_quick_links',
				'container'      => false,
				'menu_class'     => '',
				'items_wrap'     => '<ul>%3$s</ul>',
				'fallback_cb'    => false,
			) );
			?>
		<?php else : ?>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'avava' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/stations/' ) ); ?>"><?php esc_html_e( 'Stations', 'avava' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'avava' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'avava' ); ?></a></li>
			</ul>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_footer_support_links() {
	ob_start();
	$title = get_theme_mod( 'avava_footer_support_title', __( 'SUPPORT', 'avava' ) );
	?>
	<div class="footer-col footer-col-support">
		<h4><?php echo esc_html( $title ); ?></h4>
		<?php if ( has_nav_menu( 'footer_support' ) ) : ?>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer_support',
				'container'      => false,
				'menu_class'     => '',
				'items_wrap'     => '<ul>%3$s</ul>',
				'fallback_cb'    => false,
			) );
			?>
		<?php else : ?>
			<ul>
				<li><a href="#"><?php esc_html_e( 'Help Center', 'avava' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'avava' ); ?></a></li>
				<li><a href="#"><?php esc_html_e( 'Privacy Policy', 'avava' ); ?></a></li>
				<li><a href="#"><?php esc_html_e( 'Terms of Use', 'avava' ); ?></a></li>
			</ul>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_newsletter_form() {
	ob_start();
	$title = get_theme_mod( 'avava_footer_newsletter_title', __( 'NEWSLETTER', 'avava' ) );
	$desc  = get_theme_mod( 'avava_footer_newsletter_desc', __( "There are many variations of passages of Lorem Ipsum available.", 'avava' ) );
	?>
	<div class="footer-col footer-col-newsletter">
		<h4><?php echo esc_html( $title ); ?></h4>
		<p><?php echo esc_html( $desc ); ?></p>
		<form class="newsletter-form" id="footerNewsletterForm">
			<input type="email" name="newsletter_email" id="newsletter_email" placeholder="<?php esc_attr_e( 'Enter your email', 'avava' ); ?>" required>
			<button type="submit"><?php esc_html_e( 'SUBSCRIBE', 'avava' ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_footer_bottom() {
	ob_start();
	$copyright_template = get_theme_mod( 'avava_footer_copyright', __( 'Created with <i class="fa-solid fa-heart"></i> Copyright <i class="fa-regular fa-copyright"></i> %d AVAVA. All rights Reserved.', 'avava' ) );
	?>
	<div class="footer-bottom">
		<p class="copyright-text">
			<?php echo wp_kses_post( sprintf( $copyright_template, date('Y') ) ); ?>
		</p>
		<div class="scroll-top-btn">
			<i class="fa-solid fa-circle-arrow-up"></i>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_mobile_menu() {
	ob_start();
	?>
	<!-- Mobile Dropdown Menu -->
	<div class="mobile-dropdown-menu">
		<div class="mobile-menu-close"><i class="fa-solid fa-xmark"></i></div>
		<nav class="mobile-menu-items">
			<?php
			if ( function_exists( 'avava_default_menu' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'mobile',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'fallback_cb'    => 'avava_default_menu',
					'walker'         => class_exists( 'AVAVA_Nav_Walker' ) ? new AVAVA_Nav_Walker() : null,
				) );
			}
			?>
			<?php if ( is_user_logged_in() ) : 
				$current_user = wp_get_current_user();
				$profile_url  = home_url( '/profile/' );
				$stations_url = home_url( '/my-stations/' );
				$logout_url   = wp_logout_url( home_url( '/' ) );
				?>
				<div class="menu-item mobile-user-info">
					<div class="mobile-avatar-circle">
						<?php echo get_avatar( $current_user->ID, 50 ); ?>
					</div>
					<span class="mobile-username"><?php echo esc_html( $current_user->display_name ); ?></span>
				</div>
				<div class="menu-item">
					<a href="<?php echo esc_url( $profile_url ); ?>"><?php esc_html_e( 'PROFILE', 'avava' ); ?></a>
				</div>
				<div class="menu-item">
					<a href="<?php echo esc_url( $stations_url ); ?>"><?php esc_html_e( 'MY STATIONS', 'avava' ); ?></a>
				</div>
				<div class="menu-item">
					<a href="<?php echo esc_url( $logout_url ); ?>"><?php esc_html_e( 'SIGN OUT', 'avava' ); ?></a>
				</div>
			<?php else : ?>
				<div class="menu-item auth-links">
					<a href="#" class="btn-sign-in"><?php esc_html_e( 'Sign In', 'avava' ); ?></a>
					<span class="auth-separator">/</span>
					<a href="#" class="btn-sign-up"><?php esc_html_e( 'Sign Up', 'avava' ); ?></a>
				</div>
			<?php endif; ?>
		</nav>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_auth_modals() {
	ob_start();
	?>
	<!-- Authentication Modal -->
	<div id="authModal" class="custom-modal-overlay">
		<div class="custom-modal auth-modal-box">
			<div class="auth-modal-close" id="authModalClose">
				<i class="fa-solid fa-xmark"></i>
			</div>
			
			<div class="auth-tabs">
				<button class="auth-tab-btn active" data-tab="signin"><?php esc_html_e( 'SIGN IN', 'avava' ); ?></button>
				<button class="auth-tab-btn" data-tab="signup"><?php esc_html_e( 'SIGN UP', 'avava' ); ?></button>
			</div>

			<div class="auth-tab-content active" id="tabContent-signin">
				<form id="avavaLoginForm" class="auth-form">
					<div class="form-group">
						<label for="login_user"><?php esc_html_e( 'Username or Email', 'avava' ); ?></label>
						<input type="text" name="log" id="login_user" required autocomplete="username">
					</div>
					<div class="form-group">
						<label for="login_pass"><?php esc_html_e( 'Password', 'avava' ); ?></label>
						<input type="password" name="pwd" id="login_pass" required autocomplete="current-password">
					</div>
					<div class="form-row">
						<label class="remember-me">
							<input type="checkbox" name="rememberme" value="forever" checked>
							<span><?php esc_html_e( 'Remember Me', 'avava' ); ?></span>
						</label>
					</div>
					<div class="auth-error-msg" style="display: none;"></div>
					<button type="submit" class="auth-submit-btn">
						<span><?php esc_html_e( 'LOG IN', 'avava' ); ?></span>
						<i class="fa-solid fa-spinner fa-spin" style="display: none;"></i>
					</button>
				</form>
			</div>

			<div class="auth-tab-content" id="tabContent-signup">
				<form id="avavaRegisterForm" class="auth-form">
					<div class="form-group">
						<label for="reg_user"><?php esc_html_e( 'Username', 'avava' ); ?> *</label>
						<input type="text" name="user_login" id="reg_user" required autocomplete="username">
					</div>
					<div class="form-group">
						<label for="reg_email"><?php esc_html_e( 'Email Address', 'avava' ); ?> *</label>
						<input type="email" name="user_email" id="reg_email" required autocomplete="email">
					</div>
					<div class="form-group">
						<label for="reg_name"><?php esc_html_e( 'Display Name', 'avava' ); ?></label>
						<input type="text" name="display_name" id="reg_name" autocomplete="name">
					</div>
					<div class="form-group">
						<label for="reg_pass"><?php esc_html_e( 'Password', 'avava' ); ?> *</label>
						<input type="password" name="user_password" id="reg_pass" required autocomplete="new-password">
					</div>
					<div class="form-group">
						<label for="reg_confirm"><?php esc_html_e( 'Confirm Password', 'avava' ); ?> *</label>
						<input type="password" name="confirm_password" id="reg_confirm" required autocomplete="new-password">
					</div>
					<div class="auth-error-msg" style="display: none;"></div>
					<button type="submit" class="auth-submit-btn">
						<span><?php esc_html_e( 'REGISTER', 'avava' ); ?></span>
						<i class="fa-solid fa-spinner fa-spin" style="display: none;"></i>
					</button>
				</form>
			</div>
		</div>
	</div>

	<!-- Premium Block Modal -->
	<div id="premiumBlockModal" class="custom-modal-overlay">
		<div class="custom-modal" style="max-width: 450px;">
			<div class="custom-modal-icon">
				<i class="fa-solid fa-lock"></i>
			</div>
			<h3 class="custom-modal-title"><?php esc_html_e( 'Premium Stations', 'avava' ); ?></h3>
			<p class="custom-modal-text">
				<?php esc_html_e( 'Please, only registered users have the right to listen to premium stations (98,000 stations). Please register and log in to your account to listen and search as much as you want.', 'avava' ); ?>
			</p>
			<div class="custom-modal-actions">
				<button class="modal-btn-cancel" id="premiumCloseBtn" style="border-radius: 30px;"><?php esc_html_e( 'CLOSE', 'avava' ); ?></button>
				<button class="modal-btn-confirm" id="premiumLoginBtn" style="border-radius: 30px;"><?php esc_html_e( 'SIGN IN', 'avava' ); ?></button>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_about_page_content() {
	ob_start();
	$about_img      = get_theme_mod( 'avava_about_mission_img', '' );
	$about_label    = get_theme_mod( 'avava_about_mission_label', __( 'ABOUT WAVE', 'avava' ) );
	$about_title    = get_theme_mod( 'avava_about_mission_title', __( 'Bringing People Closer<br>Through the Power of Radio.', 'avava' ) );
	$about_desc_1   = get_theme_mod( 'avava_about_mission_desc_1', __( "We believe radio connects hearts, inspires minds, and builds communities.", 'avava' ) );
	$about_desc_2   = get_theme_mod( 'avava_about_mission_desc_2', __( "Our platform brings you an unprecedented variety of live streams, podcasts, and exclusive DJ sets.", 'avava' ) );

	$team_subtitle  = get_theme_mod( 'avava_about_team_subtitle', __( 'THE TEAM', 'avava' ) );
	$team_title     = get_theme_mod( 'avava_about_team_title', __( 'MEET THE PEOPLE BEHIND WAVE', 'avava' ) );
	$team_join_text = get_theme_mod( 'avava_about_team_join_text', __( 'JOIN OUR TEAM', 'avava' ) );
	$team_join_url  = get_theme_mod( 'avava_about_team_join_url', '#' );

	if ( empty( $about_img ) ) {
		$about_img = get_template_directory_uri() . '/images/onair.png';
	}
	?>
	<!-- About Mission Box -->
	<div class="about-live-stream-box">
		<div class="about-card">
			<div class="about-img-col">
				<img src="<?php echo esc_url( $about_img ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $about_label ) ); ?>" class="about-main-img" />
			</div>
			<div class="about-mission-col">
				<span class="mission-label"><?php echo esc_html( $about_label ); ?></span>
				<h2><?php echo wp_kses_post( $about_title ); ?></h2>
				<p><?php echo esc_html( $about_desc_1 ); ?></p>
				<p><?php echo esc_html( $about_desc_2 ); ?></p>
			</div>
		</div>
	</div>

	<!-- Team Section -->
	<section class="team-section">
		<div class="stations-header">
			<div class="box-title">
				<span class="subtitle"><?php echo esc_html( $team_subtitle ); ?></span>
				<h2 class="title"><?php echo esc_html( $team_title ); ?></h2>
			</div>
			<?php if ( ! empty( $team_join_text ) ) : ?>
				<a href="<?php echo esc_url( $team_join_url ); ?>" class="view-all-link">
					<?php echo esc_html( $team_join_text ); ?>
					<i class="fa-solid fa-arrow-right-long"></i>
				</a>
			<?php endif; ?>
		</div>

		<div class="team-grid">
			<?php
			$team_query = new WP_Query( array(
				'post_type'      => 'team_member',
				'posts_per_page' => -1,
				'post_status'    => 'publish',
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			) );

			if ( $team_query->have_posts() ) :
				while ( $team_query->have_posts() ) : $team_query->the_post();
					$role     = get_post_meta( get_the_ID(), '_team_member_role', true );
					$linkedin = get_post_meta( get_the_ID(), '_team_member_linkedin', true );
					$twitter  = get_post_meta( get_the_ID(), '_team_member_twitter', true );
					$photo    = get_the_post_thumbnail_url( get_the_ID(), 'large' );
					if ( ! $photo ) {
						$photo = get_template_directory_uri() . '/images/team_george.png';
					}
					?>
					<div class="team-card">
						<div class="team-img-wrapper">
							<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
						</div>
						<div class="team-info">
							<h3><?php the_title(); ?></h3>
							<?php if ( ! empty( $role ) ) : ?>
								<span class="team-role"><?php echo esc_html( $role ); ?></span>
							<?php endif; ?>
							<?php if ( has_excerpt() ) : ?>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<?php else : ?>
								<p><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $linkedin ) || ! empty( $twitter ) ) : ?>
								<div class="team-socials">
									<?php if ( ! empty( $linkedin ) ) : ?>
										<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">
											<svg viewBox="0 0 448 512" width="14" height="14" fill="currentColor">
												<path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
											</svg>
										</a>
									<?php endif; ?>
									<?php if ( ! empty( $twitter ) ) : ?>
										<a href="<?php echo esc_url( $twitter ); ?>" target="_blank" rel="noopener noreferrer">
											<svg viewBox="0 0 512 512" width="14" height="14" fill="currentColor">
												<path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.792 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.792-2.598-15.918-2.598-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"></path>
											</svg>
										</a>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				// Fallback Members
				$fallback_members = array(
					array(
						'name'     => 'Alex Morgan',
						'role'     => 'FOUNDER & CEO',
						'bio'      => 'Passionate about radio and technology. Alex built Wave to bring the world closer through sound.',
						'image'    => '/images/team_alex_1778384857615.png',
						'linkedin' => '#',
						'twitter'  => '#',
					),
					array(
						'name'     => 'Jenna Lee',
						'role'     => 'HEAD OF CONTENT',
						'bio'      => 'Curates the best stations and content to keep your listening experience fresh and exciting.',
						'image'    => '/images/team_jenna_1778384872653.png',
						'linkedin' => '#',
						'twitter'  => '#',
					),
					array(
						'name'     => 'Marcus Green',
						'role'     => 'LEAD DEVELOPER',
						'bio'      => 'The tech behind Wave. Marcus ensures everything runs smoothly, so you can focus on the music.',
						'image'    => '/images/team_marcus_1778384887483.png',
						'linkedin' => '#',
						'twitter'  => '#',
					),
					array(
						'name'     => 'Sophia Carter',
						'role'     => 'COMMUNITY MANAGER',
						'bio'      => 'Building our community and making sure every listener feels at home at Wave.',
						'image'    => '/images/team_sophia_1778384900708.png',
						'linkedin' => '#',
						'twitter'  => '#',
					),
				);

				foreach ( $fallback_members as $member ) :
					?>
					<div class="team-card">
						<div class="team-img-wrapper">
							<img src="<?php echo esc_url( get_template_directory_uri() . $member['image'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>">
						</div>
						<div class="team-info">
							<h3><?php echo esc_html( $member['name'] ); ?></h3>
							<span class="team-role"><?php echo esc_html( $member['role'] ); ?></span>
							<p><?php echo esc_html( $member['bio'] ); ?></p>
							<div class="team-socials">
								<a href="<?php echo esc_url( $member['linkedin'] ); ?>">
									<svg viewBox="0 0 448 512" width="14" height="14" fill="currentColor"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path></svg>
								</a>
								<a href="<?php echo esc_url( $member['twitter'] ); ?>">
									<svg viewBox="0 0 512 512" width="14" height="14" fill="currentColor"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.792 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.792-2.598-15.918-2.598-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"></path></svg>
								</a>
							</div>
						</div>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</section>

	<!-- App Banner block call -->
	<?php echo avava_core_render_block_app_banner(); ?>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_contact_page_content() {
	ob_start();
	$contact_address   = get_theme_mod( 'avava_contact_address', __( '123 Wave Street, Suite 400<br>New York, NY 10001', 'avava' ) );
	$contact_phone     = get_theme_mod( 'avava_contact_phone', __( '+1 (555) 123-4567<br>Mon-Fri 9am-6pm EST', 'avava' ) );
	$contact_email     = get_theme_mod( 'avava_contact_email', __( 'hello@waveradio.com<br>support@waveradio.com', 'avava' ) );
	$contact_map       = get_theme_mod( 'avava_contact_map_iframe', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343004!2d-74.00425878459418!3d40.73966567932881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sus!4v1621234567890!5m2!1sen!2sus" width="100%" height="250" allowfullscreen="" loading="lazy"></iframe>' );
	$form_shortcode    = get_theme_mod( 'avava_contact_form_shortcode', '' );
	?>
	<!-- Contact Page Section -->
	<section class="contact-page-section">
		<div class="contact-container">
			<div class="contact-info-col">
				<div class="contact-card info-card">
					<h3><?php esc_html_e( 'Contact Information', 'avava' ); ?></h3>
					<p><?php esc_html_e( 'Have questions or want to learn more? Reach out to us using the details below or fill out the form.', 'avava' ); ?></p>
					<ul class="info-list">
						<?php if ( ! empty( $contact_address ) ) : ?>
							<li>
								<div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
								<div class="info-text"><?php echo wp_kses_post( $contact_address ); ?></div>
							</li>
						<?php endif; ?>
						<?php if ( ! empty( $contact_phone ) ) : ?>
							<li>
								<div class="info-icon"><i class="fa-solid fa-phone"></i></div>
								<div class="info-text"><?php echo wp_kses_post( $contact_phone ); ?></div>
							</li>
						<?php endif; ?>
						<?php if ( ! empty( $contact_email ) ) : ?>
							<li>
								<div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
								<div class="info-text"><?php echo wp_kses_post( $contact_email ); ?></div>
							</li>
						<?php endif; ?>
					</ul>
					<?php if ( ! empty( $contact_map ) && function_exists( 'avava_fse_sanitize_embed_code' ) ) : ?>
						<div class="contact-map">
							<?php echo avava_fse_sanitize_embed_code( $contact_map ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			
			<div class="contact-form-col">
				<div class="contact-card form-card">
					<h3><?php esc_html_e( 'Send us a Message', 'avava' ); ?></h3>
					<?php if ( ! empty( $form_shortcode ) ) : ?>
						<?php echo do_shortcode( $form_shortcode ); ?>
					<?php else : ?>
						<form class="contact-form" id="contactForm">
							<?php wp_nonce_field( 'avava_send_contact_message', 'avava_contact_nonce_field' ); ?>
							<div class="form-row">
								<div class="form-group">
									<label for="contact_name"><?php esc_html_e( 'Your Name', 'avava' ); ?></label>
									<input type="text" name="contact_name" id="contact_name" placeholder="<?php esc_attr_e( 'John Doe', 'avava' ); ?>" required>
								</div>
								<div class="form-group">
									<label for="contact_email"><?php esc_html_e( 'Your Email', 'avava' ); ?></label>
									<input type="email" name="contact_email" id="contact_email" placeholder="<?php esc_attr_e( 'john@example.com', 'avava' ); ?>" required>
								</div>
							</div>
							<div class="form-group">
								<label for="contact_subject"><?php esc_html_e( 'Subject', 'avava' ); ?></label>
								<input type="text" name="contact_subject" id="contact_subject" placeholder="<?php esc_attr_e( 'How can we help?', 'avava' ); ?>" required>
							</div>
							<div class="form-group">
								<label for="contact_message"><?php esc_html_e( 'Your Message', 'avava' ); ?></label>
								<textarea name="contact_message" id="contact_message" placeholder="<?php esc_attr_e( 'Write your message here...', 'avava' ); ?>" rows="6" required></textarea>
							</div>
							<button type="submit" class="submit-comment-btn" id="contactSubmitBtn">
								<span class="btn-text"><?php esc_html_e( 'SEND MESSAGE', 'avava' ); ?></span>
								<i class="fa-solid fa-paper-plane"></i>
							</button>
							<div class="contact-form-response" id="contactFormResponse"></div>
						</form>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( empty( $form_shortcode ) ) : ?>
		<script>
		jQuery(document).ready(function($) {
			$('#contactForm').on('submit', function(e) {
				e.preventDefault();
				var $form = $(this);
				var $submitBtn = $('#contactSubmitBtn');
				var $btnText = $submitBtn.find('.btn-text');
				var $responseDiv = $('#contactFormResponse');
				
				$responseDiv.removeClass('success error').hide().text('');
				
				var formData = {
					action: 'avava_send_contact_message',
					nonce: $('#avava_contact_nonce_field').val(),
					name: $('#contact_name').val(),
					email: $('#contact_email').val(),
					subject: $('#contact_subject').val(),
					message: $('#contact_message').val()
				};
				
				$form.find('input, textarea').prop('disabled', true);
				$submitBtn.prop('disabled', true);
				$btnText.text('Sending...');
				
				$.ajax({
					url: avavaSettings.ajaxUrl,
					type: 'POST',
					data: formData,
					success: function(response) {
						if (response.success) {
							$responseDiv.addClass('success').text(response.data.message).fadeIn();
							$form.find('input, textarea').val('');
						} else {
							$responseDiv.addClass('error').text(response.data.message).fadeIn();
						}
					},
					error: function() {
						$responseDiv.addClass('error').text('An unexpected error occurred. Please try again.').fadeIn();
					},
					complete: function() {
						$form.find('input, textarea').prop('disabled', false);
						$submitBtn.prop('disabled', false);
						$btnText.text('SEND MESSAGE');
					}
				});
			});
		});
		</script>
	<?php endif; ?>

	<!-- App Banner block call -->
	<?php echo avava_core_render_block_app_banner(); ?>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_stations_search_list() {
	ob_start();
	?>
	<!-- Search Section -->
	<section class="search-section">
		<div class="stations-header">
			<div class="box-title">
				<span class="subtitle"><?php esc_html_e( 'SEARCH', 'avava' ); ?></span>
				<h2 class="title"><?php esc_html_e( 'FIND YOUR STATION', 'avava' ); ?></h2>
			</div>
			<div class="search-source-toggle">
				<label class="search-source-label">
					<input type="radio" name="frontendSearchSource" value="free" checked>
					<span><?php esc_html_e( 'Free', 'avava' ); ?></span>
				</label>
				<label class="search-source-label">
					<input type="radio" name="frontendSearchSource" value="premium">
					<span><?php esc_html_e( 'Premium', 'avava' ); ?></span>
				</label>
			</div>
		</div>
		<div class="stations-search-container">
			<div class="stations-search-wrapper">
				<form class="stations-search-form" id="stationsSearchForm">
					<input type="text" name="stationsSearchInput" id="stationsSearchInput"
						placeholder="<?php esc_attr_e( 'Enter a genre (e.g. Chill, Rock, Hip Hop...)', 'avava' ); ?>" required autocomplete="off">
					<button type="button" class="stations-clear-btn" id="stationsClearBtn" style="display: none;">
						<i class="fa-solid fa-xmark"></i>
					</button>
					<button type="submit" class="stations-search-btn" id="stationsSearchBtn">
						<i class="fa-solid fa-magnifying-glass"></i>
					</button>
				</form>
				<div class="search-dropdown-menu" id="searchDropdownMenu"></div>
			</div>
			<p class="search-hint"><?php esc_html_e( 'Add one or more genres to discover stations you\'ll love.', 'avava' ); ?></p>
		</div>
	</section>

	<!-- Selected Stations Section -->
	<section class="stations-page-section">
		<div class="stations-header">
			<div class="box-title">
				<h2 class="title"><?php esc_html_e( 'YOUR SELECTED STATIONS', 'avava' ); ?></h2>
			</div>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a href="#" class="clear-all-btn">
					<?php esc_html_e( 'CLEAR ALL', 'avava' ); ?> <i class="fa-solid fa-trash-can"></i>
				</a>
			<?php endif; ?>
		</div>

		<div class="stations-page-grid">
			<?php
			$stations = avava_core_get_stations();
			if ( ! empty( $stations ) ) :
				$idx = 1;
				foreach ( $stations as $station ) :
					$station_id = isset( $station['id'] ) ? $station['id'] : '';
					?>
					<div class="stations-page-card" id="station-card-<?php echo esc_attr( $idx ); ?>" data-station-id="<?php echo esc_attr( $station_id ); ?>">
						<?php if ( current_user_can( 'manage_options' ) ) : ?>
							<a href="#" class="close-sp-card"><i class="fa-solid fa-circle-xmark"></i></a>
						<?php endif; ?>
						<div class="sp-card-text">
							<h3><?php echo esc_html( $station['name'] ); ?></h3>
							<p><?php echo esc_html( $station['tagline'] ); ?></p>
						</div>
						<div class="sp-card-stats">
							<button class="sp-card-play-btn" data-stream-url="<?php echo esc_url( $station['url'] ); ?>" data-station-id="<?php echo esc_attr( $station_id ); ?>">
								<i class="fa-solid fa-play"></i>
							</button>
							<div class="sp-listening-info">
								<span class="sp-listening-count" data-station-id="<?php echo esc_attr( $station_id ); ?>">
									<?php
									$listeners = ! empty( $station_id ) ? avava_core_get_active_listeners( $station_id ) : 0;
									echo esc_html( $listeners . ' LISTENING' );
									?>
								</span>
								<i class="sp-waveform-icon custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
								<div class="css-waveform">
									<span></span><span></span><span></span><span></span><span></span>
								</div>
							</div>
						</div>
						<img class="sp-station-img" src="<?php echo esc_url( $station['image'] ); ?>" alt="<?php echo esc_attr( $station['name'] ); ?>" />
					</div>
					<?php
					$idx++;
				endforeach;
			else :
				echo '<p class="no-stations">' . esc_html__( 'No stations found. Add some in the dashboard!', 'avava' ) . '</p>';
			endif;
			?>
		</div>
	</section>

	<!-- Clear All Modal -->
	<div id="clearAllModal" class="custom-modal-overlay">
		<div class="custom-modal">
			<div class="custom-modal-icon">
				<i class="fa-sharp fa-solid fa-circle-exclamation"></i>
			</div>
			<h3 class="custom-modal-title"><?php esc_html_e( 'Clear All Stations', 'avava' ); ?></h3>
			<p class="custom-modal-text"><?php esc_html_e( 'Are you sure you want to remove all your selected stations? This action cannot be undone.', 'avava' ); ?></p>
			<div class="custom-modal-actions">
				<button class="modal-btn-cancel"><?php esc_html_e( 'CANCEL', 'avava' ); ?></button>
				<button class="modal-btn-confirm"><?php esc_html_e( 'YES, CLEAR ALL', 'avava' ); ?></button>
			</div>
		</div>
	</div>

	<!-- App Banner block call -->
	<?php echo avava_core_render_block_app_banner(); ?>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_my_stations_list() {
	ob_start();
	if ( is_user_logged_in() ) :
		?>
		<!-- Search Section -->
		<section class="search-section">
			<div class="stations-header">
				<div class="box-title">
					<span class="subtitle"><?php esc_html_e( 'SEARCH', 'avava' ); ?></span>
					<h2 class="title"><?php esc_html_e( 'FIND YOUR STATION', 'avava' ); ?></h2>
				</div>
				<div class="search-source-toggle">
					<label class="search-source-label">
						<input type="radio" name="frontendSearchSource" value="free" checked>
						<span><?php esc_html_e( 'Free', 'avava' ); ?></span>
					</label>
					<label class="search-source-label">
						<input type="radio" name="frontendSearchSource" value="premium">
						<span><?php esc_html_e( 'Premium', 'avava' ); ?></span>
					</label>
				</div>
			</div>
			<div class="stations-search-container">
				<div class="stations-search-wrapper">
					<form class="stations-search-form" id="stationsSearchForm">
						<input type="text" name="stationsSearchInput" id="stationsSearchInput"
							placeholder="<?php esc_attr_e( 'Enter a genre (e.g. Chill, Rock, Hip Hop...)', 'avava' ); ?>" required autocomplete="off">
						<button type="button" class="stations-clear-btn" id="stationsClearBtn" style="display: none;">
							<i class="fa-solid fa-xmark"></i>
						</button>
						<button type="submit" class="stations-search-btn" id="stationsSearchBtn">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
						<button type="button" class="stations-save-btn" id="stationsSaveBtn" style="display: none;">
							<i class="fa-solid fa-heart"></i> <?php esc_html_e( 'SAVE STATION', 'avava' ); ?>
						</button>
					</form>
					<div class="search-dropdown-menu" id="searchDropdownMenu"></div>
				</div>
				<p class="search-hint"><?php esc_html_e( 'Add one or more genres to discover stations you\'ll love.', 'avava' ); ?></p>
			</div>
		</section>

		<!-- Selected Stations Section -->
		<section class="stations-page-section">
			<div class="stations-header">
				<div class="box-title">
					<h2 class="title"><?php esc_html_e( 'YOUR SELECTED STATIONS', 'avava' ); ?></h2>
				</div>
				<a href="#" class="clear-all-btn">
					<?php esc_html_e( 'CLEAR ALL', 'avava' ); ?> <i class="fa-solid fa-trash-can"></i>
				</a>
			</div>

			<div class="stations-page-grid">
				<?php
				$user_id = get_current_user_id();
				$stations = get_user_meta( $user_id, 'avava_my_stations', true );
				if ( ! is_array( $stations ) ) {
					$stations = array();
				}
				if ( ! empty( $stations ) ) :
					$idx = 1;
					foreach ( $stations as $station ) :
						$station_id = isset( $station['id'] ) ? $station['id'] : '';
						?>
						<div class="stations-page-card" id="station-card-<?php echo esc_attr( $idx ); ?>" data-station-id="<?php echo esc_attr( $station_id ); ?>">
							<a href="#" class="close-sp-card" data-station-id="<?php echo esc_attr( $station_id ); ?>"><i class="fa-solid fa-circle-xmark"></i></a>
							<div class="sp-card-text">
								<h3><?php echo esc_html( $station['name'] ); ?></h3>
								<p><?php echo esc_html( $station['tagline'] ); ?></p>
							</div>
							<div class="sp-card-stats">
								<button class="sp-card-play-btn" data-stream-url="<?php echo esc_url( $station['url'] ); ?>" data-station-id="<?php echo esc_attr( $station_id ); ?>">
									<i class="fa-solid fa-play"></i>
								</button>
								<div class="sp-listening-info">
									<span class="sp-listening-count">
										<?php esc_html_e( 'LISTENING', 'avava' ); ?>
									</span>
									<i class="sp-waveform-icon custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
									<div class="css-waveform">
										<span></span><span></span><span></span><span></span><span></span>
									</div>
								</div>
							</div>
							<img class="sp-station-img" src="<?php echo esc_url( $station['image'] ? $station['image'] : get_template_directory_uri() . '/images/speak-radio.png' ); ?>" alt="<?php echo esc_attr( $station['name'] ); ?>" onerror="this.onerror=null; this.src='<?php echo esc_url( get_template_directory_uri() . '/images/speak-radio.png' ); ?>'" />
						</div>
						<?php
						$idx++;
					endforeach;
				else :
					echo '<p class="no-stations">' . esc_html__( 'No favorite stations saved yet. Find and save your favorite stations using the search bar above!', 'avava' ) . '</p>';
				endif;
				?>
			</div>
		</section>

		<!-- Clear All Modal -->
		<div id="clearAllModal" class="custom-modal-overlay">
			<div class="custom-modal">
				<div class="custom-modal-icon">
					<i class="fa-sharp fa-solid fa-circle-exclamation"></i>
				</div>
				<h3 class="custom-modal-title"><?php esc_html_e( 'Clear All Stations', 'avava' ); ?></h3>
				<p class="custom-modal-text"><?php esc_html_e( 'Are you sure you want to remove all your selected stations? This action cannot be undone.', 'avava' ); ?></p>
				<div class="custom-modal-actions">
					<button class="modal-btn-cancel"><?php esc_html_e( 'CANCEL', 'avava' ); ?></button>
					<button class="modal-btn-confirm"><?php esc_html_e( 'YES, CLEAR ALL', 'avava' ); ?></button>
				</div>
			</div>
		</div>
	<?php else : ?>
		<section class="page-section" style="padding: 60px 0; max-width: 100%; min-height: 50vh;">
			<div class="stations-header" style="margin-bottom: 10px;">
				<div class="box-title">
					<span class="subtitle"><?php esc_html_e( 'ACCESS DENIED', 'avava' ); ?></span>
					<h2 class="title"><?php esc_html_e( 'SIGN IN REQUIRED', 'avava' ); ?></h2>
				</div>
			</div>

			<div class="profile-card" style="text-align: center; padding: 60px 40px;">
				<div class="custom-modal-icon" style="margin-bottom: 30px;">
					<i class="fa-solid fa-user-lock"></i>
				</div>
				<p style="font-family: 'Roboto', sans-serif; font-size: 18px; color: #666; margin-bottom: 30px;">
					<?php esc_html_e( 'You must be logged in to view this page. Please sign in or create an account to access your stations.', 'avava' ); ?>
				</p>
				<button id="triggerProfileLogin" class="auth-submit-btn" style="display: inline-flex; margin: 0 auto;">
					<?php esc_html_e( 'Sign In to Your Account', 'avava' ); ?>
				</button>
			</div>
		</section>
	<?php endif; ?>

	<!-- App Banner block call -->
	<?php echo avava_core_render_block_app_banner(); ?>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_user_profile() {
	ob_start();
	if ( is_user_logged_in() ) : 
		$current_user = wp_get_current_user();
		$registered_date = date_i18n( get_option( 'date_format' ), strtotime( $current_user->user_registered ) );
		$user_roles = $current_user->roles;
		$role_name = ! empty( $user_roles ) ? ucfirst( $user_roles[0] ) : __( 'Subscriber', 'avava' );
		?>
		<div class="profile-block-wrapper" style="padding-top: 0px; padding-bottom: 40px; min-height: 50vh;">
			<div class="stations-header" style="margin-bottom: 10px;">
			<div class="box-title">
				<span class="subtitle"><?php esc_html_e( 'ACCOUNT', 'avava' ); ?></span>
				<h2 class="title"><?php esc_html_e( 'YOUR PROFILE', 'avava' ); ?></h2>
			</div>
		</div>

		<div class="profile-grid-container">
			<!-- Left Card: User Info & Avatar Upload -->
			<div class="profile-card">
				<form id="avavaAvatarForm" class="profile-avatar-form" enctype="multipart/form-data">
					<div class="profile-card-header profile-left-header">
						<div class="profile-avatar-wrapper">
							<div class="profile-avatar">
								<?php echo get_avatar( $current_user->ID, 120 ); ?>
							</div>
							<div class="avatar-upload-btn-wrapper">
								<label for="avatar_file" class="avatar-upload-label">
									<i class="fa-solid fa-camera"></i> <?php esc_html_e( 'Upload Photo', 'avava' ); ?>
								</label>
								<input type="file" name="avatar_file" id="avatar_file" accept="image/*" style="display: none;">
							</div>
						</div>
						<div class="profile-info-summary">
							<h3><?php echo esc_html( $current_user->display_name ); ?></h3>
							<span class="profile-role"><?php echo esc_html( $role_name ); ?></span>
						</div>
					</div>

					<div class="profile-details-grid profile-left-details">
						<div class="profile-detail-item">
							<label><?php esc_html_e( 'Username', 'avava' ); ?></label>
							<input type="text" value="<?php echo esc_attr( $current_user->user_login ); ?>" disabled class="profile-disabled-input">
						</div>
						<div class="profile-detail-item">
							<label for="left_email"><?php esc_html_e( 'Email Address', 'avava' ); ?></label>
							<input type="email" name="user_email" id="left_email" value="<?php echo esc_attr( $current_user->user_email ); ?>" required class="profile-text-input">
						</div>
						<div class="profile-detail-item">
							<label><?php esc_html_e( 'Member Since', 'avava' ); ?></label>
							<span class="profile-member-date"><?php echo esc_html( $registered_date ); ?></span>
						</div>
					</div>

					<div class="avatar-error-msg auth-error-msg" style="display: none; margin-bottom: 15px;"></div>
					<div class="avatar-success-msg" style="display: none; margin-bottom: 15px; color: #2ecc71; font-family: 'Roboto', sans-serif; font-size: 14px; font-weight: 500;"></div>

					<button type="submit" class="profile-submit-btn profile-left-submit" style="width: 100%; justify-content: center; display: flex; align-items: center; gap: 10px;">
						<span><?php esc_html_e( 'Save Changes', 'avava' ); ?></span>
						<i class="fa-solid fa-spinner fa-spin" style="display: none;"></i>
					</button>
				</form>
			</div>

			<!-- Right Card: Edit Profile Settings -->
			<div class="profile-card profile-right-card">
				<h3 class="profile-right-title"><?php esc_html_e( 'Edit Profile Settings', 'avava' ); ?></h3>
				<form id="avavaProfileForm" class="profile-settings-form">
					<div class="profile-form-fields-grid">
						<div class="form-group">
							<label for="prof_display_name"><?php esc_html_e( 'Display Name', 'avava' ); ?></label>
							<input type="text" name="display_name" id="prof_display_name" value="<?php echo esc_attr( $current_user->display_name ); ?>" required>
						</div>

						<div class="form-group">
							<label for="prof_email"><?php esc_html_e( 'Email Address', 'avava' ); ?></label>
							<input type="email" name="user_email" id="prof_email" value="<?php echo esc_attr( $current_user->user_email ); ?>" required>
						</div>

						<div class="form-group">
							<label for="prof_pass"><?php esc_html_e( 'New Password (leave blank to keep current)', 'avava' ); ?></label>
							<input type="password" name="user_password" id="prof_pass" autocomplete="new-password">
						</div>

						<div class="form-group">
							<label for="prof_confirm"><?php esc_html_e( 'Confirm New Password', 'avava' ); ?></label>
							<input type="password" name="confirm_password" id="prof_confirm" autocomplete="new-password">
						</div>
					</div>

					<div class="profile-error-msg auth-error-msg" style="display: none; grid-column: 1 / -1; margin-top: 10px;"></div>
					<div class="profile-success-msg" style="display: none; grid-column: 1 / -1; margin-top: 10px; color: #2ecc71; font-family: 'Roboto', sans-serif; font-size: 14px; font-weight: 500;"></div>

					<button type="submit" class="profile-submit-btn profile-right-submit" style="width: 100%; justify-content: center; display: flex; align-items: center; gap: 10px; margin-top: 10px;">
						<span><?php esc_html_e( 'Save Changes', 'avava' ); ?></span>
						<i class="fa-solid fa-spinner fa-spin" style="display: none;"></i>
					</button>
				</form>
			</div>
		</div>
		</div>

	<?php else : ?>
		
		<div class="stations-header" style="margin-bottom: 40px;">
			<div class="box-title">
				<span class="subtitle"><?php esc_html_e( 'ACCESS DENIED', 'avava' ); ?></span>
				<h2 class="title"><?php esc_html_e( 'SIGN IN REQUIRED', 'avava' ); ?></h2>
			</div>
		</div>

		<div class="profile-card" style="text-align: center; padding: 60px 40px;">
			<div class="custom-modal-icon" style="margin-bottom: 30px;">
				<i class="fa-solid fa-user-lock"></i>
			</div>
			<p style="font-family: 'Roboto', sans-serif; font-size: 18px; color: #666; margin-bottom: 30px;">
				<?php esc_html_e( 'You must be logged in to view this page. Please sign in or create an account to access your profile.', 'avava' ); ?>
			</p>
			<button id="triggerProfileLogin" class="auth-submit-btn" style="display: inline-flex; margin: 0 auto;">
				<?php esc_html_e( 'Sign In to Your Account', 'avava' ); ?>
			</button>
		</div>

	<?php endif;
	return ob_get_clean();
}

function avava_core_render_block_post_meta() {
	ob_start();
	?>
	<div class="post-meta-header" style="margin-bottom: 20px; color: var(--border-grey); font-size: 14px;">
		<?php echo get_the_date(); ?> &bull; <?php esc_html_e( 'By', 'avava' ); ?> <?php the_author(); ?>
	</div>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_blog_sidebar() {
	ob_start();
	?>
	<aside class="blog-sidebar">
		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		<?php else : ?>
			<!-- Categories -->
			<div class="sidebar-block categories-block">
				<h3><?php esc_html_e( 'CATEGORIES', 'avava' ); ?></h3>
				<ul class="category-list">
					<?php
					$categories = get_categories();
					if ( ! empty( $categories ) ) :
						foreach ( $categories as $cat ) :
							$active_class = ( is_category( $cat->term_id ) ) ? ' class="active"' : '';
							?>
							<li<?php echo $active_class; ?>>
								<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" style="color: inherit; display: flex; justify-content: space-between; width: 100%;">
									<span class="cat-name"><?php echo esc_html( $cat->name ); ?></span>
									<span class="cat-badge"><?php echo esc_html( $cat->count ); ?></span>
								</a>
							</li>
							<?php
						endforeach;
					else :
						?>
						<li class="active"><span class="cat-name"><?php esc_html_e( 'All News', 'avava' ); ?></span><span class="cat-badge">0</span></li>
						<?php
					endif;
					?>
				</ul>
			</div>

			<!-- Tags -->
			<div class="sidebar-block tags-block">
				<h3><?php esc_html_e( 'POPULAR TAGS', 'avava' ); ?></h3>
				<div class="tags-container">
					<?php
					$tags = get_tags( array( 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
					if ( ! empty( $tags ) ) :
						foreach ( $tags as $tag ) :
							?>
							<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag"># <?php echo esc_html( $tag->name ); ?></a>
							<?php
						endforeach;
					else :
						?>
						<a href="#" class="tag"># Music</a>
						<a href="#" class="tag"># Radio</a>
						<a href="#" class="tag"># Podcast</a>
						<?php
					endif;
					?>
				</div>
			</div>

			<!-- Newsletter -->
			<div class="sidebar-block newsletter-block">
				<div class="newsletter-icon-wrapper">
					<i class="custom-waveform-lines"><svg viewBox="0 0 640 640" fill="currentColor" style="width: 1em; height: 1em; display: block;"><path d="M272 64C280.8 64 288 71.2 288 80L288 528C288 536.8 280.8 544 272 544C263.2 544 256 536.8 256 528L256 80C256 71.2 263.2 64 272 64zM464 128C472.8 128 480 135.2 480 144L480 464C480 472.8 472.8 480 464 480C455.2 480 448 472.8 448 464L448 144C448 135.2 455.2 128 464 128zM176 160C184.8 160 192 167.2 192 176L192 432C192 440.8 184.8 448 176 448C167.2 448 160 440.8 160 432L160 176C160 167.2 167.2 160 176 160zM368 192C376.8 192 384 199.2 384 208L384 400C384 408.8 376.8 416 368 416C359.2 416 352 408.8 352 400L352 208C352 199.2 359.2 192 368 192zM80 256C88.8 256 96 263.2 96 272L96 336C96 344.8 88.8 352 80 352C71.2 352 64 344.8 64 336L64 272C64 263.2 71.2 256 80 256zM560 256C568.8 256 576 263.2 576 272L576 336C576 344.8 568.8 352 560 352C551.2 352 544 344.8 544 336L544 272C544 263.2 551.2 256 560 256z"/></svg></i>
				</div>
				<h3><?php esc_html_e( 'Never Miss a Beat', 'avava' ); ?></h3>
				<p><?php esc_html_e( 'Subscribe to our newsletter and get the latest news delivered to your inbox.', 'avava' ); ?></p>
				<form class="blog-newsletter-form" id="sidebarNewsletterForm">
					<input type="email" name="subscribe_email" id="subscribe_email" placeholder="<?php esc_attr_e( 'Your email address', 'avava' ); ?>" required>
					<button type="submit"><?php esc_html_e( 'SUBSCRIBE', 'avava' ); ?></button>
				</form>
			</div>
		<?php endif; ?>
	</aside>
	<?php
	return ob_get_clean();
}

function avava_core_render_block_blog_feed() {
	ob_start();
	?>
	<section class="blog-page-section">
		<div class="blog-container">
			<!-- Left Sidebar (Categories & Tags) -->
			<?php 
			if ( is_active_sidebar( 'sidebar-left' ) ) {
				echo '<aside class="blog-sidebar">';
				dynamic_sidebar( 'sidebar-left' );
				echo '</aside>';
			} else {
				// Default category block
				?>
				<aside class="blog-sidebar">
					<div class="sidebar-block categories-block">
						<h3><?php esc_html_e( 'CATEGORIES', 'avava' ); ?></h3>
						<ul class="category-list">
							<?php
							$categories = get_categories();
							if ( ! empty( $categories ) ) :
								foreach ( $categories as $cat ) :
									$active_class = ( is_category( $cat->term_id ) ) ? ' class="active"' : '';
									?>
									<li<?php echo $active_class; ?>>
										<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" style="color: inherit; display: flex; justify-content: space-between; width: 100%;">
											<span class="cat-name"><?php echo esc_html( $cat->name ); ?></span>
											<span class="cat-badge"><?php echo esc_html( $cat->count ); ?></span>
										</a>
									</li>
									<?php
								endforeach;
							else :
								?>
								<li class="active"><span class="cat-name"><?php esc_html_e( 'All News', 'avava' ); ?></span><span class="cat-badge">0</span></li>
								<?php
							endif;
							?>
						</ul>
					</div>
					
					<div class="sidebar-block tags-block">
						<h3><?php esc_html_e( 'POPULAR TAGS', 'avava' ); ?></h3>
						<div class="tags-container">
							<?php
							$tags = get_tags( array( 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) );
							if ( ! empty( $tags ) ) :
								foreach ( $tags as $tag ) :
									?>
									<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag"># <?php echo esc_html( $tag->name ); ?></a>
									<?php
								endforeach;
							endif;
							?>
						</div>
					</div>
				</aside>
				<?php
			}
			?>

			<!-- Blog Center Area (Posts Feed) -->
			<div class="blog-main-content">
				<div class="stations-header">
					<div class="box-title">
						<h2 class="title">
							<?php
							if ( is_category() ) {
								single_cat_title( esc_html__( 'Category: ', 'avava' ) );
							} elseif ( is_tag() ) {
								single_tag_title( esc_html__( 'Tag: ', 'avava' ) );
							} elseif ( is_archive() ) {
								the_archive_title();
							} else {
								esc_html_e( 'LATEST NEWS & ARTICLES', 'avava' );
							}
							?>
						</h2>
					</div>
				</div>

				<?php if ( have_posts() ) : ?>
					<!-- Main Posts Area -->
					<main class="blog-posts-area">
						<?php while ( have_posts() ) : the_post(); ?>
							<a href="<?php the_permalink(); ?>" class="blog-post-card">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'class' => 'post-image' ) ); ?>
								<?php else : ?>
									<img class="post-image" src="<?php echo esc_url( get_template_directory_uri() . '/images/post-3.png' ); ?>" alt="<?php the_title_attribute(); ?>">
								<?php endif; ?>
								<div class="post-content">
									<h2 class="post-title"><?php the_title(); ?></h2>
									<p class="post-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 25 ); ?></p>
									<div class="post-meta-footer">
										<span class="post-meta"><?php echo get_the_date(); ?> &bull; <?php echo esc_html( avava_core_get_read_time() ); ?></span>
										<span class="post-arrow"><i class="fa-solid fa-arrow-right"></i></span>
									</div>
								</div>
							</a>
						<?php endwhile; ?>
					</main>

					<!-- Pagination -->
					<div class="blog-pagination">
						<?php
						echo paginate_links( array(
							'prev_text' => '<i class="fa-solid fa-arrow-left"></i>',
							'next_text' => '<i class="fa-solid fa-arrow-right"></i>',
							'type'      => 'plain',
						) );
						?>
					</div>
				<?php else : ?>
					<p class="no-posts"><?php esc_html_e( 'No posts found.', 'avava' ); ?></p>
				<?php endif; ?>
			</div>

			<!-- Right Sidebar (Search, Recent Posts, Newsletter) -->
			<?php 
			if ( is_active_sidebar( 'sidebar-right' ) ) {
				echo '<aside class="blog-sidebar">';
				dynamic_sidebar( 'sidebar-right' );
				echo '</aside>';
			} else {
				?>
				<aside class="blog-sidebar">
					<!-- Search Block -->
					<div class="sidebar-block">
						<?php get_search_form(); ?>
					</div>
					
					<!-- Recent Posts -->
			<div class="sidebar-block">
				<h3><?php esc_html_e( 'RECENT POSTS', 'avava' ); ?></h3>
				<ul class="recent-posts-list">
					<?php
					$recent_posts = wp_get_recent_posts( array( 'numberposts' => 4, 'post_status' => 'publish' ) );
					foreach ( $recent_posts as $post ) :
						$post_id = $post['ID'];
						$post_date = get_the_date( '', $post_id );
						$post_title = $post['post_title'];
						$post_link = get_permalink( $post_id );
						?>
						<li>
							<a href="<?php echo esc_url( $post_link ); ?>" class="recent-post-link">
								<?php if ( has_post_thumbnail( $post_id ) ) : ?>
									<div class="recent-post-thumb">
										<?php echo get_the_post_thumbnail( $post_id, 'thumbnail' ); ?>
									</div>
								<?php endif; ?>
								<div class="recent-post-info">
									<h4><?php echo esc_html( $post_title ); ?></h4>
									<span class="recent-post-date"><?php echo esc_html( $post_date ); ?></span>
								</div>
							</a>
						</li>
					<?php endforeach; wp_reset_query(); ?>
				</ul>
			</div>
				</aside>
				<?php
			}
			?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}




