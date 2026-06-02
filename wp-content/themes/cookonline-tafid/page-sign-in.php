<?php
get_header();

$notice = cookonline_tafid_signin_notice();
$next_flow = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
$referral_code = sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
$initial_method = sanitize_key(wp_unslash($_GET['method'] ?? ''));
$initial_method = in_array($initial_method, array('email', 'phone'), true) ? $initial_method : '';
$redirect_target = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_GET['redirect_to'] ?? ''));
$sign_in_url = cookonline_tafid_sign_in_url($redirect_target, $next_flow, $referral_code);
$email_method_url = add_query_arg('method', 'email', $sign_in_url);
$phone_method_url = add_query_arg('method', 'phone', $sign_in_url);
$signup_url = cookonline_tafid_signup_url($next_flow, $referral_code, $redirect_target);
$app_icon = cookonline_tafid_app_icon_url();
$social_providers = array(
    'google' => array('label' => __('Continue with Google', 'cookonline-tafid'), 'mark' => 'G'),
    'facebook' => array('label' => __('Continue with Facebook', 'cookonline-tafid'), 'mark' => 'f'),
    'apple' => array('label' => __('Continue with Apple', 'cookonline-tafid'), 'mark' => '●'),
);
$social_status = sanitize_key(wp_unslash($_GET['social_status'] ?? ''));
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
                        <strong><?php esc_html_e('CookOnline', 'cookonline-tafid'); ?></strong>
                        <span><?php esc_html_e('Sign in to continue', 'cookonline-tafid'); ?></span>
                    </div>
                </div>

                <div class="section-heading section-heading--compact">
                    <h1><?php esc_html_e('Sign in to your account', 'cookonline-tafid'); ?></h1>
                </div>

                <?php if ('checkout' === $next_flow) : ?>
                    <p class="inline-note inline-note--strong"><?php esc_html_e('Sign in to continue with checkout and keep your cart ready.', 'cookonline-tafid'); ?></p>
                <?php endif; ?>

                <?php if ($notice) : ?>
                    <div class="notice-card notice-card--<?php echo esc_attr($notice['type']); ?>"><?php echo esc_html($notice['message']); ?></div>
                <?php endif; ?>

                <?php if ('setup_required' === $social_status) : ?>
                    <div class="notice-card notice-card--error"><?php esc_html_e('Social sign in is awaiting provider configuration. Please continue with email or phone for now.', 'cookonline-tafid'); ?></div>
                <?php endif; ?>

                <div class="signin-method-stage" id="cookonlineSigninMethodScreen">
                    <div class="auth-social-block">
                        <p><?php esc_html_e('Fast, secure access', 'cookonline-tafid'); ?></p>
                        <div class="provider-grid provider-grid--social">
                            <?php foreach ($social_providers as $provider => $social) : ?>
                                <a class="provider-button provider-button--social provider-button--<?php echo esc_attr($provider); ?>" href="<?php echo esc_url(cookonline_tafid_social_auth_url($provider, 'signin', $next_flow, $referral_code, $redirect_target)); ?>">
                                    <span class="provider-mark" aria-hidden="true"><?php echo esc_html($social['mark']); ?></span>
                                    <span><?php echo esc_html($social['label']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="auth-divider"><span><?php esc_html_e('or use your CookOnline details', 'cookonline-tafid'); ?></span></div>
                    <div class="provider-grid">
                        <a class="provider-button provider-button--primary" id="cookonline-email-signin" href="<?php echo esc_url($email_method_url); ?>" data-signin-method="email">
                            <span><?php esc_html_e('Continue with Email', 'cookonline-tafid'); ?></span>
                        </a>
                        <a class="provider-button provider-button--light" id="cookonline-phone-signin" href="<?php echo esc_url($phone_method_url); ?>" data-signin-method="phone">
                            <span><?php esc_html_e('Continue with Phone Number', 'cookonline-tafid'); ?></span>
                        </a>
                    </div>
                    <p class="auth-switch"><?php esc_html_e('Need a new account?', 'cookonline-tafid'); ?> <a href="<?php echo esc_url($signup_url); ?>"><?php esc_html_e('Create one', 'cookonline-tafid'); ?></a></p>
                </div>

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
                        <button class="button button-primary button-full" type="submit"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></button>
                    </form>
                </div>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();

