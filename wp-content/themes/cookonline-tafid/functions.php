<?php
if (!defined('ABSPATH')) {
    exit;
}

define('COOKONLINE_TAFID_VERSION', '1.0.25');

add_filter('pre_get_document_title', function ($title) {
    if (is_admin()) {
        return $title;
    }

    return 'Online Food Market';
});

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

function cookonline_tafid_is_normal_admin_request() {
    if (!is_admin()) {
        return false;
    }

    if ((function_exists('wp_doing_ajax') && wp_doing_ajax()) || (function_exists('wp_doing_cron') && wp_doing_cron())) {
        return false;
    }

    global $pagenow;
    return !in_array($pagenow, array('admin-ajax.php', 'admin-post.php'), true);
}

if (cookonline_tafid_is_normal_admin_request()) {
    return;
}

function cookonline_tafid_asset_url($relative_path) {
    return trailingslashit(get_template_directory_uri()) . ltrim($relative_path, '/');
}

function cookonline_tafid_asset_path($relative_path) {
    return trailingslashit(get_template_directory()) . ltrim($relative_path, '\\/');
}

function cookonline_tafid_footer_text() {
    return html_entity_decode('&#169;', ENT_QUOTES, 'UTF-8') . ' 2026 CookOnline';
}

function cookonline_tafid_logo_url() {
    $candidates = array(
        'assets/images/cookonline_logo_transparent.png',
        'assets/images/cookonline_app_icon_transparent_1024.png',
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
    if (is_admin() && (!function_exists('wp_doing_ajax') || !wp_doing_ajax())) {
        return;
    }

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

/**
 * Lightweight theme-managed Cook Your Meal data. Phase 2 can migrate these
 * settings into a CookOnline Core plugin without changing front-end helpers.
 */
function cookonline_get_meal_data_setting($key, $default = array()) {
    $settings = get_option('cookonline_meal_data', array());
    if (!is_array($settings)) {
        return $default;
    }

    return isset($settings[$key]) && '' !== $settings[$key] ? $settings[$key] : $default;
}

function cookonline_get_delivery_cities() {
    $defaults = array(
        'port-harcourt' => array('label' => 'Port Harcourt', 'available' => true),
        'lagos' => array('label' => 'Lagos', 'available' => false, 'status' => 'Coming soon'),
        'abuja' => array('label' => 'Abuja', 'available' => false, 'status' => 'Coming soon'),
    );
    return apply_filters('cookonline_delivery_cities', cookonline_get_meal_data_setting('delivery_cities', $defaults));
}

function cookonline_get_ingredient_catalog() {
    // Default thumbnail URLs use royalty-free Pexels photos and remain editable in Appearance → Cook Meal Data.
    $defaults = array(
        'egusi' => array('name' => 'Egusi', 'group' => 'Soup base', 'unit' => 'cup', 'price' => 1800, 'description' => 'Ground melon seed for rich Nigerian soups.', 'photo_url' => 'https://images.pexels.com/photos/4110256/pexels-photo-4110256.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'tomatoes' => array('name' => 'Tomatoes', 'group' => 'Fresh produce', 'unit' => 'cup', 'price' => 700, 'description' => 'Fresh tomatoes for stew, soup, and rice bases.', 'photo_url' => 'https://images.pexels.com/photos/533280/pexels-photo-533280.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'pepper' => array('name' => 'Pepper', 'group' => 'Fresh produce', 'unit' => 'cup', 'price' => 700, 'description' => 'Fresh pepper for heat and flavour.', 'photo_url' => 'https://images.pexels.com/photos/1435895/pexels-photo-1435895.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'onions' => array('name' => 'Onions', 'group' => 'Fresh produce', 'unit' => 'cup', 'price' => 700, 'description' => 'Fresh onions for a balanced savoury base.', 'photo_url' => 'https://images.pexels.com/photos/4197445/pexels-photo-4197445.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'leaf' => array('name' => 'Leaf', 'group' => 'Leaf', 'unit' => 'bunch', 'price' => 500, 'description' => 'Choose a Nigerian leaf variety for your meal.', 'photo_url' => 'https://images.pexels.com/photos/2255925/pexels-photo-2255925.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'oil' => array('name' => 'Oil', 'group' => 'Oil', 'unit' => 'bottle', 'price' => 1800, 'description' => 'Choose palm oil or groundnut oil.', 'photo_url' => 'https://images.pexels.com/photos/33783/olive-oil-salad-dressing-cooking-olive.jpg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'crayfish' => array('name' => 'Crayfish', 'group' => 'Protein', 'unit' => 'cup', 'price' => 1500, 'description' => 'Dried crayfish for optional depth of flavour.', 'photo_url' => 'https://images.pexels.com/photos/725991/pexels-photo-725991.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'dry-fish' => array('name' => 'Dry fish', 'group' => 'Protein', 'unit' => 'piece', 'price' => 3000, 'description' => 'Optional dried fish for Nigerian soups and stews.', 'photo_url' => 'https://images.pexels.com/photos/11229839/pexels-photo-11229839.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'stockfish' => array('name' => 'Stockfish', 'group' => 'Protein', 'unit' => 'piece', 'price' => 3500, 'description' => 'Optional stockfish for traditional soup flavour.', 'photo_url' => 'https://images.pexels.com/photos/4627301/pexels-photo-4627301.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'seasoning' => array('name' => 'Seasoning', 'group' => 'Seasoning', 'unit' => 'pack', 'price' => 900, 'description' => 'Choose your preferred seasoning brand.', 'photo_url' => 'https://images.pexels.com/photos/1340116/pexels-photo-1340116.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'salt' => array('name' => 'Salt', 'group' => 'Seasoning', 'unit' => 'pack', 'price' => 500, 'description' => 'Optional salt; remove it if you prefer.', 'photo_url' => 'https://images.pexels.com/photos/3850659/pexels-photo-3850659.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'rice' => array('name' => 'Rice', 'group' => 'Grains', 'unit' => 'cup', 'price' => 900, 'description' => 'Rice for jollof, fried rice, and other dishes.', 'photo_url' => 'https://images.pexels.com/photos/4110251/pexels-photo-4110251.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'yam' => array('name' => 'Yam', 'group' => 'Tubers', 'unit' => 'portion', 'price' => 1200, 'description' => 'Fresh yam for porridge and yam meals.', 'photo_url' => 'https://images.pexels.com/photos/89247/pexels-photo-89247.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'meat' => array('name' => 'Meat', 'group' => 'Meat', 'unit' => 'portion', 'price' => 3000, 'description' => 'Optional meat selection for your meal.', 'photo_url' => 'https://images.pexels.com/photos/616354/pexels-photo-616354.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels', 'variant' => 'meat'),
        'fish' => array('name' => 'Fish', 'group' => 'Fish', 'unit' => 'portion', 'price' => 3000, 'description' => 'Optional fish selection for your meal.', 'photo_url' => 'https://images.pexels.com/photos/3296395/pexels-photo-3296395.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels', 'variant' => 'fish'),
        'noodles-protein' => array('name' => 'Protein', 'group' => 'Protein', 'unit' => 'portion', 'price' => 1200, 'description' => 'Choose a protein for your noodles.', 'photo_url' => 'https://images.pexels.com/photos/616354/pexels-photo-616354.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels', 'variant' => 'noodlesProtein'),
        'tatashe' => array('name' => 'Tatashe', 'group' => 'Fresh produce', 'unit' => 'cup', 'price' => 900, 'description' => 'Sweet red pepper for a full-bodied sauce base.', 'photo_url' => 'https://images.pexels.com/photos/1435895/pexels-photo-1435895.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
        'tomato-paste' => array('name' => 'Tomato paste', 'group' => 'Pantry', 'unit' => 'tin', 'price' => 700, 'description' => 'Tomato paste for jollof and stew depth.', 'photo_url' => 'https://images.pexels.com/photos/533280/pexels-photo-533280.jpeg?auto=compress&cs=tinysrgb&w=480', 'photo_source' => 'Pexels'),
    );
    $catalog = array_replace($defaults, cookonline_get_meal_data_setting('ingredient_catalog', array()));
    unset($catalog['protein']);
    return apply_filters('cookonline_ingredient_catalog', $catalog);
}

function cookonline_get_delivery_areas() {
    $defaults = array(
        'd-line' => 'D-Line / Oromineke-Ezimgbu', 'old-gra' => 'Old GRA / Ogbumnuabali', 'town' => 'Town / Port Harcourt Township',
        'borokiri' => 'Borokiri', 'oroworukwo' => 'Oroworukwo', 'mile-3' => 'Mile 3 / Nkpolu Oroworukwo', 'ogbunabali' => 'Ogbunabali / Oroabali',
        'orogbum' => 'Orogbum', 'rumukalagbor' => 'Rumukalagbor', 'abuloma' => 'Abuloma / Amadi-Ama', 'eliozu' => 'Eliozu / Elimgbu',
        'rumuokwurusi' => 'Rumuokwurusi / Atali', 'elelenwo' => 'Elelenwo', 'woji' => 'Woji', 'rumuokoro' => 'Rumuokoro',
        'rumuomasi' => 'Rumuomasi', 'rukpokwu' => 'Rukpokwu / Eneka', 'choba' => 'Choba / Alakahia', 'ozuoba' => 'Ozuoba / Ogbogoro',
        'rumuolumeni' => 'Rumuolumeni', 'rumuodara' => 'Rumuodara', 'rumueme' => 'Rumueme', 'rumuigbo' => 'Rumuigbo',
        'ada-george' => 'Ada George / Agip / Rumuokwuta',
    );
    return apply_filters('cookonline_delivery_areas', cookonline_get_meal_data_setting('delivery_areas', $defaults));
}

function cookonline_get_delivery_landmark_map() {
    $defaults = array(
        'd-line' => array('D-Line Junction', 'Olu Obasanjo Road'), 'old-gra' => array('Old GRA Junction', 'Forces Avenue'),
        'town' => array('Town Market', 'Aggrey Road'), 'borokiri' => array('Borokiri Market', 'Creek Road'), 'oroworukwo' => array('Mile 3 Market', 'Ikwerre Road'),
        'mile-3' => array('Mile 3 Market', 'Education Bus Stop'), 'ogbunabali' => array('Garrison Junction', 'Oroabali Road'), 'orogbum' => array('Orogbum Junction'),
        'rumukalagbor' => array('Rumukalagbor Junction'), 'abuloma' => array('Abuloma Jetty', 'Amadi-Ama Roundabout'), 'eliozu' => array('Eliozu Flyover', 'Elimgbu Junction'),
        'rumuokwurusi' => array('Rumuokwurusi Market', 'Atali Junction'), 'elelenwo' => array('Elelenwo Junction'), 'woji' => array('Woji Junction', 'YKC Junction'),
        'rumuokoro' => array('Rumuokoro Roundabout', 'Rumuokoro Market'), 'rumuomasi' => array('Rumuomasi Junction'), 'rukpokwu' => array('Rukpokwu Roundabout', 'Eneka Road'),
        'choba' => array('Choba Junction', 'University of Port Harcourt'), 'ozuoba' => array('Ozuoba Junction', 'Ogbogoro Junction'), 'rumuolumeni' => array('Rumuolumeni Junction'),
        'rumuodara' => array('Rumuodara Junction'), 'rumueme' => array('Rumueme Junction'), 'rumuigbo' => array('Rumuigbo Junction'), 'ada-george' => array('Ada George Junction', 'Agip Junction'),
    );
    return apply_filters('cookonline_delivery_landmarks', cookonline_get_meal_data_setting('delivery_landmarks', $defaults));
}

function cookonline_get_landmarks_for_area($area) {
    $landmarks = cookonline_get_delivery_landmark_map();
    return $landmarks[sanitize_key($area)] ?? array();
}

function cookonline_get_delivery_rates() {
    return array(
        'mode' => 'future-distance-pricing',
        'costPerKm' => (float) cookonline_get_meal_data_setting('delivery_rate_km', 0),
        'costPerMile' => (float) cookonline_get_meal_data_setting('delivery_rate_mile', 0),
    );
}

function cookonline_sanitize_meal_json_value($value) {
    if (is_array($value)) {
        $clean = array();
        foreach ($value as $key => $item) {
            $clean_key = is_int($key) ? $key : sanitize_key($key);
            $clean[$clean_key] = cookonline_sanitize_meal_json_value($item);
        }
        return $clean;
    }
    if (is_numeric($value) || is_bool($value)) {
        return $value;
    }
    return sanitize_text_field((string) $value);
}

function cookonline_sanitize_meal_data($input) {
    $clean = array();
    $json_fields = array('meal_types', 'meal_subtypes', 'ingredient_templates', 'ingredient_catalog', 'serving_options', 'seasoning_options', 'leaf_options', 'oil_options', 'meat_options', 'fish_options', 'noodles_protein_options', 'delivery_cities', 'delivery_areas', 'delivery_landmarks', 'social_auth_urls');
    foreach ($json_fields as $field) {
        $decoded = json_decode(wp_unslash((string) ($input[$field] ?? '')), true);
        if (is_array($decoded)) {
            $clean[$field] = cookonline_sanitize_meal_json_value($decoded);
        } else {
            add_settings_error('cookonline_meal_data', $field, sprintf(__('The %s field must contain valid JSON.', 'cookonline-tafid'), str_replace('_', ' ', $field)));
        }
    }
    $clean['delivery_rate_km'] = max(0, (float) ($input['delivery_rate_km'] ?? 0));
    $clean['delivery_rate_mile'] = max(0, (float) ($input['delivery_rate_mile'] ?? 0));
    return $clean;
}

function cookonline_meal_data_admin_defaults() {
    return array(
        'meal_types' => cookonline_get_meal_types(), 'meal_subtypes' => cookonline_get_meal_subtypes(), 'ingredient_templates' => cookonline_get_meal_builder_config()['recipes'], 'ingredient_catalog' => cookonline_get_ingredient_catalog(),
        'serving_options' => cookonline_get_serving_options(), 'seasoning_options' => cookonline_get_seasoning_options(), 'leaf_options' => cookonline_get_leaf_options(),
        'oil_options' => cookonline_get_oil_options(), 'meat_options' => cookonline_get_meat_options(), 'fish_options' => cookonline_get_fish_options(), 'noodles_protein_options' => cookonline_get_noodles_protein_options(), 'delivery_cities' => cookonline_get_delivery_cities(), 'delivery_areas' => cookonline_get_delivery_areas(), 'delivery_landmarks' => cookonline_get_delivery_landmark_map(),
        'social_auth_urls' => cookonline_get_social_auth_urls(), 'delivery_rate_km' => cookonline_get_delivery_rates()['costPerKm'], 'delivery_rate_mile' => cookonline_get_delivery_rates()['costPerMile'],
    );
}

function cookonline_render_meal_data_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $saved_settings = get_option('cookonline_meal_data', array());
    if (!is_array($saved_settings)) {
        $saved_settings = array();
    }

    $settings = array_merge(cookonline_meal_data_admin_defaults(), $saved_settings);
    $json_fields = array(
        'meal_types' => 'Meal types', 'meal_subtypes' => 'Meal subtypes by meal type', 'ingredient_templates' => 'Ingredient template overrides', 'ingredient_catalog' => 'Ingredient photo catalog',
        'serving_options' => 'Serving options', 'seasoning_options' => 'Seasoning variants', 'leaf_options' => 'Leaf variants', 'oil_options' => 'Oil variants', 'meat_options' => 'Meat variants', 'fish_options' => 'Fish variants', 'noodles_protein_options' => 'Noodles protein variants',
        'delivery_cities' => 'Delivery cities and availability', 'social_auth_urls' => 'Social authentication provider URLs', 'delivery_areas' => 'Port Harcourt delivery areas', 'delivery_landmarks' => 'Landmarks by delivery area',
    );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('CookOnline Meal Data', 'cookonline-tafid'); ?></h1>
        <p><?php esc_html_e('Edit structured JSON defaults for the Cook Your Meal builder. Keep slugs stable when orders may already reference them.', 'cookonline-tafid'); ?></p>
        <form action="options.php" method="post">
            <?php settings_fields('cookonline_meal_data_group'); ?>
            <?php foreach ($json_fields as $field => $label) : ?>
                <h2><?php echo esc_html($label); ?></h2>
                <textarea class="large-text code" name="cookonline_meal_data[<?php echo esc_attr($field); ?>]" rows="8"><?php echo esc_textarea(wp_json_encode($settings[$field], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></textarea>
            <?php endforeach; ?>
            <h2><?php esc_html_e('Future delivery pricing', 'cookonline-tafid'); ?></h2>
            <label><?php esc_html_e('Rate per km', 'cookonline-tafid'); ?> <input type="number" min="0" step="0.01" name="cookonline_meal_data[delivery_rate_km]" value="<?php echo esc_attr($settings['delivery_rate_km']); ?>"></label>
            <label style="margin-left:1rem"><?php esc_html_e('Rate per mile', 'cookonline-tafid'); ?> <input type="number" min="0" step="0.01" name="cookonline_meal_data[delivery_rate_mile]" value="<?php echo esc_attr($settings['delivery_rate_mile']); ?>"></label>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_init', function () {
    register_setting('cookonline_meal_data_group', 'cookonline_meal_data', array('sanitize_callback' => 'cookonline_sanitize_meal_data'));
});
add_action('admin_menu', function () {
    add_theme_page(__('Cook Meal Data', 'cookonline-tafid'), __('Cook Meal Data', 'cookonline-tafid'), 'manage_options', 'cookonline-meal-data', 'cookonline_render_meal_data_admin_page');
});

/**
 * Cook Your Meal Phase 1 configuration.
 * TODO: Move these meal types, recipes, serving multipliers, variants, and
 * delivery cost-per-km / cost-per-mile settings into a CookOnline Core plugin admin screen.
 */
function cookonline_get_meal_types() {
    $defaults = array(
        'soup' => 'Soup', 'stew' => 'Stew', 'rice' => 'Rice', 'porridge' => 'Porridge',
        'swallow' => 'Swallow', 'beans' => 'Beans', 'pasta' => 'Pasta', 'yam' => 'Yam',
        'plantain' => 'Plantain', 'noodles' => 'Noodles', 'salad' => 'Salad', 'breakfast' => 'Breakfast',
    );
    return apply_filters('cookonline_meal_types', cookonline_get_meal_data_setting('meal_types', $defaults));
}

function cookonline_get_meal_subtypes($meal_type = '') {
    $subtypes = array(
        'soup' => array('egusi-soup' => 'Egusi soup', 'ogbono-soup' => 'Ogbono soup', 'okra-soup' => 'Okra soup', 'vegetable-soup' => 'Vegetable soup', 'afang-soup' => 'Afang soup', 'edikang-ikong' => 'Edikang Ikong', 'bitterleaf-soup' => 'Bitterleaf soup', 'oha-soup' => 'Oha soup', 'nsala-white-soup' => 'Nsala / White soup', 'banga-soup' => 'Banga soup', 'native-soup' => 'Native soup', 'fisherman-soup' => 'Fisherman soup', 'pepper-soup' => 'Pepper soup', 'efo-riro' => 'Efo riro', 'ewedu' => 'Ewedu', 'gbegiri' => 'Gbegiri', 'groundnut-soup' => 'Groundnut soup', 'ora-soup' => 'Ora soup', 'atama-soup' => 'Atama soup', 'editan-soup' => 'Editan soup', 'ofe-akwu' => 'Ofe Akwu', 'ofe-owerri' => 'Ofe Owerri', 'ofe-onugbu' => 'Ofe Onugbu', 'ukazi-soup' => 'Ukazi soup', 'draw-soup' => 'Draw soup', 'seafood-okra-soup' => 'Seafood okra soup'),
        'stew' => array('tomato-stew' => 'Tomato stew', 'pepper-stew' => 'Pepper stew', 'chicken-stew' => 'Chicken stew', 'beef-stew' => 'Beef stew', 'fish-stew' => 'Fish stew', 'turkey-stew' => 'Turkey stew', 'ofada-stew' => 'Ofada stew', 'ayamase' => 'Ayamase', 'vegetable-stew' => 'Vegetable stew', 'egg-stew' => 'Egg stew', 'palm-oil-stew' => 'Palm oil stew'),
        'rice' => array('white-rice' => 'White rice', 'jollof-rice' => 'Jollof rice', 'fried-rice' => 'Fried rice', 'coconut-rice' => 'Coconut rice', 'native-rice' => 'Native rice', 'ofada-rice' => 'Ofada rice', 'rice-and-beans' => 'Rice and beans', 'concoction-rice' => 'Concoction rice', 'banga-rice' => 'Banga rice'),
        'porridge' => array('yam-porridge' => 'Yam porridge', 'plantain-porridge' => 'Plantain porridge', 'beans-porridge' => 'Beans porridge', 'potato-porridge' => 'Potato porridge', 'corn-porridge' => 'Corn porridge'),
        'swallow' => array('garri-eba' => 'Garri / Eba', 'semo' => 'Semo', 'poundo-yam' => 'Poundo yam', 'wheat' => 'Wheat', 'fufu' => 'Fufu', 'amala' => 'Amala', 'starch' => 'Starch'),
        'beans' => array('beans-porridge' => 'Beans porridge', 'beans-and-corn' => 'Beans and corn', 'moi-moi' => 'Moi moi', 'akara' => 'Akara', 'ewa-agoyin' => 'Ewa agoyin'),
        'yam' => array('boiled-yam' => 'Boiled yam', 'fried-yam' => 'Fried yam', 'yam-porridge' => 'Yam porridge', 'yam-and-egg-sauce' => 'Yam and egg sauce'),
        'plantain' => array('fried-plantain' => 'Fried plantain', 'boiled-plantain' => 'Boiled plantain', 'plantain-porridge' => 'Plantain porridge', 'roasted-plantain' => 'Roasted plantain'),
        'pasta' => array('spaghetti' => 'Spaghetti', 'macaroni' => 'Macaroni', 'pasta-jollof' => 'Pasta jollof', 'stir-fry-pasta' => 'Stir-fry pasta'),
        'noodles' => array('indomie-noodles' => 'Indomie', 'honeywell-noodles' => 'Honeywell noodles', 'indomie-onion-noodles' => 'Indomie Onion Chicken', 'indomie-oriental-noodles' => 'Indomie Oriental', 'mie-mie-noodles' => 'Mie Mie noodles', 'chik-chik-noodles' => 'Chik Chik noodles', 'minimie-noodles' => 'Minimie noodles', 'tummy-tummy-noodles' => 'Tummy Tummy noodles', 'golden-penny-noodles' => 'Golden Penny noodles', 'dangote-noodles' => 'Dangote noodles'),
        'breakfast' => array('tea-and-bread' => 'Tea and bread', 'akara-and-pap' => 'Akara and pap', 'yam-and-egg' => 'Yam and egg', 'moi-moi-and-pap' => 'Moi moi and pap', 'noodles-and-egg' => 'Noodles and egg'),
        'salad' => array('vegetable-salad' => 'Vegetable salad', 'coleslaw' => 'Coleslaw', 'fruit-salad' => 'Fruit salad'),
    );
    $subtypes = cookonline_get_meal_data_setting('meal_subtypes', $subtypes);
    $subtypes = apply_filters('cookonline_meal_subtypes', $subtypes);
    return $meal_type ? ($subtypes[$meal_type] ?? array()) : $subtypes;
}

function cookonline_get_seasoning_options() {
    $defaults = array('Maggi', 'Maggi Chicken', 'Maggi Star', 'Knorr', 'Knorr Chicken', 'Royco', 'Onga', 'Terra', 'Benny', 'Mr Chef', 'Jumbo', 'Ajinomoto');
    return apply_filters('cookonline_seasoning_options', cookonline_get_meal_data_setting('seasoning_options', $defaults));
}

function cookonline_get_leaf_options() {
    $defaults = array('Ugwu leaf', 'Waterleaf', 'Green leaf', 'Bitterleaf', 'Scent leaf', 'Uziza leaf', 'Oha leaf', 'Afang leaf', 'Okazi / Ukazi leaf', 'Ewedu leaf', 'Spinach', 'Curry leaf', 'Pumpkin leaf');
    return apply_filters('cookonline_leaf_options', cookonline_get_meal_data_setting('leaf_options', $defaults));
}

function cookonline_get_oil_options() {
    return apply_filters('cookonline_oil_options', cookonline_get_meal_data_setting('oil_options', array('Palm oil', 'Groundnut oil')));
}

function cookonline_get_meat_options() {
    return apply_filters('cookonline_meat_options', cookonline_get_meal_data_setting('meat_options', array('Beef', 'Chicken', 'Turkey', 'Snail')));
}

function cookonline_get_fish_options() {
    return apply_filters('cookonline_fish_options', cookonline_get_meal_data_setting('fish_options', array('Dry fish', 'Stockfish', 'Tilapia', 'Catfish', 'Croaker')));
}

function cookonline_get_noodles_protein_options() {
    return apply_filters('cookonline_noodles_protein_options', cookonline_get_meal_data_setting('noodles_protein_options', array('Egg', 'Chicken', 'Beef', 'Croaker fish', 'Goat meat', 'Turkey')));
}

function cookonline_get_serving_options() {
    return apply_filters('cookonline_serving_options', cookonline_get_meal_data_setting('serving_options', array(1, 2, 3, 4, 5, 6, 8, 10, 12)));
}

/**
 * Describe the Phase 1 estimator used by the browser. A future CookOnline Core
 * integration can filter this configuration and verify recipes with an AI
 * service without coupling an external provider or secret to the theme.
 */
function cookonline_get_meal_estimator_config() {
    return apply_filters('cookonline_meal_estimator_config', array(
        'strategy' => 'admin-curated-serving-multiplier',
        'label' => 'CookOnline serving estimate',
        'version' => '1.0',
    ));
}

function cookonline_meal_ingredient($key, $name, $group, $quantity, $unit, $price, $optional = false, $variant = '') {
    return compact('key', 'name', 'group', 'quantity', 'unit', 'price', 'optional', 'variant');
}

function cookonline_get_meal_ingredient_templates($meal_type = '', $subtype = '') {
    $i = 'cookonline_meal_ingredient';
    $seasoning = $i('seasoning', 'Seasoning', 'Seasoning', 1, 'pack', 900, false, 'seasoning');
    $oil = $i('oil', 'Oil', 'Oil', 1, 'bottle', 1800, false, 'oil');
    $salt = $i('salt', 'Salt', 'Seasoning', 1, 'pack', 500);
    $meat = $i('meat', 'Meat', 'Meat', 1, 'portion', 3000, true, 'meat');
    $fish = $i('fish', 'Fish', 'Fish', 1, 'portion', 3000, true, 'fish');
    $base = array(
        'soup' => array($i('egusi', 'Egusi', 'Soup base', 1, 'cup', 1800), $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $oil, $i('crayfish', 'Crayfish', 'Protein', 1, 'cup', 1500), $seasoning, $salt, $i('leaf', 'Leaf', 'Leaf', 1, 'bunch', 500, true, 'leaf'), $meat, $fish),
        'stew' => array($i('tomatoes', 'Tomatoes', 'Fresh produce', 1, 'basket', 4000), $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $i('tatashe', 'Tatashe', 'Fresh produce', 1, 'cup', 900), $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700), $oil, $seasoning, $salt, $meat, $fish, $i('ginger', 'Ginger', 'Seasoning', 1, 'piece', 300, true), $i('garlic', 'Garlic', 'Seasoning', 1, 'piece', 300, true), $i('curry', 'Curry', 'Seasoning', 1, 'sachet', 250, true), $i('thyme', 'Thyme', 'Seasoning', 1, 'sachet', 250, true)),
        'rice' => array($i('rice', 'Rice', 'Grains', 1, 'cup', 900), $i('tomatoes', 'Tomatoes', 'Fresh produce', 1, 'cup', 700), $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700), $oil, $seasoning, $salt, $meat, $fish),
        'porridge' => array($i('yam', 'Yam', 'Tubers', 1, 'portion', 1200), $oil, $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700), $i('crayfish', 'Crayfish', 'Protein', 1, 'cup', 1500), $seasoning, $salt, $i('leaf', 'Leaf', 'Leaf', 1, 'bunch', 500, true, 'leaf'), $fish),
    );
    $simple = array(
        'swallow' => array($i('swallow', 'Swallow flour', 'Staple', 1, 'portion', 900)),
        'beans' => array($i('beans', 'Beans', 'Protein', 1, 'cup', 950), $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700), $oil, $salt),
        'yam' => array($i('yam', 'Yam', 'Tubers', 1, 'portion', 1200), $salt, $oil),
        'plantain' => array($i('plantain', 'Plantain', 'Fresh produce', 1, 'portion', 1000), $oil, $salt),
        'pasta' => array($i('pasta', 'Pasta', 'Staple', 1, 'pack', 1200), $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $seasoning, $salt),
        'noodles' => array($i('noodles', 'Noodles', 'Noodles brand', 1, 'pack', 800), $i('noodles-protein', 'Protein', 'Protein', 1, 'portion', 1200, true, 'noodlesProtein'), $i('vegetables', 'Vegetables', 'Fresh produce', 1, 'portion', 600, true)),
        'breakfast' => array($i('bread', 'Bread', 'Breakfast', 1, 'loaf', 1200), $i('tea', 'Tea', 'Breakfast', 1, 'pack', 700)),
        'salad' => array($i('vegetables', 'Mixed vegetables', 'Fresh produce', 1, 'portion', 1200), $i('dressing', 'Salad dressing', 'Seasoning', 1, 'bottle', 900, true)),
    );
    $templates = array_merge($base, $simple);
    $soup_bases = array(
        'egusi-soup' => array('egusi', 'Egusi', 1800), 'ogbono-soup' => array('ogbono', 'Ogbono', 1700),
        'okra-soup' => array('okra', 'Okra', 900), 'vegetable-soup' => array('vegetable-base', 'Vegetable soup base', 1200),
        'afang-soup' => array('afang-leaf', 'Afang leaf', 900), 'edikang-ikong' => array('waterleaf', 'Waterleaf', 700),
        'bitterleaf-soup' => array('bitterleaf', 'Bitterleaf', 700), 'oha-soup' => array('oha-leaf', 'Oha leaf', 800),
        'nsala-white-soup' => array('nsala-spices', 'Nsala spices', 1100), 'banga-soup' => array('banga-extract', 'Banga extract', 1800),
        'native-soup' => array('native-soup-base', 'Native soup base', 1600), 'fisherman-soup' => array('seafood-mix', 'Seafood mix', 3200),
        'pepper-soup' => array('pepper-soup-spices', 'Pepper soup spices', 1000), 'efo-riro' => array('efo-leaf', 'Efo leaf', 700),
        'ewedu' => array('ewedu-leaf', 'Ewedu leaf', 650), 'gbegiri' => array('beans', 'Beans', 950),
        'groundnut-soup' => array('groundnut', 'Groundnut', 1200), 'ora-soup' => array('ora-leaf', 'Ora leaf', 800),
        'atama-soup' => array('atama-leaf', 'Atama leaf', 900), 'editan-soup' => array('editan-leaf', 'Editan leaf', 900),
        'ofe-akwu' => array('palm-fruit-extract', 'Palm fruit extract', 1800), 'ofe-owerri' => array('ofe-owerri-base', 'Ofe Owerri base', 1800),
        'ofe-onugbu' => array('bitterleaf', 'Bitterleaf', 700), 'ukazi-soup' => array('ukazi-leaf', 'Okazi / Ukazi leaf', 900),
        'draw-soup' => array('okra', 'Okra', 900), 'seafood-okra-soup' => array('okra', 'Okra', 900),
    );
    if ('soup' === $meal_type && isset($soup_bases[$subtype])) {
        list($key, $name, $price) = $soup_bases[$subtype];
        $templates['soup'][0] = $i($key, $name, 'Soup base', 1, 'cup', $price);
    }
    if ('soup' === $meal_type) {
        $templates['soup'][] = $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700);
    }
    if ('afang-soup' === $subtype) {
        $templates['soup'][] = $i('waterleaf', 'Waterleaf', 'Leaf', 1, 'bunch', 600, false, 'leaf');
    }
    if ('edikang-ikong' === $subtype) {
        $templates['soup'][] = $i('waterleaf', 'Waterleaf', 'Leaf', 1, 'bunch', 600, false, 'leaf');
        $templates['soup'][] = $i('ugwu-leaf', 'Ugwu leaf', 'Leaf', 1, 'bunch', 600, false, 'leaf');
    }
    if ('noodles' === $meal_type && $subtype) {
        $brands = cookonline_get_meal_subtypes('noodles');
        $brand_label = $brands[$subtype] ?? 'Noodles';
        $templates['noodles'][0] = $i('noodles', $brand_label, 'Noodles brand', 1, 'pack', 800);
    }
    if ('jollof-rice' === $subtype) {
        $templates['rice'] = array($i('rice', 'Rice', 'Grains', 1, 'cup', 900), $i('tomatoes', 'Tomatoes', 'Fresh produce', 1, 'cup', 700), $i('pepper', 'Pepper', 'Fresh produce', 1, 'cup', 700), $i('tatashe', 'Tatashe', 'Fresh produce', 1, 'cup', 900), $i('onions', 'Onions', 'Fresh produce', 1, 'cup', 700), $oil, $i('tomato-paste', 'Tomato paste', 'Fresh produce', 1, 'tin', 700), $seasoning, $salt, $i('curry', 'Curry', 'Seasoning', 1, 'sachet', 250), $i('thyme', 'Thyme', 'Seasoning', 1, 'sachet', 250), $i('bay-leaf', 'Bay leaf', 'Seasoning', 1, 'portion', 250, true), $meat, $fish);
    }
    if ('fried-rice' === $subtype) {
        $templates['rice'] = array($i('rice', 'Rice', 'Grains', 1, 'cup', 900), $i('carrot', 'Carrot', 'Fresh produce', 1, 'cup', 500), $i('green-peas', 'Green peas', 'Fresh produce', 1, 'cup', 600), $i('sweet-corn', 'Sweet corn', 'Fresh produce', 1, 'cup', 650), $i('green-pepper', 'Green pepper', 'Fresh produce', 1, 'cup', 500), $oil, $seasoning, $salt, $i('liver', 'Liver', 'Protein', 1, 'portion', 1800, true), $meat, $fish);
    }
    if ('vegetable-soup' === $subtype) {
        $templates['soup'][] = $i('extra-leaf', 'Additional leaf', 'Leaf', 1, 'bunch', 500, true, 'leaf');
    }
    $configured = cookonline_get_meal_data_setting('ingredient_templates', array());
    if ($meal_type && $subtype && isset($configured[$meal_type][$subtype]) && is_array($configured[$meal_type][$subtype])) {
        $templates[$meal_type] = $configured[$meal_type][$subtype];
    }
    if ($meal_type && isset($templates[$meal_type])) {
        $has_fish = false;
        $had_legacy_protein = false;
        foreach ($templates[$meal_type] as $index => $ingredient) {
            if ('fish' === ($ingredient['key'] ?? '')) {
                $has_fish = true;
            }
            if ('protein' === ($ingredient['key'] ?? '')) {
                $templates[$meal_type][$index] = $meat;
                $had_legacy_protein = true;
            }
        }
        if ($had_legacy_protein && !$has_fish) {
            $templates[$meal_type][] = $fish;
        }
    }
    $templates = apply_filters('cookonline_meal_ingredient_templates', $templates, $meal_type, $subtype);
    return $meal_type ? ($templates[$meal_type] ?? array()) : $templates;
}

function cookonline_get_meal_catalog() {
    return array('meal_types' => cookonline_get_meal_types(), 'meal_subtypes' => cookonline_get_meal_subtypes());
}

function cookonline_get_meal_builder_config() {
    $recipes = array();
    foreach (cookonline_get_meal_subtypes() as $meal_type => $subtypes) {
        foreach ($subtypes as $subtype => $label) {
            $recipes[$meal_type][$subtype] = cookonline_get_meal_ingredient_templates($meal_type, $subtype);
        }
    }
    return array(
        'mealTypes' => cookonline_get_meal_types(), 'subtypes' => cookonline_get_meal_subtypes(), 'recipes' => $recipes,
        'seasoningOptions' => cookonline_get_seasoning_options(), 'leafOptions' => cookonline_get_leaf_options(),
        'oilOptions' => cookonline_get_oil_options(), 'meatOptions' => cookonline_get_meat_options(), 'fishOptions' => cookonline_get_fish_options(), 'noodlesProteinOptions' => cookonline_get_noodles_protein_options(), 'ingredientCatalog' => cookonline_get_ingredient_catalog(), 'servingOptions' => cookonline_get_serving_options(),
        'deliveryCities' => cookonline_get_delivery_cities(), 'deliveryAreas' => cookonline_get_delivery_areas(), 'deliveryLandmarks' => cookonline_get_delivery_landmark_map(),
        'deliveryPricing' => cookonline_get_delivery_rates(), 'estimator' => cookonline_get_meal_estimator_config(),
    );
}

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
            'mealBuilder'     => cookonline_get_meal_builder_config(),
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

function cookonline_get_social_auth_urls() {
    $defaults = array('google' => '', 'facebook' => '', 'apple' => '');
    return apply_filters('cookonline_social_auth_urls', cookonline_get_meal_data_setting('social_auth_urls', $defaults));
}

function cookonline_tafid_social_auth_url($provider, $mode = 'signin', $next_flow = 'checkout', $referral_code = '', $redirect_to = '') {
    return add_query_arg(
        array_filter(array(
            'action' => 'cookonline_tafid_social_auth', 'provider' => sanitize_key($provider), 'mode' => sanitize_key($mode),
            'next' => cookonline_tafid_normalize_flow($next_flow), 'ref' => $referral_code, 'redirect_to' => cookonline_tafid_auth_redirect_target($next_flow, $redirect_to),
        )),
        admin_url('admin-post.php')
    );
}

function cookonline_tafid_handle_social_auth() {
    $provider = sanitize_key(wp_unslash($_GET['provider'] ?? ''));
    $mode = 'signup' === sanitize_key(wp_unslash($_GET['mode'] ?? 'signin')) ? 'signup' : 'signin';
    $next_flow = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
    $referral_code = sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
    $redirect_to = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_GET['redirect_to'] ?? ''));
    $providers = cookonline_get_social_auth_urls();
    $provider_url = esc_url_raw($providers[$provider] ?? '');
    if (!$provider_url) {
        $fallback = 'signup' === $mode ? cookonline_tafid_signup_url($next_flow, $referral_code, $redirect_to) : cookonline_tafid_sign_in_url($redirect_to, $next_flow, $referral_code);
        wp_safe_redirect(add_query_arg('social_status', 'setup_required', $fallback));
        exit;
    }
    // Provider bridge/plugin must complete OAuth/OIDC validation server-side before signing a user in.
    wp_redirect(add_query_arg(array('next' => $next_flow, 'ref' => $referral_code, 'redirect_to' => $redirect_to, 'mode' => $mode), $provider_url));
    exit;
}
add_action('admin_post_nopriv_cookonline_tafid_social_auth', 'cookonline_tafid_handle_social_auth');
add_action('admin_post_cookonline_tafid_social_auth', 'cookonline_tafid_handle_social_auth');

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
            'body'    => 'By using CookOnline, you agree to provide accurate order details and use the marketplace responsibly.',
            'cta'     => array('label' => 'Back home', 'href' => home_url('/')),
        ),
    );

    return $content[$slug] ?? null;
}
