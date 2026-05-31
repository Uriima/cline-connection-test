<?php
if (!defined('ABSPATH')) {
    exit;
}

define('COOKONLINE_TAFID_VERSION', '1.0.2');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
});

add_action('after_switch_theme', function () {
    add_role(
        'cookonline_customer',
        'CookOnline Customer',
        array(
            'read' => true,
        )
    );
});

function cookonline_tafid_asset_url($relative_path) {
    return trailingslashit(get_template_directory_uri()) . ltrim($relative_path, '/');
}

function cookonline_tafid_asset_path($relative_path) {
    return trailingslashit(get_template_directory()) . ltrim($relative_path, '\\/');
}

function cookonline_tafid_footer_text() {
    return 'CookOnline by Tafid ' . html_entity_decode('&#169;', ENT_QUOTES, 'UTF-8') . ' 2026 CookOnline by Tafid';
}

function cookonline_tafid_logo_url() {
    $candidates = array(
        'assets/images/cookonline_logo_transparent.png',
        'assets/images/cookonline_app_icon_transparent_1024.png',
        'assets/images/placeholder.svg',
    );

    foreach ($candidates as $candidate) {
        if (file_exists(cookonline_tafid_asset_path($candidate))) {
            return cookonline_tafid_asset_url($candidate);
        }
    }

    return '';
}

function cookonline_tafid_app_icon_url() {
    $candidates = array(
        'assets/images/cookonline_app_icon_transparent_1024.png',
        'assets/images/cookonline_logo_transparent.png',
        'assets/images/placeholder.svg',
    );

    foreach ($candidates as $candidate) {
        if (file_exists(cookonline_tafid_asset_path($candidate))) {
            return cookonline_tafid_asset_url($candidate);
        }
    }

    return '';
}

add_action('wp_head', function () {
    $icon_url = cookonline_tafid_app_icon_url();
    if (!$icon_url) {
        return;
    }
    ?>
    <link rel="icon" href="<?php echo esc_url($icon_url); ?>" sizes="32x32">
    <link rel="apple-touch-icon" href="<?php echo esc_url($icon_url); ?>">
    <?php
}, 5);

function cookonline_tafid_page_url($slug, $fallback = '') {
    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }

    return $fallback ? $fallback : home_url('/' . trim($slug, '/') . '/');
}

function cookonline_tafid_page_registry() {
    return array(
        'meals'            => array('title' => 'Meals'),
        'markets'          => array('title' => 'Markets'),
        'cart'             => array('title' => 'Cart'),
        'checkout'         => array('title' => 'Checkout'),
        'get-meal-signup'  => array('title' => 'Get Meal Signup'),
        'sign-in'          => array('title' => 'Sign In'),
        'customer-home'    => array('title' => 'Customer Home'),
        'partners'         => array('title' => 'Partners'),
        'cook-your-meal'   => array('title' => 'Cook Your Meal'),
        'diet-meals'       => array('title' => 'Diet Meals'),
        'monthly-meal-plan'=> array('title' => 'Monthly Meal Plan'),
        'support'          => array('title' => 'Support'),
        'privacy-policy'   => array('title' => 'Privacy Policy'),
        'user-agreement'   => array('title' => 'User Agreement'),
    );
}

function cookonline_tafid_seed_pages() {
    $option_key = 'cookonline_tafid_seed_version';

    if (get_option($option_key) === COOKONLINE_TAFID_VERSION) {
        return;
    }

    foreach (cookonline_tafid_page_registry() as $slug => $page) {
        $existing = get_page_by_path($slug);
        if ($existing instanceof WP_Post) {
            continue;
        }

        wp_insert_post(
            array(
                'post_title'   => $page['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            )
        );
    }

    update_option($option_key, COOKONLINE_TAFID_VERSION, false);
}
add_action('init', 'cookonline_tafid_seed_pages');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cookonline-tafid-style', get_stylesheet_uri(), array(), COOKONLINE_TAFID_VERSION);
    wp_enqueue_style(
        'cookonline-tafid-main',
        cookonline_tafid_asset_url('assets/css/cookonline.css'),
        array('cookonline-tafid-style'),
        COOKONLINE_TAFID_VERSION
    );

    wp_enqueue_script(
        'cookonline-tafid-main',
        cookonline_tafid_asset_url('assets/js/cookonline.js'),
        array(),
        COOKONLINE_TAFID_VERSION,
        true
    );

    wp_localize_script(
        'cookonline-tafid-main',
        'cookonlineTafid',
        array(
            'currencySymbol' => '₦',
            'pages'          => array(
                'home'          => home_url('/'),
                'meals'         => cookonline_tafid_page_url('meals'),
                'markets'       => cookonline_tafid_page_url('markets'),
                'cart'          => cookonline_tafid_page_url('cart'),
                'checkout'      => cookonline_tafid_page_url('checkout'),
                'signup'        => cookonline_tafid_page_url('get-meal-signup'),
                'signIn'        => cookonline_tafid_page_url('sign-in'),
                'customerHome'  => cookonline_tafid_page_url('customer-home'),
                'partners'      => cookonline_tafid_page_url('partners'),
                'privacyPolicy' => home_url('/privacy-policy/'),
                'userAgreement' => home_url('/user-agreement/'),
            ),
            'isLoggedIn'      => is_user_logged_in(),
        )
    );
});

function cookonline_tafid_ngn($amount) {
    return '₦' . number_format_i18n((float) $amount, 0);
}

function cookonline_tafid_current_referral_code() {
    return sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
}

function cookonline_tafid_allowed_flows() {
    return array('checkout', 'cook', 'market', 'diet', 'monthly');
}

function cookonline_tafid_normalize_flow($flow) {
    $flow = sanitize_key((string) $flow);

    if (!in_array($flow, cookonline_tafid_allowed_flows(), true)) {
        return 'checkout';
    }

    return $flow;
}

function cookonline_tafid_signup_redirect_url($flow = 'checkout') {
    $flow = cookonline_tafid_normalize_flow($flow);

    if ('checkout' === $flow) {
        return cookonline_tafid_page_url('checkout');
    }

    return add_query_arg('section', $flow, cookonline_tafid_page_url('customer-home'));
}

function cookonline_tafid_auth_redirect_target($next_flow = 'checkout', $redirect_to = '') {
    $validated = $redirect_to ? wp_validate_redirect($redirect_to, '') : '';

    if ($validated) {
        return $validated;
    }

    return cookonline_tafid_signup_redirect_url($next_flow);
}

function cookonline_tafid_sign_in_url($redirect_url = '', $next_flow = 'checkout', $referral_code = '') {
    return add_query_arg(
        array_filter(
            array(
                'next'        => cookonline_tafid_normalize_flow($next_flow),
                'redirect_to' => cookonline_tafid_auth_redirect_target($next_flow, $redirect_url),
                'ref'         => $referral_code ? $referral_code : cookonline_tafid_current_referral_code(),
            )
        ),
        cookonline_tafid_page_url('sign-in')
    );
}

function cookonline_tafid_signup_url($flow = 'checkout', $referral_code = '', $redirect_to = '') {
    return add_query_arg(
        array_filter(
            array(
                'next'        => cookonline_tafid_normalize_flow($flow),
                'ref'         => $referral_code ? $referral_code : cookonline_tafid_current_referral_code(),
                'redirect_to' => cookonline_tafid_auth_redirect_target($flow, $redirect_to),
            )
        ),
        cookonline_tafid_page_url('get-meal-signup')
    );
}

function cookonline_tafid_placeholder_email($phone) {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    $digits = $digits ? $digits : wp_generate_password(10, false, false);

    return 'phone_' . $digits . '@cookonline.local';
}

function cookonline_tafid_unique_username($email, $phone) {
    $base = $email ? sanitize_user(current(explode('@', $email)), true) : 'cookonline' . preg_replace('/\D+/', '', (string) $phone);
    $base = $base ? $base : 'cookonlineuser';

    $candidate = $base;
    $suffix = 1;

    while (username_exists($candidate)) {
        $candidate = $base . $suffix;
        $suffix++;
    }

    return $candidate;
}

function cookonline_tafid_phone_exists($phone, $exclude_user_id = 0) {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if ('' === $digits) {
        return false;
    }

    $users = get_users(
        array(
            'number'      => 1,
            'count_total' => false,
            'exclude'     => $exclude_user_id ? array((int) $exclude_user_id) : array(),
            'meta_query'  => array(
                array(
                    'key'   => 'cookonline_phone_normalized',
                    'value' => $digits,
                ),
            ),
        )
    );

    return !empty($users);
}

function cookonline_tafid_find_user_by_phone($phone) {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    if ('' === $digits) {
        return null;
    }

    $users = get_users(
        array(
            'number'      => 1,
            'count_total' => false,
            'meta_query'  => array(
                array(
                    'key'   => 'cookonline_phone_normalized',
                    'value' => $digits,
                ),
            ),
        )
    );

    return !empty($users) ? $users[0] : null;
}

function cookonline_tafid_customer_id($user_id) {
    return gmdate('Y') . str_pad((string) absint($user_id), 6, '0', STR_PAD_LEFT);
}

function cookonline_tafid_save_customer_meta($user_id, $profile) {
    $timestamp = current_time('mysql', true);
    update_user_meta($user_id, 'cookonline_customer_id', cookonline_tafid_customer_id($user_id));
    update_user_meta($user_id, 'cookonline_phone', sanitize_text_field($profile['phone'] ?? ''));
    update_user_meta($user_id, 'cookonline_phone_normalized', preg_replace('/\D+/', '', (string) ($profile['phone'] ?? '')));
    update_user_meta($user_id, 'cookonline_signup_method', sanitize_key($profile['signup_method'] ?? 'email'));
    update_user_meta($user_id, 'cookonline_referral_code', sanitize_text_field($profile['referral_code'] ?? ''));
    update_user_meta($user_id, 'cookonline_intended_next_flow', cookonline_tafid_normalize_flow($profile['next_flow'] ?? 'checkout'));
    update_user_meta($user_id, 'cookonline_user_agreement_accepted', !empty($profile['agreement']) ? 'yes' : 'no');
    update_user_meta($user_id, 'cookonline_user_agreement_accepted_at', !empty($profile['agreement']) ? $timestamp : '');
    update_user_meta($user_id, 'cookonline_privacy_policy_accepted', !empty($profile['privacy']) ? 'yes' : 'no');
    update_user_meta($user_id, 'cookonline_privacy_policy_accepted_at', !empty($profile['privacy']) ? $timestamp : '');
}

function cookonline_tafid_signup_notice() {
    $status = sanitize_key(wp_unslash($_GET['signup_status'] ?? ''));

    $messages = array(
        'success'            => array('type' => 'success', 'message' => __('Your account is ready. Continue shopping.', 'cookonline-tafid')),
        'invalid_request'    => array('type' => 'error', 'message' => __('The signup request could not be verified. Please try again.', 'cookonline-tafid')),
        'missing_fields'     => array('type' => 'error', 'message' => __('Complete the required signup fields before continuing.', 'cookonline-tafid')),
        'duplicate_email'    => array('type' => 'error', 'message' => __('An account with this email already exists. Please sign in instead.', 'cookonline-tafid')),
        'duplicate_phone'    => array('type' => 'error', 'message' => __('An account with this phone number already exists. Please sign in instead.', 'cookonline-tafid')),
        'email_required'     => array('type' => 'error', 'message' => __('Email address is required for email signup.', 'cookonline-tafid')),
        'invalid_email'      => array('type' => 'error', 'message' => __('Enter a valid email address to continue.', 'cookonline-tafid')),
        'password_short'     => array('type' => 'error', 'message' => __('Use a password with at least 8 characters.', 'cookonline-tafid')),
        'password_mismatch'  => array('type' => 'error', 'message' => __('Password confirmation does not match.', 'cookonline-tafid')),
        'agreements_required'=> array('type' => 'error', 'message' => __('Accept the User Agreement and Privacy Policy before creating an account.', 'cookonline-tafid')),
        'create_failed'      => array('type' => 'error', 'message' => __('Account creation could not be completed right now. Please try again.', 'cookonline-tafid')),
        'honeypot'           => array('type' => 'error', 'message' => __('The signup request could not be completed.', 'cookonline-tafid')),
    );

    return $messages[$status] ?? null;
}

function cookonline_tafid_signin_notice() {
    $status = sanitize_key(wp_unslash($_GET['signin_status'] ?? ''));

    $messages = array(
        'success'             => array('type' => 'success', 'message' => __('You are signed in and ready to continue.', 'cookonline-tafid')),
        'invalid_request'     => array('type' => 'error', 'message' => __('The sign in request could not be verified. Please try again.', 'cookonline-tafid')),
        'missing_fields'      => array('type' => 'error', 'message' => __('Enter the required sign in details before continuing.', 'cookonline-tafid')),
        'invalid_email'       => array('type' => 'error', 'message' => __('Enter a valid email address to continue.', 'cookonline-tafid')),
        'account_missing'     => array('type' => 'error', 'message' => __('No account was found with those details. Create an account to continue.', 'cookonline-tafid')),
        'invalid_credentials' => array('type' => 'error', 'message' => __('The credentials you entered are incorrect. Please try again.', 'cookonline-tafid')),
        'honeypot'            => array('type' => 'error', 'message' => __('The sign in request could not be completed.', 'cookonline-tafid')),
    );

    return $messages[$status] ?? null;
}

function cookonline_tafid_handle_signup() {
    if ('POST' !== strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        wp_safe_redirect(cookonline_tafid_signup_url('checkout'));
        exit;
    }

    $next_flow = cookonline_tafid_normalize_flow(wp_unslash($_POST['next_flow'] ?? 'checkout'));
    $referral_code = sanitize_text_field(wp_unslash($_POST['referral_code'] ?? ''));
    $redirect_to = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_POST['redirect_to'] ?? ''));
    $signup_method = sanitize_key(wp_unslash($_POST['signup_method'] ?? 'email'));
    $signup_method = in_array($signup_method, array('email', 'phone'), true) ? $signup_method : 'email';
    $base_redirect = add_query_arg(
        array_filter(
            array(
                'next'        => $next_flow,
                'ref'         => $referral_code,
                'method'      => $signup_method,
                'redirect_to' => $redirect_to,
            )
        ),
        cookonline_tafid_page_url('get-meal-signup')
    );

    if (!isset($_POST['cookonline_tafid_signup_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cookonline_tafid_signup_nonce'])), 'cookonline_tafid_signup')) {
        wp_safe_redirect(add_query_arg('signup_status', 'invalid_request', $base_redirect));
        exit;
    }

    if ('' !== trim((string) wp_unslash($_POST['company_name'] ?? ''))) {
        wp_safe_redirect(add_query_arg('signup_status', 'honeypot', $base_redirect));
        exit;
    }

    $first_name = sanitize_text_field(wp_unslash($_POST['first_name'] ?? ''));
    $last_name = sanitize_text_field(wp_unslash($_POST['last_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $password = (string) wp_unslash($_POST['password'] ?? '');
    $confirm = (string) wp_unslash($_POST['confirm_password'] ?? '');
    $agreement = !empty($_POST['agreement']);
    $privacy = !empty($_POST['privacy']);

    if (!$first_name || !$last_name || !$phone || !$password || !$confirm) {
        wp_safe_redirect(add_query_arg('signup_status', 'missing_fields', $base_redirect));
        exit;
    }

    if ('email' === $signup_method && !$email) {
        wp_safe_redirect(add_query_arg('signup_status', 'email_required', $base_redirect));
        exit;
    }

    if ($email && !is_email($email)) {
        wp_safe_redirect(add_query_arg('signup_status', 'invalid_email', $base_redirect));
        exit;
    }

    if (strlen($password) < 8) {
        wp_safe_redirect(add_query_arg('signup_status', 'password_short', $base_redirect));
        exit;
    }

    if ($password !== $confirm) {
        wp_safe_redirect(add_query_arg('signup_status', 'password_mismatch', $base_redirect));
        exit;
    }

    if (!$agreement || !$privacy) {
        wp_safe_redirect(add_query_arg('signup_status', 'agreements_required', $base_redirect));
        exit;
    }

    if ($email && email_exists($email)) {
        wp_safe_redirect(add_query_arg('signup_status', 'duplicate_email', $base_redirect));
        exit;
    }

    if (cookonline_tafid_phone_exists($phone)) {
        wp_safe_redirect(add_query_arg('signup_status', 'duplicate_phone', $base_redirect));
        exit;
    }

    $display_name = trim($first_name . ' ' . $last_name);
    $user_id = wp_insert_user(
        array(
            'user_login'   => cookonline_tafid_unique_username($email, $phone),
            'user_pass'    => $password,
            'user_email'   => $email ? $email : cookonline_tafid_placeholder_email($phone),
            'display_name' => $display_name,
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'role'         => 'cookonline_customer',
        )
    );

    if (is_wp_error($user_id)) {
        wp_safe_redirect(add_query_arg('signup_status', 'create_failed', $base_redirect));
        exit;
    }

    cookonline_tafid_save_customer_meta(
        $user_id,
        array(
            'phone'         => $phone,
            'signup_method' => $signup_method,
            'referral_code' => $referral_code,
            'agreement'     => $agreement,
            'privacy'       => $privacy,
            'next_flow'     => $next_flow,
        )
    );

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);

    wp_safe_redirect(add_query_arg('signup_status', 'success', $redirect_to));
    exit;
}
add_action('admin_post_nopriv_cookonline_tafid_signup', 'cookonline_tafid_handle_signup');
add_action('admin_post_cookonline_tafid_signup', 'cookonline_tafid_handle_signup');

function cookonline_tafid_handle_signin() {
    if ('POST' !== strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        wp_safe_redirect(cookonline_tafid_sign_in_url('', 'checkout'));
        exit;
    }

    $next_flow = cookonline_tafid_normalize_flow(wp_unslash($_POST['next_flow'] ?? 'checkout'));
    $referral_code = sanitize_text_field(wp_unslash($_POST['referral_code'] ?? ''));
    $redirect_to = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_POST['redirect_to'] ?? ''));
    $signin_method = sanitize_key(wp_unslash($_POST['signin_method'] ?? 'email'));
    $signin_method = in_array($signin_method, array('email', 'phone'), true) ? $signin_method : 'email';
    $base_redirect = add_query_arg(
        array_filter(
            array(
                'next'        => $next_flow,
                'ref'         => $referral_code,
                'method'      => $signin_method,
                'redirect_to' => $redirect_to,
            )
        ),
        cookonline_tafid_page_url('sign-in')
    );

    if (!isset($_POST['cookonline_tafid_signin_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cookonline_tafid_signin_nonce'])), 'cookonline_tafid_signin')) {
        wp_safe_redirect(add_query_arg('signin_status', 'invalid_request', $base_redirect));
        exit;
    }

    if ('' !== trim((string) wp_unslash($_POST['company_name'] ?? ''))) {
        wp_safe_redirect(add_query_arg('signin_status', 'honeypot', $base_redirect));
        exit;
    }

    $identity = sanitize_text_field(wp_unslash($_POST['email_or_phone'] ?? ''));
    $password = (string) wp_unslash($_POST['password'] ?? '');

    if (!$identity || !$password) {
        wp_safe_redirect(add_query_arg('signin_status', 'missing_fields', $base_redirect));
        exit;
    }

    $user = null;
    if ('phone' === $signin_method) {
        $user = cookonline_tafid_find_user_by_phone($identity);
    } else {
        if (!is_email($identity)) {
            wp_safe_redirect(add_query_arg('signin_status', 'invalid_email', $base_redirect));
            exit;
        }
        $user = get_user_by('email', $identity);
    }

    if (!$user instanceof WP_User) {
        wp_safe_redirect(add_query_arg('signin_status', 'account_missing', $base_redirect));
        exit;
    }

    $authenticated = wp_signon(
        array(
            'user_login'    => $user->user_login,
            'user_password' => $password,
            'remember'      => true,
        ),
        is_ssl()
    );

    if (is_wp_error($authenticated)) {
        wp_safe_redirect(add_query_arg('signin_status', 'invalid_credentials', $base_redirect));
        exit;
    }

    if ($referral_code && '' === (string) get_user_meta($authenticated->ID, 'cookonline_referral_code', true)) {
        update_user_meta($authenticated->ID, 'cookonline_referral_code', $referral_code);
    }
    update_user_meta($authenticated->ID, 'cookonline_intended_next_flow', $next_flow);

    wp_set_current_user($authenticated->ID);
    wp_set_auth_cookie($authenticated->ID, true);

    wp_safe_redirect(add_query_arg('signin_status', 'success', $redirect_to));
    exit;
}
add_action('admin_post_nopriv_cookonline_tafid_signin', 'cookonline_tafid_handle_signin');
add_action('admin_post_cookonline_tafid_signin', 'cookonline_tafid_handle_signin');

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) {
        return;
    }

    if (is_page('customer-home') && !is_user_logged_in()) {
        wp_safe_redirect(cookonline_tafid_sign_in_url(cookonline_tafid_page_url('customer-home'), 'checkout'));
        exit;
    }

    if (is_page('sign-in') && is_user_logged_in()) {
        $next = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
        $redirect_to = cookonline_tafid_auth_redirect_target($next, wp_unslash($_GET['redirect_to'] ?? ''));
        wp_safe_redirect($redirect_to);
        exit;
    }

    if (is_page('get-meal-signup') && is_user_logged_in()) {
        $next = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
        $redirect_to = cookonline_tafid_auth_redirect_target($next, wp_unslash($_GET['redirect_to'] ?? ''));
        wp_safe_redirect($redirect_to);
        exit;
    }
});

function cookonline_tafid_market_location_options() {
    return array(
        ''              => __('Select location', 'cookonline-tafid'),
        'port-harcourt' => __('Port Harcourt', 'cookonline-tafid'),
        'lagos'         => __('Lagos', 'cookonline-tafid'),
        'abuja'         => __('Abuja', 'cookonline-tafid'),
    );
}

function cookonline_tafid_port_harcourt_markets() {
    return array(
        'market-a' => __('Market A', 'cookonline-tafid'),
        'market-b' => __('Market B', 'cookonline-tafid'),
        'market-c' => __('Market C', 'cookonline-tafid'),
    );
}

function cookonline_tafid_market_categories() {
    return array(
        'all'                   => 'All',
        'rice-grains'           => 'Rice & Grains',
        'tubers'                => 'Tubers',
        'tomatoes-pepper'       => 'Tomatoes & Pepper',
        'vegetables'            => 'Vegetables',
        'soup-ingredients'      => 'Soup Ingredients',
        'seafood-proteins'      => 'Seafood & Proteins',
        'meat-fish'             => 'Meat & Fish',
        'oils-seasoning'        => 'Oils & Seasoning',
        'swallow-flour'         => 'Swallow & Flour',
        'beverages'             => 'Beverages',
        'household'             => 'Household',
    );
}

function cookonline_tafid_sample_products() {
    return array(
        array('slug' => 'local-rice', 'name' => 'Local Rice', 'category' => 'rice-grains', 'unit' => '1 paint bucket', 'price' => 4500, 'tag' => 'Staple', 'stock' => 'in'),
        array('slug' => 'foreign-rice', 'name' => 'Foreign Rice', 'category' => 'rice-grains', 'unit' => '1 paint bucket', 'price' => 6000, 'tag' => 'Premium', 'stock' => 'in'),
        array('slug' => 'beans', 'name' => 'Beans', 'category' => 'rice-grains', 'unit' => '1 paint bucket', 'price' => 3800, 'tag' => 'Protein', 'stock' => 'in'),
        array('slug' => 'yam', 'name' => 'Yam', 'category' => 'tubers', 'unit' => '1 tuber', 'price' => 1800, 'tag' => 'Fresh', 'stock' => 'in'),
        array('slug' => 'sweet-potatoes', 'name' => 'Sweet Potatoes', 'category' => 'tubers', 'unit' => '1 basket', 'price' => 2500, 'tag' => 'Bulk', 'stock' => 'in'),
        array('slug' => 'irish-potatoes', 'name' => 'Irish Potatoes', 'category' => 'tubers', 'unit' => '1 basket', 'price' => 3000, 'tag' => 'Bulk', 'stock' => 'in'),
        array('slug' => 'tomatoes', 'name' => 'Tomatoes', 'category' => 'tomatoes-pepper', 'unit' => '1 basket', 'price' => 4000, 'tag' => 'Fresh', 'stock' => 'in'),
        array('slug' => 'pepper', 'name' => 'Pepper', 'category' => 'tomatoes-pepper', 'unit' => '1 paint bucket', 'price' => 2500, 'tag' => 'Fresh', 'stock' => 'in'),
        array('slug' => 'tatashe', 'name' => 'Tatashe', 'category' => 'tomatoes-pepper', 'unit' => '1 paint bucket', 'price' => 3000, 'tag' => 'Fresh', 'stock' => 'in'),
        array('slug' => 'onions', 'name' => 'Onions', 'category' => 'tomatoes-pepper', 'unit' => '1 paint bucket', 'price' => 2800, 'tag' => 'Kitchen', 'stock' => 'in'),
        array('slug' => 'ugwu', 'name' => 'Ugwu', 'category' => 'vegetables', 'unit' => '1 bunch', 'price' => 500, 'tag' => 'Greens', 'stock' => 'in'),
        array('slug' => 'okra', 'name' => 'Okra', 'category' => 'vegetables', 'unit' => '1 bowl', 'price' => 800, 'tag' => 'Greens', 'stock' => 'in'),
        array('slug' => 'egusi', 'name' => 'Egusi', 'category' => 'soup-ingredients', 'unit' => '1 paint bucket', 'price' => 6500, 'tag' => 'Soup base', 'stock' => 'in'),
        array('slug' => 'ogbono', 'name' => 'Ogbono', 'category' => 'soup-ingredients', 'unit' => '1 cup', 'price' => 2000, 'tag' => 'Soup base', 'stock' => 'in'),
        array('slug' => 'stockfish', 'name' => 'Stockfish', 'category' => 'soup-ingredients', 'unit' => '1 piece', 'price' => 3500, 'tag' => 'Dry fish', 'stock' => 'out'),
        array('slug' => 'crayfish', 'name' => 'Crayfish', 'category' => 'seafood-proteins', 'unit' => '1 cup', 'price' => 1500, 'tag' => 'Seafood', 'stock' => 'in'),
        array('slug' => 'chicken', 'name' => 'Chicken', 'category' => 'seafood-proteins', 'unit' => '1 kg', 'price' => 4000, 'tag' => 'Protein', 'stock' => 'in'),
        array('slug' => 'beef', 'name' => 'Beef', 'category' => 'meat-fish', 'unit' => '1 kg', 'price' => 4200, 'tag' => 'Protein', 'stock' => 'in'),
        array('slug' => 'frozen-fish', 'name' => 'Frozen Fish', 'category' => 'meat-fish', 'unit' => '1 pack', 'price' => 3500, 'tag' => 'Protein', 'stock' => 'out'),
        array('slug' => 'palm-oil', 'name' => 'Palm Oil', 'category' => 'oils-seasoning', 'unit' => '1 bottle', 'price' => 1800, 'tag' => 'Essentials', 'stock' => 'in'),
        array('slug' => 'groundnut-oil', 'name' => 'Groundnut Oil', 'category' => 'oils-seasoning', 'unit' => '1 bottle', 'price' => 2300, 'tag' => 'Essentials', 'stock' => 'in'),
        array('slug' => 'maggi-cubes', 'name' => 'Maggi Cubes', 'category' => 'oils-seasoning', 'unit' => '1 pack', 'price' => 900, 'tag' => 'Seasoning', 'stock' => 'in'),
        array('slug' => 'knorr-cubes', 'name' => 'Knorr Cubes', 'category' => 'oils-seasoning', 'unit' => '1 pack', 'price' => 950, 'tag' => 'Seasoning', 'stock' => 'in'),
        array('slug' => 'garri', 'name' => 'Garri', 'category' => 'swallow-flour', 'unit' => '1 paint bucket', 'price' => 2200, 'tag' => 'Swallow', 'stock' => 'in'),
        array('slug' => 'semo', 'name' => 'Semo', 'category' => 'swallow-flour', 'unit' => '1 pack', 'price' => 2000, 'tag' => 'Swallow', 'stock' => 'in'),
        array('slug' => 'poundo-yam', 'name' => 'Poundo Yam', 'category' => 'swallow-flour', 'unit' => '1 pack', 'price' => 2800, 'tag' => 'Swallow', 'stock' => 'in'),
    );
}

function cookonline_tafid_market_context($market_slug) {
    $labels = cookonline_tafid_port_harcourt_markets();
    $market_name = $labels[$market_slug] ?? 'Selected Market';

    return array(
        'name'        => $market_name,
        'context'     => 'Port Harcourt · ' . $market_name,
        'categories'  => cookonline_tafid_market_categories(),
        'products'    => cookonline_tafid_sample_products(),
    );
}

function cookonline_tafid_get_meal_options() {
    return array(
        'cook' => array(
            'title'       => 'Cook your meal',
            'description' => 'Build an ingredient basket around common home-cooked dishes before checkout.',
            'cta'         => 'Preview meal path',
            'href'        => cookonline_tafid_page_url('cook-your-meal'),
        ),
        'market' => array(
            'title'       => 'Buy ingredients from local market',
            'description' => 'Choose your city, pick a market, and shop ingredient cards with cart-first flow.',
            'cta'         => 'Shop ingredients',
            'href'        => cookonline_tafid_page_url('markets'),
        ),
        'diet' => array(
            'title'       => 'Get diets for specific health conditions',
            'description' => 'Browse clean diet support suggestions and add relevant items to your cart later.',
            'cta'         => 'View diet support',
            'href'        => cookonline_tafid_page_url('diet-meals'),
        ),
        'monthly' => array(
            'title'       => 'Plan family monthly meal',
            'description' => 'Preview a simple planning flow and save it to an account only when you are ready.',
            'cta'         => 'Preview monthly plan',
            'href'        => cookonline_tafid_page_url('monthly-meal-plan'),
        ),
    );
}

function cookonline_tafid_placeholder_page_content($slug) {
    $content = array(
        'cook-your-meal' => array(
            'eyebrow' => 'COOK YOUR MEAL',
            'title'   => 'Cook your meal',
            'body'    => 'Choose a meal path from Meals, then continue shopping ingredients before checkout.',
            'cta'     => array('label' => 'Browse ingredients', 'href' => cookonline_tafid_page_url('markets')),
        ),
        'diet-meals' => array(
            'eyebrow' => 'DIET MEALS',
            'title'   => 'Diet meal support preview',
            'body'    => 'Lifestyle-focused meal guidance will live here. For this rescue build, browsing stays open and account creation is delayed until checkout.',
            'cta'     => array('label' => 'Back to Meals', 'href' => cookonline_tafid_page_url('meals')),
        ),
        'monthly-meal-plan' => array(
            'eyebrow' => 'MONTHLY PLAN',
            'title'   => 'Plan family monthly meal',
            'body'    => 'Preview meal-planning flow first. Creating an account is only required when you want to save a plan or complete checkout.',
            'cta'     => array('label' => 'Back to Meals', 'href' => cookonline_tafid_page_url('meals')),
        ),
        'support' => array(
            'eyebrow' => 'SUPPORT',
            'title'   => 'Support',
            'body'    => 'Support will help with delivery issues, account questions, and marketplace guidance as the platform grows.',
            'cta'     => array('label' => 'Back home', 'href' => home_url('/')),
        ),
        'privacy-policy' => array(
            'eyebrow' => 'PRIVACY',
            'title'   => 'Privacy Policy',
            'body'    => 'CookOnline uses your details only to create accounts, process orders, and improve marketplace support.',
            'cta'     => array('label' => 'Back home', 'href' => home_url('/')),
        ),
        'user-agreement' => array(
            'eyebrow' => 'AGREEMENT',
            'title'   => 'User Agreement',
            'body'    => 'By using CookOnline by Tafid, you agree to provide accurate order details and use the marketplace responsibly.',
            'cta'     => array('label' => 'Back home', 'href' => home_url('/')),
        ),
    );

    return $content[$slug] ?? null;
}
