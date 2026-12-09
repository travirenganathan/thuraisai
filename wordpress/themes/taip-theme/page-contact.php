<?php
/**
 * Template Name: Contact Us
 */
get_header();
$lang  = taip_current_lang();
$is_ta = ( 'ta' === $lang );
$brand = taip_get_brand();

$submitted_msg = '';
$error_msg     = '';
$wa_submit_url = '';
$wa_digits     = preg_replace( '/\D+/', '', $brand['whatsapp'] );

if ( isset( $_POST['taip_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['taip_contact_nonce'] ) ), 'taip_contact_submit' ) ) {
	$name   = sanitize_text_field( wp_unslash( $_POST['taip_name'] ?? '' ) );
	$phone  = sanitize_text_field( wp_unslash( $_POST['taip_phone'] ?? '' ) );
	$course = sanitize_text_field( wp_unslash( $_POST['taip_course_choice'] ?? '' ) );
	$msg    = sanitize_textarea_field( wp_unslash( $_POST['taip_message'] ?? '' ) );

	if ( $name && $phone && $msg ) {
		$pid = wp_insert_post(
			array(
				'post_type'   => 'inquiry',
				'post_title'  => $name . ' — Contact / Admission',
				'post_status' => 'publish',
			)
		);
		if ( ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_sabha_name', $name );
			update_post_meta( $pid, '_sabha_phone', $phone );
			update_post_meta( $pid, '_sabha_discipline', $course );
			update_post_meta( $pid, '_sabha_intent', 'Admission / Contact' );
			update_post_meta( $pid, '_sabha_message', $msg );
			update_post_meta( $pid, '_sabha_status', 'New' );
		}

		$wa_lines = array(
			$is_ta ? 'வணக்கம், ' . $brand['name_ta'] . ' விசாரணை:' : 'Hello, Enquiry for ' . $brand['name_en'] . ':',
			( $is_ta ? 'பெயர்: ' : 'Name: ' ) . $name,
			( $is_ta ? 'தொலைபேசி: ' : 'Phone: ' ) . $phone,
		);
		if ( $course ) {
			$wa_lines[] = ( $is_ta ? 'பாடப்பிரிவு: ' : 'Course: ' ) . $course;
		}
		$wa_lines[] = ( $is_ta ? 'செய்தி: ' : 'Message: ' ) . $msg;

		$wa_submit_url = 'https://wa.me/91' . $wa_digits . '?text=' . rawurlencode( implode( "\n", $wa_lines ) );
		$submitted_msg = $is_ta
			? 'நன்றி! உங்கள் விவரங்கள் பதிவு செய்யப்பட்டன. வாட்ஸ்அப் வழியாக அனுப்ப கீழே உள்ள பொத்தானைக் கிளிக் செய்யவும்.'
			: 'Thank you! Your enquiry is saved. Opening WhatsApp—or click the button below to send directly.';
	} else {
		$error_msg = $is_ta ? 'தயவுசெய்து அனைத்து தேவையான விவரங்களையும் நிரப்பவும்.' : 'Please complete all required fields.';
	}
}
?>

<section class="taip-hero">
	<div class="taip-hero-overlay"></div>
	<div class="taip-container taip-hero-inner" style="padding-top:52px;padding-bottom:24px;">
		<p class="taip-eyebrow" style="color:var(--gold);"><?php echo $is_ta ? 'சேர்க்கை & தொடர்பு' : 'Reach Us'; ?></p>
		<h1><?php echo $is_ta ? 'தொடர்பு கொள்ள' : 'Contact Us'; ?></h1>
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
		<div class="taip-grid-2" style="gap:32px;align-items:start;">
			<!-- Left: Enquiry Form -->
			<form method="post" class="taip-card taip-card-static" style="padding:28px;border-top:4px solid var(--kumkum);display:flex;flex-direction:column;gap:16px;min-width:0;width:100%;box-sizing:border-box;">
				<?php wp_nonce_field( 'taip_contact_submit', 'taip_contact_nonce' ); ?>
				<div>
					<p class="taip-eyebrow" style="margin:0 0 4px;"><?php echo $is_ta ? 'சேர்க்கை மற்றும் தகவல்களுக்கு' : 'Admissions & Queries'; ?></p>
					<h2 class="taip-h2" style="font-size:1.45rem;color:var(--kumkum);margin:0;"><?php echo $is_ta ? 'விசாரணைப் படிவம்' : 'Enquiry Form'; ?></h2>
				</div>

				<?php if ( $submitted_msg ) : ?>
					<div style="padding:14px 16px;background:#ecfdf5;border:1px solid #6ee7b7;border-radius:10px;color:#065f46;display:grid;gap:10px;">
						<span><?php echo esc_html( $submitted_msg ); ?></span>
						<?php if ( $wa_submit_url ) : ?>
							<div>
								<a href="<?php echo esc_url( $wa_submit_url ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary" style="padding:9px 18px;font-size:0.86rem;">
									<?php echo $is_ta ? 'வாட்ஸ்அப்பில் அனுப்புக &rarr;' : 'Send on WhatsApp &rarr;'; ?>
								</a>
							</div>
							<script>window.open(<?php echo wp_json_encode( $wa_submit_url ); ?>, '_blank', 'noopener');</script>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $error_msg ) : ?>
					<div style="padding:12px 16px;background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;color:#991b1b;"><?php echo esc_html( $error_msg ); ?></div>
				<?php endif; ?>

				<div>
					<label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;"><?php echo esc_html( $is_ta ? 'பெயர் *' : 'Full Name *' ); ?></label>
					<input type="text" name="taip_name" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);" />
				</div>

				<div>
					<label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;"><?php echo esc_html( $is_ta ? 'தொலைபேசி எண் *' : 'Phone Number *' ); ?></label>
					<input type="tel" name="taip_phone" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);" />
				</div>

				<div>
					<label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;"><?php echo esc_html( $is_ta ? 'பாடப்பிரிவு (விருப்பம்)' : 'Course (Optional)' ); ?></label>
					<select name="taip_course_choice" style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);">
						<option value=""><?php echo esc_html( $is_ta ? '-- தேர்ந்தெடுக்கவும் --' : '-- Select --' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'தேவாரம்' : 'Thevaram' ); ?>"><?php echo esc_html( $is_ta ? 'தேவாரம்' : 'Thevaram' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'பரதம்' : 'Bharatham' ); ?>"><?php echo esc_html( $is_ta ? 'பரதம்' : 'Bharatham' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'பாட்டு' : 'Paattu (Vocal Music)' ); ?>"><?php echo esc_html( $is_ta ? 'பாட்டு (இசை)' : 'Paattu (Vocal Music)' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'ஓவியம்' : 'Oviyam' ); ?>"><?php echo esc_html( $is_ta ? 'ஓவியம்' : 'Oviyam' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'யோகா' : 'Yoga' ); ?>"><?php echo esc_html( $is_ta ? 'யோகா' : 'Yoga' ); ?></option>
						<option value="<?php echo esc_attr( $is_ta ? 'சிலம்பம் & நாட்டுப்புறக் கலைகள்' : 'Silambam & Nattupura Kalaigal' ); ?>"><?php echo esc_html( $is_ta ? 'சிலம்பம் & நாட்டுப்புறக் கலைகள்' : 'Silambam & Nattupura Kalaigal' ); ?></option>
					</select>
				</div>

				<div>
					<label style="display:block;font-size:0.82rem;font-weight:700;color:var(--bronze);margin-bottom:6px;"><?php echo esc_html( $is_ta ? 'செய்தி *' : 'Message *' ); ?></label>
					<textarea name="taip_message" rows="4" required style="width:100%;max-width:100%;box-sizing:border-box;padding:11px 14px;border-radius:10px;border:1px solid rgba(217,155,38,0.65);background:var(--ivory);color:var(--ink);"></textarea>
				</div>

				<div style="padding-top:4px;">
					<button type="submit" class="taip-btn taip-btn-primary" style="width:100%;justify-content:center;">
						<?php echo $is_ta ? 'வாட்ஸ்அப்பில் அனுப்பவும் &rarr;' : 'Send Enquiry via WhatsApp &rarr;'; ?>
					</button>
				</div>
			</form>

			<!-- Right: Structured Office Address & Contact Panel -->
			<div class="taip-card taip-card-static" style="padding:28px;border-top:4px solid var(--gold);background:rgba(255,253,248,0.98);min-width:0;width:100%;box-sizing:border-box;">
				<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px;">
					<div>
						<p class="taip-eyebrow" style="margin:0 0 4px;"><?php echo $is_ta ? 'நேரடித் தொடர்பு' : 'Institution Desk'; ?></p>
						<h2 class="taip-h2" style="font-size:1.45rem;color:var(--kumkum);margin:0;"><?php echo $is_ta ? 'அலுவலக முகவரி & தொடர்பு' : 'Office Address & Contact'; ?></h2>
					</div>
					<?php echo taip_nataraja_point( 34 ); ?>
				</div>

				<div style="display:grid;gap:0;">
					<div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);">
						<p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">
							<?php echo $is_ta ? 'நிர்வாக இயக்குநர்' : 'Managing Director'; ?>
						</p>
						<p style="margin:0;font-size:1.05rem;font-weight:700;color:var(--ink);">
							<?php echo esc_html( $is_ta ? $brand['md_ta'] : $brand['md_en'] ); ?>
						</p>
					</div>

					<div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);">
						<p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">
							<?php echo $is_ta ? 'முகவரி' : 'Address'; ?>
						</p>
						<p style="margin:0;font-size:0.96rem;line-height:1.7;color:var(--ink);">
							<?php echo esc_html( $is_ta ? $brand['addr_ta'] : $brand['addr_en'] ); ?>
						</p>
					</div>

					<div style="padding:14px 0;border-top:1px dashed rgba(217,155,38,0.45);">
						<p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 4px;">
							<?php echo $is_ta ? 'தொலைபேசி' : 'Phone'; ?>
						</p>
						<p style="margin:0;font-size:1.05rem;font-weight:700;">
							<a href="tel:<?php echo esc_attr( $brand['phone'] ); ?>" style="color:var(--kumkum);text-decoration:none;">
								<?php echo esc_html( $brand['phone'] ); ?>
							</a>
						</p>
					</div>

					<div style="padding:14px 0 0;border-top:1px dashed rgba(217,155,38,0.45);">
						<p style="font-size:0.76rem;font-weight:700;color:var(--bronze);text-transform:uppercase;letter-spacing:0.06em;margin:0 0 10px;">
							<?php echo $is_ta ? 'சேர்க்கை & வாட்ஸ்அப்' : 'Admissions & WhatsApp'; ?>
						</p>
						<div style="display:flex;flex-wrap:wrap;gap:10px;">
							<a href="https://wa.me/91<?php echo esc_attr( $wa_digits ); ?>" target="_blank" rel="noreferrer" class="taip-btn taip-btn-primary" style="padding:10px 20px;font-size:0.88rem;">
								<?php echo $is_ta ? 'வாட்ஸ்அப்:' : 'WhatsApp:'; ?> <?php echo esc_html( $brand['whatsapp'] ); ?>
							</a>
							<a href="tel:<?php echo esc_attr( $brand['phone'] ); ?>" class="taip-btn taip-btn-outline" style="padding:10px 18px;font-size:0.88rem;color:var(--kumkum);border-color:var(--kumkum);">
								<?php echo $is_ta ? 'அழைக்க:' : 'Call:'; ?> <?php echo esc_html( $brand['phone'] ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
