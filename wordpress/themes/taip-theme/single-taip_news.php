<?php
/**
 * Single News & Updates Detail Template (taip_news).
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$post_id     = get_the_ID();
		$date        = get_post_meta( $post_id, '_taip_news_date', true ) ?: get_the_date( 'Y-m-d', $post_id );
		$title       = $is_ta ? ( get_post_meta( $post_id, '_taip_title_ta', true ) ?: get_the_title() ) : get_the_title();
		$desc        = $is_ta ? ( get_post_meta( $post_id, '_taip_desc_ta', true ) ?: get_the_content() ) : get_the_content();
		$pdf_url     = get_post_meta( $post_id, '_taip_pdf_url', true );
		$video_url   = get_post_meta( $post_id, '_taip_news_video_url', true );
		$thumb       = get_the_post_thumbnail_url( $post_id, 'full' );
		$gallery_raw = get_post_meta( $post_id, '_taip_news_gallery_ids', true );
		$gallery_ids = array_filter( array_map( 'absint', explode( ',', (string) $gallery_raw ) ) );
		?>
		<section class="taip-hero">
			<div class="taip-hero-overlay"></div>
			<div class="taip-container taip-hero-inner" style="padding-top:46px;padding-bottom:24px;">
				<p style="margin:0 0 10px;">
					<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" style="color:var(--gold);font-size:0.86rem;font-weight:700;text-decoration:none;">
						&larr; <?php echo $is_ta ? 'செய்திகள் & அறிவிப்புகளுக்குத் திரும்பு' : 'Back to News & Updates'; ?>
					</a>
				</p>
				<p class="taip-eyebrow" style="color:var(--cream-ring);margin-bottom:6px;"><?php echo esc_html( $date ); ?></p>
				<h1 style="font-size:clamp(1.6rem,3.5vw,2.4rem);"><?php echo esc_html( $title ); ?></h1>
			</div>
			<div class="taip-hero-frieze" aria-hidden="true">
				<span class="taip-frieze-line"></span>
				<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
				<span class="taip-frieze-line"></span>
			</div>
		</section>

		<section class="taip-section">
			<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
			<div class="taip-container taip-section-inner" style="max-width:960px;">
				<?php if ( $thumb ) : ?>
					<div class="taip-card" style="padding:10px;margin-bottom:28px;background:#fff;">
						<button type="button" data-taip-zoom="<?php echo esc_url( $thumb ); ?>" style="display:block;width:100%;padding:0;border:none;background:none;cursor:zoom-in;">
							<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width:100%;max-height:620px;object-fit:contain;border-radius:10px;display:block;margin:0 auto;" />
						</button>
						<p style="text-align:center;font-size:0.78rem;color:var(--muted);margin:8px 0 4px;">
							<?php echo $is_ta ? 'பெரிதாகப் பார்க்க படத்தை கிளிக் செய்யவும்' : 'Click image to view full size'; ?>
						</p>
					</div>
				<?php else : ?>
					<div class="taip-card" style="padding:24px;margin-bottom:28px;background:rgba(253,230,184,0.28);text-align:center;">
						<img src="<?php echo esc_url( $brand['logo_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="max-height:220px;width:auto;object-fit:contain;display:block;margin:0 auto;" />
					</div>
				<?php endif; ?>

				<div class="taip-card" style="padding:28px 30px;margin-bottom:28px;">
					<div style="font-size:1rem;line-height:1.85;color:var(--ink);">
						<?php echo wp_kses_post( wpautop( $desc ) ); ?>
					</div>

					<?php if ( $pdf_url ) : ?>
						<p style="margin-top:20px;margin-bottom:0;">
							<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary">
								<?php echo $is_ta ? 'PDF பதிவிறக்கம் &rarr;' : 'Download PDF &rarr;'; ?>
							</a>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $video_url ) : ?>
					<div class="taip-card" style="padding:12px;margin-bottom:28px;background:#fff;">
						<p class="taip-eyebrow" style="margin:6px 10px 10px;"><?php echo $is_ta ? 'காணொளி' : 'Video'; ?></p>
						<div style="border-radius:10px;overflow:hidden;">
							<?php echo taip_render_video_embed( $video_url ); ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $gallery_ids ) ) : ?>
					<div style="margin-top:36px;">
						<p class="taip-eyebrow"><?php echo $is_ta ? 'கூடுதல் புகைப்படங்கள் / செய்தித் துணுக்குகள்' : 'Additional Photos & Clippings'; ?></p>
						<h2 class="taip-h2" style="margin-bottom:20px;"><?php echo $is_ta ? 'நிகழ்வுப் படங்கள்' : 'Event & Clipping Gallery'; ?></h2>
						<div class="taip-grid-3">
							<?php
							foreach ( $gallery_ids as $gid ) :
								$full_url = wp_get_attachment_image_url( $gid, 'full' );
								$med_url  = wp_get_attachment_image_url( $gid, 'large' ) ?: $full_url;
								if ( ! $full_url ) {
									continue;
								}
								?>
								<button type="button" class="taip-card" data-taip-zoom="<?php echo esc_url( $full_url ); ?>" style="padding:0;cursor:zoom-in;aspect-ratio:1/1;">
									<img src="<?php echo esc_url( $med_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width:100%;height:100%;object-fit:fill;display:block;" />
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Fullscreen Lightbox Modal for Clippings / Posters -->
		<div class="taip-modal-backdrop" id="taip-zoom-modal" hidden>
			<div style="position:relative;max-width:92vw;max-height:90vh;display:flex;flex-direction:column;align-items:center;">
				<button type="button" id="taip-zoom-close" style="align-self:flex-end;margin-bottom:8px;background:var(--kumkum);color:#fff;border:1px solid var(--gold);border-radius:999px;width:36px;height:36px;font-size:1.3rem;cursor:pointer;">&times;</button>
				<img id="taip-zoom-img" src="" alt="" style="max-width:92vw;max-height:82vh;object-fit:contain;border-radius:10px;box-shadow:0 20px 50px rgba(0,0,0,0.5);background:#fff;" />
			</div>
		</div>
		<?php
	endwhile;
endif;

get_footer();
