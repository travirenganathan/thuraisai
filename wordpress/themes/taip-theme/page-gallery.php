<?php
/**
 * Template Name: Gallery
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );

$news_posts = get_posts(
	array(
		'post_type'      => 'taip_news',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
$albums = get_posts(
	array(
		'post_type'      => 'gallery_album',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	)
);
$videos = get_posts(
	array(
		'post_type'      => 'video_item',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	)
);

$has_items = false;
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'புகைப்படம் & காணொளி' : 'Photos & Videos'; ?></p>
		<h1><?php echo $is_ta ? 'காட்சியகம்' : 'Gallery'; ?></h1>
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
		<div class="taip-pills">
			<button type="button" class="taip-pill is-active" data-group="gallery" data-taip-filter="all"><?php echo $is_ta ? 'அனைத்தும்' : 'All'; ?></button>
			<button type="button" class="taip-pill" data-group="gallery" data-taip-filter="photo"><?php echo $is_ta ? 'புகைப்படங்கள்' : 'Photographs'; ?></button>
			<button type="button" class="taip-pill" data-group="gallery" data-taip-filter="video"><?php echo $is_ta ? 'காணொளிகள்' : 'Videos'; ?></button>
		</div>

		<div class="taip-grid-3">
			<?php
			// 1. Photos & Embedded Videos from News & Updates posts (with link back to the News detail page)
			foreach ( $news_posts as $np ) :
				$title      = $is_ta ? ( get_post_meta( $np->ID, '_taip_title_ta', true ) ?: $np->post_title ) : $np->post_title;
				$date       = get_post_meta( $np->ID, '_taip_news_date', true ) ?: get_the_date( 'Y-m-d', $np );
				$detail_url = add_query_arg( 'lang', $lang, get_permalink( $np->ID ) );

				// Gather featured image + multi-image gallery IDs without duplicates
				$img_ids = array();
				$feat_id = get_post_thumbnail_id( $np->ID );
				if ( $feat_id ) {
					$img_ids[] = (int) $feat_id;
				}
				$extra_ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $np->ID, '_taip_news_gallery_ids', true ) ) ) );
				foreach ( $extra_ids as $eid ) {
					if ( ! in_array( $eid, $img_ids, true ) ) {
						$img_ids[] = $eid;
					}
				}

				foreach ( $img_ids as $gid ) :
					$full_url = wp_get_attachment_image_url( $gid, 'full' );
					$med_url  = wp_get_attachment_image_url( $gid, 'large' ) ?: $full_url;
					if ( ! $full_url ) {
						continue;
					}
					$has_items = true;
					?>
					<article class="taip-card" data-filter-item="gallery" data-cat="photo">
						<div style="display:flex;flex-direction:column;height:100%;">
							<button type="button" data-taip-zoom="<?php echo esc_url( $full_url ); ?>" style="display:block;width:100%;padding:0;border:none;background:rgba(253,230,184,0.35);cursor:zoom-in;aspect-ratio:1/1;overflow:hidden;">
								<img src="<?php echo esc_url( $med_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width:100%;height:100%;object-fit:fill;display:block;" />
							</button>
							<div style="padding:18px;display:flex;flex-direction:column;flex:1;">
								<p style="font-size:0.75rem;font-weight:700;color:var(--bronze);margin:0 0 4px;"><?php echo esc_html( $date ); ?></p>
								<h2 style="font-size:1rem;color:var(--ink);margin-bottom:10px;flex:1;"><?php echo esc_html( $title ); ?></h2>
								<a href="<?php echo esc_url( $detail_url ); ?>" style="color:var(--kumkum);font-weight:700;font-size:0.84rem;text-decoration:none;">
									<?php echo $is_ta ? 'தொடர்புடைய செய்தியைப் பார்க்க &rarr;' : 'View Related News &rarr;'; ?>
								</a>
							</div>
						</div>
					</article>
					<?php
				endforeach;

				$news_video = get_post_meta( $np->ID, '_taip_news_video_url', true );
				if ( $news_video ) :
					$has_items = true;
					?>
					<article class="taip-card" data-filter-item="gallery" data-cat="video">
						<div style="display:flex;flex-direction:column;height:100%;">
							<div style="background:#000;overflow:hidden;">
								<?php echo taip_render_video_embed( $news_video ); ?>
							</div>
							<div style="padding:18px;display:flex;flex-direction:column;flex:1;">
								<p style="font-size:0.75rem;font-weight:700;color:var(--bronze);margin:0 0 4px;"><?php echo esc_html( $date ); ?></p>
								<h2 style="font-size:1rem;color:var(--ink);margin-bottom:10px;flex:1;"><?php echo esc_html( $title ); ?></h2>
								<a href="<?php echo esc_url( $detail_url ); ?>" style="color:var(--kumkum);font-weight:700;font-size:0.84rem;text-decoration:none;">
									<?php echo $is_ta ? 'தொடர்புடைய செய்தியைப் பார்க்க &rarr;' : 'View Related News &rarr;'; ?>
								</a>
							</div>
						</div>
					</article>
					<?php
				endif;
			endforeach;

			// 2. Standalone Gallery Albums (if used)
			foreach ( $albums as $alb ) :
				$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $alb->ID, '_sabha_gallery_ids', true ) ) ) );
				foreach ( $ids as $img_id ) :
					$full_url = wp_get_attachment_image_url( $img_id, 'full' );
					$url      = wp_get_attachment_image_url( $img_id, 'large' ) ?: $full_url;
					if ( ! $url ) {
						continue;
					}
					$has_items = true;
					?>
					<article class="taip-card" data-filter-item="gallery" data-cat="photo">
						<button type="button" data-taip-zoom="<?php echo esc_url( $full_url ); ?>" style="display:block;width:100%;padding:0;border:none;background:none;cursor:zoom-in;aspect-ratio:1/1;overflow:hidden;">
							<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alb->post_title ); ?>" style="width:100%;height:100%;object-fit:fill;display:block;" />
						</button>
						<div style="padding:16px;">
							<p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 4px;"><?php echo $is_ta ? 'புகைப்படம்' : 'Photograph'; ?></p>
							<h2 style="font-size:1rem;color:var(--ink);margin:0;"><?php echo esc_html( $alb->post_title ); ?></h2>
						</div>
					</article>
					<?php
				endforeach;
			endforeach;

			// 3. Standalone Gallery Videos (if used)
			foreach ( $videos as $vid ) :
				$vurl = get_post_meta( $vid->ID, '_sabha_video_url', true );
				if ( ! $vurl ) {
					continue;
				}
				$has_items = true;
				?>
				<article class="taip-card" data-filter-item="gallery" data-cat="video">
					<div style="background:#000;overflow:hidden;">
						<?php echo taip_render_video_embed( $vurl ); ?>
					</div>
					<div style="padding:16px;">
						<p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 4px;"><?php echo $is_ta ? 'காணொளி' : 'Video'; ?></p>
						<h2 style="font-size:1rem;color:var(--ink);margin:0;"><?php echo esc_html( $vid->post_title ); ?></h2>
					</div>
				</article>
				<?php
			endforeach;

			if ( ! $has_items ) :
				?>
				<div class="taip-card" style="padding:24px;" data-filter-item="gallery" data-cat="photo">
					<p><?php echo $is_ta ? 'புகைப்படங்கள் மற்றும் காணொளிகளை wp-admin -> News & Updates அல்லது Gallery வழியாக சேர்க்கவும்.' : 'Upload photos and embedded videos via wp-admin -> News & Updates or Gallery.'; ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Fullscreen Lightbox Modal for Gallery Photos -->
<div class="taip-modal-backdrop" id="taip-zoom-modal" hidden>
	<div style="position:relative;max-width:92vw;max-height:90vh;display:flex;flex-direction:column;align-items:center;">
		<button type="button" id="taip-zoom-close" style="align-self:flex-end;margin-bottom:8px;background:var(--kumkum);color:#fff;border:1px solid var(--gold);border-radius:999px;width:36px;height:36px;font-size:1.3rem;cursor:pointer;">&times;</button>
		<img id="taip-zoom-img" src="" alt="" style="max-width:92vw;max-height:82vh;object-fit:contain;border-radius:10px;box-shadow:0 20px 50px rgba(0,0,0,0.5);background:#fff;" />
	</div>
</div>

<?php get_footer(); ?>
