<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Custom Post Types for Thiruvavaduthurai Adheenam Isai Palli CMS.
 */
function sabha_register_post_types() {
	// 1. Courses CPT (taip_course)
	register_post_type(
		'taip_course',
		array(
			'labels'        => array(
				'name'          => 'Courses',
				'singular_name' => 'Course',
				'add_new_item'  => 'Add New Course',
				'edit_item'     => 'Edit Course',
				'menu_name'     => 'Courses',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
			'has_archive'   => false,
		)
	);

	// 2. News & Updates CPT (taip_news)
	register_post_type(
		'taip_news',
		array(
			'labels'        => array(
				'name'          => 'News & Updates',
				'singular_name' => 'News Item',
				'add_new_item'  => 'Add News / Programme',
				'edit_item'     => 'Edit News / Programme',
				'menu_name'     => 'News & Updates',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'rewrite'       => array( 'slug' => 'updates' ),
			'menu_icon'     => 'dashicons-megaphone',
			'menu_position' => 22,
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
			'has_archive'   => false,
		)
	);

	// 3. Faculty CPT (taip_faculty)
	register_post_type(
		'taip_faculty',
		array(
			'labels'        => array(
				'name'          => 'Faculty',
				'singular_name' => 'Faculty Member',
				'add_new_item'  => 'Add Faculty Member',
				'edit_item'     => 'Edit Faculty Member',
				'menu_name'     => 'Faculty',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 23,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'has_archive'   => false,
		)
	);

	// 4. Gallery Albums CPT (kept for backward compatibility, hidden from sidebar)
	register_post_type(
		'gallery_album',
		array(
			'labels'        => array(
				'name'          => 'Gallery Photos',
				'singular_name' => 'Gallery Album',
			),
			'public'        => true,
			'show_ui'       => false,
			'show_in_menu'  => false,
			'supports'      => array( 'title', 'thumbnail' ),
		)
	);

	// 5. Gallery Videos CPT (kept for backward compatibility, hidden from sidebar)
	register_post_type(
		'video_item',
		array(
			'labels'        => array(
				'name'          => 'Gallery Videos',
				'singular_name' => 'Video',
			),
			'public'        => true,
			'show_ui'       => false,
			'show_in_menu'  => false,
			'supports'      => array( 'title', 'excerpt', 'thumbnail' ),
		)
	);

	// 6. Inquiries & Registrations Inbox CPT
	register_post_type(
		'inquiry',
		array(
			'labels'       => array(
				'name'          => 'Inquiries Inbox',
				'singular_name' => 'Inquiry',
				'edit_item'     => 'View / Update Inquiry',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 26,
			'supports'     => array( 'title' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'sabha_register_post_types' );

/**
 * Custom admin columns for Courses, News & Updates, Faculty, and Inquiries.
 */
function taip_course_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => 'Course (English)',
		'title_ta' => 'Course (Tamil)',
		'duration' => 'Duration',
		'order'    => 'Order',
		'date'     => 'Date',
	);
}
add_filter( 'manage_taip_course_posts_columns', 'taip_course_columns' );

function taip_course_column_values( $column, $post_id ) {
	if ( 'title_ta' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_title_ta', true ) ?: '—' );
	} elseif ( 'duration' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_duration_en', true ) ?: '—' );
	} elseif ( 'order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_taip_course_posts_custom_column', 'taip_course_column_values', 10, 2 );

function taip_news_columns( $columns ) {
	return array(
		'cb'        => $columns['cb'],
		'title'     => 'Title (English)',
		'title_ta'  => 'Title (Tamil)',
		'news_date' => 'Event / Notice Date',
		'date'      => 'Published',
	);
}
add_filter( 'manage_taip_news_posts_columns', 'taip_news_columns' );

function taip_news_column_values( $column, $post_id ) {
	if ( 'title_ta' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_title_ta', true ) ?: '—' );
	} elseif ( 'news_cat' === $column ) {
		$cat = get_post_meta( $post_id, '_taip_news_cat', true ) ?: 'programmes';
		$bg  = ( 'announcements' === $cat ) ? '#8B1420' : '#803B0B';
		echo '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;font-size:11px;font-weight:600;background:' . esc_attr( $bg ) . ';">' . esc_html( ucfirst( $cat ) ) . '</span>';
	} elseif ( 'news_date' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_news_date', true ) ?: get_the_date( 'Y-m-d', $post_id ) );
	}
}
add_action( 'manage_taip_news_posts_custom_column', 'taip_news_column_values', 10, 2 );

function taip_faculty_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => 'Name (English)',
		'name_ta'    => 'Name (Tamil)',
		'discipline' => 'Discipline',
		'role'       => 'Role',
		'date'       => 'Date',
	);
}
add_filter( 'manage_taip_faculty_posts_columns', 'taip_faculty_columns' );

function taip_faculty_column_values( $column, $post_id ) {
	if ( 'name_ta' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_name_ta', true ) ?: '—' );
	} elseif ( 'discipline' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_discipline', true ) ?: '—' );
	} elseif ( 'role' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_taip_role_en', true ) ?: '—' );
	}
}
add_action( 'manage_taip_faculty_posts_custom_column', 'taip_faculty_column_values', 10, 2 );

function sabha_inquiry_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => 'Applicant / Sender',
		'intent'     => 'Intent',
		'discipline' => 'Discipline / Grade',
		'contact'    => 'Email & Phone',
		'status'     => 'Status',
		'date'       => 'Submitted',
	);
}
add_filter( 'manage_inquiry_posts_columns', 'sabha_inquiry_columns' );

function sabha_inquiry_column_values( $column, $post_id ) {
	switch ( $column ) {
		case 'intent':
			echo esc_html( get_post_meta( $post_id, '_sabha_intent', true ) ?: 'General' );
			break;
		case 'discipline':
			$disc  = get_post_meta( $post_id, '_sabha_discipline', true );
			$grade = get_post_meta( $post_id, '_sabha_grade', true );
			echo esc_html( trim( $disc . ( $grade ? " — $grade" : '' ) ) ?: '—' );
			break;
		case 'contact':
			$email = get_post_meta( $post_id, '_sabha_email', true );
			$phone = get_post_meta( $post_id, '_sabha_phone', true );
			echo esc_html( $email ) . '<br><small>' . esc_html( $phone ) . '</small>';
			break;
		case 'status':
			$status = get_post_meta( $post_id, '_sabha_status', true ) ?: 'New';
			$colors = array(
				'New'       => '#8B1420',
				'Contacted' => '#B86B1B',
				'Enrolled'  => '#1E6B3B',
				'Archived'  => '#666666',
			);
			$bg = isset( $colors[ $status ] ) ? $colors[ $status ] : '#555';
			echo '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;font-size:11px;font-weight:600;background:' . esc_attr( $bg ) . ';">' . esc_html( $status ) . '</span>';
			break;
	}
}
add_action( 'manage_inquiry_posts_custom_column', 'sabha_inquiry_column_values', 10, 2 );

/**
 * Add CSV Export button on the Inquiries Inbox screen.
 */
function sabha_inquiry_export_button( $which ) {
	global $typenow;
	if ( 'inquiry' === $typenow && 'top' === $which ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=sabha_export_inquiries' ), 'sabha_export_inquiries' );
		echo '<a href="' . esc_url( $url ) . '" class="button button-primary" style="margin-left:8px;">Export Inquiries CSV</a>';
	}
}
add_action( 'manage_posts_extra_tablenav', 'sabha_inquiry_export_button' );

function sabha_handle_export_inquiries() {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'sabha_export_inquiries' ) ) {
		wp_die( 'Unauthorized' );
	}

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=isai-palli-inquiries-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'ID', 'Date', 'Name', 'Email', 'Phone', 'Intent', 'Discipline', 'Grade', 'Status', 'Message', 'Admin Notes' ) );

	$posts = get_posts(
		array(
			'post_type'      => 'inquiry',
			'posts_per_page' => -1,
			'post_status'    => 'any',
		)
	);

	foreach ( $posts as $post ) {
		fputcsv(
			$out,
			array(
				$post->ID,
				$post->post_date,
				get_post_meta( $post->ID, '_sabha_name', true ),
				get_post_meta( $post->ID, '_sabha_email', true ),
				get_post_meta( $post->ID, '_sabha_phone', true ),
				get_post_meta( $post->ID, '_sabha_intent', true ),
				get_post_meta( $post->ID, '_sabha_discipline', true ),
				get_post_meta( $post->ID, '_sabha_grade', true ),
				get_post_meta( $post->ID, '_sabha_status', true ) ?: 'New',
				get_post_meta( $post->ID, '_sabha_message', true ),
				get_post_meta( $post->ID, '_sabha_notes', true ),
			)
		);
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_sabha_export_inquiries', 'sabha_handle_export_inquiries' );
