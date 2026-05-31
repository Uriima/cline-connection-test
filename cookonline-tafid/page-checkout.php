<?php get_header(); ?>
<section class="cook-shell cook-page-intro cook-narrow">
	<p class="cook-eyebrow">CHECKOUT</p><h1>Complete your order</h1>
	<?php if ( ! is_user_logged_in() ) : ?>
	<div class="cook-card"><h2>Create an account to complete your order.</h2><p>Your cart will stay saved while you register or sign in.</p><div class="cook-action-row"><a class="cook-button" href="<?php echo esc_url( cookonline_tafid_signup_url( 'checkout' ) ); ?>">Create account</a><a class="cook-button cook-button-secondary" href="<?php echo esc_url( home_url( '/sign-in/?next=checkout' ) ); ?>">Sign in</a></div></div>
	<?php else : ?>
	<div class="cook-card"><h2>Payment options</h2><ul><li>Bank transfer</li><li>USSD</li><li>Card</li></ul><p><strong>Order number format:</strong> CO-YYYY-000001</p><p>Delivery price per KM will be calculated at checkout.</p></div>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
