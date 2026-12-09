<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();
$nav   = taip_nav_items( $lang );

$title_raw = $is_ta ? $brand['name_ta'] : $brand['name_en'];
$tag_raw   = $is_ta ? $brand['tagline_ta'] : $brand['tagline_en'];
$title     = str_replace( ' - ', ' – ', $title_raw );
$tag       = str_replace( ' - ', ' • ', $tag_raw );
$md        = $is_ta ? $brand['md_ta'] : $brand['md_en'];
?>
</main>

<footer class="taip-footer">
	<div class="taip-container">
		<div class="taip-gopuram-divider is-dark">
			<span class="taip-divider-line"></span>
			<?php echo taip_gopuram_svg( '#D99B26', '#B31910', '#2A150B', 'taip-gopuram-svg-sm' ); ?>
			<span class="taip-divider-line"></span>
		</div>

		<div class="taip-footer-grid">
			<!-- Left: Unified Brand & Leadership Lockup -->
			<div class="taip-footer-col taip-footer-lockup" style="display:flex;align-items:flex-start;gap:24px;">
				<span class="taip-footer-logo">
					<img src="<?php echo esc_url( $brand['logo_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
				</span>
				<div style="display:flex;flex-direction:column;min-width:0;">
					<h3 style="margin:0 0 8px;font-size:clamp(1.02rem,1.45vw,1.16rem);line-height:1.45;color:var(--cream-ring);">
						<?php echo esc_html( $title ); ?>
					</h3>
					<p style="margin:0 0 16px;color:var(--gold);font-size:0.9rem;font-weight:700;letter-spacing:0.01em;">
						<?php echo esc_html( $tag ); ?>
					</p>
					<div style="border-left:2px solid var(--gold);padding-left:12px;">
						<small style="color:#dfc89d;display:block;font-size:0.75rem;margin-bottom:2px;"><?php echo $is_ta ? 'நிர்வாக இயக்குநர்' : 'Managing Director'; ?></small>
						<strong style="color:var(--cream-ring);font-size:0.96rem;"><?php echo esc_html( $md ); ?></strong>
					</div>
				</div>
			</div>

			<!-- Right: Quick Links -->
			<div class="taip-footer-col">
				<h4><?php echo $is_ta ? 'விரைவு இணைப்புகள்' : 'Quick Links'; ?></h4>
				<ul class="taip-footer-links" style="grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 28px;">
					<?php foreach ( $nav as $item ) : ?>
						<li>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="taip-footer-link">
								<span class="taip-chev" aria-hidden="true">&rsaquo;</span>
								<span><?php echo esc_html( $item['label'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="taip-footer-bottom">
			<p style="margin:0;">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $title ); ?></p>
			<p style="margin:0;color:var(--gold);font-weight:700;text-align:center;">திருச்சிற்றம்பலம்</p>
			<p class="taip-footer-bottom-right" style="margin:0;">
				Crafted by
				<a href="https://growthsmith.in" target="_blank" rel="noreferrer" style="color:var(--gold);font-weight:700;text-decoration:underline;">Growthsmith</a>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
