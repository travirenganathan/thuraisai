<?php
/**
 * Template Name: Courses
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();

$courses = get_posts(
	array(
		'post_type'      => 'taip_course',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'கலைப் பாடத்திட்டம்' : 'Curriculum'; ?></p>
		<h1><?php echo $is_ta ? 'பாடப்பிரிவுகள்' : 'Courses'; ?></h1>
		<p class="taip-hero-intro" style="margin-top:10px;">
			<?php echo $is_ta
				? 'முறையான பாடத்திட்டம், அனுபவம் வாய்ந்த ஆசிரியர்களின் தனிப்பட்ட வழிகாட்டுதல் மற்றும் தரவரிசைத் தேர்வுகள்.'
				: 'Systematic syllabus, personal guidance from experienced teachers, and graded examinations.'; ?>
		</p>
	</div>
	<div class="taip-hero-frieze" aria-hidden="true">
		<span class="taip-frieze-line"></span>
		<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
		<span class="taip-frieze-line"></span>
	</div>
</section>

<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-bl' ); ?>
	<div class="taip-container taip-section-inner">
		<div style="text-align:center;margin-bottom:36px;">
			<p class="taip-eyebrow" style="margin:0 0 6px;"><?php echo $is_ta ? 'கலைப் பயிற்சிகள்' : 'Disciplines & Syllabi'; ?></p>
			<h2 class="taip-h2" style="margin:0;"><?php echo $is_ta ? 'நாம் கற்பிக்கும் பாடப்பிரிவுகள்' : 'Our Course Offerings'; ?></h2>
		</div>

		<?php if ( ! empty( $courses ) ) : ?>
			<div class="taip-grid-3">
				<?php
				foreach ( $courses as $c ) :
					$title    = $is_ta ? ( get_post_meta( $c->ID, '_taip_title_ta', true ) ?: $c->post_title ) : $c->post_title;
					$desc     = $is_ta ? ( get_post_meta( $c->ID, '_taip_desc_ta', true ) ?: $c->post_content ) : $c->post_content;
					$syllabus = $is_ta ? get_post_meta( $c->ID, '_taip_syllabus_ta', true ) : get_post_meta( $c->ID, '_taip_syllabus_en', true );
					$tpl_id   = 'taip-course-tpl-' . $c->ID;
					$wa_digits = preg_replace( '/\D+/', '', $brand['whatsapp'] );
					$wa_text   = $is_ta
						? sprintf( 'வணக்கம், %s-ல் "%s" பாடப்பிரிவு சேர்க்கை குறித்து விவரம் அறிய விரும்புகிறேன்.', $brand['name_ta'], $title )
						: sprintf( 'Hello, I would like to enquire about admission for the "%s" course at %s.', $title, $brand['name_en'] );
					$wa_url    = 'https://wa.me/91' . $wa_digits . '?text=' . rawurlencode( $wa_text );

					$is_placeholder_syll = empty( $syllabus )
						|| false !== strpos( $syllabus, 'Placeholder:' )
						|| false !== strpos( $syllabus, 'பாடத்திட்ட விவரங்கள் விரைவில்' );
					if ( $is_placeholder_syll ) {
						$extracted = taip_get_extracted_syllabus( $c->post_title . ' ' . $title, $is_ta );
						if ( ! empty( $extracted ) ) {
							$syllabus = $extracted;
						}
					}
					?>
					<article class="taip-card" style="display:flex;flex-direction:column;border-top:4px solid var(--kumkum);">
						<div style="padding:26px;display:flex;flex-direction:column;flex:1;">
							<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
								<?php echo taip_nataraja_point( 34 ); ?>
							</div>

							<h3 style="font-size:1.25rem;color:var(--kumkum);margin:0 0 10px;"><?php echo esc_html( $title ); ?></h3>
							<p style="flex:1;font-size:0.93rem;color:var(--muted);line-height:1.7;margin:0 0 20px;">
								<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $desc ), 24, '...' ) ); ?>
							</p>

							<div>
								<button
									type="button"
									class="taip-btn taip-btn-primary"
									data-taip-course-tpl="<?php echo esc_attr( $tpl_id ); ?>"
									data-taip-course-title="<?php echo esc_attr( $title ); ?>"
									style="width:100%;justify-content:center;padding:11px 18px;font-size:0.88rem;"
								>
									<?php echo $is_ta ? 'பாடத்திட்டம் & விவரங்கள் &rarr;' : 'View Syllabus &amp; Details &rarr;'; ?>
								</button>
							</div>
						</div>

						<!-- Hidden Syllabus & Details Template for Modal -->
						<template id="<?php echo esc_attr( $tpl_id ); ?>">
							<div style="font-size:1rem;line-height:1.85;color:var(--ink);border-left:3px solid var(--gold);padding-left:16px;margin-bottom:18px;">
								<?php echo wp_kses_post( wpautop( $desc ) ); ?>
							</div>

							<?php if ( $syllabus ) : ?>
								<?php echo taip_render_syllabus_block( $syllabus, 'modal-course-' . $c->ID, $is_ta ); ?>
							<?php endif; ?>

							<div style="margin-top:24px;padding-top:16px;border-top:1px solid rgba(217,155,38,0.35);display:flex;flex-wrap:wrap;gap:12px;">
								<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">
									<?php echo $is_ta ? 'வாட்ஸ்அப்பில் விசாரிக்க &rarr;' : 'Enquire on WhatsApp &rarr;'; ?>
								</a>
							</div>
						</template>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p><?php echo $is_ta ? '[பாடப்பிரிவுகளை wp-admin -> Courses வழியாக சேர்க்கவும்.]' : '[Add courses via wp-admin -> Courses.]'; ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- Open Admission Callout Band -->
<section class="taip-section taip-section-warm">
	<div class="taip-container taip-section-inner" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px;">
		<div>
			<p class="taip-eyebrow" style="margin:0 0 6px;"><?php echo $is_ta ? 'மாணவர் சேர்க்கை' : 'Admissions'; ?></p>
			<h2 class="taip-h2" style="margin:0 0 6px;"><?php echo $is_ta ? 'சேர்க்கைக்கு தொடர்பு கொள்ளவும்' : 'Ready to Begin Your Artistic Journey?'; ?></h2>
			<p style="margin:0;color:var(--muted);">
				<?php echo esc_html( $is_ta ? $brand['addr_ta'] : $brand['addr_en'] ); ?>
			</p>
		</div>
		<div style="display:flex;flex-wrap:wrap;gap:12px;">
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="taip-btn taip-btn-primary">
				<?php echo $is_ta ? 'தொடர்பு கொள்ள &rarr;' : 'Contact for Admission &rarr;'; ?>
			</a>
			<a href="https://wa.me/91<?php echo esc_attr( preg_replace( '/\D+/', '', $brand['whatsapp'] ) ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-outline" style="color:var(--kumkum);border-color:var(--kumkum);">
				WhatsApp: <?php echo esc_html( $brand['whatsapp'] ); ?>
			</a>
		</div>
	</div>
</section>

<!-- Spacious Course Syllabus Modal Viewer -->
<div class="taip-modal-backdrop" id="taip-course-modal" hidden>
	<div class="taip-modal" style="max-width:780px;width:94vw;max-height:88vh;display:flex;flex-direction:column;">
		<div class="taip-modal-head" style="flex-shrink:0;">
			<span id="taip-course-modal-title" style="font-size:1.1rem;font-weight:700;color:var(--gold);"></span>
			<button type="button" id="taip-course-modal-close" style="background:none;border:none;color:var(--cream-ring);font-size:1.45rem;cursor:pointer;line-height:1;">&times;</button>
		</div>
		<div id="taip-course-modal-body" style="padding:26px;overflow-y:auto;"></div>
	</div>
</div>

<?php get_footer(); ?>
