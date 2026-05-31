<?php
get_header();
$next = isset( $_GET['next'] ) ? sanitize_key( wp_unslash( $_GET['next'] ) ) : '';
$errors = cookonline_tafid_signup_errors();
?>
<section class="cook-shell cook-page-intro cook-narrow">
	<p class="cook-eyebrow">GET MEAL ACCOUNT</p><h1>Create your Get Meal account</h1>
	<?php foreach ( $errors as $error ) : ?><p class="cook-inline-error"><?php echo esc_html( $error ); ?></p><?php endforeach; ?>
	<div class="cook-signup-options"><button class="cook-button" type="button" data-signup-toggle="email">Continue with Email</button><button class="cook-button cook-button-secondary" type="button" data-signup-toggle="phone">Continue with Phone Number</button></div>
	<?php foreach ( array( 'email', 'phone' ) as $method ) : ?>
	<form class="cook-card cook-signup-form" method="post" data-signup-form="<?php echo esc_attr( $method ); ?>" hidden>
		<?php wp_nonce_field( 'cookonline_signup', 'cookonline_signup_nonce' ); ?><input type="hidden" name="signup_method" value="<?php echo esc_attr( $method ); ?>"><input type="hidden" name="next" value="<?php echo esc_attr( $next ); ?>">
		<div class="cook-form-grid"><label>First name<input name="first_name" type="text" required></label><label>Last name<input name="last_name" type="text" required></label>
		<?php if ( 'email' === $method ) : ?><label>Email address<input name="email" type="email" required></label><?php endif; ?><label>Phone number<input name="phone" type="tel" required></label><label>Password<input name="password" type="password" minlength="8" required></label><label>Confirm password<input name="confirm_password" type="password" minlength="8" required></label><label>Referral code, optional<input name="referral_code" type="text"></label></div>
		<label class="cook-check"><input name="agreement" type="checkbox" value="1" required> I accept the User Agreement.</label><label class="cook-check"><input name="privacy" type="checkbox" value="1" required> I accept the Privacy Policy.</label>
		<button class="cook-button" type="submit">Create Get Meal Account</button>
	</form>
	<?php endforeach; ?>
</section>
<?php get_footer(); ?>
