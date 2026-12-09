<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine current UI language: Tamil ('ta') by default, or English ('en') via ?lang=en or cookie.
 */
function taip_current_lang() {
	if ( isset( $_GET['lang'] ) ) {
		$req = sanitize_text_field( wp_unslash( $_GET['lang'] ) );
		if ( in_array( $req, array( 'ta', 'en' ), true ) ) {
			return $req;
		}
	}
	if ( isset( $_COOKIE['taip_lang'] ) && in_array( $_COOKIE['taip_lang'], array( 'ta', 'en' ), true ) ) {
		return sanitize_text_field( wp_unslash( $_COOKIE['taip_lang'] ) );
	}
	return 'ta';
}

/**
 * Persist ?lang=ta|en in cookie so switching keeps user on the current page.
 */
function taip_persist_lang_cookie() {
	if ( isset( $_GET['lang'] ) ) {
		$req = sanitize_text_field( wp_unslash( $_GET['lang'] ) );
		if ( in_array( $req, array( 'ta', 'en' ), true ) ) {
			setcookie( 'taip_lang', $req, time() + 30 * DAY_IN_SECONDS, COOKIEPATH ?: '/' );
		}
	}
}
add_action( 'init', 'taip_persist_lang_cookie' );

/**
 * Build URL for toggling language while staying on the exact current page.
 */
function taip_lang_toggle_url() {
	$target = ( 'ta' === taip_current_lang() ) ? 'en' : 'ta';
	return add_query_arg( 'lang', $target );
}

/**
 * Bilingual institution strings & helpers (reads from sabha_brand_settings if active, with safe defaults).
 */
function taip_get_brand() {
	$saved   = get_option( 'sabha_brand_settings', array() );
	$name_ta = ! empty( $saved['brand_name_ta'] ) ? $saved['brand_name_ta'] : 'திருவாவடுதுறை ஆதீன இசைப்பள்ளி - டிவைன் பைன் ஆர்ட்ஸ் சபா';
	$name_en = ! empty( $saved['brand_name_en'] ) ? $saved['brand_name_en'] : 'Thiruvavaduthurai Adheenam Isai Palli - Divine Fine Arts Sabha';

	if ( 'திருவாவடுதுறை ஆதீன இசைப்பள்ளி' === $name_ta || 'திருவாவடுதுறை ஆதீன இசைப் பள்ளி' === $name_ta ) {
		$name_ta = 'திருவாவடுதுறை ஆதீன இசைப்பள்ளி - டிவைன் பைன் ஆர்ட்ஸ் சபா';
	}
	if ( 'Thiruvavaduthurai Adheenam Isai Palli' === $name_en || 'Thiruvavaduthurai Atheena Isai Palli' === $name_en ) {
		$name_en = 'Thiruvavaduthurai Adheenam Isai Palli - Divine Fine Arts Sabha';
	}

	return array(
		'name_ta'    => $name_ta,
		'name_en'    => $name_en,
		'assoc_ta'   => 'கலை - கல்வி - கலாச்சாரம் எங்கள் உறுதி',
		'assoc_en'   => 'Art - Education - Culture is Our Commitment',
		'tagline_ta' => ! empty( $saved['tagline_ta'] ) ? $saved['tagline_ta'] : 'கலை - கல்வி - கலாச்சாரம் எங்கள் உறுதி',
		'tagline_en' => ! empty( $saved['tagline_en'] ) ? $saved['tagline_en'] : 'Art - Education - Culture is Our Commitment',
		'logo_url'   => ! empty( $saved['logo_url'] ) ? $saved['logo_url'] : taip_img( 'logo.jpg' ),
		'aadheenam_img' => ! empty( $saved['aadheenam_photo_url'] ) ? $saved['aadheenam_photo_url'] : taip_img( 'aadheenam.jpg' ),
		'phone'      => ! empty( $saved['contact_phone'] ) ? $saved['contact_phone'] : '8610325998',
		'whatsapp'   => ! empty( $saved['whatsapp_number'] ) ? $saved['whatsapp_number'] : '9750021080',
		'md_ta'      => 'மோ. கிருத்திகாதேவி',
		'md_en'      => 'M. Krithikadevi',
		'addr_ta'    => ! empty( $saved['address_ta'] ) ? $saved['address_ta'] : 'திருவாவடுதுறை ஆதீனம் கிளை மடம், #75, தேர் வீதி, கரூர் - 639 001.',
		'addr_en'    => ! empty( $saved['address_line_1'] ) ? $saved['address_line_1'] : 'Thiruvavaduthurai Adheenam Kilai Madam, #75, Ther Veethi, Karur - 639 001.',
	);
}

/**
 * Return the 7 primary navigation links in current language.
 */
function taip_nav_items( $lang ) {
	$is_ta = ( 'ta' === $lang );
	return array(
		array( 'label' => $is_ta ? 'முகப்பு' : 'Home', 'url' => home_url( '/' ), 'slug' => '' ),
		array( 'label' => $is_ta ? 'எங்களைப் பற்றி' : 'About Us', 'url' => home_url( '/about/' ), 'slug' => 'about' ),
		array( 'label' => $is_ta ? 'பாடப்பிரிவுகள்' : 'Courses', 'url' => home_url( '/courses/' ), 'slug' => 'courses' ),
		array( 'label' => $is_ta ? 'ஆசிரியர்கள்' : 'Faculty', 'url' => home_url( '/faculty/' ), 'slug' => 'faculty' ),
		array( 'label' => $is_ta ? 'செய்திகள் & நிகழ்வுகள்' : 'News & Updates', 'url' => home_url( '/news/' ), 'slug' => 'news' ),
		array( 'label' => $is_ta ? 'காட்சியகம்' : 'Gallery', 'url' => home_url( '/gallery/' ), 'slug' => 'gallery' ),
		array( 'label' => $is_ta ? 'தொடர்பு' : 'Contact', 'url' => home_url( '/contact/' ), 'slug' => 'contact' ),
	);
}
