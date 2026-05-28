<?php
get_header();

$payload            = cookonline_tafid_frontend_payload();
$notice             = cookonline_tafid_signin_notice();
$next_flow          = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
$referral_code      = sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
$initial_method     = sanitize_key(wp_unslash($_GET['method'] ?? ''));
$initial_method     = in_array($initial_method, array('email', 'phone'), true) ? $initial_method : '';
$redirect_target    = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_GET['redirect_to'] ?? ''));
$social_redirect    = $referral_code ? add_query_arg('ref', $referral_code, $redirect_target) : $redirect_target;
$sign_in_url        = cookonline_tafid_sign_in_url($redirect_target, $next_flow, $referral_code);
$email_method_url   = add_query_arg('method', 'email', $sign_in_url);
$phone_method_url   = add_query_arg('method', 'phone', $sign_in_url);
$signup_url         = cookonline_tafid_signup_url($next_flow, $referral_code, $redirect_target);
$google_button      = cookonline_tafid_social_provider_button_markup('google', $social_redirect, 'login');
$facebook_button    = cookonline_tafid_social_provider_button_markup('facebook', $social_redirect, 'login');
$google_admin_note  = cookonline_tafid_render_social_setup_notice('google');
$facebook_admin_note= cookonline_tafid_render_social_setup_notice('facebook');
$lost_password_url  = wp_lostpassword_url($sign_in_url);
$app_icon           = cookonline_tafid_app_icon_url();
?>
<main class="site-main" id="siteMain" data-cook-page="sign-in">
    <section class="page-section">
        <div class="page-container page-container--narrow">
            <article class="card auth-card">
                <div class="auth-brand">
                    <?php if ($app_icon) : ?>
                        <img class="auth-brand__icon" src="<?php echo esc_url($app_icon); ?>" alt="">
                    <?php endif; ?>
                    <div class="auth-brand__copy">
                        <strong><?php esc_html_e('CookOnline by Tafid', 'cookonline-tafid'); ?></strong>
                        <span><?php esc_html_e('Sign in to continue', 'cookonline-tafid'); ?></span>
                    </div>
                </div>

                <div class="section-heading section-heading--compact">
                    <h1><?php esc_html_e('Sign in to your Get Meal account', 'cookonline-tafid'); ?></h1>
                </div>

                <?php if ('checkout' === $next_flow) : ?>
                    <p class="inline-note inline-note--strong"><?php esc_html_e('Sign in to continue with checkout and keep your cart ready.', 'cookonline-tafid'); ?></p>
                <?php endif; ?>

                <?php if ($notice) : ?>
                    <div class="notice-card notice-card--<?php echo esc_attr($notice['type']); ?>"><?php echo esc_html($notice['message']); ?></div>
                <?php endif; ?>

                <div class="signin-method-stage" id="cookonlineSigninMethodScreen">
                    <div class="provider-grid">
                        <?php if ($google_button) : ?>
                            <div class="social-provider-slot social-provider-slot--google"><?php echo $google_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                        <?php endif; ?>
                        <?php if ($facebook_button) : ?>
                            <div class="social-provider-slot social-provider-slot--facebook"><?php echo $facebook_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                        <?php endif; ?>
                        <a class="provider-button provider-button--primary" id="cookonline-email-signin" href="<?php echo esc_url($email_method_url); ?>" data-signin-method="email">
                            <span><?php esc_html_e('Continue with Email', 'cookonline-tafid'); ?></span>
                        </a>
                        <a class="provider-button provider-button--light" id="cookonline-phone-signin" href="<?php echo esc_url($phone_method_url); ?>" data-signin-method="phone">
                            <span><?php esc_html_e('Continue with Phone Number', 'cookonline-tafid'); ?></span>
                        </a>
                    </div>
                    <p class="auth-switch"><?php esc_html_e('Need a new account?', 'cookonline-tafid'); ?> <a href="<?php echo esc_url($signup_url); ?>"><?php esc_html_e('Create one', 'cookonline-tafid'); ?></a></p>
                    <?php if ($google_admin_note) : ?>
                        <?php echo $google_admin_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                    <?php if ($facebook_admin_note) : ?>
                        <?php echo $facebook_admin_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                </div>

                <div class="notice-card notice-card--soft" id="authStatusCard" hidden></div>

                <div class="signup-form-shell<?php echo $initial_method ? ' is-visible' : ''; ?>" id="cookonlineSigninFormShell"<?php echo $initial_method ? '' : ' hidden'; ?> data-initial-method="<?php echo esc_attr($initial_method); ?>">
                    <button class="back-link" type="button" id="signinBackButton">&larr; <?php esc_html_e('Choose another method', 'cookonline-tafid'); ?></button>
                    <div class="section-heading section-heading--compact">
                        <h2 id="signinFormHeading"><?php esc_html_e('Sign in with email', 'cookonline-tafid'); ?></h2>
                    </div>
                    <form class="form-grid" id="cookonlineSigninForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="cookonline_tafid_signin">
                        <input type="hidden" name="signin_method" value="<?php echo esc_attr($initial_method ?: 'email'); ?>" id="signinMethodField">
                        <input type="hidden" name="next_flow" value="<?php echo esc_attr($next_flow); ?>">
                        <input type="hidden" name="redirect_to" value="<?php echo esc_attr($redirect_target); ?>">
                        <input type="hidden" name="referral_code" value="<?php echo esc_attr($referral_code); ?>">
                        <input type="text" name="company_name" class="signup-honeypot" tabindex="-1" autocomplete="off">
                        <?php wp_nonce_field('cookonline_tafid_signin', 'cookonline_tafid_signin_nonce'); ?>

                        <label class="field field-full">
                            <span id="signinIdentityLabel"><?php esc_html_e('Email address', 'cookonline-tafid'); ?></span>
                            <input type="text" name="email_or_phone" id="signinIdentityField" placeholder="adaobi@example.com" inputmode="email" autocomplete="username" required>
                        </label>
                        <label class="field field-full">
                            <span><?php esc_html_e('Password', 'cookonline-tafid'); ?></span>
                            <input type="password" name="password" placeholder="<?php esc_attr_e('Enter your password', 'cookonline-tafid'); ?>" autocomplete="current-password" required>
                        </label>
                        <div class="auth-links field-full">
                            <a href="<?php echo esc_url($lost_password_url); ?>"><?php esc_html_e('Forgot password?', 'cookonline-tafid'); ?></a>
                        </div>
                        <button class="button button-primary button-full" type="submit"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></button>
                    </form>
                </div>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();
