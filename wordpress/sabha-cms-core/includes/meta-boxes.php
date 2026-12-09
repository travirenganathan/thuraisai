<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom meta boxes for Courses, News & Updates, Faculty, Gallery, Videos, and Inquiries.
 */
function sabha_register_meta_boxes() {
	add_meta_box( 'taip_course_meta', 'Course Details (Bilingual Tamil & English)', 'taip_render_course_meta', 'taip_course', 'normal', 'high' );
	add_meta_box( 'taip_news_meta', 'News / Programme Metadata (Bilingual)', 'taip_render_news_meta', 'taip_news', 'normal', 'high' );
	add_meta_box( 'taip_faculty_meta', 'Faculty Profile Details (Bilingual)', 'taip_render_faculty_meta', 'taip_faculty', 'normal', 'high' );
	add_meta_box( 'sabha_gallery_meta', 'Album Photos & Category', 'sabha_render_gallery_meta', 'gallery_album', 'normal', 'high' );
	add_meta_box( 'sabha_video_meta', 'Video Source & Metadata', 'sabha_render_video_meta', 'video_item', 'normal', 'high' );
	add_meta_box( 'sabha_inquiry_meta', 'Applicant Details & Admin Workflow', 'sabha_render_inquiry_meta', 'inquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'sabha_register_meta_boxes' );

function taip_render_course_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$title_ta       = get_post_meta( $post->ID, '_taip_title_ta', true );
	$desc_ta        = get_post_meta( $post->ID, '_taip_desc_ta', true );
	$syllabus_ta    = get_post_meta( $post->ID, '_taip_syllabus_ta', true );
	$syllabus_en    = get_post_meta( $post->ID, '_taip_syllabus_en', true );
	$levels_ta      = get_post_meta( $post->ID, '_taip_levels_ta', true );
	$levels_en      = get_post_meta( $post->ID, '_taip_levels_en', true );
	$duration_ta    = get_post_meta( $post->ID, '_taip_duration_ta', true );
	$duration_en    = get_post_meta( $post->ID, '_taip_duration_en', true );
	$eligibility_ta = get_post_meta( $post->ID, '_taip_eligibility_ta', true );
	$eligibility_en = get_post_meta( $post->ID, '_taip_eligibility_en', true );
	?>
	<p class="description">Enter the English course title in the main Title field above and the English description in the main Editor above. Fill in the Tamil translation and structured details below.</p>
	<div class="sabha-meta-grid">
		<div class="sabha-field sabha-full">
			<label for="taip_title_ta"><strong>Course Title (Tamil / தமிழ் தலைப்பு)</strong></label>
			<input type="text" id="taip_title_ta" name="taip_title_ta" placeholder="e.g. தேவாரம்" value="<?php echo esc_attr( $title_ta ); ?>" />
		</div>
		<div class="sabha-field sabha-full">
			<label for="taip_desc_ta"><strong>Course Description (Tamil / தமிழ் விளக்கம்)</strong></label>
			<textarea id="taip_desc_ta" name="taip_desc_ta" rows="4"><?php echo esc_textarea( $desc_ta ); ?></textarea>
		</div>
		<div class="sabha-field">
			<label for="taip_syllabus_ta"><strong>Syllabus (Tamil)</strong></label>
			<textarea id="taip_syllabus_ta" name="taip_syllabus_ta" rows="5"><?php echo esc_textarea( $syllabus_ta ); ?></textarea>
		</div>
		<div class="sabha-field">
			<label for="taip_syllabus_en"><strong>Syllabus (English)</strong></label>
			<textarea id="taip_syllabus_en" name="taip_syllabus_en" rows="5"><?php echo esc_textarea( $syllabus_en ); ?></textarea>
		</div>
		<div class="sabha-field">
			<label for="taip_levels_ta"><strong>Learning Levels (Tamil)</strong></label>
			<input type="text" id="taip_levels_ta" name="taip_levels_ta" value="<?php echo esc_attr( $levels_ta ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_levels_en"><strong>Learning Levels (English)</strong></label>
			<input type="text" id="taip_levels_en" name="taip_levels_en" value="<?php echo esc_attr( $levels_en ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_duration_ta"><strong>Duration (Tamil)</strong></label>
			<input type="text" id="taip_duration_ta" name="taip_duration_ta" value="<?php echo esc_attr( $duration_ta ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_duration_en"><strong>Duration (English)</strong></label>
			<input type="text" id="taip_duration_en" name="taip_duration_en" value="<?php echo esc_attr( $duration_en ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_eligibility_ta"><strong>Eligibility (Tamil)</strong></label>
			<input type="text" id="taip_eligibility_ta" name="taip_eligibility_ta" value="<?php echo esc_attr( $eligibility_ta ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_eligibility_en"><strong>Eligibility (English)</strong></label>
			<input type="text" id="taip_eligibility_en" name="taip_eligibility_en" value="<?php echo esc_attr( $eligibility_en ); ?>" />
		</div>
	</div>
	<?php
}

function taip_render_news_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$cat         = get_post_meta( $post->ID, '_taip_news_cat', true ) ?: 'programmes';
	$date        = get_post_meta( $post->ID, '_taip_news_date', true );
	$title_ta    = get_post_meta( $post->ID, '_taip_title_ta', true );
	$desc_ta     = get_post_meta( $post->ID, '_taip_desc_ta', true );
	$pdf_url     = get_post_meta( $post->ID, '_taip_pdf_url', true );
	$video_url   = get_post_meta( $post->ID, '_taip_news_video_url', true );
	$gallery_ids = get_post_meta( $post->ID, '_taip_news_gallery_ids', true );
	$ids_array   = array_filter( array_map( 'absint', explode( ',', (string) $gallery_ids ) ) );
	?>
	<p class="description">Use the main Title &amp; Editor for English content, and set the Featured Image for the primary card photo. You can also upload multiple additional clipping/event images below.</p>
	<div class="sabha-meta-grid">
		<div class="sabha-field">
			<label for="taip_news_date"><strong>Event / Notice Date</strong></label>
			<input type="date" id="taip_news_date" name="taip_news_date" value="<?php echo esc_attr( $date ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_title_ta"><strong>Title (Tamil / தமிழ் தலைப்பு)</strong></label>
			<input type="text" id="taip_title_ta" name="taip_title_ta" value="<?php echo esc_attr( $title_ta ); ?>" />
		</div>
		<div class="sabha-field sabha-full">
			<label for="taip_desc_ta"><strong>Full Description (Tamil / தமிழ் விளக்கம்)</strong></label>
			<textarea id="taip_desc_ta" name="taip_desc_ta" rows="4"><?php echo esc_textarea( $desc_ta ); ?></textarea>
		</div>
		<div class="sabha-field sabha-full">
			<label><strong>Additional Clipping / Event Images (Multiple Photos)</strong></label>
			<input type="hidden" id="taip_news_gallery_ids" name="taip_news_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>" />
			<div id="taip-news-gallery-preview" class="sabha-gallery-preview" data-input="#taip_news_gallery_ids">
				<?php
				foreach ( $ids_array as $img_id ) {
					$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
					if ( $thumb ) {
						echo '<div class="sabha-thumb" data-id="' . esc_attr( $img_id ) . '"><img src="' . esc_url( $thumb ) . '" /><button type="button" class="sabha-remove-thumb" title="Remove">&times;</button></div>';
					}
				}
				?>
			</div>
			<button type="button" class="button button-primary sabha-multi-upload-btn" data-input="#taip_news_gallery_ids" data-preview="#taip-news-gallery-preview">Add / Select Multiple Images</button>
		</div>
		<div class="sabha-field sabha-full">
			<label for="taip_news_video_url"><strong>Embedded Video URL (YouTube, Vimeo, or MP4 — Optional)</strong></label>
			<div class="sabha-media-row">
				<input type="url" id="taip_news_video_url" name="taip_news_video_url" placeholder="https://www.youtube.com/watch?v=... or MP4" value="<?php echo esc_url( $video_url ); ?>" />
				<button type="button" class="button sabha-upload-btn" data-target="#taip_news_video_url" data-type="video">Select MP4</button>
			</div>
		</div>
		<div class="sabha-field sabha-full">
			<label for="taip_pdf_url"><strong>PDF Attachment URL (Optional Circular / Brochure)</strong></label>
			<div class="sabha-media-row">
				<input type="url" id="taip_pdf_url" name="taip_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" />
				<button type="button" class="button sabha-upload-btn" data-target="#taip_pdf_url" data-type="application/pdf">Choose PDF</button>
			</div>
		</div>
	</div>
	<?php
}

function taip_render_faculty_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$name_ta    = get_post_meta( $post->ID, '_taip_name_ta', true );
	$role_ta    = get_post_meta( $post->ID, '_taip_role_ta', true );
	$role_en    = get_post_meta( $post->ID, '_taip_role_en', true );
	$discipline = get_post_meta( $post->ID, '_taip_discipline', true );
	$bio_ta     = get_post_meta( $post->ID, '_taip_bio_ta', true );
	$bio_en     = get_post_meta( $post->ID, '_taip_bio_en', true );
	?>
	<p class="description">Use the main Title for the faculty member's English name, and set the Featured Image for their portrait photo.</p>
	<div class="sabha-meta-grid">
		<div class="sabha-field">
			<label for="taip_name_ta"><strong>Name (Tamil / ஆசிரியர் பெயர்)</strong></label>
			<input type="text" id="taip_name_ta" name="taip_name_ta" value="<?php echo esc_attr( $name_ta ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_discipline"><strong>Art Discipline (e.g. Bharatham / Thevaram)</strong></label>
			<input type="text" id="taip_discipline" name="taip_discipline" value="<?php echo esc_attr( $discipline ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_role_ta"><strong>Role / Designation (Tamil)</strong></label>
			<input type="text" id="taip_role_ta" name="taip_role_ta" value="<?php echo esc_attr( $role_ta ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_role_en"><strong>Role / Designation (English)</strong></label>
			<input type="text" id="taip_role_en" name="taip_role_en" value="<?php echo esc_attr( $role_en ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="taip_bio_ta"><strong>Full Biography (Tamil)</strong></label>
			<textarea id="taip_bio_ta" name="taip_bio_ta" rows="5"><?php echo esc_textarea( $bio_ta ); ?></textarea>
		</div>
		<div class="sabha-field">
			<label for="taip_bio_en"><strong>Full Biography (English)</strong></label>
			<textarea id="taip_bio_en" name="taip_bio_en" rows="5"><?php echo esc_textarea( $bio_en ); ?></textarea>
		</div>
	</div>
	<?php
}

function sabha_render_gallery_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$category    = get_post_meta( $post->ID, '_sabha_album_category', true );
	$event_year  = get_post_meta( $post->ID, '_sabha_album_year', true );
	$gallery_ids = get_post_meta( $post->ID, '_sabha_gallery_ids', true );
	$external    = get_post_meta( $post->ID, '_sabha_external_urls', true );
	$ids_array   = array_filter( array_map( 'absint', explode( ',', (string) $gallery_ids ) ) );
	?>
	<div class="sabha-meta-grid">
		<div class="sabha-field">
			<label for="sabha_album_category"><strong>Album Category</strong></label>
			<input type="text" id="sabha_album_category" name="sabha_album_category" placeholder="Temple Festival / Natyanjali / Convocation / Workshop" value="<?php echo esc_attr( $category ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="sabha_album_year"><strong>Year</strong></label>
			<input type="text" id="sabha_album_year" name="sabha_album_year" placeholder="2025" value="<?php echo esc_attr( $event_year ); ?>" />
		</div>
		<div class="sabha-field sabha-full">
			<label><strong>WordPress Media Library Photos</strong></label>
			<input type="hidden" id="sabha_gallery_ids" name="sabha_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>" />
			<div id="sabha-gallery-preview" class="sabha-gallery-preview">
				<?php
				foreach ( $ids_array as $img_id ) {
					$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
					if ( $thumb ) {
						echo '<div class="sabha-thumb" data-id="' . esc_attr( $img_id ) . '"><img src="' . esc_url( $thumb ) . '" /><button type="button" class="sabha-remove-thumb" title="Remove">&times;</button></div>';
					}
				}
				?>
			</div>
			<button type="button" class="button button-primary" id="sabha-add-gallery-images">Add / Select Album Photos</button>
		</div>
		<div class="sabha-field sabha-full">
			<label for="sabha_external_urls"><strong>External / Reference Photo URLs (optional, one URL per line)</strong></label>
			<textarea id="sabha_external_urls" name="sabha_external_urls" rows="4" placeholder="https://..."><?php echo esc_textarea( $external ); ?></textarea>
		</div>
	</div>
	<?php
}

function sabha_render_video_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$tamil_title = get_post_meta( $post->ID, '_sabha_tamil_title', true );
	$video_type  = get_post_meta( $post->ID, '_sabha_video_type', true ) ?: 'youtube';
	$video_url   = get_post_meta( $post->ID, '_sabha_video_url', true );
	$poster_url  = get_post_meta( $post->ID, '_sabha_poster_url', true );
	$event_tag   = get_post_meta( $post->ID, '_sabha_video_tag', true );
	?>
	<div class="sabha-meta-grid">
		<div class="sabha-field sabha-full">
			<label for="sabha_tamil_title"><strong>Tamil Title / Caption</strong></label>
			<input type="text" id="sabha_tamil_title" name="sabha_tamil_title" value="<?php echo esc_attr( $tamil_title ); ?>" />
		</div>
		<div class="sabha-field">
			<label for="sabha_video_type"><strong>Video Source Type</strong></label>
			<select id="sabha_video_type" name="sabha_video_type">
				<option value="youtube" <?php selected( $video_type, 'youtube' ); ?>>YouTube / Vimeo URL</option>
				<option value="mp4" <?php selected( $video_type, 'mp4' ); ?>>Self-Hosted MP4</option>
			</select>
		</div>
		<div class="sabha-field">
			<label for="sabha_video_tag"><strong>Event Tag</strong></label>
			<input type="text" id="sabha_video_tag" name="sabha_video_tag" placeholder="e.g. Temple Festival / Natyanjali" value="<?php echo esc_attr( $event_tag ); ?>" />
		</div>
		<div class="sabha-field sabha-full">
			<label for="sabha_video_url"><strong>Video URL (YouTube link or MP4 file)</strong></label>
			<div class="sabha-media-row">
				<input type="url" id="sabha_video_url" name="sabha_video_url" value="<?php echo esc_url( $video_url ); ?>" />
				<button type="button" class="button sabha-upload-btn" data-target="#sabha_video_url" data-type="video">Select MP4</button>
			</div>
		</div>
		<div class="sabha-field sabha-full">
			<label for="sabha_poster_url"><strong>Poster / Thumbnail Image URL</strong></label>
			<div class="sabha-media-row">
				<input type="url" id="sabha_poster_url" name="sabha_poster_url" value="<?php echo esc_url( $poster_url ); ?>" />
				<button type="button" class="button sabha-upload-btn" data-target="#sabha_poster_url" data-type="image">Select Image</button>
			</div>
		</div>
	</div>
	<?php
}

function sabha_render_inquiry_meta( $post ) {
	wp_nonce_field( 'sabha_save_meta', 'sabha_meta_nonce' );
	$name       = get_post_meta( $post->ID, '_sabha_name', true );
	$email      = get_post_meta( $post->ID, '_sabha_email', true );
	$phone      = get_post_meta( $post->ID, '_sabha_phone', true );
	$intent     = get_post_meta( $post->ID, '_sabha_intent', true );
	$discipline = get_post_meta( $post->ID, '_sabha_discipline', true );
	$grade      = get_post_meta( $post->ID, '_sabha_grade', true );
	$message    = get_post_meta( $post->ID, '_sabha_message', true );
	$status     = get_post_meta( $post->ID, '_sabha_status', true ) ?: 'New';
	$notes      = get_post_meta( $post->ID, '_sabha_notes', true );
	?>
	<div class="sabha-meta-grid">
		<div class="sabha-field"><strong>Name:</strong> <?php echo esc_html( $name ); ?></div>
		<div class="sabha-field"><strong>Intent:</strong> <?php echo esc_html( $intent ); ?></div>
		<div class="sabha-field"><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></div>
		<div class="sabha-field"><strong>Phone / WhatsApp:</strong> <?php echo esc_html( $phone ); ?></div>
		<div class="sabha-field"><strong>Discipline:</strong> <?php echo esc_html( $discipline ?: '—' ); ?></div>
		<div class="sabha-field"><strong>Grade Level:</strong> <?php echo esc_html( $grade ?: '—' ); ?></div>
		<div class="sabha-field sabha-full">
			<strong>Message:</strong>
			<div style="background:#f9f6f0;padding:12px;border:1px solid #e2d9c8;border-radius:6px;margin-top:6px;">
				<?php echo nl2br( esc_html( $message ) ); ?>
			</div>
		</div>
		<div class="sabha-field">
			<label for="sabha_status"><strong>Workflow Status</strong></label>
			<select id="sabha_status" name="sabha_status">
				<?php foreach ( array( 'New', 'Contacted', 'Enrolled', 'Archived' ) as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="sabha-field sabha-full">
			<label for="sabha_notes"><strong>Admin Internal Notes</strong></label>
			<textarea id="sabha_notes" name="sabha_notes" rows="4"><?php echo esc_textarea( $notes ); ?></textarea>
		</div>
	</div>
	<?php
}

function sabha_save_post_meta( $post_id ) {
	if ( ! isset( $_POST['sabha_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sabha_meta_nonce'] ) ), 'sabha_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'taip_title_ta'        => '_taip_title_ta',
		'taip_levels_ta'       => '_taip_levels_ta',
		'taip_levels_en'       => '_taip_levels_en',
		'taip_duration_ta'     => '_taip_duration_ta',
		'taip_duration_en'     => '_taip_duration_en',
		'taip_eligibility_ta'  => '_taip_eligibility_ta',
		'taip_eligibility_en'  => '_taip_eligibility_en',
		'taip_news_cat'         => '_taip_news_cat',
		'taip_news_date'        => '_taip_news_date',
		'taip_news_gallery_ids' => '_taip_news_gallery_ids',
		'taip_name_ta'         => '_taip_name_ta',
		'taip_role_ta'         => '_taip_role_ta',
		'taip_role_en'         => '_taip_role_en',
		'taip_discipline'      => '_taip_discipline',
		'sabha_tamil_title'    => '_sabha_tamil_title',
		'sabha_album_category' => '_sabha_album_category',
		'sabha_album_year'     => '_sabha_album_year',
		'sabha_gallery_ids'    => '_sabha_gallery_ids',
		'sabha_video_type'     => '_sabha_video_type',
		'sabha_video_tag'      => '_sabha_video_tag',
		'sabha_status'         => '_sabha_status',
	);

	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'taip_desc_ta'        => '_taip_desc_ta',
		'taip_syllabus_ta'    => '_taip_syllabus_ta',
		'taip_syllabus_en'    => '_taip_syllabus_en',
		'taip_bio_ta'         => '_taip_bio_ta',
		'taip_bio_en'         => '_taip_bio_en',
		'sabha_external_urls' => '_sabha_external_urls',
		'sabha_notes'         => '_sabha_notes',
	);

	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$url_fields = array(
		'taip_pdf_url'        => '_taip_pdf_url',
		'taip_news_video_url' => '_taip_news_video_url',
		'sabha_video_url'     => '_sabha_video_url',
		'sabha_poster_url'    => '_sabha_poster_url',
	);

	foreach ( $url_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, esc_url_raw( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post', 'sabha_save_post_meta' );
