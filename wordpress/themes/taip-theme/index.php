<?php
get_header();
?>
<section class="taip-section">
	<div class="taip-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article style="background:#fff;border:1px solid rgba(217,155,38,0.55);padding:32px;">
					<h1 class="taip-h2"><?php the_title(); ?></h1>
					<div><?php the_content(); ?></div>
				</article>
				<?php
			endwhile;
		endif;
		?>
	</div>
</section>
<?php
get_footer();
