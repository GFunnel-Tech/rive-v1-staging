<?php
/**
 * The short "Book a strategy call" form. Sends the lead by email and goes to the thank-you address.
 * Spam guards: nonce, a hidden honeypot field, and a minimum fill time. Cloudflare Turnstile is added at launch.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rive_form_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	if ( ! isset( $_POST['rive_form_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rive_form_nonce'] ), 'rive_form' ) ) {
		wp_safe_redirect( add_query_arg( 'sent', 'error', $back ) . '#contact' ); exit;
	}
	$hp    = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : ''; // phpcs:ignore
	$t0    = isset( $_POST['t0'] ) ? (int) $_POST['t0'] : 0;
	if ( '' !== $hp || ( time() - $t0 ) < 3 ) { // a bot: pretend it worked
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact' ); exit;
	}
	$f = array();
	foreach ( array( 'name', 'email', 'phone', 'company', 'need', 'budget', 'about' ) as $k ) {
		$v       = isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : ''; // phpcs:ignore
		$f[ $k ] = 'about' === $k ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
	}
	if ( '' === $f['name'] || ! is_email( $f['email'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', 'error', $back ) . '#contact' ); exit;
	}
	$to   = rive_opt( 'form_to' ) && is_email( rive_opt( 'form_to' ) ) ? rive_opt( 'form_to' ) : get_option( 'admin_email' );
	$body = '';
	foreach ( $f as $k => $v ) { $body .= ucfirst( $k ) . ': ' . $v . "\n"; }
	wp_mail( $to, 'New strategy call request: ' . $f['name'], $body, array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' ) );
	wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact' ); exit;
}
add_action( 'admin_post_nopriv_rive_form', 'rive_form_handle' );
add_action( 'admin_post_rive_form', 'rive_form_handle' );

function rive_form() {
	$sent = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore
	if ( '1' === $sent ) {
		echo '<p class="lede" role="status">Thanks. We have your details and will be in touch within <span class="ph">[placeholder: reply time]</span>.</p>';
		return;
	}
	if ( 'error' === $sent ) {
		echo '<p class="lede" role="alert">Something was missing. Please add your name and a valid email.</p>';
	}
	$needs = array( 'Brand film', 'Commercial', 'Social video', 'Documentary', 'Product video', 'Corporate or internal film', 'Non-profit video', 'Political campaign video', 'Music video', 'Short film', 'Not sure yet' );
	?>
	<form class="rive-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="rive_form">
		<input type="hidden" name="t0" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'rive_form', 'rive_form_nonce' ); ?>
		<label class="hp" aria-hidden="true">Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
		<label>Name <input name="name" required autocomplete="name"></label>
		<label>Email <input type="email" name="email" required autocomplete="email"></label>
		<label>Phone <input type="tel" name="phone" autocomplete="tel"></label>
		<label>Company <input name="company" autocomplete="organization"></label>
		<label>What do you need?
			<select name="need"><?php foreach ( $needs as $n ) { echo '<option>' . esc_html( $n ) . '</option>'; } ?></select>
		</label>
		<label>Budget
			<select name="budget"><option>Not sure yet</option><option disabled>[placeholder: Q2 budget bands]</option></select>
		</label>
		<label class="full">Tell us about the project (optional) <textarea name="about" rows="4"></textarea></label>
		<div class="full"><button class="cta accent" type="submit">Book a strategy call</button></div>
		<p class="form-note full">We'll never share your details. <span class="ph">[confirm]</span></p>
	</form>
	<?php
}
