<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();
$nav   = taip_nav_items( $lang );
$title = $is_ta ? $brand['name_ta'] : $brand['name_en'];
$tag   = $is_ta ? $brand['tagline_ta'] : $brand['tagline_en'];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-lang="<?php echo esc_attr( $lang ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( $is_ta ? 'taip-lang-ta' : 'taip-lang-en' ); ?>>
<?php wp_body_open(); ?>

<header class="taip-header">
	<div class="taip-container taip-header-top">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="taip-brand">
			<span class="taip-brand-logo">
				<img src="<?php echo esc_url( $brand['logo_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
			</span>
			<span class="taip-brand-text">
				<span class="taip-brand-title"><?php echo esc_html( $title ); ?></span>
				<span class="taip-brand-sub"><?php echo esc_html( $tag ); ?></span>
			</span>
		</a>

		<div class="taip-header-actions">
			<div class="taip-lang-switch" role="group" aria-label="Language Switch">
				<a href="<?php echo esc_url( add_query_arg( 'lang', 'ta' ) ); ?>" class="taip-lang-seg <?php echo $is_ta ? 'is-active' : ''; ?>">தமிழ்</a>
				<a href="<?php echo esc_url( add_query_arg( 'lang', 'en' ) ); ?>" class="taip-lang-seg <?php echo ! $is_ta ? 'is-active' : ''; ?>">EN</a>
			</div>
			<button type="button" class="taip-mobile-toggle" id="taip-mobile-toggle" aria-label="Toggle navigation" aria-expanded="false">
				&#9776;
			</button>
		</div>
	</div>

	<div class="taip-nav-strip">
		<nav class="taip-container taip-nav" aria-label="Primary Navigation">
			<?php
			global $wp;
			$current_slug = trim( $wp->request, '/' );
			foreach ( $nav as $item ) :
				$active = ( '' === $item['slug'] && '' === $current_slug ) || ( '' !== $item['slug'] && strpos( $current_slug, $item['slug'] ) === 0 );
				?>
				<a href="<?php echo esc_url( $item['url'] ); ?>" class="taip-nav-link <?php echo $active ? 'is-active' : ''; ?>">
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	</div>

	<div class="taip-mobile-drawer" id="taip-mobile-drawer" hidden>
		<?php foreach ( $nav as $item ) : ?>
			<a href="<?php echo esc_url( $item['url'] ); ?>" class="taip-mobile-link">
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</header>
<main class="taip-main">
