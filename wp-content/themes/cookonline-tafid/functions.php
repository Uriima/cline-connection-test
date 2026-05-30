<?php
if (!defined('ABSPATH')) {
    exit;
}

define('COOKONLINE_TAFID_VERSION', '1.5.5');

add_filter('pre_option_blogname', function () {
    return 'CookOnline by Tafid';
});

add_filter('pre_option_blogdescription', function () {
    return 'Meals, ingredients, and nearby markets in one simple flow.';
});

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
});

function cookonline_tafid_fallback_catalog() {
    return array(
        'settings' => array(
            'delivery_rate_per_km' => 320,
            'payment_gateway'      => 'paystack',
            'payment_currency'     => 'NGN',
            'bank_name'            => 'Tafid Settlement Bank',
            'bank_account_name'    => 'Tafid Marketplace',
            'bank_account_number'  => '3021456678',
        ),
        'cities' => array(
            array('name' => 'Lagos', 'country' => 'Nigeria', 'lat' => 6.5244, 'lng' => 3.3792),
            array('name' => 'Port Harcourt', 'country' => 'Nigeria', 'lat' => 4.8156, 'lng' => 7.0498),
            array('name' => 'Abuja', 'country' => 'Nigeria', 'lat' => 9.0765, 'lng' => 7.3986),
        ),
        'recipes' => array(
            array(
                'id'           => 'rice-menu',
                'name'         => 'Rice',
                'type'         => 'Jollof / white / coconut',
                'description'  => 'Choose a rice style, adjust serving size, and generate the ingredient basket.',
                'ingredients'  => array(
                    array('name' => 'Rice', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Tomato blend', 'qty' => 1, 'unit' => 'pack'),
                    array('name' => 'Pepper', 'qty' => 6, 'unit' => 'pcs'),
                    array('name' => 'Onions', 'qty' => 5, 'unit' => 'pcs'),
                    array('name' => 'Vegetable oil', 'qty' => 1, 'unit' => 'L'),
                ),
            ),
            array(
                'id'           => 'stew-menu',
                'name'         => 'Stew',
                'type'         => 'Tomato / ayamase / pepper stew',
                'description'  => 'Build a stew basket with editable extras before adding to cart.',
                'ingredients'  => array(
                    array('name' => 'Tomatoes', 'qty' => 2, 'unit' => 'basket'),
                    array('name' => 'Pepper', 'qty' => 10, 'unit' => 'pcs'),
                    array('name' => 'Onions', 'qty' => 4, 'unit' => 'pcs'),
                    array('name' => 'Protein', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Seasoning', 'qty' => 2, 'unit' => 'packs'),
                ),
            ),
            array(
                'id'           => 'soup-menu',
                'name'         => 'Soup',
                'type'         => 'Egusi / okra / vegetable',
                'description'  => 'Select a soup style and tailor the recommended ingredient basket.',
                'ingredients'  => array(
                    array('name' => 'Soup base', 'qty' => 1, 'unit' => 'pack'),
                    array('name' => 'Leafy vegetables', 'qty' => 2, 'unit' => 'bundles'),
                    array('name' => 'Palm oil', 'qty' => 1, 'unit' => 'L'),
                    array('name' => 'Meat or fish', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Spices', 'qty' => 2, 'unit' => 'packs'),
                ),
            ),
        ),
        'dietPlans' => array(
            array('id' => 'diet-healthy', 'title' => 'General healthy meals', 'description' => 'Balanced ingredients for lighter everyday meals.', 'price' => 19800, 'category' => 'General healthy meals'),
            array('id' => 'diet-diabetes', 'title' => 'Diabetic-friendly meals', 'description' => 'Low glycaemic staples, vegetables, and lean proteins.', 'price' => 23500, 'category' => 'Diabetic-friendly meals'),
            array('id' => 'diet-protein', 'title' => 'High-protein meals', 'description' => 'Protein-forward baskets for active routines.', 'price' => 24900, 'category' => 'High-protein meals'),
        ),
        'familyPlans' => array(
            array('id' => 'family-4', 'title' => 'Family of 4 monthly plan', 'description' => 'Four weekly ingredient drops for common staples and quick meal packs.', 'price' => 86000),
            array('id' => 'family-6', 'title' => 'Family of 6 monthly plan', 'description' => 'Balanced staples, proteins, vegetables, and spice restocks.', 'price' => 124000),
        ),
        'markets' => array(
            array(
                'id'        => 1,
                'name'      => 'Mile 3 Market',
                'city'      => 'Port Harcourt',
                'country'   => 'Nigeria',
                'lat'       => 4.8153,
                'lng'       => 7.0257,
                'eta'       => '19 mins',
                'specialty' => 'Seafood, soup ingredients, palm produce',
                'items'     => array(
                    array('slug' => 'rice-local', 'name' => 'Local rice', 'unit' => '5kg bag', 'price' => 12000),
                    array('slug' => 'tomatoes', 'name' => 'Tomatoes', 'unit' => 'basket', 'price' => 7800),
                    array('slug' => 'catfish', 'name' => 'Catfish', 'unit' => 'per kg', 'price' => 6300),
                    array('slug' => 'pepper', 'name' => 'Pepper', 'unit' => 'blend pack', 'price' => 4200),
                ),
            ),
            array(
                'id'        => 2,
                'name'      => 'Rumuokoro Market',
                'city'      => 'Port Harcourt',
                'country'   => 'Nigeria',
                'lat'       => 4.8592,
                'lng'       => 6.9905,
                'eta'       => '23 mins',
                'specialty' => 'Fresh produce and daily staples',
                'items'     => array(
                    array('slug' => 'beans-brown', 'name' => 'Brown beans', 'unit' => '5kg bag', 'price' => 11700),
                    array('slug' => 'goat-meat', 'name' => 'Goat meat', 'unit' => 'per kg', 'price' => 9000),
                    array('slug' => 'vegetable-oil', 'name' => 'Vegetable oil', 'unit' => '5L', 'price' => 14500),
                    array('slug' => 'ugu-leaf', 'name' => 'Ugu leaves', 'unit' => 'bundle', 'price' => 2200),
                ),
            ),
            array(
                'id'        => 3,
                'name'      => 'Oil Mill Market',
                'city'      => 'Port Harcourt',
                'country'   => 'Nigeria',
                'lat'       => 4.8396,
                'lng'       => 7.0016,
                'eta'       => '28 mins',
                'specialty' => 'Proteins, tomatoes, pepper, and vegetables',
                'items'     => array(
                    array('slug' => 'beef', 'name' => 'Beef', 'unit' => 'per kg', 'price' => 7000),
                    array('slug' => 'plantain', 'name' => 'Plantain', 'unit' => 'bunch', 'price' => 4100),
                    array('slug' => 'yam', 'name' => 'Yam tubers', 'unit' => 'set of 4', 'price' => 9600),
                    array('slug' => 'okra', 'name' => 'Okra', 'unit' => 'basket', 'price' => 3900),
                ),
            ),
        ),
        'auth' => array(
            'currentUser'      => null,
            'googleStartUrl'   => '',
            'facebookStartUrl' => '',
            'notices'          => array(),
        ),
        'payments' => array(
            'provider'          => 'paystack',
            'currency'          => 'NGN',
            'configured'        => false,
            'bankName'          => 'Tafid Settlement Bank',
            'bankAccountName'   => 'Tafid Marketplace',
            'bankAccountNumber' => '3021456678',
        ),
    );
}


require_once trailingslashit(get_template_directory()) . 'inc/marketplace.php';

function cookonline_tafid_frontend_payload() {
    static $payload = null;

    if (null !== $payload) {
        return $payload;
    }

    $fallback = cookonline_tafid_fallback_catalog();

    if (function_exists('tafid_marketplace_get_frontend_payload')) {
        $payload = wp_parse_args(tafid_marketplace_get_frontend_payload(), $fallback);
    } else {
        $payload = $fallback;
    }

    if (function_exists('cookonline_tafid_marketplace_payload')) {
        $marketplace_markets = cookonline_tafid_marketplace_payload();
        if (!empty($marketplace_markets)) {
            $payload['markets'] = $marketplace_markets;
        }
    }

    if (function_exists('cookonline_tafid_coming_soon_media_payload')) {
        $payload['comingSoonMedia'] = cookonline_tafid_coming_soon_media_payload();
    }

    $payload['siteUrl'] = home_url('/');
    $payload['ajaxUrl'] = admin_url('admin-ajax.php');
    $payload['nonce']   = wp_create_nonce('tafid_marketplace_nonce');
    $payload['pages']   = array(
        'home'             => home_url('/'),
        'meals'            => cookonline_tafid_page_url('meals'),
        'cook'             => cookonline_tafid_page_url('cook-your-meal'),
        'markets'          => cookonline_tafid_page_url('markets'),
        'diet'             => cookonline_tafid_page_url('diet-meals'),
        'monthly'          => cookonline_tafid_page_url('monthly-meal-plan'),
        'cart'             => cookonline_tafid_page_url('cart'),
        'checkout'         => cookonline_tafid_page_url('checkout'),
        'signup'           => cookonline_tafid_page_url('get-meal-signup'),
        'signIn'           => cookonline_tafid_page_url('sign-in'),
        'partners'         => cookonline_tafid_page_url('partners'),
        'customerHome'     => cookonline_tafid_page_url('customer-home'),
        'support'          => cookonline_tafid_page_url('support'),
        'privacyPolicy'    => cookonline_tafid_page_url('privacy-policy'),
        'userAgreement'    => cookonline_tafid_page_url('user-agreement'),
    );
    $payload['branding'] = array(
        'name'   => 'CookOnline by Tafid',
        'footer' => 'CookOnline by Tafid © 2026 CookOnline by Tafid',
    );

    $payload['branding']['footer'] = cookonline_tafid_footer_text();

    if (empty($payload['auth']['currentUser']) && is_user_logged_in()) {
        $payload['auth']['currentUser'] = cookonline_tafid_current_user_payload();
    }

    return $payload;
}

function cookonline_tafid_footer_text() {
    return 'CookOnline by Tafid ' . html_entity_decode('&#169;', ENT_QUOTES, 'UTF-8') . ' 2026 CookOnline by Tafid';
}

function cookonline_tafid_current_user_payload() {
    $user = wp_get_current_user();

    if (!$user instanceof WP_User || !$user->exists()) {
        return null;
    }

    $email = (string) $user->user_email;
    if (str_ends_with($email, '@cookonline.local')) {
        $email = '';
    }

    $customer_profile = null;
    if (function_exists('tafid_marketplace_enterprise_get_customer_profile_by_user')) {
        $customer_profile = tafid_marketplace_enterprise_get_customer_profile_by_user($user->ID);
    }

    if (!is_array($customer_profile)) {
        $customer_profile = array(
            'name'         => trim($user->first_name . ' ' . $user->last_name) ?: $user->display_name,
            'email'        => $email,
            'phone'        => (string) get_user_meta($user->ID, 'cookonline_phone', true),
            'referralCode' => (string) get_user_meta($user->ID, 'cookonline_referral_code', true),
            'customerId'   => (string) get_user_meta($user->ID, 'cookonline_customer_id', true),
            'numericId'    => (string) get_user_meta($user->ID, 'cookonline_customer_id', true),
        );
    } else {
        $customer_profile['customerId'] = (string) ($customer_profile['userId'] ?? get_user_meta($user->ID, 'cookonline_marketplace_customer_numeric_id', true));
        $customer_profile['numericId'] = (string) ($customer_profile['userId'] ?? get_user_meta($user->ID, 'cookonline_marketplace_customer_numeric_id', true));
    }

    return array(
        'id'              => (int) $user->ID,
        'displayName'     => $user->display_name ? $user->display_name : trim($user->first_name . ' ' . $user->last_name),
        'email'           => $email,
        'roles'           => array_values((array) $user->roles),
        'logoutUrl'       => wp_logout_url(home_url('/')),
        'customerProfile' => $customer_profile,
    );
}

function cookonline_tafid_asset_url($relative_path) {
    return trailingslashit(get_template_directory_uri()) . ltrim($relative_path, '/');
}

function cookonline_tafid_asset_path($relative_path) {
    return trailingslashit(get_template_directory()) . ltrim($relative_path, '\\/');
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

function cookonline_tafid_current_referral_code() {
    return sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
}

function cookonline_tafid_with_referral($url, $referral_code = '') {
    $referral_code = '' !== $referral_code ? $referral_code : cookonline_tafid_current_referral_code();

    if ('' === $referral_code) {
        return $url;
    }

    return add_query_arg('ref', $referral_code, $url);
}

function cookonline_tafid_auth_redirect_target($next_flow = 'checkout', $redirect_to = '') {
    $redirect_to = $redirect_to ? wp_validate_redirect($redirect_to, '') : '';

    if ($redirect_to) {
        return $redirect_to;
    }

    return cookonline_tafid_signup_redirect_url($next_flow);
}

function cookonline_tafid_sign_in_url($redirect_url = '', $next_flow = 'checkout', $referral_code = '') {
    $next_flow = cookonline_tafid_normalize_flow($next_flow);

    return add_query_arg(
        array_filter(
            array(
                'next'        => $next_flow,
                'redirect_to' => cookonline_tafid_auth_redirect_target($next_flow, $redirect_url),
                'ref'         => '' !== $referral_code ? $referral_code : cookonline_tafid_current_referral_code(),
            )
        ),
        cookonline_tafid_page_url('sign-in')
    );
}

function cookonline_tafid_allowed_flows() {
    return array('cook', 'market', 'diet', 'monthly', 'checkout');
}

function cookonline_tafid_normalize_flow($flow) {
    $flow = sanitize_key((string) $flow);

    if (!in_array($flow, cookonline_tafid_allowed_flows(), true)) {
        return 'checkout';
    }

    return $flow;
}

function cookonline_tafid_flow_url($flow = 'cook') {
    $flow = cookonline_tafid_normalize_flow($flow);

    switch ($flow) {
        case 'market':
            return cookonline_tafid_with_referral(cookonline_tafid_page_url('markets'));
        case 'diet':
            return cookonline_tafid_with_referral(cookonline_tafid_page_url('diet-meals'));
        case 'monthly':
            return cookonline_tafid_with_referral(cookonline_tafid_page_url('monthly-meal-plan'));
        case 'checkout':
            return cookonline_tafid_with_referral(cookonline_tafid_page_url('checkout'));
        case 'cook':
        default:
            return cookonline_tafid_with_referral(cookonline_tafid_page_url('cook-your-meal'));
    }
}

function cookonline_tafid_signup_url($flow = 'checkout', $referral_code = '', $redirect_to = '') {
    $redirect_to = $redirect_to ? wp_validate_redirect($redirect_to, '') : '';

    return add_query_arg(
        array_filter(
            array(
                'next'        => cookonline_tafid_normalize_flow($flow),
                'ref'         => '' !== $referral_code ? $referral_code : cookonline_tafid_current_referral_code(),
                'redirect_to' => $redirect_to,
            )
        ),
        cookonline_tafid_page_url('get-meal-signup')
    );
}

function cookonline_tafid_social_start_url($provider, $redirect_to = '', $fallback_url = '') {
    $provider = sanitize_key($provider);
    $redirect_to = $redirect_to ? wp_validate_redirect($redirect_to, '') : '';
    $start_url = '';

    if ($fallback_url) {
        $start_url = esc_url_raw($fallback_url);
    } elseif (function_exists('tafid_marketplace_option') && function_exists('tafid_marketplace_enterprise_oauth_start_url')) {
        $settings = tafid_marketplace_option();
        $client_key = $provider . '_client_id';

        if (!empty($settings[$client_key])) {
            $start_url = tafid_marketplace_enterprise_oauth_start_url($provider);
        }
    }

    if (!$start_url) {
        return '';
    }

    if ($redirect_to) {
        $start_url = add_query_arg('redirect_to', $redirect_to, $start_url);
    }

    return esc_url_raw($start_url);
}

function cookonline_tafid_nextend_plugin_file() {
    return trailingslashit(WP_PLUGIN_DIR) . 'nextend-facebook-connect/nextend-facebook-connect.php';
}

function cookonline_tafid_nextend_installed() {
    return file_exists(cookonline_tafid_nextend_plugin_file());
}

function cookonline_tafid_social_provider_status($provider) {
    $provider = sanitize_key($provider);
    $status = array(
        'provider'  => $provider,
        'plugin'    => 'nextend',
        'installed' => cookonline_tafid_nextend_installed(),
        'active'    => class_exists('NextendSocialLogin'),
        'state'     => 'plugin_missing',
        'ready'     => false,
    );

    if (!$status['installed']) {
        return $status;
    }

    if (!$status['active']) {
        $status['state'] = 'plugin_inactive';
        return $status;
    }

    if (isset(NextendSocialLogin::$providers[$provider]) && is_object(NextendSocialLogin::$providers[$provider])) {
        $status['state'] = (string) NextendSocialLogin::$providers[$provider]->getState();
    } else {
        $status['state'] = 'provider_missing';
    }

    $status['ready'] = ('enabled' === $status['state'] && NextendSocialLogin::isProviderEnabled($provider));

    return $status;
}

function cookonline_tafid_social_provider_button_markup($provider, $redirect_to = '', $label_type = 'login') {
    $provider = sanitize_key($provider);
    $status = cookonline_tafid_social_provider_status($provider);

    if (!$status['ready'] || !class_exists('NextendSocialLogin')) {
        return '';
    }

    $provider_object = NextendSocialLogin::getProviderByProviderID($provider);
    if (!$provider_object) {
        return '';
    }

    return NextendSocialLogin::renderButtonsWithContainer('default', array($provider_object), $redirect_to, false, 'left', $label_type);
}

function cookonline_tafid_social_setup_notice_lines($provider) {
    $provider_label = ucfirst(sanitize_key($provider));

    return array(
        sprintf(__('%s sign-in is not configured in Nextend Social Login.', 'cookonline-tafid'), $provider_label),
        __('Create or select a Google Cloud or Meta app project for the provider.', 'cookonline-tafid'),
        __('Configure the OAuth consent screen for your site.', 'cookonline-tafid'),
        __('Create a Web Application OAuth client.', 'cookonline-tafid'),
        __('Copy the exact Authorized Redirect URI shown by Nextend Social Login.', 'cookonline-tafid'),
        __('Paste the Client ID and Client Secret into the provider settings.', 'cookonline-tafid'),
        __('Verify the provider settings inside Nextend Social Login.', 'cookonline-tafid'),
        __('Enable the provider, then test /sign-in/ and /get-meal-signup/.', 'cookonline-tafid'),
    );
}

function cookonline_tafid_render_social_setup_notice($provider) {
    if (!current_user_can('manage_options')) {
        return '';
    }

    $status = cookonline_tafid_social_provider_status($provider);
    if ($status['ready']) {
        return '';
    }

    $plugin_label = __('Nextend Social Login', 'cookonline-tafid');
    $headline = '';

    if (!$status['installed']) {
        $headline = sprintf(
            /* translators: 1: provider name, 2: plugin name */
            __('%1$s is unavailable because %2$s is not installed.', 'cookonline-tafid'),
            ucfirst($provider),
            $plugin_label
        );
    } elseif (!$status['active']) {
        $headline = sprintf(
            /* translators: 1: provider name, 2: plugin name */
            __('%1$s is unavailable because %2$s is installed but not active.', 'cookonline-tafid'),
            ucfirst($provider),
            $plugin_label
        );
    } else {
        $headline = sprintf(
            /* translators: 1: provider name, 2: provider state */
            __('%1$s is currently unavailable because its Nextend state is: %2$s.', 'cookonline-tafid'),
            ucfirst($provider),
            str_replace('-', ' ', $status['state'])
        );
    }

    $items = '';
    foreach (cookonline_tafid_social_setup_notice_lines($provider) as $line) {
        $items .= '<li>' . esc_html($line) . '</li>';
    }

    return '<div class="notice-card notice-card--soft auth-admin-note"><strong>' . esc_html($headline) . '</strong><ul>' . $items . '</ul></div>';
}

function cookonline_tafid_signup_redirect_url($flow = 'checkout') {
    $flow = cookonline_tafid_normalize_flow($flow);

    if ('checkout' === $flow) {
        return cookonline_tafid_page_url('checkout');
    }

    if ('monthly' === $flow) {
        return add_query_arg('section', 'monthly', cookonline_tafid_page_url('customer-home'));
    }

    return cookonline_tafid_flow_url($flow);
}

function cookonline_tafid_default_page_content($slug) {
    $content = array(
        'support' => '<p>Support is available for order questions, account issues, and partner onboarding requests.</p>',
        'privacy-policy' => '<p>Your data is used to manage CookOnline accounts, orders, and marketplace support.</p>',
        'user-agreement' => '<p>By using CookOnline by Tafid, you agree to use the platform responsibly and provide accurate order details.</p>',
    );

    return $content[$slug] ?? '<p>Content will be added here.</p>';
}

function cookonline_tafid_page_registry() {
    return array(
        'home'               => array('title' => 'Home', 'content' => ''),
        'meals'              => array('title' => 'Meals', 'content' => ''),
        'cook-your-meal'     => array('title' => 'Cook Your Meal', 'content' => ''),
        'markets'            => array('title' => 'Markets', 'content' => ''),
        'diet-meals'         => array('title' => 'Diet Meals', 'content' => ''),
        'monthly-meal-plan'  => array('title' => 'Monthly Meal Plan', 'content' => ''),
        'cart'               => array('title' => 'Cart', 'content' => ''),
        'checkout'           => array('title' => 'Checkout', 'content' => ''),
        'get-meal-signup'    => array('title' => 'Get Meal Signup', 'content' => ''),
        'sign-in'            => array('title' => 'Sign In', 'content' => ''),
        'partners'           => array('title' => 'Partners', 'content' => ''),
        'customer-home'      => array('title' => 'Customer Home', 'content' => ''),
        'support'            => array('title' => 'Support', 'content' => cookonline_tafid_default_page_content('support')),
        'privacy-policy'     => array('title' => 'Privacy Policy', 'content' => cookonline_tafid_default_page_content('privacy-policy')),
        'user-agreement'     => array('title' => 'User Agreement', 'content' => cookonline_tafid_default_page_content('user-agreement')),
    );
}

function cookonline_tafid_seed_pages() {
    $option_key = 'cookonline_tafid_seed_version';

    if (get_option($option_key) === COOKONLINE_TAFID_VERSION) {
        return;
    }

    $created = array();
    foreach (cookonline_tafid_page_registry() as $slug => $page) {
        $existing = get_page_by_path($slug);
        if ($existing instanceof WP_Post) {
            $created[$slug] = $existing->ID;
            continue;
        }

        $created[$slug] = wp_insert_post(
            array(
                'post_title'   => $page['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => $page['content'],
            )
        );
    }

    $home_id = 0;
    $home = get_page_by_path('home');
    if ($home instanceof WP_Post) {
        $home_id = $home->ID;
    }

    if ($home_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
    }

    update_option($option_key, COOKONLINE_TAFID_VERSION, false);
}
add_action('init', 'cookonline_tafid_seed_pages');

function cookonline_tafid_sync_customer_role() {
    add_role(
        'cookonline_customer',
        __('CookOnline Customer', 'cookonline-tafid'),
        array(
            'read' => true,
        )
    );
}
add_action('init', 'cookonline_tafid_sync_customer_role', 20);

function cookonline_tafid_landing_media_type() {
    $value = sanitize_text_field((string) get_theme_mod('cookonline_tafid_landing_media_type', 'none'));
    return in_array($value, array('none', 'image', 'video'), true) ? $value : 'none';
}

function cookonline_tafid_landing_media_image_url() {
    $image = get_theme_mod('cookonline_tafid_landing_media_image');
    if (!$image) {
        return '';
    }

    if (is_numeric($image)) {
        $resolved = wp_get_attachment_image_url((int) $image, 'full');
        return $resolved ? $resolved : '';
    }

    return esc_url_raw($image);
}

function cookonline_tafid_landing_media_video_url() {
    return esc_url_raw((string) get_theme_mod('cookonline_tafid_landing_media_video_url', ''));
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section(
        'cookonline_tafid_landing_media',
        array(
            'title'       => __('CookOnline Landing Media', 'cookonline-tafid'),
            'description' => __('Choose the homepage media content for the landing frame.', 'cookonline-tafid'),
            'priority'    => 35,
        )
    );

    $wp_customize->add_setting(
        'cookonline_tafid_landing_media_type',
        array(
            'default'           => 'none',
            'sanitize_callback' => function ($value) {
                $value = sanitize_text_field((string) $value);
                return in_array($value, array('none', 'image', 'video'), true) ? $value : 'none';
            },
        )
    );

    $wp_customize->add_control(
        'cookonline_tafid_landing_media_type',
        array(
            'section' => 'cookonline_tafid_landing_media',
            'label'   => __('Landing media type', 'cookonline-tafid'),
            'type'    => 'select',
            'choices' => array(
                'none'  => __('None', 'cookonline-tafid'),
                'image' => __('Image', 'cookonline-tafid'),
                'video' => __('Video URL', 'cookonline-tafid'),
            ),
        )
    );

    $wp_customize->add_setting(
        'cookonline_tafid_landing_media_image',
        array(
            'default'           => '',
            'sanitize_callback' => 'absint',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'cookonline_tafid_landing_media_image',
            array(
                'section'   => 'cookonline_tafid_landing_media',
                'label'     => __('Landing media image', 'cookonline-tafid'),
                'mime_type' => 'image',
            )
        )
    );

    $wp_customize->add_setting(
        'cookonline_tafid_landing_media_video_url',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'cookonline_tafid_landing_media_video_url',
        array(
            'section' => 'cookonline_tafid_landing_media',
            'label'   => __('Landing media video URL', 'cookonline-tafid'),
            'type'    => 'url',
        )
    );
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cookonline-tafid-style', get_stylesheet_uri(), array(), COOKONLINE_TAFID_VERSION);
    wp_enqueue_style(
        'cookonline-tafid-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600..900&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'cookonline-tafid-app',
        get_template_directory_uri() . '/assets/css/cookonline.css',
        array('cookonline-tafid-style', 'cookonline-tafid-fonts'),
        COOKONLINE_TAFID_VERSION
    );

    wp_enqueue_script(
        'cookonline-tafid-app',
        get_template_directory_uri() . '/assets/js/cookonline.js',
        array(),
        COOKONLINE_TAFID_VERSION,
        true
    );

    wp_add_inline_script(
        'cookonline-tafid-app',
        'window.cookonlineTafidData = ' . wp_json_encode(cookonline_tafid_frontend_payload()) . ';',
        'before'
    );
}, 20);

function cookonline_tafid_unique_username($email, $phone = '') {
    $base = $email ? strstr($email, '@', true) : 'cookonline_' . preg_replace('/\D+/', '', (string) $phone);
    $base = sanitize_user($base ?: 'cookonline_user', true);
    $base = $base ?: 'cookonline_user';
    $candidate = $base;
    $counter = 1;

    while (username_exists($candidate)) {
        $candidate = $base . '_' . $counter;
        $counter++;
    }

    return $candidate;
}

function cookonline_tafid_phone_exists($phone, $exclude_user_id = 0) {
    $phone_digits = preg_replace('/\D+/', '', (string) $phone);
    if ('' === $phone_digits) {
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
                    'value' => $phone_digits,
                ),
            ),
        )
    );

    return !empty($users);
}

function cookonline_tafid_placeholder_email($phone) {
    $digits = preg_replace('/\D+/', '', (string) $phone);
    $digits = $digits ? $digits : wp_generate_password(10, false, false);

    return 'phone_' . $digits . '@cookonline.local';
}

function cookonline_tafid_customer_id($user_id) {
    return gmdate('Y') . str_pad((string) absint($user_id), 6, '0', STR_PAD_LEFT);
}

function cookonline_tafid_marketplace_provider_label($user_id, $profile = array()) {
    $method = sanitize_key($profile['signup_method'] ?? $profile['provider'] ?? '');

    if ('phone' === $method) {
        return 'Phone';
    }

    if ('google' === $method) {
        return 'Google';
    }

    if ('facebook' === $method) {
        return 'Facebook';
    }

    $stored = sanitize_text_field((string) get_user_meta($user_id, 'tafid_last_auth_provider', true));
    if ($stored) {
        return $stored;
    }

    return 'Email';
}

function cookonline_tafid_sync_marketplace_customer_record($user_id, $profile = array()) {
    if (!$user_id || !function_exists('tafid_marketplace_table')) {
        return 0;
    }

    $user = get_user_by('id', $user_id);
    if (!$user instanceof WP_User) {
        return 0;
    }

    $roles = (array) $user->roles;
    $is_customerish = in_array('cookonline_customer', $roles, true) || in_array('tafid_customer', $roles, true) || '' !== (string) get_user_meta($user_id, 'cookonline_customer_id', true);
    if (!$is_customerish) {
        return 0;
    }

    global $wpdb;

    $table = tafid_marketplace_table('customers');
    $existing = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, user_numeric_id, city, journey, referral_code FROM {$table} WHERE wp_user_id = %d ORDER BY id DESC LIMIT 1",
            $user_id
        ),
        ARRAY_A
    );

    if (!$existing && $user->user_email) {
        $existing = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT id, user_numeric_id, city, journey, referral_code FROM {$table} WHERE email = %s ORDER BY id DESC LIMIT 1",
                $user->user_email
            ),
            ARRAY_A
        );
    }

    $provider = cookonline_tafid_marketplace_provider_label($user_id, $profile);
    $provider_user_key = 'tafid_' . sanitize_key(strtolower($provider)) . '_provider_id';
    $phone = sanitize_text_field($profile['phone'] ?? (string) get_user_meta($user_id, 'cookonline_phone', true));
    if (!$phone) {
        $phone = sanitize_text_field((string) get_user_meta($user_id, 'tafid_phone', true));
    }

    $email = sanitize_email($profile['email'] ?? $user->user_email);
    if (str_ends_with($email, '@cookonline.local')) {
        $email = '';
    }

    $journey = sanitize_text_field($profile['next_flow'] ?? $profile['journey'] ?? ($existing['journey'] ?? 'checkout'));
    $journey = $journey ?: 'checkout';
    $city = sanitize_text_field($profile['city'] ?? ($existing['city'] ?? ''));
    $referral_code = sanitize_text_field($profile['referral_code'] ?? ($existing['referral_code'] ?? (string) get_user_meta($user_id, 'cookonline_referral_code', true)));
    $full_name = trim(sanitize_text_field($profile['full_name'] ?? ($user->display_name ?: trim($user->first_name . ' ' . $user->last_name))));
    $provider_user_id = (string) get_user_meta($user_id, $provider_user_key, true);
    $email_verified = (int) get_user_meta($user_id, 'tafid_email_verified', true);
    if (in_array(strtolower($provider), array('google', 'facebook'), true)) {
        $email_verified = 1;
    }

    $data = array(
        'wp_user_id'            => $user_id,
        'provider'              => $provider,
        'auth_provider_user_id' => $provider_user_id,
        'full_name'             => $full_name ?: $user->user_login,
        'email'                 => $email,
        'email_verified'        => $email_verified,
        'phone'                 => $phone,
        'city'                  => $city,
        'referral_code'         => $referral_code,
        'journey'               => $journey,
        'last_login_at'         => current_time('mysql'),
    );

    if ($existing) {
        $numeric_id = (int) $existing['user_numeric_id'];
        $wpdb->update(
            $table,
            $data,
            array('id' => (int) $existing['id']),
            array('%d', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
    } else {
        if (function_exists('tafid_marketplace_generate_unique_numeric_id')) {
            $numeric_id = (int) tafid_marketplace_generate_unique_numeric_id($table, 'user_numeric_id', 8);
        } else {
            $numeric_id = (int) wp_rand(10000000, 99999999);
        }

        $wpdb->insert(
            $table,
            array_merge(array('user_numeric_id' => $numeric_id), $data),
            array('%d', '%d', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s')
        );
    }

    if ($wpdb->last_error) {
        return 0;
    }

    update_user_meta($user_id, 'cookonline_marketplace_customer_numeric_id', (string) $numeric_id);

    if (function_exists('tafid_marketplace_enterprise_log_event')) {
        tafid_marketplace_enterprise_log_event(
            'customer.profile.synced',
            'CookOnline customer profile synced with marketplace records.',
            array(
                'actor_user_id' => $user_id,
                'actor_type'    => 'user',
                'entity_type'   => 'customer',
                'entity_id'     => $numeric_id,
                'metadata'      => array('provider' => $provider, 'journey' => $journey),
            )
        );
    }

    return (int) $numeric_id;
}

function cookonline_tafid_sync_customer_after_auth($user_id, $profile = array()) {
    $user_id = absint($user_id);
    if (!$user_id) {
        return 0;
    }

    if (function_exists('tafid_marketplace_enterprise_add_role_if_missing')) {
        tafid_marketplace_enterprise_add_role_if_missing($user_id, 'tafid_customer');
    }

    $numeric_id = cookonline_tafid_sync_marketplace_customer_record($user_id, $profile);

    if ($numeric_id && function_exists('tafid_marketplace_enterprise_mark_user_last_login')) {
        tafid_marketplace_enterprise_mark_user_last_login($user_id);
    }

    return $numeric_id;
}

function cookonline_tafid_save_customer_meta($user_id, $profile) {
    $timestamp = current_time('mysql', true);
    update_user_meta($user_id, 'cookonline_customer_id', cookonline_tafid_customer_id($user_id));
    update_user_meta($user_id, 'cookonline_phone', sanitize_text_field($profile['phone'] ?? ''));
    update_user_meta($user_id, 'cookonline_phone_normalized', preg_replace('/\D+/', '', (string) ($profile['phone'] ?? '')));
    update_user_meta($user_id, 'cookonline_signup_method', sanitize_key($profile['signup_method'] ?? 'email'));
    update_user_meta($user_id, 'cookonline_referral_code', sanitize_text_field($profile['referral_code'] ?? ''));
    update_user_meta($user_id, 'cookonline_user_agreement_accepted', !empty($profile['agreement']) ? 'yes' : 'no');
    update_user_meta($user_id, 'cookonline_user_agreement_accepted_at', !empty($profile['agreement']) ? $timestamp : '');
    update_user_meta($user_id, 'cookonline_privacy_policy_accepted', !empty($profile['privacy']) ? 'yes' : 'no');
    update_user_meta($user_id, 'cookonline_privacy_policy_accepted_at', !empty($profile['privacy']) ? $timestamp : '');
    update_user_meta($user_id, 'cookonline_intended_next_flow', cookonline_tafid_normalize_flow($profile['next_flow'] ?? 'checkout'));
    update_user_meta($user_id, 'tafid_phone', sanitize_text_field($profile['phone'] ?? ''));
    update_user_meta($user_id, 'tafid_last_auth_provider', ucfirst(sanitize_key($profile['signup_method'] ?? 'email')));
}

function cookonline_tafid_signup_notice() {
    $status = sanitize_key(wp_unslash($_GET['signup_status'] ?? ''));
    $oauth_status = sanitize_key(wp_unslash($_GET['tafid_auth'] ?? ''));
    $provider = sanitize_text_field(wp_unslash($_GET['tafid_provider'] ?? ''));

    $messages = array(
        'success'            => array('type' => 'success', 'message' => __('Your Get Meal account is ready.', 'cookonline-tafid')),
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

    if ('oauth_failed' === $oauth_status) {
        return array(
            'type'    => 'error',
            'message' => sprintf(
                /* translators: %s: OAuth provider */
                __('%s sign up could not be completed. Please continue with email or phone number.', 'cookonline-tafid'),
                ucfirst($provider ?: 'Social')
            ),
        );
    }

    return $messages[$status] ?? null;
}

function cookonline_tafid_signin_notice() {
    $status = sanitize_key(wp_unslash($_GET['signin_status'] ?? ''));
    $oauth_status = sanitize_key(wp_unslash($_GET['tafid_auth'] ?? ''));
    $provider = sanitize_text_field(wp_unslash($_GET['tafid_provider'] ?? ''));

    $messages = array(
        'success'            => array('type' => 'success', 'message' => __('You are signed in and ready to continue.', 'cookonline-tafid')),
        'invalid_request'    => array('type' => 'error', 'message' => __('The sign in request could not be verified. Please try again.', 'cookonline-tafid')),
        'missing_fields'     => array('type' => 'error', 'message' => __('Enter the required sign in details before continuing.', 'cookonline-tafid')),
        'invalid_email'      => array('type' => 'error', 'message' => __('Enter a valid email address to continue.', 'cookonline-tafid')),
        'account_missing'    => array('type' => 'error', 'message' => __('No account was found with those details. Create an account to continue.', 'cookonline-tafid')),
        'invalid_credentials'=> array('type' => 'error', 'message' => __('The credentials you entered are incorrect. Please try again.', 'cookonline-tafid')),
        'honeypot'           => array('type' => 'error', 'message' => __('The sign in request could not be completed.', 'cookonline-tafid')),
    );

    if ('oauth_success' === $oauth_status) {
        return array(
            'type'    => 'success',
            'message' => sprintf(
                /* translators: %s: OAuth provider */
                __('%s sign in was successful.', 'cookonline-tafid'),
                ucfirst($provider ?: 'Social')
            ),
        );
    }

    if ('oauth_failed' === $oauth_status) {
        return array(
            'type'    => 'error',
            'message' => sprintf(
                /* translators: %s: OAuth provider */
                __('%s sign in is not available right now. Please continue with email or phone number.', 'cookonline-tafid'),
                ucfirst($provider ?: 'Social')
            ),
        );
    }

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
    $last_name  = sanitize_text_field(wp_unslash($_POST['last_name'] ?? ''));
    $email      = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone      = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $password   = (string) wp_unslash($_POST['password'] ?? '');
    $confirm    = (string) wp_unslash($_POST['confirm_password'] ?? '');
    $agreement  = !empty($_POST['agreement']);
    $privacy    = !empty($_POST['privacy']);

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

    $account_email = $email ? $email : cookonline_tafid_placeholder_email($phone);
    $display_name  = trim($first_name . ' ' . $last_name);
    $user_id = wp_insert_user(
        array(
            'user_login'   => cookonline_tafid_unique_username($email, $phone),
            'user_pass'    => $password,
            'user_email'   => $account_email,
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

    $profile = array(
        'phone'         => $phone,
        'email'         => $email,
        'signup_method' => $signup_method,
        'referral_code' => $referral_code,
        'agreement'     => $agreement,
        'privacy'       => $privacy,
        'next_flow'     => $next_flow,
        'full_name'     => $display_name,
    );

    cookonline_tafid_save_customer_meta($user_id, $profile);
    cookonline_tafid_sync_customer_after_auth($user_id, $profile);

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);

    do_action('cookonline_after_get_meal_signup', $user_id, $profile);

    wp_safe_redirect(add_query_arg('signup_status', 'success', cookonline_tafid_auth_redirect_target($next_flow, $redirect_to)));
    exit;
}
add_action('admin_post_nopriv_cookonline_tafid_signup', 'cookonline_tafid_handle_signup');
add_action('admin_post_cookonline_tafid_signup', 'cookonline_tafid_handle_signup');

function cookonline_tafid_find_user_by_phone($phone) {
    $phone_digits = preg_replace('/\D+/', '', (string) $phone);

    if ('' === $phone_digits) {
        return null;
    }

    $users = get_users(
        array(
            'number'      => 1,
            'count_total' => false,
            'meta_query'  => array(
                array(
                    'key'   => 'cookonline_phone_normalized',
                    'value' => $phone_digits,
                ),
            ),
        )
    );

    return !empty($users) ? $users[0] : null;
}

function cookonline_tafid_handle_signin() {
    if ('POST' !== strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        wp_safe_redirect(cookonline_tafid_sign_in_url('', 'checkout'));
        exit;
    }

    $next_flow     = cookonline_tafid_normalize_flow(wp_unslash($_POST['next_flow'] ?? 'checkout'));
    $referral_code = sanitize_text_field(wp_unslash($_POST['referral_code'] ?? ''));
    $signin_method = sanitize_key(wp_unslash($_POST['signin_method'] ?? 'email'));
    $signin_method = in_array($signin_method, array('email', 'phone'), true) ? $signin_method : 'email';
    $redirect_to   = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_POST['redirect_to'] ?? ''));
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

    $email_or_phone = sanitize_text_field(wp_unslash($_POST['email_or_phone'] ?? ''));
    $password       = (string) wp_unslash($_POST['password'] ?? '');

    if (!$email_or_phone || !$password) {
        wp_safe_redirect(add_query_arg('signin_status', 'missing_fields', $base_redirect));
        exit;
    }

    $user = null;

    if ('phone' === $signin_method) {
        $user = cookonline_tafid_find_user_by_phone($email_or_phone);
    } else {
        if (!is_email($email_or_phone)) {
            wp_safe_redirect(add_query_arg('signin_status', 'invalid_email', $base_redirect));
            exit;
        }
        $user = get_user_by('email', $email_or_phone);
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

    wp_set_current_user($authenticated->ID);
    wp_set_auth_cookie($authenticated->ID, true);
    update_user_meta($authenticated->ID, 'tafid_last_auth_provider', 'phone' === $signin_method ? 'Phone' : 'Email');
    if ($referral_code && '' === (string) get_user_meta($authenticated->ID, 'cookonline_referral_code', true)) {
        update_user_meta($authenticated->ID, 'cookonline_referral_code', $referral_code);
    }
    update_user_meta($authenticated->ID, 'cookonline_intended_next_flow', $next_flow);

    cookonline_tafid_sync_customer_after_auth(
        $authenticated->ID,
        array(
            'phone'         => 'phone' === $signin_method ? $email_or_phone : (string) get_user_meta($authenticated->ID, 'cookonline_phone', true),
            'email'         => 'email' === $signin_method ? $email_or_phone : $authenticated->user_email,
            'signup_method' => $signin_method,
            'referral_code' => $referral_code ?: (string) get_user_meta($authenticated->ID, 'cookonline_referral_code', true),
            'next_flow'     => $next_flow,
            'full_name'     => trim($authenticated->first_name . ' ' . $authenticated->last_name) ?: $authenticated->display_name,
        )
    );

    wp_safe_redirect(add_query_arg('signin_status', 'success', $redirect_to));
    exit;
}
add_action('admin_post_nopriv_cookonline_tafid_signin', 'cookonline_tafid_handle_signin');
add_action('admin_post_cookonline_tafid_signin', 'cookonline_tafid_handle_signin');

add_action('wp_login', function ($user_login, $user) {
    if (!$user instanceof WP_User) {
        return;
    }

    cookonline_tafid_sync_customer_after_auth(
        $user->ID,
        array(
            'email'         => $user->user_email,
            'phone'         => (string) get_user_meta($user->ID, 'cookonline_phone', true),
            'signup_method' => strtolower((string) get_user_meta($user->ID, 'tafid_last_auth_provider', true)),
            'referral_code' => (string) get_user_meta($user->ID, 'cookonline_referral_code', true),
            'next_flow'     => (string) get_user_meta($user->ID, 'cookonline_intended_next_flow', true),
            'full_name'     => trim($user->first_name . ' ' . $user->last_name) ?: $user->display_name,
        )
    );
}, 10, 2);

add_action('wp', function () {
    if (!is_user_logged_in()) {
        return;
    }

    if (!is_page(array('sign-in', 'get-meal-signup', 'checkout', 'customer-home'))) {
        return;
    }

    $user = wp_get_current_user();
    if (!$user instanceof WP_User || !$user->exists()) {
        return;
    }

    $profile_exists = function_exists('tafid_marketplace_enterprise_get_customer_profile_by_user')
        ? tafid_marketplace_enterprise_get_customer_profile_by_user($user->ID)
        : null;

    if ($profile_exists && !empty($profile_exists['userId'])) {
        $referral_code = sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
        if ($referral_code && '' === (string) get_user_meta($user->ID, 'cookonline_referral_code', true)) {
            update_user_meta($user->ID, 'cookonline_referral_code', $referral_code);
            cookonline_tafid_sync_customer_after_auth(
                $user->ID,
                array(
                    'email'         => $user->user_email,
                    'phone'         => (string) get_user_meta($user->ID, 'cookonline_phone', true),
                    'signup_method' => strtolower((string) get_user_meta($user->ID, 'tafid_last_auth_provider', true)),
                    'referral_code' => $referral_code,
                    'next_flow'     => (string) get_user_meta($user->ID, 'cookonline_intended_next_flow', true),
                    'full_name'     => trim($user->first_name . ' ' . $user->last_name) ?: $user->display_name,
                )
            );
        }
        return;
    }

    cookonline_tafid_sync_customer_after_auth(
        $user->ID,
        array(
            'email'         => $user->user_email,
            'phone'         => (string) get_user_meta($user->ID, 'cookonline_phone', true),
            'signup_method' => strtolower((string) get_user_meta($user->ID, 'tafid_last_auth_provider', true)),
            'referral_code' => (string) get_user_meta($user->ID, 'cookonline_referral_code', true),
            'next_flow'     => (string) get_user_meta($user->ID, 'cookonline_intended_next_flow', true),
            'full_name'     => trim($user->first_name . ' ' . $user->last_name) ?: $user->display_name,
        )
    );
});

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) {
        return;
    }

    if (is_page('get-meal-signup') && is_user_logged_in()) {
        $next = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
        $redirect_to = cookonline_tafid_auth_redirect_target($next, wp_unslash($_GET['redirect_to'] ?? ''));
        wp_safe_redirect($redirect_to);
        exit;
    }

    if (is_page('sign-in') && is_user_logged_in()) {
        $next        = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
        $redirect_to = cookonline_tafid_auth_redirect_target($next, wp_unslash($_GET['redirect_to'] ?? ''));
        wp_safe_redirect($redirect_to);
        exit;
    }

    if (is_page('customer-home') && !is_user_logged_in()) {
        wp_safe_redirect(cookonline_tafid_signup_url('checkout'));
        exit;
    }
});

function cookonline_tafid_render_customer_profile_meta($user) {
    if (!$user instanceof WP_User) {
        return;
    }

    if (!in_array('cookonline_customer', (array) $user->roles, true) && '' === (string) get_user_meta($user->ID, 'cookonline_customer_id', true)) {
        return;
    }

    $fields = array(
        'cookonline_customer_id'               => __('CookOnline Customer ID', 'cookonline-tafid'),
        'cookonline_phone'                     => __('Phone number', 'cookonline-tafid'),
        'cookonline_signup_method'             => __('Signup method', 'cookonline-tafid'),
        'cookonline_referral_code'             => __('Referral code', 'cookonline-tafid'),
        'cookonline_user_agreement_accepted'   => __('User agreement accepted', 'cookonline-tafid'),
        'cookonline_user_agreement_accepted_at'=> __('User agreement accepted at', 'cookonline-tafid'),
        'cookonline_privacy_policy_accepted'   => __('Privacy policy accepted', 'cookonline-tafid'),
        'cookonline_privacy_policy_accepted_at'=> __('Privacy policy accepted at', 'cookonline-tafid'),
        'cookonline_intended_next_flow'        => __('Intended next flow', 'cookonline-tafid'),
    );
    ?>
    <h2><?php esc_html_e('CookOnline Get Meal profile', 'cookonline-tafid'); ?></h2>
    <table class="form-table" role="presentation">
        <tbody>
        <?php foreach ($fields as $key => $label) : ?>
            <tr>
                <th><label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label></th>
                <td><input type="text" id="<?php echo esc_attr($key); ?>" class="regular-text" readonly value="<?php echo esc_attr((string) get_user_meta($user->ID, $key, true)); ?>"></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php
}
add_action('show_user_profile', 'cookonline_tafid_render_customer_profile_meta');
add_action('edit_user_profile', 'cookonline_tafid_render_customer_profile_meta');

function cookonline_tafid_nav_items() {
    return array(
        'meals'    => __('Meals', 'cookonline-tafid'),
        'markets'  => __('Buy Ingredients', 'cookonline-tafid'),
        'partners' => __('Partners', 'cookonline-tafid'),
        'support'  => __('Support', 'cookonline-tafid'),
    );
}

function cookonline_tafid_header_cart_aria_label() {
    return __('Cart', 'cookonline-tafid');
}
