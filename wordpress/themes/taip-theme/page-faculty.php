<?php
/**
 * Template Name: Faculty
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );

$faculty = get_posts(
	array(
		'post_type'      => 'taip_faculty',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	)
);
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'குருமார்கள் & ஆசிரியர்கள்' : 'Teaching Panel'; ?></p>
		<h1><?php echo $is_ta ? 'ஆசிரியர்கள்' : 'Faculty'; ?></h1>
	</div>
	<div class="taip-hero-frieze" aria-hidden="true">
		<span class="taip-frieze-line"></span>
		<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
		<span class="taip-frieze-line"></span>
	</div>
</section>

<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-bl' ); ?>
	<div class="taip-container taip-section-inner">
		<div class="taip-grid-3">
			<?php
			if ( ! empty( $faculty ) ) :
				foreach ( $faculty as $fp ) :
					$role_ta = get_post_meta( $fp->ID, '_taip_role_ta', true );
					$role_en = get_post_meta( $fp->ID, '_taip_role_en', true );
					$name_ta = get_post_meta( $fp->ID, '_taip_name_ta', true ) ?: $fp->post_title;
					$bio_ta  = get_post_meta( $fp->ID, '_taip_bio_ta', true ) ?: $fp->post_excerpt;
					$bio_en  = get_post_meta( $fp->ID, '_taip_bio_en', true ) ?: $fp->post_content;
					$disc    = get_post_meta( $fp->ID, '_taip_discipline', true );
					$img     = get_the_post_thumbnail_url( $fp->ID, 'medium' );
					?>
					<button
						type="button"
						class="taip-card"
						style="text-align:left;cursor:pointer;padding:0;"
						data-taip-faculty="1"
						data-role="<?php echo esc_attr( $is_ta ? $role_ta : $role_en ); ?>"
						data-name="<?php echo esc_attr( $is_ta ? $name_ta : $fp->post_title ); ?>"
						data-disc="<?php echo esc_attr( $disc ); ?>"
						data-bio="<?php echo esc_attr( wp_strip_all_tags( $is_ta ? $bio_ta : $bio_en ) ); ?>"
					>
						<div style="aspect-ratio:4/3;background:rgba(253,230,184,0.6);display:flex;align-items:center;justify-content:center;overflow:hidden;">
							<?php if ( $img ) : ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $fp->post_title ); ?>" style="width:100%;height:100%;object-fit:cover;" />
							<?php else : ?>
								<span style="font-size:0.8rem;color:var(--bronze);"><?php echo $is_ta ? '[ஆசிரியர் புகைப்படம்]' : '[Faculty Photo]'; ?></span>
							<?php endif; ?>
						</div>
						<div style="padding:20px;">
							<p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 6px;"><?php echo esc_html( $is_ta ? $role_ta : $role_en ); ?></p>
							<h2 style="font-size:1.05rem;color:var(--ink);"><?php echo esc_html( $is_ta ? $name_ta : $fp->post_title ); ?></h2>
						</div>
					</button>
					<?php
				endforeach;
			else :
				for ( $i = 1; $i <= 3; $i++ ) :
					?>
					<div class="taip-card" style="padding:24px;">
						<p style="color:var(--kumkum);font-weight:700;font-size:0.8rem;"><?php echo $is_ta ? 'ஆசிரியர்' : 'Faculty'; ?></p>
						<h3><?php echo $is_ta ? "ஆசிரியர் பெயர் $i (சரிபார்க்கப்பட்ட விவரம் சேர்க்கப்படும்)" : "Faculty Name $i (Verified Name Awaited)"; ?></h3>
					</div>
					<?php
				endfor;
			endif;
			?>
		</div>
	</div>
</section>

<div class="taip-modal-backdrop" id="taip-faculty-modal" hidden>
	<div class="taip-modal">
		<div class="taip-modal-head">
			<span id="taip-modal-role" style="font-size:0.8rem;font-weight:700;color:var(--gold);"></span>
			<button type="button" id="taip-modal-close" style="background:none;border:none;color:var(--cream-ring);font-size:1.3rem;cursor:pointer;">&times;</button>
		</div>
		<div style="padding:26px;">
			<h3 id="taip-modal-name" style="color:var(--kumkum);font-size:1.25rem;margin-bottom:6px;"></h3>
			<p id="taip-modal-disc" style="color:var(--bronze);font-weight:700;font-size:0.9rem;margin:0 0 12px;"></p>
			<p id="taip-modal-bio" style="border-top:1px solid rgba(217,155,38,0.35);padding-top:12px;margin:0;"></p>
		</div>
	</div>
</div>

<?php get_footer(); ?>
