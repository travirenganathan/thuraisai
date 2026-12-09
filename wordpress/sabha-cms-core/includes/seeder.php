<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed starter pages, brand defaults, and clearly labeled placeholder CPT entries
 * for Thiruvavaduthurai Adheenam Isai Palli.
 */
function sabha_seed_default_content( $force_items = false ) {
	$seeded = 0;

	// 1. Seed default brand settings if empty or forced
	$existing_settings = get_option( 'sabha_brand_settings', array() );
	if ( empty( $existing_settings ) || $force_items ) {
		$defaults = sabha_get_default_settings();
		update_option( 'sabha_brand_settings', wp_parse_args( $existing_settings, $defaults ) );
	}

	// 2. Create the 6 site pages with their custom templates (if missing)
	$pages = array(
		array(
			'slug'     => 'about',
			'title'    => 'About Us',
			'template' => 'page-about.php',
		),
		array(
			'slug'     => 'courses',
			'title'    => 'Courses',
			'template' => 'page-courses.php',
		),
		array(
			'slug'     => 'faculty',
			'title'    => 'Faculty',
			'template' => 'page-faculty.php',
		),
		array(
			'slug'     => 'news',
			'title'    => 'News & Updates',
			'template' => 'page-news.php',
		),
		array(
			'slug'     => 'gallery',
			'title'    => 'Gallery',
			'template' => 'page-gallery.php',
		),
		array(
			'slug'     => 'contact',
			'title'    => 'Contact Us',
			'template' => 'page-contact.php',
		),
	);

	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p['slug'] );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_title'  => $p['title'],
					'post_name'   => $p['slug'],
					'post_status' => 'publish',
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $p['template'] );
				$seeded++;
			}
		}
	}

	if ( ! $force_items && wp_count_posts( 'taip_course' )->publish > 0 ) {
		return $seeded;
	}

	// 3. Seed 6 Courses (taip_course) with placeholder details until confirmed
	if ( 0 === (int) wp_count_posts( 'taip_course' )->publish ) {
		$courses = array(
			array(
				'order'      => 1,
				'title_en'   => 'Thevaram',
				'title_ta'   => 'தேவாரம்',
				'desc_en'    => 'Traditional Thirumurai and Pann-based devotional singing rooted in Saiva temple heritage.',
				'desc_ta'    => 'சைவத் திருக்கோவில் மரபுப்படி பண்ணிசையுடன் தேவாரம் மற்றும் திருமுறைப் பாடல்கள் கற்பிக்கப்படுகின்றன.',
				'syll_en'    => 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Beginner to Advanced (Placeholder)',
				'levels_ta'  => 'அடிப்படை முதல் மேம்பட்ட நிலை வரை (மாதிரி)',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
			array(
				'order'      => 2,
				'title_en'   => 'Bharatham',
				'title_ta'   => 'பரதம்',
				'desc_en'    => 'Classical Bharatanatyam training covering Adavus, Abhinaya, Tala, and stage presentation.',
				'desc_ta'    => 'அடவுகள், அபிநயம், தாளம் மற்றும் மேடை நிகழ்ச்சிப் பயிற்சியுடன் கூடிய பரதநாட்டியப் பயிற்சி.',
				'syll_en'    => function_exists( 'taip_get_extracted_syllabus' ) ? taip_get_extracted_syllabus( 'bharatham', false ) : 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => function_exists( 'taip_get_extracted_syllabus' ) ? taip_get_extracted_syllabus( 'bharatham', true ) : 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Pre-Grade to Eighth Grade',
				'levels_ta'  => 'முன்நிலை முதல் எட்டாம் நிலை வரை',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
			array(
				'order'      => 3,
				'title_en'   => 'Paattu (Vocal Music)',
				'title_ta'   => 'பாட்டு (இசை)',
				'desc_en'    => 'Structured Carnatic vocal training from Sarali Varisai to Kritis and devotional songs.',
				'desc_ta'    => 'சரளி வரிசை முதல் கீர்த்தனைகள் மற்றும் பக்திப் பாடல்கள் வரை முறைப்படுத்தப்பட்ட இசைப் பயிற்சி.',
				'syll_en'    => function_exists( 'taip_get_extracted_syllabus' ) ? taip_get_extracted_syllabus( 'paattu', false ) : 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => function_exists( 'taip_get_extracted_syllabus' ) ? taip_get_extracted_syllabus( 'paattu', true ) : 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Pre-Grade to Fifth Grade',
				'levels_ta'  => 'முன்நிலை முதல் ஐந்தாம் நிலை வரை',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
			array(
				'order'      => 4,
				'title_en'   => 'Oviyam (Fine Arts & Drawing)',
				'title_ta'   => 'ஓவியம்',
				'desc_en'    => 'Traditional drawing, sketching, and South Indian cultural art foundations.',
				'desc_ta'    => 'பாரம்பரிய ஓவியம், வரைகலை மற்றும் தமிழ் பண்பாட்டுக் கலைப் பயிற்சிகள்.',
				'syll_en'    => 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Beginner to Intermediate (Placeholder)',
				'levels_ta'  => 'அடிப்படை முதல் இடைநிலை வரை (மாதிரி)',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
			array(
				'order'      => 5,
				'title_en'   => 'Yoga',
				'title_ta'   => 'யோகா',
				'desc_en'    => 'Asanas, Pranayama, and concentration practices supporting physical and artistic discipline.',
				'desc_ta'    => 'உடல் நலன் மற்றும் மன ஒருமைப்பாட்டிற்கான ஆசனங்கள் மற்றும் பிராணாயாமப் பயிற்சி.',
				'syll_en'    => 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Foundation & Regular Practice (Placeholder)',
				'levels_ta'  => 'அடிப்படை மற்றும் தொடர் பயிற்சி (மாதிரி)',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
			array(
				'order'      => 6,
				'title_en'   => 'Silambam & Folk Arts',
				'title_ta'   => 'சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள்',
				'desc_en'    => 'Traditional Tamil martial art Silambam and folk art traditions.',
				'desc_ta'    => 'தமிழர் பாரம்பரிய சிலம்பக் கலை மற்றும் நாட்டுப்புறக் கலைப் பயிற்சிகள்.',
				'syll_en'    => 'Placeholder: Confirmed syllabus modules will be updated by the institution.',
				'syll_ta'    => 'பாடத்திட்ட விவரங்கள் விரைவில் சேர்க்கப்படும்.',
				'levels_en'  => 'Beginner to Advanced (Placeholder)',
				'levels_ta'  => 'அடிப்படை முதல் மேம்பட்ட நிலை வரை (மாதிரி)',
				'dur_en'     => 'To be confirmed',
				'dur_ta'     => 'உறுதி செய்யப்படும்',
				'elig_en'    => 'Open to all interested learners (Placeholder)',
				'elig_ta'    => 'ஆர்வமுள்ள அனைவரும் (மாதிரி)',
			),
		);

		foreach ( $courses as $c ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'taip_course',
					'post_title'   => $c['title_en'],
					'post_content' => $c['desc_en'],
					'post_status'  => 'publish',
					'menu_order'   => $c['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_taip_title_ta', $c['title_ta'] );
				update_post_meta( $pid, '_taip_desc_ta', $c['desc_ta'] );
				update_post_meta( $pid, '_taip_syllabus_en', $c['syll_en'] );
				update_post_meta( $pid, '_taip_syllabus_ta', $c['syll_ta'] );
				update_post_meta( $pid, '_taip_levels_en', $c['levels_en'] );
				update_post_meta( $pid, '_taip_levels_ta', $c['levels_ta'] );
				update_post_meta( $pid, '_taip_duration_en', $c['dur_en'] );
				update_post_meta( $pid, '_taip_duration_ta', $c['dur_ta'] );
				update_post_meta( $pid, '_taip_eligibility_en', $c['elig_en'] );
				update_post_meta( $pid, '_taip_eligibility_ta', $c['elig_ta'] );
				$seeded++;
			}
		}
	}

	// 4. Seed starter News & Updates (taip_news)
	if ( 0 === (int) wp_count_posts( 'taip_news' )->publish ) {
		$news_items = array(
			array(
				'cat'      => 'announcements',
				'date'     => gmdate( 'Y-m-d' ),
				'title_en' => 'Admissions Open for Classical Arts Batches (Placeholder)',
				'title_ta' => 'பாரம்பரியக் கலைப் பயிற்சி சேர்க்கை அறிவிப்பு (மாதிரி)',
				'desc_en'  => 'Admissions are open for Thevaram, Bharatham, Paattu, Oviyam, Yoga, Silambam, and Nattupura Kalaigal. Contact 9750021080.',
				'desc_ta'  => 'தேவாரம், பரதம், பாட்டு, ஓவியம், யோகா, சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள் பயிற்சிக்கு சேர்க்கை நடைபெறுகிறது. தொடர்புக்கு: 9750021080.',
			),
			array(
				'cat'      => 'programmes',
				'date'     => gmdate( 'Y-m-d' ),
				'title_en' => 'Temple Festival Student Showcase (Placeholder)',
				'title_ta' => 'திருக்கோவில் விழா மாணவர் கலை நிகழ்ச்சி (மாதிரி)',
				'desc_en'  => 'Students present classical dance, devotional music, and folk art performances during temple festivals.',
				'desc_ta'  => 'திருக்கோவில் விழாக்களில் மாணவர்கள் பரதம், இசை மற்றும் நாட்டுப்புறக் கலை நிகழ்ச்சிகளை வழங்குகின்றனர்.',
			),
			array(
				'cat'      => 'programmes',
				'date'     => gmdate( 'Y-m-d' ),
				'title_en' => 'Special Workshops: Bharatham, Nattuvangam & Vocal Music (Placeholder)',
				'title_ta' => 'சிறப்புப் பயிற்சிப் பட்டறைகள்: பரதம், நட்டுவாங்கம் & இசை (மாதிரி)',
				'desc_en'  => 'Intensive workshops conducted in Bharatham, Nattuvangam, Vocal Music, Folk Dance, and Handicraft Making.',
				'desc_ta'  => 'பரதம், நட்டுவாங்கம், வாய்ப்பாட்டு, நாட்டுப்புற நடனம் மற்றும் கைவினைப் பொருட்கள் தயாரிப்புப் பட்டறைகள்.',
			),
		);

		foreach ( $news_items as $item ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'taip_news',
					'post_title'   => $item['title_en'],
					'post_content' => $item['desc_en'],
					'post_status'  => 'publish',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_taip_news_cat', $item['cat'] );
				update_post_meta( $pid, '_taip_news_date', $item['date'] );
				update_post_meta( $pid, '_taip_title_ta', $item['title_ta'] );
				update_post_meta( $pid, '_taip_desc_ta', $item['desc_ta'] );
				$seeded++;
			}
		}
	}

	// 5. Seed placeholder Faculty profiles (never invent real names)
	if ( 0 === (int) wp_count_posts( 'taip_faculty' )->publish ) {
		$faculty_items = array(
			array(
				'name_en'    => 'Faculty Profile 1 (Placeholder)',
				'name_ta'    => 'ஆசிரியர் விவரம் 1 (மாதிரி)',
				'role_en'    => 'Thevaram & Thirumurai Instructor',
				'role_ta'    => 'தேவாரம் & திருமுறை ஆசிரியர்',
				'discipline' => 'Thevaram',
				'bio_en'     => 'Verified faculty biography, qualifications, and portrait will be added here.',
				'bio_ta'     => 'ஆசிரியரின் கல்வித் தகுதி, அனுபவம் மற்றும் புகைப்படம் விரைவில் சேர்க்கப்படும்.',
			),
			array(
				'name_en'    => 'Faculty Profile 2 (Placeholder)',
				'name_ta'    => 'ஆசிரியர் விவரம் 2 (மாதிரி)',
				'role_en'    => 'Bharatanatyam Instructor',
				'role_ta'    => 'பரதநாட்டிய ஆசிரியர்',
				'discipline' => 'Bharatham',
				'bio_en'     => 'Verified faculty biography, qualifications, and portrait will be added here.',
				'bio_ta'     => 'ஆசிரியரின் கல்வித் தகுதி, அனுபவம் மற்றும் புகைப்படம் விரைவில் சேர்க்கப்படும்.',
			),
			array(
				'name_en'    => 'Faculty Profile 3 (Placeholder)',
				'name_ta'    => 'ஆசிரியர் விவரம் 3 (மாதிரி)',
				'role_en'    => 'Carnatic Vocal Music Instructor',
				'role_ta'    => 'கர்நாடக இசை ஆசிரியர்',
				'discipline' => 'Paattu',
				'bio_en'     => 'Verified faculty biography, qualifications, and portrait will be added here.',
				'bio_ta'     => 'ஆசிரியரின் கல்வித் தகுதி, அனுபவம் மற்றும் புகைப்படம் விரைவில் சேர்க்கப்படும்.',
			),
		);

		foreach ( $faculty_items as $f ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'taip_faculty',
					'post_title'   => $f['name_en'],
					'post_content' => $f['bio_en'],
					'post_status'  => 'publish',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_taip_name_ta', $f['name_ta'] );
				update_post_meta( $pid, '_taip_role_en', $f['role_en'] );
				update_post_meta( $pid, '_taip_role_ta', $f['role_ta'] );
				update_post_meta( $pid, '_taip_discipline', $f['discipline'] );
				update_post_meta( $pid, '_taip_bio_en', $f['bio_en'] );
				update_post_meta( $pid, '_taip_bio_ta', $f['bio_ta'] );
				$seeded++;
			}
		}
	}

	return $seeded;
}
