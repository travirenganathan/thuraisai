<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Authentic Dravidian Rajagopuram architectural SVG (Sala roof, kalasams, 5 stepped pavilion tiers, pillared gateway).
 */
function taip_gopuram_svg( $color = '#803B0B', $accent = '#D99B26', $bg = '#FFF9EC', $class = 'taip-gopuram-svg' ) {
	ob_start();
	?>
	<svg viewBox="0 0 280 230" class="<?php echo esc_attr( $class ); ?>" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
		<!-- Top Kalasams (9 finials along the Sala ridge) -->
		<?php foreach ( array( 104, 113, 122, 131, 140, 149, 158, 167, 176 ) as $kx ) : ?>
			<path d="M<?php echo (int) $kx; ?> 28 V21" stroke="<?php echo esc_attr( $accent ); ?>" stroke-width="1.6" stroke-linecap="round" />
			<circle cx="<?php echo (int) $kx; ?>" cy="18.5" r="2.1" fill="<?php echo esc_attr( $accent ); ?>" />
		<?php endforeach; ?>

		<!-- Sala Shikhara (Barrel-vaulted roof with upturned corner horn finials) -->
		<path d="M92 28 C88 18, 93 13, 99 18 L101 28 H179 L181 18 C187 13, 192 18, 188 28 L194 42 H86 L92 28 Z" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" stroke-linejoin="round" />
		<line x1="82" y1="42" x2="198" y2="42" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.6" stroke-linecap="round" />
		<!-- Central Top Kudu Arch -->
		<path d="M128 42 V28 C128 19, 152 19, 152 28 V42" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" />
		<circle cx="140" cy="30" r="2.6" fill="<?php echo esc_attr( $accent ); ?>" />

		<!-- 5 Stepped Gopuram Tiers (Kuta, Panjara & Sala miniature shrines) -->
		<?php
		$tiers = array(
			array( 44, 108, 17, array( 94, 108, 172, 186 ) ),
			array( 63, 128, 18, array( 84, 98, 112, 168, 182, 196 ) ),
			array( 83, 148, 19, array( 74, 89, 104, 118, 162, 176, 191, 206 ) ),
			array( 104, 170, 20, array( 63, 78, 94, 110, 170, 186, 202, 217 ) ),
			array( 126, 194, 22, array( 51, 67, 83, 99, 114, 166, 181, 197, 213, 229 ) ),
		);
		foreach ( $tiers as $t ) :
			$y = $t[0];
			$w = $t[1];
			$h = $t[2];
			$x = 140 - $w / 2;
			?>
			<rect x="<?php echo (int) $x; ?>" y="<?php echo (int) $y; ?>" width="<?php echo (int) $w; ?>" height="<?php echo (int) $h; ?>" rx="2.5" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" />
			<?php foreach ( $t[3] as $sx ) : ?>
				<path d="M<?php echo (int) ( $sx - 4 ); ?> <?php echo (int) ( $y + $h ); ?> V<?php echo (int) ( $y + 6 ); ?> C<?php echo (int) ( $sx - 4 ); ?> <?php echo (int) ( $y + 2 ); ?>, <?php echo (int) ( $sx + 4 ); ?> <?php echo (int) ( $y + 2 ); ?>, <?php echo (int) ( $sx + 4 ); ?> <?php echo (int) ( $y + 6 ); ?> V<?php echo (int) ( $y + $h ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="1.4" />
			<?php endforeach; ?>
			<!-- Central Tier Niche (Maha-nasika) -->
			<rect x="125" y="<?php echo (int) ( $y - 1 ); ?>" width="30" height="<?php echo (int) ( $h + 1 ); ?>" rx="2" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" />
			<path d="M134 <?php echo (int) ( $y + $h ); ?> V<?php echo (int) ( $y + 6 ); ?> C134 <?php echo (int) ( $y + 2 ); ?>, 146 <?php echo (int) ( $y + 2 ); ?>, 146 <?php echo (int) ( $y + 6 ); ?> V<?php echo (int) ( $y + $h ); ?> Z" fill="<?php echo esc_attr( $color ); ?>" />
			<!-- Tier Cornice Moulding -->
			<line x1="<?php echo (int) ( $x - 4 ); ?>" y1="<?php echo (int) ( $y + $h ); ?>" x2="<?php echo (int) ( $x + $w + 4 ); ?>" y2="<?php echo (int) ( $y + $h ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.4" stroke-linecap="round" />
		<?php endforeach; ?>

		<!-- Ground Story (Pillared Mandapam & Central Entrance Gateway) -->
		<line x1="30" y1="150" x2="250" y2="150" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="3" stroke-linecap="round" />
		<rect x="36" y="152" width="208" height="48" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" />
		<!-- Flanking Carved Pillars (4 left, 4 right) -->
		<?php foreach ( array( 48, 63, 78, 93, 187, 202, 217, 232 ) as $px ) : ?>
			<line x1="<?php echo (int) $px; ?>" y1="152" x2="<?php echo (int) $px; ?>" y2="200" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.1" />
			<line x1="<?php echo (int) ( $px - 3 ); ?>" y1="157" x2="<?php echo (int) ( $px + 3 ); ?>" y2="157" stroke="<?php echo esc_attr( $accent ); ?>" stroke-width="1.5" />
			<line x1="<?php echo (int) ( $px - 3 ); ?>" y1="196" x2="<?php echo (int) ( $px + 3 ); ?>" y2="196" stroke="<?php echo esc_attr( $accent ); ?>" stroke-width="1.5" />
		<?php endforeach; ?>
		<!-- Central Gateway Pavilion (Mahadwara) -->
		<rect x="110" y="146" width="60" height="54" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.4" />
		<line x1="104" y1="146" x2="176" y2="146" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.8" stroke-linecap="round" />
		<rect x="124" y="160" width="32" height="40" fill="<?php echo esc_attr( $color ); ?>" />
		<line x1="120" y1="160" x2="160" y2="160" stroke="<?php echo esc_attr( $accent ); ?>" stroke-width="1.8" />

		<!-- Stepped Plinth Base (Adhishthana) -->
		<rect x="26" y="200" width="228" height="8" rx="1" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.1" />
		<line x1="14" y1="212" x2="266" y2="212" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.8" stroke-linecap="round" />
	</svg>
	<?php
	return ob_get_clean();
}

/**
 * Nataraja line-art bullet / crest using the clean reference image.
 */
function taip_nataraja_point( $size = 30 ) {
	return '<img src="' . esc_url( taip_img( 'nataraja-lineart.jpg' ) ) . '" alt="" width="' . (int) $size . '" height="' . (int) $size . '" class="taip-nataraja-point" style="width:' . (int) $size . 'px;height:' . (int) $size . 'px;" aria-hidden="true" />';
}

/**
 * Subtle Lotus Kolam / Temple Mandala background watermark.
 */
function taip_mandala_svg( $class = 'taip-bg-mandala' ) {
	ob_start();
	?>
	<svg viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="<?php echo esc_attr( $class ); ?>" aria-hidden="true">
		<circle cx="160" cy="160" r="144" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6" />
		<circle cx="160" cy="160" r="118" stroke="currentColor" stroke-width="1.2" />
		<circle cx="160" cy="160" r="82" stroke="currentColor" stroke-width="1" />
		<circle cx="160" cy="160" r="42" stroke="currentColor" stroke-width="1.2" />
		<?php for ( $i = 0; $i < 12; $i++ ) : ?>
			<path d="M160 42 C174 68, 174 96, 160 118 C146 96, 146 68, 160 42 Z" stroke="currentColor" stroke-width="1" transform="rotate(<?php echo (int) ( $i * 30 ); ?> 160 160)" />
		<?php endfor; ?>
	</svg>
	<?php
	return ob_get_clean();
}
