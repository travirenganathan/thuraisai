<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dravidian Rajagopuram architectural SVG.
 */
function taip_gopuram_svg( $color = '#803B0B', $accent = '#D99B26', $bg = '#FFF9EC', $class = 'taip-gopuram-svg' ) {
	ob_start();
	?>
	<svg viewBox="0 0 260 220" class="<?php echo esc_attr( $class ); ?>" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
		<path d="M84 32 C80 22, 84 18, 90 22 L92 34 M176 32 C180 22, 176 18, 170 22 L168 34" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
		<path d="M88 34 H172" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" />
		<?php foreach ( array( 96, 105, 114, 123, 130, 137, 146, 155, 164 ) as $x ) : ?>
			<path d="M<?php echo (int) $x; ?> 34 V24" stroke="<?php echo esc_attr( $accent ); ?>" stroke-width="1.5" />
			<circle cx="<?php echo (int) $x; ?>" cy="22" r="2.2" fill="<?php echo esc_attr( $accent ); ?>" />
		<?php endforeach; ?>
		<?php
		$tiers = array(
			array( 36, 92, 16 ),
			array( 54, 112, 18 ),
			array( 74, 132, 20 ),
			array( 96, 154, 22 ),
			array( 120, 178, 26 ),
		);
		foreach ( $tiers as $t ) :
			$x = 130 - $t[1] / 2;
			?>
			<rect x="<?php echo (int) $x; ?>" y="<?php echo (int) $t[0]; ?>" width="<?php echo (int) $t[1]; ?>" height="<?php echo (int) $t[2]; ?>" rx="2" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" fill="<?php echo esc_attr( $bg ); ?>" />
			<line x1="<?php echo (int) ( $x - 3 ); ?>" y1="<?php echo (int) ( $t[0] + $t[2] ); ?>" x2="<?php echo (int) ( $x + $t[1] + 3 ); ?>" y2="<?php echo (int) ( $t[0] + $t[2] ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" stroke-linecap="round" />
		<?php endforeach; ?>
		<path d="M118 40 C118 28, 142 28, 142 40 L150 146 H110 L118 40 Z" fill="<?php echo esc_attr( $bg ); ?>" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" />
		<circle cx="130" cy="36" r="3" fill="<?php echo esc_attr( $accent ); ?>" />
		<rect x="28" y="148" width="204" height="50" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" fill="<?php echo esc_attr( $bg ); ?>" />
		<line x1="22" y1="148" x2="238" y2="148" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="3" stroke-linecap="round" />
		<?php foreach ( array( 40, 56, 74, 92, 168, 186, 204, 220 ) as $px ) : ?>
			<line x1="<?php echo (int) $px; ?>" y1="148" x2="<?php echo (int) $px; ?>" y2="198" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" />
		<?php endforeach; ?>
		<rect x="104" y="144" width="52" height="54" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.2" fill="<?php echo esc_attr( $bg ); ?>" />
		<rect x="116" y="158" width="28" height="40" fill="<?php echo esc_attr( $color ); ?>" />
		<rect x="18" y="198" width="224" height="7" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2" fill="<?php echo esc_attr( $bg ); ?>" />
		<line x1="8" y1="208" x2="252" y2="208" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="2.5" stroke-linecap="round" />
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
