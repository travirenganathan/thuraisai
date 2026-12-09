<?php
/**
 * Template Name: About Us
 */
get_header();
$lang     = taip_current_lang();
$is_ta    = ( 'ta' === $lang );
$brand    = taip_get_brand();
$saved    = get_option( 'sabha_brand_settings', array() );

$guru_1_brief  = $is_ta ? ( ! empty( $saved['guru_1_brief_ta'] ) ? $saved['guru_1_brief_ta'] : '' ) : ( ! empty( $saved['guru_1_brief_en'] ) ? $saved['guru_1_brief_en'] : '' );
$guru_24_brief = $is_ta ? ( ! empty( $saved['guru_24_brief_ta'] ) ? $saved['guru_24_brief_ta'] : '' ) : ( ! empty( $saved['guru_24_brief_en'] ) ? $saved['guru_24_brief_en'] : '' );

function taip_ordinal_en( $n ) {
	$n = (int) $n;
	if ( in_array( $n % 100, array( 11, 12, 13 ), true ) ) {
		return $n . 'th';
	}
	$rem = $n % 10;
	if ( 1 === $rem ) {
		return $n . 'st';
	}
	if ( 2 === $rem ) {
		return $n . 'nd';
	}
	if ( 3 === $rem ) {
		return $n . 'rd';
	}
	return $n . 'th';
}
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'நிறுவன வரலாறு & மரபு' : 'Institutional Heritage'; ?></p>
		<h1><?php echo $is_ta ? 'எங்களைப் பற்றி' : 'About Us'; ?></h1>
		<p class="taip-hero-intro" style="margin-top:10px;">
			<?php echo esc_html( $is_ta ? $brand['tagline_ta'] : $brand['tagline_en'] ); ?>
		</p>
	</div>
	<div class="taip-hero-frieze" aria-hidden="true">
		<span class="taip-frieze-line"></span>
		<?php echo taip_gopuram_svg( '#D99B26', '#FDE6B8', '#2A150B', 'taip-gopuram-svg-frieze' ); ?>
		<span class="taip-frieze-line"></span>
	</div>
</section>

<!-- 1. About Thiruvavaduthurai Adheenam (Open Editorial Split) -->
<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
	<div class="taip-container taip-section-inner">
		<div class="taip-split" style="gap:48px;">
			<div>
				<img src="<?php echo esc_url( $brand['aadheenam_img'] ); ?>" alt="<?php echo esc_attr( $is_ta ? 'திருவாவடுதுறை ஆதீனம்' : 'Thiruvavaduthurai Adheenam' ); ?>" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;box-shadow:0 18px 40px rgba(42,21,11,0.14);display:block;" />
				<p style="font-size:0.82rem;text-align:center;color:var(--muted);margin-top:12px;">
					<?php echo $is_ta ? 'திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனம்' : 'Thirukkailaya Paramparai Thiruvavaduthurai Adheenam'; ?>
				</p>
			</div>

			<div>
				<p class="taip-eyebrow"><?php echo $is_ta ? 'ஆதீனம்' : 'The Adheenam'; ?></p>
				<h2 class="taip-h2" style="margin-bottom:20px;"><?php echo $is_ta ? 'திருவாவடுதுறை ஆதீனம்' : 'About Thiruvavaduthurai Adheenam'; ?></h2>
				<p style="font-size:1.06rem;line-height:1.95;color:var(--ink);border-left:3px solid var(--gold);padding-left:20px;margin:0;">
					<?php echo wp_kses_post( $is_ta
						? '<strong>திருவாவடுதுறை ஆதீனம்</strong>, தமிழ்நாட்டின் <strong>மயிலாடுதுறை மாவட்டத்தில் உள்ள திருவாவடுதுறையில்</strong> அமைந்துள்ள தென்னிந்தியாவின் மிகப் பழமையான மற்றும் முதன்மையான <strong>சைவத் திருமடங்களில்</strong> ஒன்றாகும். <strong>14-ஆம் நூற்றாண்டில் ஸ்ரீலஸ்ரீ நமச்சிவாய தேசிக மூர்த்திகளால்</strong> தோற்றுவிக்கப்பட்ட இவ்வாதீனம், <strong>சைவ சித்தாந்தத் தத்துவங்களையும் தமிழ் ஆன்மீக மரபுகளையும்</strong> பாதுகாத்து வளர்ப்பதைத் தனது தலையாய நோக்கமாகக் கொண்டு செயல்பட்டு வருகிறது. <strong>2012 நவம்பர் 23 முதல் 24-ஆம் பட்டம் ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்</strong> சிவஞான செங்கோலோச்சி வருகிறார்கள்.'
						: '<strong>Thiruvavaduthurai Adheenam</strong>, located in <strong>Thiruvavaduthurai in Mayiladuthurai District</strong> of Tamil Nadu, is one of the oldest and foremost <strong>Saiva Adheenams</strong> in South India. Founded in the <strong>14th century by Srila Sri Namasivaya Desika Moorthigal</strong>, this Adheenam functions with the primary aim of preserving and nurturing <strong>Saiva Siddhanta philosophy and Tamil spiritual traditions</strong>. Since <strong>November 23, 2012, the 24th Pattam Srila Sri Ambalavana Desika Paramacharya Swamigal</strong> has been adorning the seat of spiritual leadership.' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 2. Guru Parampara (Airy Open Lineage) -->
<section class="taip-section taip-section-warm">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-bl' ); ?>
	<div class="taip-container taip-section-inner">
		<div style="text-align:center;margin-bottom:40px;">
			<p class="taip-eyebrow"><?php echo $is_ta ? 'குரு பரம்பரை' : 'Sacred Lineage'; ?></p>
			<h2 class="taip-h2"><?php echo $is_ta ? 'திருவாவடுதுறை ஆதீன குரு பரம்பரை' : 'Guru Parampara of Thiruvavaduthurai Adheenam'; ?></h2>
		</div>

		<!-- Open Unboxed 1st & 24th Pattam Highlights -->
		<div class="taip-grid-2" style="gap:36px;margin-bottom:32px;">
			<div style="padding-top:18px;border-top:2px solid var(--kumkum);">
				<div style="display:flex;align-items:flex-start;gap:14px;">
					<?php echo taip_nataraja_point( 34 ); ?>
					<div>
						<p style="font-size:0.8rem;font-weight:700;color:var(--kumkum);margin:0 0 4px;">
							<?php echo $is_ta ? 'முதல் பட்டம் • குரு முதல்வர்' : '1st Pattam • Guru Mudhalvar'; ?>
						</p>
						<h3 style="font-size:1.15rem;color:var(--ink);margin:0;">
							<?php echo $is_ta ? 'ஸ்ரீலஸ்ரீ நமசிவாய மூர்த்திகள்' : 'Srila Sri Namasivaya Moorthigal'; ?>
						</h3>
					</div>
				</div>
				<?php if ( $guru_1_brief ) : ?>
					<p style="margin:14px 0 0;font-size:0.95rem;color:var(--muted);line-height:1.8;">
						<?php echo nl2br( esc_html( $guru_1_brief ) ); ?>
					</p>
				<?php endif; ?>
			</div>

			<div style="padding-top:18px;border-top:2px solid var(--gold);">
				<div style="display:flex;align-items:flex-start;gap:14px;">
					<?php echo taip_nataraja_point( 34 ); ?>
					<div>
						<p style="font-size:0.8rem;font-weight:700;color:var(--bronze);margin:0 0 4px;">
							<?php echo $is_ta ? 'இருபத்து நான்காம் பட்டம் (நவம்பர் 23, 2012 - தற்பொழுது வரை)' : '24th Pattam (Nov 23, 2012 - Present)'; ?>
						</p>
						<h3 style="font-size:1.15rem;color:var(--ink);margin:0;">
							<?php echo $is_ta ? 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்' : 'Srila Sri Ambalavana Desika Paramacharya Swamigal'; ?>
						</h3>
					</div>
				</div>
				<?php if ( $guru_24_brief ) : ?>
					<p style="margin:14px 0 0;font-size:0.95rem;color:var(--muted);line-height:1.8;">
						<?php echo nl2br( esc_html( $guru_24_brief ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<?php
		$parampara = array(
			array( 'ஸ்ரீலஸ்ரீ நமசிவாய மூர்த்திகள்', 'Srila Sri Namasivaya Moorthigal', 'குரு முதல்வர்', 'Guru Mudhalvar' ),
			array( 'ஸ்ரீலஸ்ரீ மறைஞான தேசிகர்', 'Srila Sri Maraignana Desikar', '', '' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', '', '' ),
			array( 'ஸ்ரீலஸ்ரீ உருத்திரகோடி தேசிகர்', 'Srila Sri Uruthirakodi Desikar', '', '' ),
			array( 'ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்', 'Srila Sri Velappa Desikar', '', '' ),
			array( 'ஸ்ரீலஸ்ரீ குமாரசாமி தேசிகர்', 'Srila Sri Kumarasamy Desikar', '', '' ),
			array( 'ஸ்ரீலஸ்ரீ குமாரசாமி தேசிகர்', 'Srila Sri Kumarasamy Desikar', '1622 - 1625', '1622 - 1625' ),
			array( 'ஸ்ரீலஸ்ரீ மாசிலாமணி தேசிகர்', 'Srila Sri Masilamani Desikar', '1625 - 1658', '1625 - 1658' ),
			array( 'ஸ்ரீலஸ்ரீ இராமலிங்க தேசிகர்', 'Srila Sri Ramalinga Desikar', '1658 - 1678', '1658 - 1678' ),
			array( 'ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்', 'Srila Sri Velappa Desikar', '1678 - 1700', '1678 - 1700' ),
			array( 'ஸ்ரீலஸ்ரீ வேலப்ப தேசிகர்', 'Srila Sri Velappa Desikar', '1700 - 1730', '1700 - 1730' ),
			array( 'ஸ்ரீலஸ்ரீ திருச்சிற்றம்பல தேசிகர்', 'Srila Sri Thiruchitrambala Desikar', '1730 - 1770', '1730 - 1770' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', '1770 - 1789', '1770 - 1789' ),
			array( 'ஸ்ரீலஸ்ரீ வேளூர் சுப்பிரமணிய தேசிகர்', 'Srila Sri Velur Subramania Desikar', '1789 - 1845', '1789 - 1845' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', '1845 - 1869', '1845 - 1869' ),
			array( 'ஸ்ரீலஸ்ரீ மேலகரம் சுப்பிரமணிய தேசிகர்', 'Srila Sri Melagaram Subramania Desikar', '1869 - 1888', '1869 - 1888' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', 'ஜனவரி 1, 1888 - ஏப்ரல் 15, 1920', 'Jan 1, 1888 - Apr 15, 1920' ),
			array( 'ஸ்ரீலஸ்ரீ சுப்பிரமணிய தேசிகர்', 'Srila Sri Subramania Desikar', 'ஏப்ரல் 15, 1920 - பெப்ருவரி 5, 1922', 'Apr 15, 1920 - Feb 5, 1922' ),
			array( 'ஸ்ரீலஸ்ரீ வைத்தியலிங்க தேசிகர்', 'Srila Sri Vaithiyalinga Desikar', 'பெப்ருவரி 5, 1922 - 1937', 'Feb 5, 1922 - 1937' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', '1937 - ஏப்ரல் 13, 1951', '1937 - Apr 13, 1951' ),
			array( 'ஸ்ரீலஸ்ரீ சுப்பிரமணிய தேசிகர்', 'Srila Sri Subramania Desikar', 'ஏப்ரல் 13, 1951 - செப்டம்பர் 23, 1967', 'Apr 13, 1951 - Sep 23, 1967' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிகர்', 'Srila Sri Ambalavana Desikar', 'செப்டம்பர் 23, 1967 - ஏப்ரல் 04, 1983', 'Sep 23, 1967 - Apr 04, 1983' ),
			array( 'ஸ்ரீலஸ்ரீ சிவப்பிரகாச தேசிக பரமாச்சாரிய ஸ்வாமிகள்', 'Srila Sri Sivaprakasa Desika Paramacharya Swamigal', 'ஏப்ரல் 04, 1983 - நவம்பர் 23, 2012', 'Apr 04, 1983 - Nov 23, 2012' ),
			array( 'ஸ்ரீலஸ்ரீ அம்பலவாண தேசிக பரமாச்சாரிய ஸ்வாமிகள்', 'Srila Sri Ambalavana Desika Paramacharya Swamigal', 'நவம்பர் 23, 2012 - தற்பொழுது வரை', 'Nov 23, 2012 - Present' ),
		);

		$pattam_ta = array(
			1  => 'முதல் பட்டம்',
			2  => 'இரண்டாம் பட்டம்',
			3  => 'மூன்றாம் பட்டம்',
			4  => 'நான்காம் பட்டம்',
			5  => 'ஐந்தாம் பட்டம்',
			6  => 'ஆறாம் பட்டம்',
			7  => 'ஏழாம் பட்டம்',
			8  => 'எட்டாம் பட்டம்',
			9  => 'ஒன்பதாம் பட்டம்',
			10 => 'பத்தாம் பட்டம்',
			11 => 'பதினொன்றாம் பட்டம்',
			12 => 'பன்னிரண்டாம் பட்டம்',
			13 => 'பதிமூன்றாம் பட்டம்',
			14 => 'பதினான்காம் பட்டம்',
			15 => 'பதினைந்தாம் பட்டம்',
			16 => 'பதினாறாம் பட்டம்',
			17 => 'பதினேழாம் பட்டம்',
			18 => 'பதினெட்டாம் பட்டம்',
			19 => 'பத்தொன்பதாம் பட்டம்',
			20 => 'இருபதாம் பட்டம்',
			21 => 'இருபத்தொன்றாம் பட்டம்',
			22 => 'இருபத்திரண்டாம் பட்டம்',
			23 => 'இருபத்து மூன்றாம் பட்டம்',
			24 => 'இருபத்து நான்காம் பட்டம்',
		);
		?>

		<!-- Collapsible Full Guru Parampara (24 Pattams) -->
		<div style="text-align:center;">
			<button type="button" class="taip-btn taip-btn-primary" data-taip-accordion="taip-full-parampara" aria-expanded="false">
				<?php echo $is_ta ? 'முழு குரு பரம்பரையைக் காண்க (24 பட்டங்கள்) &darr;' : 'View Full Guru Parampara (24 Pattams) &darr;'; ?>
			</button>
		</div>

		<div id="taip-full-parampara" class="taip-accordion-panel" hidden style="margin-top:28px;padding-top:24px;border-top:1px solid rgba(217,155,38,0.45);">
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px 28px;">
				<?php
				foreach ( $parampara as $idx => $gp ) :
					$pos_num  = $idx + 1;
					$pos_lbl  = $is_ta ? $pattam_ta[ $pos_num ] : ( taip_ordinal_en( $pos_num ) . ' Pattam' );
					$g_name   = $is_ta ? $gp[0] : $gp[1];
					$g_period = $is_ta ? $gp[2] : $gp[3];
					?>
					<div style="display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px dashed rgba(217,155,38,0.4);">
						<?php echo taip_nataraja_point( 20 ); ?>
						<div style="min-width:0;">
							<p style="margin:0 0 3px;font-size:0.74rem;font-weight:700;color:var(--kumkum);"><?php echo esc_html( $pos_lbl ); ?></p>
							<p style="margin:0;font-weight:700;font-size:0.93rem;color:var(--ink);line-height:1.4;"><?php echo esc_html( $g_name ); ?></p>
							<?php if ( $g_period ) : ?>
								<p style="margin:3px 0 0;font-size:0.78rem;color:var(--bronze);"><?php echo esc_html( $g_period ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- 3. Open Editorial: Thiruvavaduthurai Adheenam Isai Palli – Divine Fine Arts Sabha -->
<section class="taip-section">
	<?php echo taip_mandala_svg( 'taip-bg-mandala taip-bg-mandala-tr' ); ?>
	<div class="taip-container taip-section-inner" style="max-width:860px;">
		<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:24px;">
			<div>
				<p class="taip-eyebrow" style="margin:0 0 8px;">
					<?php echo $is_ta ? 'கலை – கல்வி – கலாச்சாரம் எங்கள் உறுதி' : 'Art – Education – Culture is Our Commitment'; ?>
				</p>
				<h2 class="taip-h2" style="margin:0;">
					<?php echo $is_ta ? 'திருவாவடுதுறை ஆதீன இசைப்பள்ளி – டிவைன் பைன் ஆர்ட்ஸ் சபா' : 'Thiruvavaduthurai Adheenam Isai Palli – Divine Fine Arts Sabha'; ?>
				</h2>
			</div>
			<?php echo taip_nataraja_point( 40 ); ?>
		</div>

		<div style="display:grid;gap:18px;font-size:1.05rem;line-height:1.95;color:var(--ink);">
			<?php if ( $is_ta ) : ?>
				<p style="margin:0;">இந்தியாவின் வளமான கலாச்சாரப் பாரம்பரியத்தையும் நுண்கலைகளையும் பாதுகாத்து மேம்படுத்தும் நோக்கத்துடன் <strong>2016-ஆம் ஆண்டு டிவைன் பைன் ஆர்ட்ஸ் சபா</strong> தொடங்கப்பட்டது.</p>
				<p style="margin:0;"><strong>திருக்கயிலாய பரம்பரைத் திருவாவடுதுறை ஆதீனத்தின்</strong> அருளாசியுடன் நிறுவப்பட்ட <strong>திருவாவடுதுறை ஆதீன இசைப்பள்ளி</strong>, நம் <strong>பாரம்பரியக் கலைகளை</strong> இன்றைய தலைமுறைக்குக் கொண்டு சேர்ப்பதும், மாணவர்கள் தங்கள் திறமைகளையும் ஆர்வத்தையும் பல்வேறு கலை வடிவங்களில் வெளிப்படுத்த ஒரு <strong>சிறந்த மேடையை</strong> வழங்குவதுமே தலையாய நோக்கமாகக் கொண்டு செயல்பட்டு வருகிறது.</p>
				<p style="margin:0;"><strong>தேவாரம், பரதம், பாட்டு, ஓவியம், யோகா, சிலம்பம் மற்றும் நாட்டுப்புறக் கலைகள்</strong> ஆகியவற்றை <strong>முறையான பாடத்திட்டத்தின் (Syllabus)</strong> கீழ் மாணவர்களுக்குக் கற்றுத் தருகிறோம். <strong>அனுபவம் வாய்ந்த ஆசிரியர்கள்</strong> மூலம் மாணவர்கள் ஆரம்ப நிலையிலிருந்து உயர் நிலை வரை முன்னேறும் வகையில் <strong>தனிப்பட்ட வழிகாட்டுதல்</strong> வழங்கப்படுகிறது. மேலும், <strong>முறையான தேர்வுகள்</strong> மூலம் அவர்களின் முன்னேற்றம் மதிப்பிடப்பட்டு <strong>சான்றிதழ்களும்</strong> வழங்கப்படுகின்றன.</p>
				<p style="margin:0;">மாணவர்களின் திறமையை ஊக்கப்படுத்த சிறந்த ஆசிரியர்கள் மூலம் <strong>பயிலரங்குகள் (Workshops)</strong>, தனித்திறமையை வெளிப்படுத்தப் <strong>போட்டிகள்</strong> மற்றும் சாதனை படைக்க <strong>உலக சாதனை நிகழ்ச்சிகள்</strong> தொடர்ந்து நடத்தப்பட்டு வருகின்றன. அன்பான, ஆதரவான சூழலில் மாணவர்கள் தங்கள் முழுத் திறமையையும் அடைந்து, <strong>சிறந்த கலைஞர்களாக</strong> உருவாக வேண்டும் என்பதே எங்கள் கனவு.</p>
			<?php else : ?>
				<p style="margin:0;"><strong>Divine Fine Arts Sabha</strong> was started in <strong>2016</strong> with the aim of protecting and improving India's rich cultural heritage and fine arts.</p>
				<p style="margin:0;">Established with the blessings of <strong>Thirukkailaya Paramparai Thiruvavaduthurai Adheenam</strong>, <strong>Thiruvavaduthurai Adheenam Isai Palli</strong> functions with the primary objective of taking our <strong>traditional arts</strong> to today's generation and providing an <strong>ideal stage</strong> for students to express their talents and interests across various art forms.</p>
				<p style="margin:0;">We teach <strong>Thevaram, Bharatham, Paattu, Oviyam, Yoga, Silambam, and Nattupura Kalaigal</strong> under a <strong>systematic syllabus</strong>. <strong>Experienced teachers</strong> provide <strong>personal guidance</strong> to help students progress from beginner to advanced levels, and their progress is evaluated through <strong>regular examinations</strong> with <strong>certificates</strong> awarded.</p>
				<p style="margin:0;">To encourage students' abilities, <strong>workshops</strong> led by accomplished teachers, <strong>competitions</strong> to showcase individual talent, and <strong>world record events</strong> are conducted regularly. Our dream is for every student to realize their full potential in a warm, supportive environment and blossom into an <strong>accomplished artist</strong>.</p>
			<?php endif; ?>
		</div>

		<!-- Clean Unboxed Leadership & Center Row -->
		<div style="margin-top:44px;padding-top:32px;border-top:2px solid rgba(217,155,38,0.55);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:24px;">
			<div>
				<h3 style="font-size:1.35rem;color:var(--kumkum);margin:0 0 6px;">
					<?php echo esc_html( $is_ta ? $brand['md_ta'] : $brand['md_en'] ); ?>
				</h3>
				<p style="color:var(--bronze);font-weight:700;margin:0 0 6px;font-size:0.95rem;">
					<?php echo esc_html( ( $is_ta ? 'நிர்வாக இயக்குநர் — ' : 'Managing Director — ' ) . ( $is_ta ? $brand['name_ta'] : $brand['name_en'] ) ); ?>
				</p>
				<p style="color:var(--muted);margin:0;font-size:0.93rem;">
					<?php echo esc_html( $is_ta ? $brand['addr_ta'] : $brand['addr_en'] ); ?>
				</p>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:12px;">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="taip-btn taip-btn-primary">
					<?php echo $is_ta ? 'தொடர்பு கொள்ள &rarr;' : 'Contact Us &rarr;'; ?>
				</a>
				<a href="https://wa.me/91<?php echo esc_attr( preg_replace( '/\D+/', '', $brand['whatsapp'] ) ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-outline" style="color:var(--kumkum);border-color:var(--kumkum);">
					WhatsApp: <?php echo esc_html( $brand['whatsapp'] ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
