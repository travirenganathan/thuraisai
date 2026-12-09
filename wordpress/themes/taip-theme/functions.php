<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TAIP_THEME_VERSION', '1.0.0' );
define( 'TAIP_THEME_DIR', get_template_directory() );
define( 'TAIP_THEME_URI', get_template_directory_uri() );

require_once TAIP_THEME_DIR . '/inc/motifs.php';
require_once TAIP_THEME_DIR . '/inc/bilingual.php';
require_once TAIP_THEME_DIR . '/inc/syllabus.php';

/**
 * Theme setup: title-tag, post-thumbnails, HTML5 support, and primary menu.
 */
function taip_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'taip_theme_setup' );

/**
 * Enqueue Google Fonts (Cinzel, Lato, Noto Serif Tamil, Noto Sans Tamil), theme CSS & JS.
 */
function taip_enqueue_assets() {
	wp_enqueue_style(
		'taip-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Lato:wght@400;700&family=Noto+Sans+Tamil:wght@400;500;600;700&family=Noto+Serif+Tamil:wght@500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'taip-theme-css', TAIP_THEME_URI . '/assets/css/theme.css', array( 'taip-google-fonts' ), TAIP_THEME_VERSION );
	wp_enqueue_script( 'taip-theme-js', TAIP_THEME_URI . '/assets/js/theme.js', array(), TAIP_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'taip_enqueue_assets' );

/**
 * Helper to fetch theme image URLs cleanly.
 */
function taip_img( $filename ) {
	return TAIP_THEME_URI . '/assets/images/' . ltrim( $filename, '/' );
}

/**
 * Render an embedded video player for YouTube, Vimeo, or self-hosted MP4 URLs.
 */
function taip_render_video_embed( $url ) {
	$url = trim( (string) $url );
	if ( empty( $url ) ) {
		return '';
	}

	// Direct MP4 / WebM video file
	if ( preg_match( '/\.(mp4|webm|ogg)(\?.*)?$/i', $url ) ) {
		return '<video controls preload="metadata" style="width:100%;aspect-ratio:16/9;background:#000;display:block;"><source src="' . esc_url( $url ) . '" /></video>';
	}

	// YouTube URL (watch, share, shorts, or embed)
	if ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i', $url, $m ) ) {
		$embed = 'https://www.youtube.com/embed/' . $m[1];
		return '<div style="position:relative;width:100%;aspect-ratio:16/9;background:#000;"><iframe src="' . esc_url( $embed ) . '" title="Video" style="position:absolute;inset:0;width:100%;height:100%;border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
	}

	// Vimeo URL
	if ( preg_match( '/vimeo\.com\/(?:video\/)?(\d+)/i', $url, $m ) ) {
		$embed = 'https://player.vimeo.com/video/' . $m[1];
		return '<div style="position:relative;width:100%;aspect-ratio:16/9;background:#000;"><iframe src="' . esc_url( $embed ) . '" title="Video" style="position:absolute;inset:0;width:100%;height:100%;border:0;" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
	}

	// WordPress oEmbed fallback
	$oembed = wp_oembed_get( $url );
	if ( $oembed ) {
		return '<div class="taip-oembed-wrap">' . $oembed . '</div>';
	}

	return '<p style="padding:16px;margin:0;"><a href="' . esc_url( $url ) . '" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">Watch Video &rarr;</a></p>';
}
