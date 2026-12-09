<?php
/**
 * Plugin Name:       Sabha CMS Core (Thiruvavaduthurai Adheenam Isai Palli)
 * Description:       Custom CMS plugin for Thiruvavaduthurai Adheenam Isai Palli: Bilingual Courses, News & Updates, Faculty, Gallery, Inquiries Inbox, and Institution Settings.
 * Version:           2.0.0
 * Author:            Thiruvavaduthurai Adheenam Isai Palli
 * Text Domain:       sabha-cms-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SABHA_CMS_VERSION', '1.0.0' );
define( 'SABHA_CMS_PATH', plugin_dir_path( __FILE__ ) );
define( 'SABHA_CMS_URL', plugin_dir_url( __FILE__ ) );

require_once SABHA_CMS_PATH . 'includes/post-types.php';
require_once SABHA_CMS_PATH . 'includes/meta-boxes.php';
require_once SABHA_CMS_PATH . 'includes/brand-settings.php';
require_once SABHA_CMS_PATH . 'includes/seeder.php';
require_once SABHA_CMS_PATH . 'includes/rest-api.php';
require_once SABHA_CMS_PATH . 'includes/admin-simplify.php';

/**
 * Enqueue wp-admin media uploader and custom plugin assets.
 */
function sabha_cms_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$allowed_post_types = array( 'taip_course', 'taip_news', 'taip_faculty', 'gallery_album', 'video_item', 'inquiry' );
	$is_settings_page   = strpos( $hook, 'sabha-brand-settings' ) !== false;

	if ( $is_settings_page || in_array( $screen->post_type, $allowed_post_types, true ) ) {
		wp_enqueue_media();
		wp_enqueue_style( 'sabha-cms-admin', SABHA_CMS_URL . 'assets/admin.css', array(), SABHA_CMS_VERSION );
		wp_enqueue_script( 'sabha-cms-admin', SABHA_CMS_URL . 'assets/admin.js', array( 'jquery' ), SABHA_CMS_VERSION, true );
	}
}
add_action( 'admin_enqueue_scripts', 'sabha_cms_admin_assets' );

/**
 * Activation hook: register CPTs, flush rewrites, and seed initial placeholder data if empty.
 */
function sabha_cms_activate() {
	sabha_register_post_types();
	flush_rewrite_rules();

	if ( ! get_option( 'sabha_brand_settings' ) ) {
		sabha_seed_default_content( false );
	}
}
register_activation_hook( __FILE__, 'sabha_cms_activate' );

/**
 * Deactivation hook: flush rewrite rules.
 */
function sabha_cms_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'sabha_cms_deactivate' );

/**
 * Flush rewrite rules once after CPT slug updates so /updates/<slug>/ works immediately.
 */
function taip_maybe_flush_rewrites() {
	if ( '1' !== get_option( 'taip_rewrite_flushed_v2' ) ) {
		flush_rewrite_rules();
		update_option( 'taip_rewrite_flushed_v2', '1' );
	}
}
add_action( 'init', 'taip_maybe_flush_rewrites', 99 );

/**
 * Add CORS headers for Headless Next.js frontend requests.
 */
function sabha_cms_cors_headers() {
	$settings = get_option( 'sabha_brand_settings', array() );
	$origin   = ! empty( $settings['cors_allowed_origin'] ) ? trim( $settings['cors_allowed_origin'] ) : '*';

	add_filter(
		'rest_pre_serve_request',
		function ( $value ) use ( $origin ) {
			header( 'Access-Control-Allow-Origin: ' . $origin );
			header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS' );
			header( 'Access-Control-Allow-Headers: Content-Type, Authorization, X-WP-Nonce' );
			return $value;
		}
	);
}
add_action( 'rest_api_init', 'sabha_cms_cors_headers', 15 );
