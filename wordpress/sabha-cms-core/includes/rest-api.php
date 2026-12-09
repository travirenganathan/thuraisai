<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom Headless REST API routes under /wp-json/sabha/v1/.
 */
function sabha_register_rest_routes() {
	register_rest_route(
		'sabha/v1',
		'/bootstrap',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_bootstrap',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/exams',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_exams',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/programs',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_programs',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/gallery',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_gallery',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/videos',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_videos',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/search',
		array(
			'methods'             => 'GET',
			'callback'            => 'sabha_rest_search',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'sabha/v1',
		'/inquiry',
		array(
			'methods'             => array( 'POST', 'OPTIONS' ),
			'callback'            => 'sabha_rest_create_inquiry',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'sabha_register_rest_routes' );

function sabha_split_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	return array_values(
		array_filter(
			array_map( 'trim', $lines ),
			function ( $line ) {
				return $line !== '';
			}
		)
	);
}

function sabha_rest_bootstrap() {
	$settings = wp_parse_args( get_option( 'sabha_brand_settings', array() ), sabha_get_default_settings() );
	$hero     = json_decode( (string) $settings['hero_slides_json'], true );
	$services = json_decode( (string) $settings['services_json'], true );

	$disciplines = get_terms(
		array(
			'taxonomy'   => 'exam_discipline',
			'hide_empty' => false,
		)
	);

	$discipline_list = array();
	if ( ! is_wp_error( $disciplines ) ) {
		foreach ( $disciplines as $term ) {
			$discipline_list[] = array(
				'slug'        => $term->slug,
				'name'        => $term->name,
				'description' => $term->description,
				'count'       => (int) $term->count,
			);
		}
	}

	return rest_ensure_response(
		array(
			'brand'       => array(
				'nameEn'        => $settings['brand_name_en'],
				'nameTa'        => $settings['brand_name_ta'],
				'acronym'       => $settings['brand_acronym'],
				'taglineEn'     => $settings['tagline_en'],
				'taglineTa'     => $settings['tagline_ta'],
				'foundedYear'   => $settings['founded_year'],
				'logoUrl'       => $settings['logo_url'],
				'copyrightText' => $settings['copyright_text'],
				'colors'        => array(
					'primary'   => $settings['color_primary'],
					'secondary' => $settings['color_secondary'],
					'gold'      => $settings['color_gold'],
					'ivory'     => $settings['color_ivory'],
					'granite'   => $settings['color_granite'],
				),
			),
			'contact'     => array(
				'email'        => $settings['contact_email'],
				'phone'        => $settings['contact_phone'],
				'whatsapp'     => $settings['whatsapp_number'],
				'addressLine1' => $settings['address_line_1'],
				'addressLine2' => $settings['address_line_2'],
				'mapsUrl'      => $settings['maps_url'],
				'youtubeUrl'   => $settings['youtube_url'],
				'instagramUrl' => $settings['instagram_url'],
				'facebookUrl'  => $settings['facebook_url'],
			),
			'content'     => array(
				'aboutEn'    => $settings['about_en'],
				'aboutTa'    => $settings['about_ta'],
				'missionEn'  => $settings['mission_en'],
				'heroSlides' => is_array( $hero ) ? $hero : array(),
				'services'   => is_array( $services ) ? $services : array(),
			),
			'disciplines' => $discipline_list,
		)
	);
}

function sabha_rest_exams( WP_REST_Request $request ) {
	$discipline_slug = sanitize_text_field( (string) $request->get_param( 'discipline' ) );
	$args            = array(
		'post_type'      => 'grade_exam',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'meta_key'       => '_sabha_grade_order',
		'orderby'        => 'meta_value_num',
		'order'          => 'ASC',
	);

	if ( $discipline_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'exam_discipline',
				'field'    => 'slug',
				'terms'    => $discipline_slug,
			),
		);
	}

	$posts = get_posts( $args );
	$items = array();
	foreach ( $posts as $post ) {
		$terms      = wp_get_post_terms( $post->ID, 'exam_discipline' );
		$discipline = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0] : null;
		$items[]    = array(
			'id'             => $post->ID,
			'slug'           => $post->post_name,
			'title'          => $post->post_title,
			'tamilTitle'     => get_post_meta( $post->ID, '_sabha_tamil_title', true ),
			'discipline'     => $discipline ? $discipline->name : 'General',
			'disciplineSlug' => $discipline ? $discipline->slug : 'general',
			'gradeOrder'     => (int) get_post_meta( $post->ID, '_sabha_grade_order', true ),
			'tierBadge'      => get_post_meta( $post->ID, '_sabha_grade_badge', true ) ?: 'Graded',
			'practical'      => sabha_split_lines( get_post_meta( $post->ID, '_sabha_practical_items', true ) ),
			'theory'         => sabha_split_lines( get_post_meta( $post->ID, '_sabha_theory_items', true ) ),
			'syllabusPdfUrl' => get_post_meta( $post->ID, '_sabha_syllabus_pdf', true ),
		);
	}

	return rest_ensure_response( $items );
}

function sabha_rest_programs( WP_REST_Request $request ) {
	$category = sanitize_text_field( (string) $request->get_param( 'category' ) );
	$slug     = sanitize_text_field( (string) $request->get_param( 'slug' ) );

	$args = array(
		'post_type'      => 'program',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( $slug ) {
		$args['name'] = $slug;
	}
	if ( $category ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'program_category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$posts = get_posts( $args );
	$items = array();
	foreach ( $posts as $post ) {
		$cats      = wp_get_post_terms( $post->ID, 'program_category' );
		$cat_names = ! is_wp_error( $cats ) ? wp_list_pluck( $cats, 'name' ) : array();
		$cat_slugs = ! is_wp_error( $cats ) ? wp_list_pluck( $cats, 'slug' ) : array();
		$thumb     = get_the_post_thumbnail_url( $post->ID, 'large' );

		$items[] = array(
			'id'            => $post->ID,
			'slug'          => $post->post_name,
			'title'         => $post->post_title,
			'tamilTitle'    => get_post_meta( $post->ID, '_sabha_tamil_title', true ),
			'excerpt'       => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'tamilExcerpt'  => get_post_meta( $post->ID, '_sabha_tamil_excerpt', true ),
			'contentHtml'   => apply_filters( 'the_content', $post->post_content ),
			'eventDate'     => get_post_meta( $post->ID, '_sabha_event_date', true ) ?: get_the_date( 'Y-m-d', $post ),
			'venue'         => get_post_meta( $post->ID, '_sabha_venue', true ),
			'featured'      => get_post_meta( $post->ID, '_sabha_is_featured', true ) === '1',
			'categories'    => $cat_names,
			'categorySlugs' => $cat_slugs,
			'imageUrl'      => $thumb ?: '',
		);
	}

	return rest_ensure_response( $items );
}

function sabha_rest_gallery() {
	$posts  = get_posts(
		array(
			'post_type'      => 'gallery_album',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$albums = array();

	foreach ( $posts as $post ) {
		$ids_raw  = get_post_meta( $post->ID, '_sabha_gallery_ids', true );
		$ext_raw  = get_post_meta( $post->ID, '_sabha_external_urls', true );
		$ids      = array_filter( array_map( 'absint', explode( ',', (string) $ids_raw ) ) );
		$photos   = array();

		foreach ( $ids as $img_id ) {
			$full = wp_get_attachment_image_url( $img_id, 'large' );
			if ( $full ) {
				$photos[] = array(
					'url'     => $full,
					'caption' => wp_get_attachment_caption( $img_id ) ?: get_the_title( $img_id ),
				);
			}
		}

		foreach ( sabha_split_lines( $ext_raw ) as $url ) {
			$photos[] = array(
				'url'     => esc_url_raw( $url ),
				'caption' => $post->post_title,
			);
		}

		$albums[] = array(
			'id'       => $post->ID,
			'slug'     => $post->post_name,
			'title'    => $post->post_title,
			'category' => get_post_meta( $post->ID, '_sabha_album_category', true ) ?: 'Events',
			'year'     => get_post_meta( $post->ID, '_sabha_album_year', true ) ?: gmdate( 'Y' ),
			'photos'   => $photos,
		);
	}

	return rest_ensure_response( $albums );
}

function sabha_rest_videos() {
	$posts  = get_posts(
		array(
			'post_type'      => 'video_item',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$videos = array();

	foreach ( $posts as $post ) {
		$videos[] = array(
			'id'          => $post->ID,
			'title'       => $post->post_title,
			'tamilTitle'  => get_post_meta( $post->ID, '_sabha_tamil_title', true ),
			'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'videoType'   => get_post_meta( $post->ID, '_sabha_video_type', true ) ?: 'youtube',
			'videoUrl'    => get_post_meta( $post->ID, '_sabha_video_url', true ),
			'posterUrl'   => get_post_meta( $post->ID, '_sabha_poster_url', true ) ?: get_the_post_thumbnail_url( $post->ID, 'large' ),
			'tag'         => get_post_meta( $post->ID, '_sabha_video_tag', true ) ?: 'Festival',
		);
	}

	return rest_ensure_response( $videos );
}

function sabha_rest_search( WP_REST_Request $request ) {
	$q = sanitize_text_field( (string) $request->get_param( 'q' ) );
	if ( strlen( $q ) < 2 ) {
		return rest_ensure_response( array() );
	}

	$posts   = get_posts(
		array(
			'post_type'      => array( 'grade_exam', 'program', 'gallery_album', 'video_item' ),
			's'              => $q,
			'posts_per_page' => 20,
			'post_status'    => 'publish',
		)
	);
	$results = array();
	foreach ( $posts as $post ) {
		$href = '/';
		if ( 'grade_exam' === $post->post_type ) {
			$terms = wp_get_post_terms( $post->ID, 'exam_discipline' );
			$slug  = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->slug : 'bharatanatyam';
			$href  = '/exams/' . $slug;
		} elseif ( 'program' === $post->post_type ) {
			$href = '/programs/' . $post->post_name;
		} elseif ( 'gallery_album' === $post->post_type ) {
			$href = '/gallery';
		} elseif ( 'video_item' === $post->post_type ) {
			$href = '/videos';
		}

		$results[] = array(
			'id'    => $post->ID,
			'type'  => $post->post_type,
			'title' => $post->post_title,
			'href'  => $href,
		);
	}

	return rest_ensure_response( $results );
}

function sabha_rest_create_inquiry( WP_REST_Request $request ) {
	if ( 'OPTIONS' === $request->get_method() ) {
		return rest_ensure_response( array( 'ok' => true ) );
	}

	$params     = $request->get_json_params() ?: $request->get_params();
	$name       = sanitize_text_field( (string) ( $params['name'] ?? '' ) );
	$email      = sanitize_email( (string) ( $params['email'] ?? '' ) );
	$phone      = sanitize_text_field( (string) ( $params['phone'] ?? '' ) );
	$intent     = sanitize_text_field( (string) ( $params['intent'] ?? 'General Contact' ) );
	$discipline = sanitize_text_field( (string) ( $params['discipline'] ?? '' ) );
	$grade      = sanitize_text_field( (string) ( $params['grade'] ?? '' ) );
	$message    = sanitize_textarea_field( (string) ( $params['message'] ?? '' ) );

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		return new WP_Error( 'invalid_inquiry', 'Please provide your name, a valid email, and a message.', array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'inquiry',
			'post_title'  => $name . ' — ' . $intent,
			'post_status' => 'publish',
		)
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'save_failed', 'Unable to save inquiry.', array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, '_sabha_name', $name );
	update_post_meta( $post_id, '_sabha_email', $email );
	update_post_meta( $post_id, '_sabha_phone', $phone );
	update_post_meta( $post_id, '_sabha_intent', $intent );
	update_post_meta( $post_id, '_sabha_discipline', $discipline );
	update_post_meta( $post_id, '_sabha_grade', $grade );
	update_post_meta( $post_id, '_sabha_message', $message );
	update_post_meta( $post_id, '_sabha_status', 'New' );

	$settings    = wp_parse_args( get_option( 'sabha_brand_settings', array() ), sabha_get_default_settings() );
	$admin_email = $settings['contact_email'] ?: get_option( 'admin_email' );
	$subject     = sprintf( '[%s] New %s Inquiry from %s', $settings['brand_acronym'], $intent, $name );
	$body        = "Name: $name\nEmail: $email\nPhone: $phone\nIntent: $intent\nDiscipline: $discipline\nGrade: $grade\n\nMessage:\n$message";
	@wp_mail( $admin_email, $subject, $body );

	return rest_ensure_response(
		array(
			'ok'      => true,
			'id'      => $post_id,
			'message' => 'Thank you. Your inquiry has been received by our administration office.',
		)
	);
}

/**
 * Trigger Next.js ISR revalidation webhook when CMS content changes.
 */
function sabha_trigger_nextjs_revalidation() {
	$settings = get_option( 'sabha_brand_settings', array() );
	$url      = ! empty( $settings['nextjs_revalidate_url'] ) ? $settings['nextjs_revalidate_url'] : '';
	if ( ! $url ) {
		return;
	}

	wp_remote_post(
		$url,
		array(
			'timeout'  => 5,
			'blocking' => false,
			'headers'  => array(
				'Content-Type'     => 'application/json',
				'x-sabha-secret'   => (string) ( $settings['nextjs_secret'] ?? '' ),
			),
			'body'     => wp_json_encode( array( 'revalidatedAt' => time() ) ),
		)
	);
}
add_action( 'save_post_grade_exam', 'sabha_trigger_nextjs_revalidation' );
add_action( 'save_post_program', 'sabha_trigger_nextjs_revalidation' );
add_action( 'save_post_gallery_album', 'sabha_trigger_nextjs_revalidation' );
add_action( 'save_post_video_item', 'sabha_trigger_nextjs_revalidation' );
