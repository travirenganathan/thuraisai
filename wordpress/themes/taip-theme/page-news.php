<?php
/**
 * Template Name: News & Updates
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();

$news_posts = get_posts(
	array(
		'post_type'      => 'taip_news',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'செய்திகள் & நிகழ்வுகள்' : 'Updates'; ?></p>
		<h1><?php echo $is_ta ? 'செய்திகள் & அறிவிப்புகள்' : 'News & Updates'; ?></h1>
	</div>
	<div class="taip-hero-frieze" aria-hidden="true">
		<span class="taip-frieze-line"></span>
		<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
		<span class="taip-frieze-line"></span>
	</div>
</section>

<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
	<div class="taip-container taip-section-inner">
		<div class="taip-grid-3">
			<?php
			if ( ! empty( $news_posts ) ) :
				foreach ( $news_posts as $np ) :
					$date       = get_post_meta( $np->ID, '_taip_news_date', true ) ?: get_the_date( 'Y-m-d', $np );
					$title      = $is_ta ? ( get_post_meta( $np->ID, '_taip_title_ta', true ) ?: $np->post_title ) : $np->post_title;
					$desc       = $is_ta ? ( get_post_meta( $np->ID, '_taip_desc_ta', true ) ?: $np->post_content ) : $np->post_content;
					$thumb      = get_the_post_thumbnail_url( $np->ID, 'large' );
					$detail_url = add_query_arg( 'lang', $lang, get_permalink( $np->ID ) );
					?>
					<article class="taip-card">
						<div style="display:flex;flex-direction:column;height:100%;">
							<a href="<?php echo esc_url( $detail_url ); ?>" style="display:block;aspect-ratio:1/1;background:rgba(253,230,184,0.35);overflow:hidden;text-decoration:none;">
								<?php if ( $thumb ) : ?>
									<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width:100%;height:100%;object-fit:fill;display:block;" />
								<?php else : ?>
									<img src="<?php echo esc_url( $brand['logo_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" style="width:100%;height:100%;object-fit:contain;padding:20px;box-sizing:border-box;display:block;" />
								<?php endif; ?>
							</a>
							<div style="padding:22px;display:flex;flex-direction:column;flex:1;">
								<p style="font-size:0.78rem;font-weight:700;color:var(--bronze);margin:0 0 8px;"><?php echo esc_html( $date ); ?></p>
								<h2 style="font-size:1.08rem;color:var(--ink);margin-bottom:8px;">
									<a href="<?php echo esc_url( $detail_url ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $title ); ?></a>
								</h2>
								<div style="flex:1;font-size:0.92rem;color:var(--muted);"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $desc ), 24, '...' ) ); ?></div>
								<p style="margin-top:14px;margin-bottom:0;">
									<a href="<?php echo esc_url( $detail_url ); ?>" style="color:var(--kumkum);font-weight:700;font-size:0.86rem;text-decoration:none;">
										<?php echo $is_ta ? 'விவரமாகப் பார்க்க &rarr;' : 'Read in Detail &rarr;'; ?>
									</a>
								</p>
							</div>
						</div>
					</article>
					<?php
				endforeach;
			else :
				?>
				<div class="taip-card" style="padding:24px;">
					<p><?php echo $is_ta ? 'செய்திகள் மற்றும் அறிவிப்புகளை wp-admin -> News & Updates வழியாக சேர்க்கவும்.' : 'Add News & Updates via wp-admin -> News & Updates.'; ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
