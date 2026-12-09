<?php
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();
?>

<!-- Hero: Blended Actual Bronze Nataraja + Gopuram Frieze -->
<section class="taip-hero">
	<div class="taip-hero-nataraja" aria-hidden="true">
		<img src="<?php echo esc_url( taip_img( 'hero-nataraja-bronze.jpg' ) ); ?>" alt="" />
	</div>
	<div class="taip-hero-overlay" aria-hidden="true"></div>

	<div class="taip-container taip-hero-inner">
		<h1><?php echo esc_html( $is_ta ? $brand['name_ta'] : $brand['name_en'] ); ?></h1>
		<p class="taip-hero-subname"><?php echo esc_html( $is_ta ? $brand['name_en'] : $brand['name_ta'] ); ?></p>

		<div class="taip-hero-quote">
			<p class="taip-hero-tagline"><?php echo esc_html( $is_ta ? $brand['tagline_ta'] : $brand['tagline_en'] ); ?></p>
			<p class="taip-hero-intro">
				<?php
				echo esc_html(
					$is_ta
						? 'திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின் ஆசியுடன் தொடங்கப்பட்டது.'
						: 'Started with the blessings of Thirukkailaya Paramparai Thiruvavaduthurai Adheenam.'
				);
				?>
			</p>
		</div>

		<div class="taip-btn-row">
			<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="taip-btn taip-btn-primary">
				<?php echo $is_ta ? 'பாடப்பிரிவுகளை காண்க &rarr;' : 'Explore Our Courses &rarr;'; ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="taip-btn taip-btn-outline">
				<?php echo $is_ta ? 'சேர்க்கைக்கு தொடர்பு கொள்ளவும்' : 'Contact for Admission'; ?>
			</a>
		</div>
	</div>

	<div class="taip-hero-frieze" aria-hidden="true">
		<span class="taip-frieze-line"></span>
		<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
		<span class="taip-frieze-line"></span>
	</div>
</section>

<!-- Latest News & Updates (Primary Homepage Showcase) -->
<?php
$home_news = get_posts(
	array(
		'post_type'      => 'taip_news',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>
<section class="taip-section taip-section-warm">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-bl' ); ?>
	<div class="taip-container taip-section-inner">
		<div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:28px;">
			<div>
				<p class="taip-eyebrow"><?php echo $is_ta ? 'அண்மைத் தகவல்கள்' : 'Latest Updates'; ?></p>
				<h2 class="taip-h2"><?php echo $is_ta ? 'செய்திகள் & அறிவிப்புகள்' : 'News & Updates'; ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="taip-btn taip-btn-primary">
				<?php echo $is_ta ? 'அனைத்தையும் காண்க &rarr;' : 'View All Updates &rarr;'; ?>
			</a>
		</div>

		<div class="taip-grid-3">
			<?php
			if ( ! empty( $home_news ) ) :
				foreach ( $home_news as $np ) :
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
								<h3 style="font-size:1.08rem;color:var(--ink);margin-bottom:8px;">
									<a href="<?php echo esc_url( $detail_url ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $title ); ?></a>
								</h3>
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

<!-- About the Institution (Real Aadheenam Photo + Subtle Mandala) -->
<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
	<div class="taip-container taip-section-inner">
		<div class="taip-split">
			<div>
				<div class="taip-photo-mat">
					<img src="<?php echo esc_url( $brand['aadheenam_img'] ); ?>" alt="<?php echo esc_attr( $is_ta ? 'திருவாவடுதுறை ஆதீனம்' : 'Thiruvavaduthurai Adheenam' ); ?>" />
				</div>
				<p style="font-size:0.78rem;text-align:center;color:var(--muted);margin-top:8px;">
					<?php echo $is_ta ? 'திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனம்' : 'Thirukkailaya Paramparai Thiruvavaduthurai Adheenam'; ?>
				</p>
			</div>

			<div>
				<p class="taip-eyebrow"><?php echo $is_ta ? 'நிறுவனம் பற்றி' : 'About the Institution'; ?></p>
				<h2 class="taip-h2">
					<?php
					echo $is_ta
						? 'பாரம்பரியக் கலைகளை இன்றைய தலைமுறையிடம் கொண்டு சேர்க்கும் பணி'
						: "Taking Our Traditional Arts to Today's Generation";
					?>
				</h2>
				<p>
					<?php
					echo $is_ta
						? 'திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின் நல் ஆசியுடன் திருவாவடுதுறை ஆதீன இசைப்பள்ளி தொடங்கப்பட்டது. நமது பாரம்பரிய கலைகளை இன்றைய தலைமுறையிடம் கொண்டு சேர்ப்பதே இசைப்பள்ளியின் முக்கிய நோக்கமாகும்.'
						: "With the blessings of Thirukkailaya Paramparai Thiruvavaduthurai Adheenam, Thiruvavaduthurai Adheenam Isai Palli was started. The main aim of this Isai Palli is to take our traditional arts to today's generation.";
					?>
				</p>
				<p style="border-left:2px solid var(--gold);padding-left:14px;color:var(--bronze);">
					<?php
					echo $is_ta
						? '2016-ஆம் ஆண்டு இந்தியாவின் வளமான கலாச்சார பாரம்பரியத்தையும் நுண்கலைகளையும் பாதுகாத்து மேம்படுத்தும் நோக்கில் டிவைன் பைன் ஆர்ட்ஸ் சபா தொடங்கப்பட்டு, மாணவர்களுக்குச் சிறந்த கலை மேடையை வழங்கி வருகிறது.'
						: "Divine Fine Arts Sabha was started in 2016 to protect and nurture India's rich cultural heritage and fine arts, providing a dedicated stage for students to express their artistic talents.";
					?>
				</p>
				<p style="margin-top:20px;">
					<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="taip-btn taip-btn-primary">
						<?php echo $is_ta ? 'மேலும் அறிய &rarr;' : 'Read About Us &rarr;'; ?>
					</a>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Why Choose Us? (Card Layout) -->
<section class="taip-section taip-section-warm">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-bl' ); ?>
	<div class="taip-container taip-section-inner">
		<p class="taip-eyebrow"><?php echo $is_ta ? 'ஏன் எங்களைத் தேர்ந்தெடுக்க வேண்டும்?' : 'Why Choose Us?'; ?></p>
		<h2 class="taip-h2" style="margin-bottom:28px;"><?php echo $is_ta ? 'நிறுவனத்தின் தனித்துவச் சிறப்புகள்' : 'Our Four Institutional Strengths'; ?></h2>

		<?php
		$strengths = array(
			array( 'ஆதீனத்தின் நல் ஆசியுடன் நடத்தப்படுகிறது', 'Conducted with the blessings of Aadheenam' ),
			array( 'அனுபவம் வாய்ந்த ஆசிரியர்கள்', 'Experienced teachers' ),
			array( 'முறையான பாடத்திட்டம், தேர்வுகள் மற்றும் சான்றிதழ்கள்', 'Systematic syllabus, examinations and certificates' ),
			array( 'ஆரம்ப நிலை முதல் உயர் நிலை வரை தனிப்பட்ட வழிகாட்டுதல்', 'Personal guidance from beginner to advanced level' ),
		);
		?>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
			<?php foreach ( $strengths as $s ) : ?>
				<div class="taip-card" style="padding:26px;border-top:4px solid var(--kumkum);display:flex;flex-direction:column;gap:14px;">
					<?php echo taip_nataraja_point( 40 ); ?>
					<h3 style="font-size:1.06rem;line-height:1.5;color:var(--ink);margin:0;"><?php echo esc_html( $is_ta ? $s[0] : $s[1] ); ?></h3>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Our Achievements (Card Layout) -->
<section class="taip-section">
	<div class="taip-container taip-section-inner">
		<p class="taip-eyebrow"><?php echo $is_ta ? 'எங்கள் சாதனைகள்' : 'Our Achievements'; ?></p>
		<h2 class="taip-h2" style="margin-bottom:28px;"><?php echo $is_ta ? 'கலைப் பயணத்தில் முக்கிய நிகழ்வுகள்' : 'Institutional Milestones'; ?></h2>

		<?php
		$achievements = array(
			array( '200-க்கும் மேற்பட்ட உலக சாதனை நிகழ்வுகள்', 'More than 200 World Record Events' ),
			array( 'பரதம், நட்டுவாங்கம், வாய்ப்பாட்டு, நாட்டுப்புற நடனம் மற்றும் கைவினைப் பொருட்கள் தயாரிப்புப் பயிற்சிப் பட்டறைகள்', 'Workshops in Bharatham, Nattuvangam, Vocal Music, Folk Dance and Handicraft Making' ),
			array( 'தனித்திறன் போட்டிகள்', 'Individual Talent Competitions' ),
			array( 'தொலைக்காட்சி நிகழ்ச்சிகள்', 'Television Programmes' ),
			array( 'திருக்கோவில் திருவிழாக்களில் மாணவர்கள் தங்கள் திறமைகளை வெளிப்படுத்தும் வாய்ப்புகள்', 'Opportunities for students to showcase their talents during temple festivals' ),
		);
		?>
		<div class="taip-grid-3">
			<?php foreach ( $achievements as $ach ) : ?>
				<div class="taip-card" style="padding:24px;border-top:4px solid var(--gold);display:flex;align-items:flex-start;gap:14px;">
					<?php echo taip_nataraja_point( 34 ); ?>
					<p style="margin:0;font-size:0.98rem;font-weight:600;line-height:1.65;color:var(--ink);">
						<?php echo esc_html( $is_ta ? $ach[0] : $ach[1] ); ?>
					</p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Faculty (ஆசிரியர்கள்) Clickable Cards -->
<section class="taip-section taip-section-warm">
	<div class="taip-container taip-section-inner">
		<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:28px;">
			<div>
				<p class="taip-eyebrow"><?php echo $is_ta ? 'ஆசிரியர்கள்' : 'Faculty'; ?></p>
				<h2 class="taip-h2"><?php echo $is_ta ? 'எங்கள் கலை ஆசிரியர்கள்' : 'Our Teaching Faculty'; ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/faculty/' ) ); ?>" style="color:var(--kumkum);font-weight:700;text-decoration:none;">
				<?php echo $is_ta ? 'அனைத்து ஆசிரியர்களும் &rarr;' : 'View All Faculty &rarr;'; ?>
			</a>
		</div>

		<?php
		$faculty_posts = get_posts(
			array(
				'post_type'      => 'taip_faculty',
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			)
		);
		?>
		<div class="taip-grid-3">
			<?php
			if ( ! empty( $faculty_posts ) ) :
				foreach ( $faculty_posts as $fp ) :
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
							<h3 style="font-size:1.05rem;color:var(--ink);"><?php echo esc_html( $is_ta ? $name_ta : $fp->post_title ); ?></h3>
						</div>
					</button>
					<?php
				endforeach;
			else :
				for ( $i = 1; $i <= 3; $i++ ) :
					$name = $is_ta ? "ஆசிரியர் பெயர் $i (சரிபார்க்கப்பட்ட விவரம் சேர்க்கப்படும்)" : "Faculty Name $i (Verified Name Awaited)";
					$role = $is_ta ? 'கலை ஆசிரியர்' : 'Classical Arts Faculty';
					$bio  = $is_ta ? '[ஆசிரியர் சுயவிவரம் வேர்ட்பிரஸ் நிர்வாகப் பலகையிலிருந்து சேர்க்கப்படும்.]' : '[Verified biography to be added via WordPress Faculty admin.]';
					?>
					<button
						type="button"
						class="taip-card"
						style="text-align:left;cursor:pointer;padding:0;"
						data-taip-faculty="1"
						data-role="<?php echo esc_attr( $role ); ?>"
						data-name="<?php echo esc_attr( $name ); ?>"
						data-disc=""
						data-bio="<?php echo esc_attr( $bio ); ?>"
					>
						<div style="aspect-ratio:4/3;background:rgba(253,230,184,0.6);display:flex;align-items:center;justify-content:center;">
							<span style="font-size:0.8rem;color:var(--bronze);"><?php echo $is_ta ? '[ஆசிரியர் புகைப்படம்]' : '[Faculty Photo]'; ?></span>
						</div>
						<div style="padding:20px;">
							<p style="font-size:0.75rem;font-weight:700;color:var(--kumkum);margin:0 0 6px;"><?php echo esc_html( $role ); ?></p>
							<h3 style="font-size:1.05rem;color:var(--ink);"><?php echo esc_html( $name ); ?></h3>
						</div>
					</button>
					<?php
				endfor;
			endif;
			?>
		</div>
	</div>
</section>

<!-- Faculty Detail Modal -->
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
