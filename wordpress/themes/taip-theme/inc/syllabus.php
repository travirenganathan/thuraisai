<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default structured grade syllabi extracted from divinefineartssabha.com
 * for Bharatanatyam (Bharatham) and Sangeetham (Paattu).
 */
function taip_get_extracted_syllabus( $course_title, $is_ta = false ) {
	$key = strtolower( (string) $course_title );

	if ( false !== strpos( $key, 'bharath' ) || false !== strpos( $key, 'பரத' ) ) {
		if ( $is_ta ) {
			return "[முன்நிலை (Pre-Grade)]
Practical:
- தட்டிக்கும்பிடுதல் (Thattikumbiduthal)
- தட்டடவு 5 (3 காலங்கள் / 3 speeds)
- தியான சுலோகம் (Dhyana Slokam)
- ஆதி தாளம் எண்ணிக்கை (Adi Talam Counting)

[முதல் நிலை (First Grade)]
Practical:
- தட்டடவு (Thattadavu)
- நாட்டடவு (Nattadavu)
- பரவல் அடவு (Paraval Adavu)
- குதித்து மெட்டடவு (Kudhithu Mettadavu)

[இரண்டாம் நிலை (Second Grade)]
Practical:
- கோர்வை அடவு (Korvai Adavu)
- குத்து அடவு (Kuth Adavu)
- சருக்கல் அடவு (Sarukkal Adavu)
- தட்டி மெட்டு அடவு (Thatti Mettu Adavu)
Theory:
- தலை அசைவுகள் (Head movements)
- கண் அசைவுகள் (Eyes)
- கழுத்து அசைவுகள் (Neck movement)

[மூன்றாம் நிலை (Third Grade)]
Practical:
- பாய்ச்சல் அடவு (Paychal Adavu)
- சாரிகா அடவு (Saarika Adavu)
- தீர்மான அடவு (Theermana Adavu)
- மண்டி அடவு (Mandi Adavu)
Theory:
- வரையறைகள்: பரதம், தாண்டவம், லாஸ்யம், ஜாதி, ஜதி, கதி, சொற்கட்டு
- அடவு, தீர்மானம், நிருத்தம், நிருத்தியம், நாட்டியம், அபிநயம்
- முத்திரை, லோக தர்மி, நாட்டிய தர்மி, அங்கசுத்தம்

[நான்காம் நிலை (Fourth Grade)]
Practical:
- 12 வகை அடவுகள் (12 kinds of Adavu)
- மெய் அடவு – அலங்கார அடவு (Mei Adavu – Alankara Adavu)
- ஆதி & ரூபக தாள ஆவர்த்தனங்களில் கோர்வை
- காவடி சிந்து, கும்மி, கோலாட்டம் (ஏதேனும் ஒன்று)
- பாரதியார் பாடல்கள் அல்லது திருப்புகழ்
Theory:
- அங்கங்களின் விநியோகங்கள் (Viniyogas of Angas)

[ஐந்தாம் நிலை (Fifth Grade)]
Practical:
- தோடய மங்களம் (Thodaya Mangalam)
- மல்லாரி (Mallari)
- புஷ்பாஞ்சலி (Pushpanjali)
- கௌத்துவம் (Kouthuvam)
- பாபநாசம் சிவன் அல்லது சீர்காழி முத்துத்தாண்டவர் பாடல்கள்
Theory:
- தோடய மங்களம், மல்லாரி, புஷ்பாஞ்சலி, கௌத்துவம்
- பக்கவாத்தியக் கருவிகள் மற்றும் கரணங்கள்

[ஆறாம் நிலை (Sixth Grade)]
Practical:
- அலாரிப்பு (Alarippu)
- ஜதீஸ்வரம் (Jathiswaram)
- சப்தம் (Sabtham)
- கீர்த்தனை (Keerthanai)
- பாபநாசம் சிவன் அல்லது சீர்காழி முத்துத்தாண்டவர் பாடல்கள்
Theory:
- அலாரிப்பு பொருள்
- ஜதீஸ்வரம் வரையறை
- சப்தம் – வரையறை மற்றும் பொருள்
- கீர்த்தனம் வரையறை
- தேவ ஹஸ்த முத்திரைகள் (Deva Hastham mudras)

[ஏழாம் நிலை (Seventh Grade)]
Practical:
- பதவர்ணம் (Pathavarnam)
- பதம் (Padham)
- கீர்த்தனம் (Keerthanam)
- தில்லானா (Thillana)
- பாரதிதாசன் பாடல்கள் அல்லது ஊத்துக்காடு வெங்கட சுப்பையர் பாடல்கள்
Theory:
- நவரசங்கள் (Navarasas)
- தாளத்தில் ஜதி, சொற்கட்டு, தீர்மானம் குறிப்புகள்
- இந்தியாவின் ஏதேனும் நான்கு செவ்வியல் நடனங்கள்
- நால்வர் வாழ்க்கை வரலாறு

[எட்டாம் நிலை (Eighth Grade)]
Practical:
- உருப்படி, பதவர்ணம், பதம், தில்லானா, தாளம்
- ஸ்வரஜதி, ஜாவளி, அஷ்டபதி, திருப்புகழ், திவ்யபிரபந்தம்";
		}

		return "[Pre-Grade]
Practical:
- Thattikumbiduthal
- Thattadavu 5 (3 speeds)
- Dhyana Slogam
- Adi Talam Counting

[First Grade]
Practical:
- Thattadavu
- Nattadavu
- Paraval Adavu
- Kudhithu Mettadavu

[Second Grade]
Practical:
- Korvai Adavu
- Kuth Adavu
- Sarukkal Adavu
- Thatti Mettu Adavu
Theory:
- Head movements
- Eye movements
- Neck movement

[Third Grade]
Practical:
- Paychal Adavu
- Saarika Adavu
- Theermana Adavu
- Mandi Adavu
Theory:
- Definitions: Bharatham, Thandavam, Lasyam, Jaathi, Jathi, Gathi, Solkattu
- Adavu, Theermanam, Nritham, Nrithyam, Natyam, Abinayam
- Mudra, Loka Dharmi, Natya dharma, Angasudham

[Fourth Grade]
Practical:
- 12 kinds of Adavu
- Mei Adavu – Alankara Adavu
- Korvai in Adi & Rupaka Thalam Aavarthanams
- Kavadi Sindhu, Kummi, or Kolattam (any one)
- Bharathiyar songs or Thiruppugazh
Theory:
- Viniyogas of Angas

[Fifth Grade]
Practical:
- Thodaya Mangalam
- Mallari
- Pushpanjali
- Kouthuvam
- Papanasam Sivan songs or Sirkali Muthuthandavar songs
Theory:
- Thodaya Mangalam, Mallari, Pushpanjali, Kouthuvam
- Accompaniment instruments, Karanas

[Sixth Grade]
Practical:
- Alarippu
- Jathiswaram
- Sabtham
- Keerthanai
- Papanasam Sivan songs or Sirkali Muthuthandavar songs
Theory:
- Meaning of Alarippu
- Definition of Jathiswaram
- Sabtham – define and tell the meaning
- Keerthanam definition
- Deva Hastham – mudras

[Seventh Grade]
Practical:
- Pathavarnam
- Padham
- Keerthanam
- Thillana
- Bharathidasan songs or Uthukaddu Venkata Subbaiyer songs
Theory:
- Navarasas
- Dance Notations for jathis, solkattu, Theermanam in Thalam
- Any four kinds of classical dances of India
- Life history of Nalvar

[Eighth Grade]
Practical:
- Urupadi, Padhavarnam, Patham, Thillana, Thalam
- Swara jathi, Javali, Astapathy, Thiruppugazh, Dhivyaprabandham";
	}

	if ( false !== strpos( $key, 'paattu' ) || false !== strpos( $key, 'sangeetham' ) || false !== strpos( $key, 'பாட்டு' ) || false !== strpos( $key, 'இசை' ) ) {
		if ( $is_ta ) {
			return "[முன்நிலை (Pre-Grade)]
Practical:
- சரளி வரிசை – 14 (3 காலங்கள்)
- சுருதி & தாளத்துடன் பஜனை அல்லது சுலோகங்கள்
- தமிழ்த்தாய் வாழ்த்து மற்றும் தேசிய கீதம்
- ஆதி மற்றும் ரூபக தாள விளக்கம்
Theory:
- ஏழு சுரங்களின் பெயர்கள் மற்றும் 12 சுரஸ்தானங்கள்

[முதல் நிலை (First Grade)]
Practical:
- சரளி வரிசைகள் – 14 (3 காலங்கள்)
- ஜண்டை வரிசைகள் – 9 (3 காலங்கள்)
- மேல் ஸ்தாயி – 5 (3 காலங்கள்)
- கீழ் ஸ்தாயி – 4 (3 காலங்கள்)
- தட்டு வரிசைகள் – 4 (3 காலங்கள்)
- அலங்காரம் – 3 (சதுஸ்ர ஜாதி ஏக, ரூபக & திஸ்ர ஜாதி திரிபுட தாளங்கள் – 3 காலங்கள்)
Theory:
- இசை அறிமுகம்
- நாதம் & சுருதி பற்றிய விவரம்
- மூன்று ஸ்தாயிகள்
- பூர்வாங்கம், உத்தராங்கம், தாது, மாது, அட்சர காலம்
- தாளம், அங்கங்கள், ஷடாங்கங்கள்

[இரண்டாம் நிலை (Second Grade)]
Practical:
- அலங்காரம் – 4 (மட்ய, துருவ, மிஸ்ர ஜாதி ஜம்ப, கண்ட ஜாதி அட தாளங்கள் – 3 காலங்கள்)
- கீதம் – 4 (தமிழ் கீதம் 1 மற்றும் பிற மொழி 3)
- நோட்டுஸ்வர சாகித்தியங்கள் – 2
- தேவாரம் – 1 அல்லது பஜனை
- திருப்புகழ் – 1 அல்லது தேசபக்திப் பாடல்
Theory:
- இசை வடிவங்கள் – அலங்காரம், கீதம்
- 7 தாளங்களின் பெயர்கள் & சப்த தாள அலங்காரங்களின் 3 முக்கிய அங்கங்கள்
- அடிப்படைப் பயிற்சிகள் மாயாமாளவகௌளை ராகத்தில் ஏன்?
- வாழ்க்கை வரலாறு: அருணகிரிநாதர், சுந்தரர், திருஞானசம்பந்தர்

[மூன்றாம் நிலை (Third Grade)]
Practical:
- லக்ஷண கீதம் (ஏதேனும் ஒரு மொழி) – 1
- ஜதீஸ்வரம் – 1
- ஸ்வரஜதி – 1
- ஆதி தாள வர்ணம் – 1
- திவ்யநாம கீர்த்தனம் – 2
Theory:
- இசை வடிவங்கள்: அனைத்து வகை வர்ணங்கள், ஸ்வரஜதி, ஜதீஸ்வரம்
- வாழ்க்கை வரலாறு: தியாகராஜர், அப்பர், மாணிக்கவாசகர்

[நான்காம் நிலை (Fourth Grade)]
Practical:
- ஆதி தாள வர்ணம் – 2 (சாவேரி, ஹம்சத்வனி, மோகனம்)
- கீர்த்தனம் – 3 (மாயாமாளவகௌளை, மோகனம், சாவேரி, சங்கராபரணம்; தியாகராஜர், சுவாதி திருநாள், முத்துத்தாண்டவர், அருணாசல கவிராயர், பாபநாசம் சிவன்)
- அலங்காரம் – 7 (சங்கராபரணம் & மோகனம் – 3 காலங்கள்)
- திவ்ய பிரபந்தம் – 1
- திருவாசகம் – 1 அல்லது ராமதாசர் கீர்த்தனை
- திருவருட்பா – 1 அல்லது அன்னமாச்சாரியா கீர்த்தனை
- அபங் – 1 அல்லது தேவர் நாமா – 1
Theory:
- இசைக் கருவிகளின் வகைப்பாடு
- வாழ்க்கைக் குறிப்பு: முத்துஸ்வாமி தீட்சிதர், சியாமா சாஸ்திரி & இராமலிங்க அடிகளார்
- 12 ஆழ்வார்கள் பெயர்கள் & ஆண்டாள் வாழ்க்கைக் குறிப்பு
- அபங் பற்றிய விளக்கம்

[ஐந்தாம் நிலை (Fifth Grade)]
Practical:
- அலங்காரம் – 7 (கல்யாணி & ஹம்சத்வனி)
- ஜதீஸ்வரம் – வசந்தா
- ஆதி தாள வர்ணம் – 2 (ஸ்ரீ, காம்போதி, கல்யாணி, ஆபோகி)
- கீர்த்தனம் – 4 (ஹம்சத்வனி, மத்யமாவதி, கல்யாணி, பிலஹரி, ஹரிகாம்போதி, கரஹரப்ரியா)
- பாரதிதாசன் பாடல் – 1 அல்லது அன்னமாச்சாரியா கீர்த்தனை – 1
- திருப்பாவை – 1 அல்லது புரந்தரதாசர் கீர்த்தனை – 1
Theory:
- 72 மேளகர்த்தா ராகங்கள்
- ராக வகைப்பாடு: ஜனக, ஜன்ய, உபாங்க, பாஷாங்க, வர்ஜ, வக்ர
- தாள தச பிராணங்கள்
- பண் அறிமுகம்
- இசைக் கருவிகள்: நாதஸ்வரம் மற்றும் தவில்";
		}

		return "[Pre-Grade]
Practical:
- Sarali Varisai – 14 Nos – 3 Speeds
- Bhajans or Slokas with Shruthi and Talam
- Tamil Thai Vazhthu and National Anthem
- Adi and Rupaka tala demonstration
Theory:
- Names of seven Notes and 12 Swarasthanas

[First Grade]
Practical:
- Sarali Varisaigal – 14 Nos – 3 Speeds
- Jandai Varisaigal – 9 Nos – 3 Speeds
- Male Sthayee – 5 Nos – 3 Speeds
- Keel Sthayee – 4 Nos – 3 Speeds
- Thattu Varisaigal – 4 Nos – 3 Speeds
- Alankaram – 3 Nos – 3 Speeds (Chathusra Jathi Eaka, Rupaka & Thisra Jathi Thruputa Talam)
Theory:
- Introduction to Music
- About Nadam & Sruthi
- Three Sthayee
- Purvanga, Uttharanga, Dhathu, Mathu, Akshara Kala
- About Tala, Angas, Shadangas

[Second Grade]
Practical:
- Alankaram (4 Nos): Matya, Dhruva, Misra Jathi Jampa & Kanda Jathi Ada Talam – 3 Speeds
- Geetham – 4 (Tamil Geetham 1 and Other Language 3)
- Nottuswara sahitya-s – 2
- Thevaram – 1 or Bhajan
- Thiruppugazh – 1 or Patriotic Song
Theory:
- Musical Forms – Alankaram, Geetham
- 7 Tala's name and main 3 Angas of Sapta tala alankaras
- Why basic Exercises in Mayamalavagowla?
- Life History: Arunagiri nadar, Sundarar, Thiru Gnanasamandhar

[Third Grade]
Practical:
- Lakshana Geetham (Any Language) – 1 No
- Jathiswaram – 1 No
- Swarajathi – 1 No
- Adi tala Varnam – 1 No
- Divyanama Keerthanam – 2 Nos
Theory:
- Musical Form: All types of Varnas, Swarajathi, Jathiswaram
- Life History of Thyagarajar, Appar, Manikkavasakar

[Fourth Grade]
Practical:
- Any 2 Adi Tala Varnam from Saveri, Hamsadhwani, Mohanam
- Kirtanam – Any 3 from Mayamalava gowla, Mohanam, Saveri, Sankarabaranam (Thyagarajar, Swathi Tirunal, Muthu Thandavar, Arunachala Kavirayar, Papanasam Sivan)
- Alankaram – 7 (In Sankarabharanam & Mohanam Ragas in 3 speeds)
- Divya Prabhandam – 1
- Thiruvasagam – 1 or Ramadasar Kriti
- Thiru Arutpa – 1 or Annamacharya Kriti
- Abang – 1 or Devar Nama 1
Theory:
- Classification of Musical Instruments
- Life Sketch of Muthuswamy Dikshidar, Syama Sastry & Ramalinga Adigalar
- Name the 12 alwars and Short life-sketch of Andal
- Describe about Abang

[Fifth Grade]
Practical:
- Alankaram – 7 (Kalyani & Hamsadhvani)
- Jatisvaram – Vasantha
- Adi Tala Varnam – Any 2 from Sri, Kambhodhi, Kalyani, Abhogi
- Kirtanam – Any 4 from Hamsadhwani, Madhyamavathi, Kalyani, Bilahari, Harikambhodhi, Karahara priya
- Bharathidasan songs – 1 (or) Annamacharya Kriti – 1
- Tiruppavai – 1 (or) Purandharasar Kriti – 1
Theory:
- 72 Melakarta
- Raga Classification Scheme – Janaka, Janya, Upanga, Bhashanga, Varja, Vakra
- Study of Talas and elements of Tala Dasa Prana-s
- Introduction to Pann
- Study of Musical Instruments: Nadasvaram and Thavil";
	}

	return '';
}

/**
 * Parse [Grade] / Practical: / Theory: formatted text into structured grade blocks.
 */
function taip_parse_grade_syllabus( $raw ) {
	$lines   = preg_split( '/\r\n|\r|\n/', (string) $raw );
	$grades  = array();
	$current = null;
	$mode    = 'practical';

	foreach ( $lines as $line ) {
		$trim = trim( $line );
		if ( '' === $trim ) {
			continue;
		}
		if ( preg_match( '/^\[(.+)\]$/', $trim, $m ) ) {
			if ( null !== $current ) {
				$grades[] = $current;
			}
			$current = array(
				'grade'     => trim( $m[1] ),
				'practical' => array(),
				'theory'    => array(),
			);
			$mode    = 'practical';
			continue;
		}
		if ( null === $current ) {
			continue;
		}
		if ( preg_match( '/^(Practical|செயல்முறை)\s*:?$/i', $trim ) ) {
			$mode = 'practical';
			continue;
		}
		if ( preg_match( '/^(Theory|கோட்பாடு)\s*:?$/i', $trim ) ) {
			$mode = 'theory';
			continue;
		}
		$item = ltrim( $trim, "-•* \t" );
		if ( '' !== $item ) {
			$current[ $mode ][] = $item;
		}
	}
	if ( null !== $current ) {
		$grades[] = $current;
	}

	return $grades;
}

/**
 * Render structured Grade Pills + 2-column Practical/Theory cards, or plain text fallback.
 */
function taip_render_syllabus_block( $raw, $group_id, $is_ta = false ) {
	$grades = taip_parse_grade_syllabus( $raw );
	if ( empty( $grades ) ) {
		return '<p style="margin-top:12px;"><strong>' . ( $is_ta ? 'பாடத்திட்டம்:' : 'Syllabus:' ) . '</strong><br />' . nl2br( esc_html( $raw ) ) . '</p>';
	}

	ob_start();
	?>
	<div style="margin-top:16px;padding-top:16px;border-top:1px dashed rgba(217,155,38,0.45);">
		<p style="font-size:0.82rem;font-weight:700;color:var(--kumkum);margin:0 0 10px;">
			<?php echo $is_ta ? 'தரவரிசைப் பாடத்திட்டம் (நிலையைத் தேர்ந்தெடுக்கவும்):' : 'Grade-wise Syllabus (Select Grade):'; ?>
		</p>
		<div class="taip-pills" style="justify-content:flex-start;margin-bottom:16px;">
			<?php foreach ( $grades as $g_idx => $g ) : ?>
				<button
					type="button"
					class="taip-pill <?php echo 0 === $g_idx ? 'is-active' : ''; ?>"
					data-taip-grade-group="<?php echo esc_attr( $group_id ); ?>"
					data-taip-grade-target="<?php echo esc_attr( $group_id . '-g' . $g_idx ); ?>"
					style="padding:7px 14px;font-size:0.8rem;"
				>
					<?php echo esc_html( $g['grade'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $grades as $g_idx => $g ) : ?>
			<div
				id="<?php echo esc_attr( $group_id . '-g' . $g_idx ); ?>"
				data-taip-grade-panel="<?php echo esc_attr( $group_id ); ?>"
				<?php echo 0 === $g_idx ? '' : 'hidden'; ?>
			>
				<div class="taip-grid-2" style="gap:28px;margin-top:8px;">
					<?php if ( ! empty( $g['practical'] ) ) : ?>
						<div style="padding-top:14px;border-top:2px solid var(--kumkum);">
							<p style="font-size:0.78rem;font-weight:700;color:var(--kumkum);margin:0 0 12px;text-transform:uppercase;letter-spacing:0.06em;">
								<?php echo $is_ta ? 'செயல்முறை (Practical)' : 'Practical'; ?>
							</p>
							<ul style="margin:0;padding-left:18px;display:grid;gap:8px;font-size:0.94rem;line-height:1.65;color:var(--ink);">
								<?php foreach ( $g['practical'] as $p_item ) : ?>
									<li><?php echo esc_html( $p_item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $g['theory'] ) ) : ?>
						<div style="padding-top:14px;border-top:2px solid var(--gold);">
							<p style="font-size:0.78rem;font-weight:700;color:var(--bronze);margin:0 0 12px;text-transform:uppercase;letter-spacing:0.06em;">
								<?php echo $is_ta ? 'கோட்பாடு (Theory)' : 'Theory'; ?>
							</p>
							<ul style="margin:0;padding-left:18px;display:grid;gap:8px;font-size:0.94rem;line-height:1.65;color:var(--ink);">
								<?php foreach ( $g['theory'] as $t_item ) : ?>
									<li><?php echo esc_html( $t_item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
