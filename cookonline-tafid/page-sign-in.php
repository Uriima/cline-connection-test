<?php
get_header();
$next = isset( $_GET['next'] ) ? sanitize_key( wp_unslash( $_GET['next'] ) ) : '';
$redirect = 'checkout' === $next ? home_url( '/checkout/' ) : home_url( '/customer-home/' );
?>
<section class="cook-shell cook-page-intro cook-narrow">
	<p class="cook-eyebrow">ACCOUNT</p><h1>Sign in</h1>
	<div class="cook-card cook-login-form">
		<?php wp_login_form( array( 'redirect' => esc_url( $redirect ), 'label_username' => __( 'Email address or account login', 'cookonline-tafid' ), 'label_log_in' => __( 'Sign in', 'cookonline-tafid' ) ) ); ?>
		<p>New to CookOnline?</p><a class="cook-button cook-button-secondary" href="<?php echo esc_url( cookonline_tafid_signup_url( $next ) ); ?>">Create account</a>
	</div>
</section>
<?php get_footer(); ?>
