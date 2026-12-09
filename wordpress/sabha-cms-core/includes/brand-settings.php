<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register "Isai Palli Settings" menu page in wp-admin for Brand Identity, Contact, About & Seeder.
 */
function sabha_register_brand_settings_menu() {
	add_menu_page(
		'Isai Palli Settings',
		'Isai Palli Settings',
		'manage_options',
		'sabha-brand-settings',
		'sabha_render_brand_settings_page',
		'dashicons-admin-customizer',
		20
	);
}
add_action( 'admin_menu', 'sabha_register_brand_settings_menu' );

function sabha_get_default_settings() {
	return array(
		'brand_name_en'       => 'Thiruvavaduthurai Adheenam Isai Palli - Divine Fine Arts Sabha',
		'brand_name_ta'       => 'திருவாவடுதுறை ஆதீன இசைப்பள்ளி - டிவைன் பைன் ஆர்ட்ஸ் சபா',
		'tagline_en'          => 'Art - Education - Culture is Our Commitment',
		'tagline_ta'          => 'கலை - கல்வி - கலாச்சாரம் எங்கள் உறுதி',
		'founded_year'        => '2016',
		'md_name_en'          => 'M. Krithikadevi',
		'md_name_ta'          => 'மோ. கிருத்திகாதேவி',
		'logo_url'            => '',
		'aadheenam_photo_url' => '',
		'color_primary'       => '#8B1420',
		'color_secondary'     => '#803B0B',
		'color_gold'          => '#D99B26',
		'color_ivory'         => '#FFF9EC',
		'color_granite'       => '#2A150B',
		'contact_email'       => 'info@thiruvavaduthuraiadheenamisaipalli.com',
		'contact_phone'       => '8610325998',
		'whatsapp_number'     => '9750021080',
		'address_ta'          => 'திருவாவடுதுறை ஆதீனம் கிளை மடம், #75, தேர் வீதி, கரூர் - 639 001.',
		'address_line_1'      => 'Thiruvavaduthurai Adheenam Kilai Madam, #75, Ther Veethi, Karur - 639 001.',
		'maps_url'            => 'https://maps.google.com/?q=Ther+Veethi+Karur+639001',
		'youtube_url'         => '',
		'instagram_url'       => '',
		'facebook_url'        => '',
		'copyright_text'      => '© ' . gmdate( 'Y' ) . ' Thiruvavaduthurai Adheenam Isai Palli. All rights reserved.',
		'about_en'            => 'With the blessings of Thirukkailaya Paramparai Thiruvavaduthurai Adheenam, Thiruvavaduthurai Adheenam Isai Palli was started. The main aim of this Isai Palli is to take our traditional arts to today\'s generation.',
		'about_ta'            => 'திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின் ஆசியுடன் திருவாவடுதுறை ஆதீன இசைப்பள்ளி தொடங்கப்பட்டது. நமது பாரம்பரியக் கலைகளை இன்றைய தலைமுறையினரிடம் கொண்டு சேர்ப்பதே இவ்விசைப்பள்ளியின் முதன்மை நோக்கமாகும்.',
		'guru_1_brief_ta'     => '',
		'guru_1_brief_en'     => '',
		'guru_24_brief_ta'    => '',
		'guru_24_brief_en'    => '',
		'guru_parampara_note' => 'Verified Guru Parampara succession details will be updated here once supplied by the Adheenam.',
	);
}

function sabha_render_brand_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['sabha_save_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sabha_save_settings_nonce'] ) ), 'sabha_save_settings' ) ) {
		$defaults = sabha_get_default_settings();
		$updated  = array();
		foreach ( $defaults as $key => $default_val ) {
			if ( isset( $_POST[ $key ] ) ) {
				if ( strpos( $key, '_url' ) !== false ) {
					$updated[ $key ] = esc_url_raw( wp_unslash( $_POST[ $key ] ) );
				} elseif ( in_array( $key, array( 'about_en', 'about_ta', 'guru_1_brief_ta', 'guru_1_brief_en', 'guru_24_brief_ta', 'guru_24_brief_en', 'guru_parampara_note' ), true ) ) {
					$updated[ $key ] = sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
				} else {
					$updated[ $key ] = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
				}
			} else {
				$updated[ $key ] = $default_val;
			}
		}
		update_option( 'sabha_brand_settings', $updated );
		if ( function_exists( 'sabha_trigger_nextjs_revalidation' ) ) {
			sabha_trigger_nextjs_revalidation();
		}
		echo '<div class="notice notice-success is-dismissible"><p><strong>Isai Palli Settings saved!</strong></p></div>';
	}

	if ( isset( $_POST['sabha_seed_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sabha_seed_nonce'] ) ), 'sabha_seed_action' ) ) {
		$count = sabha_seed_default_content( true );
		echo '<div class="notice notice-success is-dismissible"><p><strong>Seeded ' . esc_html( $count ) . ' starter items</strong> (Pages, Courses, News &amp; Updates, Faculty, and Brand defaults).</p></div>';
	}

	$settings = wp_parse_args( get_option( 'sabha_brand_settings', array() ), sabha_get_default_settings() );
	?>
	<div class="wrap sabha-admin-wrap">
		<h1>Thiruvavaduthurai Adheenam Isai Palli — Settings</h1>
		<p class="description">Manage institution identity, Aadheenam photograph, bilingual address &amp; contact details, and About Us / Guru Parampara placeholders.</p>

		<form method="post" action="" style="margin-bottom:24px;padding:16px;background:#fff8eb;border:1px solid #d99b26;border-radius:8px;">
			<?php wp_nonce_field( 'sabha_seed_action', 'sabha_seed_nonce' ); ?>
			<strong>One-Click Starter Setup:</strong> Create the 6 site pages (About Us, Courses, Faculty, News &amp; Updates, Gallery, Contact) with their templates and seed placeholder Courses, News &amp; Updates, and Faculty profiles?
			<button type="submit" class="button button-secondary" style="margin-left:10px;">Seed Starter Pages &amp; Content</button>
		</form>

		<form method="post" action="">
			<?php wp_nonce_field( 'sabha_save_settings', 'sabha_save_settings_nonce' ); ?>

			<div class="sabha-card">
				<h2>1. Institution Identity &amp; Media</h2>
				<div class="sabha-meta-grid">
					<div class="sabha-field">
						<label><strong>Institution Name (English)</strong></label>
						<input type="text" name="brand_name_en" value="<?php echo esc_attr( $settings['brand_name_en'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Institution Name (Tamil / தமிழ்)</strong></label>
						<input type="text" name="brand_name_ta" value="<?php echo esc_attr( $settings['brand_name_ta'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Tagline (English)</strong></label>
						<input type="text" name="tagline_en" value="<?php echo esc_attr( $settings['tagline_en'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Tagline (Tamil / தமிழ்)</strong></label>
						<input type="text" name="tagline_ta" value="<?php echo esc_attr( $settings['tagline_ta'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Managing Director (English)</strong></label>
						<input type="text" name="md_name_en" value="<?php echo esc_attr( $settings['md_name_en'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Managing Director (Tamil)</strong></label>
						<input type="text" name="md_name_ta" value="<?php echo esc_attr( $settings['md_name_ta'] ); ?>" />
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>Institution Logo URL</strong></label>
						<div class="sabha-media-row">
							<input type="url" id="sabha_logo_url" name="logo_url" value="<?php echo esc_url( $settings['logo_url'] ); ?>" />
							<button type="button" class="button sabha-upload-btn" data-target="#sabha_logo_url" data-type="image">Choose Logo</button>
						</div>
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>Aadheenam Photograph URL (Home &amp; About Us)</strong></label>
						<div class="sabha-media-row">
							<input type="url" id="sabha_aadheenam_photo_url" name="aadheenam_photo_url" value="<?php echo esc_url( $settings['aadheenam_photo_url'] ); ?>" />
							<button type="button" class="button sabha-upload-btn" data-target="#sabha_aadheenam_photo_url" data-type="image">Choose Aadheenam Photo</button>
						</div>
					</div>
				</div>
			</div>

			<div class="sabha-card">
				<h2>2. Contact, Karur Address &amp; Social Links</h2>
				<div class="sabha-meta-grid">
					<div class="sabha-field">
						<label><strong>Official Email (receives Contact Form notifications)</strong></label>
						<input type="email" name="contact_email" value="<?php echo esc_attr( $settings['contact_email'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Phone Number</strong></label>
						<input type="text" name="contact_phone" value="<?php echo esc_attr( $settings['contact_phone'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Admission / WhatsApp Number</strong></label>
						<input type="text" name="whatsapp_number" value="<?php echo esc_attr( $settings['whatsapp_number'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Google Maps URL</strong></label>
						<input type="url" name="maps_url" value="<?php echo esc_url( $settings['maps_url'] ); ?>" />
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>Address (Tamil / தமிழ் முகவரி)</strong></label>
						<input type="text" name="address_ta" value="<?php echo esc_attr( $settings['address_ta'] ); ?>" />
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>Address (English)</strong></label>
						<input type="text" name="address_line_1" value="<?php echo esc_attr( $settings['address_line_1'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>YouTube URL</strong></label>
						<input type="url" name="youtube_url" value="<?php echo esc_url( $settings['youtube_url'] ); ?>" />
					</div>
					<div class="sabha-field">
						<label><strong>Instagram URL</strong></label>
						<input type="url" name="instagram_url" value="<?php echo esc_url( $settings['instagram_url'] ); ?>" />
					</div>
				</div>
			</div>

			<div class="sabha-card">
				<h2>3. About Us &amp; Guru Parampara Content</h2>
				<div class="sabha-meta-grid">
					<div class="sabha-field sabha-full">
						<label><strong>About Isai Palli (English)</strong></label>
						<textarea name="about_en" rows="3"><?php echo esc_textarea( $settings['about_en'] ); ?></textarea>
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>About Isai Palli (Tamil / தமிழ்)</strong></label>
						<textarea name="about_ta" rows="3"><?php echo esc_textarea( $settings['about_ta'] ); ?></textarea>
					</div>
					<div class="sabha-field">
						<label><strong>1st Pattam Brief — Founder (Tamil)</strong></label>
						<textarea name="guru_1_brief_ta" rows="4" placeholder="முதல் பட்டம் பற்றிய சுருக்கமான விவரம்..."><?php echo esc_textarea( $settings['guru_1_brief_ta'] ); ?></textarea>
					</div>
					<div class="sabha-field">
						<label><strong>1st Pattam Brief — Founder (English)</strong></label>
						<textarea name="guru_1_brief_en" rows="4" placeholder="Brief about the 1st Pattam (Founder)..."><?php echo esc_textarea( $settings['guru_1_brief_en'] ); ?></textarea>
					</div>
					<div class="sabha-field">
						<label><strong>24th Pattam Brief — Present Adheenam (Tamil)</strong></label>
						<textarea name="guru_24_brief_ta" rows="4" placeholder="இருபத்து நான்காம் பட்டம் பற்றிய சுருக்கமான விவரம்..."><?php echo esc_textarea( $settings['guru_24_brief_ta'] ); ?></textarea>
					</div>
					<div class="sabha-field">
						<label><strong>24th Pattam Brief — Present Adheenam (English)</strong></label>
						<textarea name="guru_24_brief_en" rows="4" placeholder="Brief about the 24th Pattam (Present Adheenam)..."><?php echo esc_textarea( $settings['guru_24_brief_en'] ); ?></textarea>
					</div>
					<div class="sabha-field sabha-full">
						<label><strong>Guru Parampara Note (Optional)</strong></label>
						<textarea name="guru_parampara_note" rows="3"><?php echo esc_textarea( $settings['guru_parampara_note'] ); ?></textarea>
					</div>
				</div>
			</div>

			<p class="submit">
				<button type="submit" class="button button-primary button-large">Save Isai Palli Settings</button>
			</p>
		</form>
	</div>
	<?php
}
