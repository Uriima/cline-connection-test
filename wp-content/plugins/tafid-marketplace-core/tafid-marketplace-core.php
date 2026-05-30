<?php
/**
 * Plugin Name: Tafid Marketplace Core
 * Description: Core marketplace data, AJAX handlers, admin settings, and seeded market inventory for the Tafid Marketplace WordPress site.
 * Version: 2.1.0
 * Author: Codex
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TAFID_MARKETPLACE_VERSION', '2.1.0');
define('TAFID_MARKETPLACE_OPTION_KEY', 'tafid_marketplace_settings');

require_once __DIR__ . '/includes/enterprise.php';

function tafid_marketplace_defaults() {
    return array_merge(array(
        'delivery_rate_per_km' => 320,
        'notice_message'       => 'Promo week is live: free spice bundle on orders above N25,000.',
        'banner_theme'         => 'market-fresh',
        'music_url'            => '',
    ), tafid_marketplace_enterprise_defaults());
}

function tafid_marketplace_option() {
    return wp_parse_args(get_option(TAFID_MARKETPLACE_OPTION_KEY, array()), tafid_marketplace_defaults());
}

function tafid_marketplace_table($suffix) {
    global $wpdb;
    return $wpdb->prefix . 'tafid_' . $suffix;
}

function tafid_marketplace_upgrade_schema() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();
    $markets_table   = tafid_marketplace_table('markets');
    $items_table     = tafid_marketplace_table('market_items');

    $sql = "
    CREATE TABLE {$markets_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        slug varchar(100) NOT NULL,
        name varchar(191) NOT NULL,
        city varchar(100) NOT NULL,
        country varchar(100) NOT NULL,
        lat decimal(10,7) NOT NULL,
        lng decimal(10,7) NOT NULL,
        eta varchar(50) NOT NULL,
        specialty text NOT NULL,
        description text NOT NULL DEFAULT '',
        image_url varchar(255) NOT NULL DEFAULT '',
        is_active tinyint(1) NOT NULL DEFAULT 1,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY slug (slug)
    ) {$charset_collate};

    CREATE TABLE {$items_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        market_id bigint(20) unsigned NOT NULL,
        item_slug varchar(100) NOT NULL,
        name varchar(191) NOT NULL,
        unit varchar(100) NOT NULL,
        category varchar(100) NOT NULL DEFAULT '',
        availability varchar(100) NOT NULL DEFAULT '',
        image_url varchar(255) NOT NULL DEFAULT '',
        price int(11) NOT NULL,
        is_active tinyint(1) NOT NULL DEFAULT 1,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY market_id (market_id)
    ) {$charset_collate};
    ";

    dbDelta($sql);
}

function tafid_marketplace_maybe_upgrade_schema() {
    if (get_option('tafid_marketplace_schema_version') !== TAFID_MARKETPLACE_VERSION) {
        tafid_marketplace_upgrade_schema();
        update_option('tafid_marketplace_schema_version', TAFID_MARKETPLACE_VERSION);
    }
}

add_action('admin_init', 'tafid_marketplace_maybe_upgrade_schema');

function tafid_marketplace_seed_definition() {
    return array(
        array(
            'slug'      => 'market-a',
            'name'      => 'Market A',
            'city'      => 'Port Harcourt',
            'country'   => 'Nigeria',
            'lat'       => 4.8156,
            'lng'       => 7.0498,
            'eta'       => '15 mins',
            'specialty' => 'Fresh vegetables, rice, and pantry staples',
            'description' => 'Everyday ingredients from central Port Harcourt market stalls.',
            'image_url' => '',
            'items'     => array(
                array('slug' => 'tomatoes', 'name' => 'Tomatoes', 'unit' => 'per basket', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 7800, 'image_url' => ''),
                array('slug' => 'peppers', 'name' => 'Red pepper', 'unit' => 'per crate', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 6200, 'image_url' => ''),
                array('slug' => 'onions', 'name' => 'Onions', 'unit' => 'per kg', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 3300, 'image_url' => ''),
                array('slug' => 'rice', 'name' => 'Local rice', 'unit' => '5kg bag', 'category' => 'Grains & Rice', 'availability' => 'In stock', 'price' => 14400, 'image_url' => ''),
                array('slug' => 'beans', 'name' => 'Brown beans', 'unit' => '5kg bag', 'category' => 'Grains & Rice', 'availability' => 'In stock', 'price' => 11600, 'image_url' => ''),
                array('slug' => 'garri', 'name' => 'Garri', 'unit' => 'paint bucket', 'category' => 'Tubers', 'availability' => 'In stock', 'price' => 5200, 'image_url' => ''),
                array('slug' => 'yam', 'name' => 'Yam', 'unit' => 'per tuber', 'category' => 'Tubers', 'availability' => 'Limited', 'price' => 2200, 'image_url' => ''),
            ),
        ),
        array(
            'slug'      => 'market-b',
            'name'      => 'Market B',
            'city'      => 'Port Harcourt',
            'country'   => 'Nigeria',
            'lat'       => 4.8167,
            'lng'       => 7.0480,
            'eta'       => '13 mins',
            'specialty' => 'Proteins, seafood and cooking oils',
            'description' => 'Market B specialises in fish, meat and seasoning for Nigerian cooking.',
            'image_url' => '',
            'items'     => array(
                array('slug' => 'plantain', 'name' => 'Plantain', 'unit' => 'per bunch', 'category' => 'Fruits & Others', 'availability' => 'In stock', 'price' => 3200, 'image_url' => ''),
                array('slug' => 'vegetable-oil', 'name' => 'Vegetable oil', 'unit' => '5L', 'category' => 'Oils & Seasoning', 'availability' => 'In stock', 'price' => 14200, 'image_url' => ''),
                array('slug' => 'crayfish', 'name' => 'Crayfish', 'unit' => 'per cup', 'category' => 'Oils & Seasoning', 'availability' => 'In stock', 'price' => 2400, 'image_url' => ''),
                array('slug' => 'stockfish', 'name' => 'Stockfish', 'unit' => 'per kg', 'category' => 'Meat & Fish', 'availability' => 'Limited', 'price' => 15800, 'image_url' => ''),
                array('slug' => 'chicken', 'name' => 'Chicken', 'unit' => 'per kg', 'category' => 'Meat & Fish', 'availability' => 'In stock', 'price' => 6200, 'image_url' => ''),
                array('slug' => 'beef', 'name' => 'Beef', 'unit' => 'per kg', 'category' => 'Meat & Fish', 'availability' => 'In stock', 'price' => 6900, 'image_url' => ''),
            ),
        ),
        array(
            'slug'      => 'market-c',
            'name'      => 'Market C',
            'city'      => 'Port Harcourt',
            'country'   => 'Nigeria',
            'lat'       => 4.8141,
            'lng'       => 7.0512,
            'eta'       => '16 mins',
            'specialty' => 'Greens, roots and seasoning essentials',
            'description' => 'Market C carries fresh greens, tubers and pantry flavour builders.',
            'image_url' => '',
            'items'     => array(
                array('slug' => 'ugu', 'name' => 'Ugu', 'unit' => 'per bundle', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 2200, 'image_url' => ''),
                array('slug' => 'okra', 'name' => 'Okra', 'unit' => 'per bundle', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 1800, 'image_url' => ''),
                array('slug' => 'carrot', 'name' => 'Carrot', 'unit' => 'per bunch', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 1700, 'image_url' => ''),
                array('slug' => 'cabbage', 'name' => 'Cabbage', 'unit' => 'per head', 'category' => 'Vegetables', 'availability' => 'In stock', 'price' => 2300, 'image_url' => ''),
                array('slug' => 'seasoning-cubes', 'name' => 'Seasoning cubes', 'unit' => 'per pack', 'category' => 'Oils & Seasoning', 'availability' => 'In stock', 'price' => 800, 'image_url' => ''),
                array('slug' => 'salt', 'name' => 'Salt', 'unit' => 'per pack', 'category' => 'Oils & Seasoning', 'availability' => 'In stock', 'price' => 500, 'image_url' => ''),
                array('slug' => 'palm-oil', 'name' => 'Palm oil', 'unit' => '3L', 'category' => 'Oils & Seasoning', 'availability' => 'In stock', 'price' => 6100, 'image_url' => ''),
            ),
        ),
    );
}

function tafid_marketplace_static_catalog() {
    return array(
        'cities' => array(
            array('name' => 'Lagos', 'country' => 'Nigeria', 'lat' => 6.5244, 'lng' => 3.3792),
            array('name' => 'Abuja', 'country' => 'Nigeria', 'lat' => 9.0765, 'lng' => 7.3986),
            array('name' => 'Port Harcourt', 'country' => 'Nigeria', 'lat' => 4.8156, 'lng' => 7.0498),
            array('name' => 'Ibadan', 'country' => 'Nigeria', 'lat' => 7.3775, 'lng' => 3.9470),
            array('name' => 'Accra', 'country' => 'Ghana', 'lat' => 5.6037, 'lng' => -0.1870),
            array('name' => 'Nairobi', 'country' => 'Kenya', 'lat' => -1.2864, 'lng' => 36.8172),
        ),
        'recipes' => array(
            array(
                'id'              => 'rice-menu',
                'name'            => 'Rice',
                'type'            => 'Jollof / white / coconut',
                'pilotIngredient' => 'Rice',
                'baseQuantity'    => 2,
                'description'     => 'Choose a rice style, adjust the quantity, and tailor the ingredient list before adding to cart.',
                'ingredients'     => array(
                    array('name' => 'Rice', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Tomato blend', 'qty' => 1, 'unit' => 'pack'),
                    array('name' => 'Pepper', 'qty' => 6, 'unit' => 'pcs'),
                    array('name' => 'Onions', 'qty' => 5, 'unit' => 'pcs'),
                    array('name' => 'Vegetable oil', 'qty' => 1, 'unit' => 'L'),
                ),
            ),
            array(
                'id'              => 'stew-menu',
                'name'            => 'Stew',
                'type'            => 'Tomato / ayamase / pepper stew',
                'pilotIngredient' => 'Tomatoes',
                'baseQuantity'    => 1,
                'description'     => 'Build a tailored stew basket with editable quantities and recommended extras.',
                'ingredients'     => array(
                    array('name' => 'Tomatoes', 'qty' => 2, 'unit' => 'basket'),
                    array('name' => 'Pepper', 'qty' => 10, 'unit' => 'pcs'),
                    array('name' => 'Onions', 'qty' => 4, 'unit' => 'pcs'),
                    array('name' => 'Protein', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Seasoning', 'qty' => 2, 'unit' => 'packs'),
                ),
            ),
            array(
                'id'              => 'soup-menu',
                'name'            => 'Soup',
                'type'            => 'Egusi / okra / vegetable',
                'pilotIngredient' => 'Soup base',
                'baseQuantity'    => 1,
                'description'     => 'Select a soup style and add the recommended ingredients to your basket.',
                'ingredients'     => array(
                    array('name' => 'Soup base', 'qty' => 1, 'unit' => 'pack'),
                    array('name' => 'Leafy vegetables', 'qty' => 2, 'unit' => 'bundles'),
                    array('name' => 'Palm oil', 'qty' => 1, 'unit' => 'L'),
                    array('name' => 'Meat or fish', 'qty' => 2, 'unit' => 'kg'),
                    array('name' => 'Spices', 'qty' => 2, 'unit' => 'packs'),
                ),
            ),
        ),
        'dietPlans' => array(
            array('id' => 'diet-diabetes', 'title' => 'Diabetes-friendly basket', 'description' => 'Low glycaemic staples, lean protein, and high-fibre vegetables.', 'price' => 23500),
            array('id' => 'diet-hypertension', 'title' => 'Hypertension support basket', 'description' => 'Reduced-sodium ingredients and potassium-rich produce.', 'price' => 24900),
            array('id' => 'diet-ulcer', 'title' => 'Ulcer care basket', 'description' => 'Gentle meal options with low-irritation ingredient sets.', 'price' => 21800),
        ),
        'familyPlans' => array(
            array('id' => 'family-4', 'title' => 'Family of 4 monthly plan', 'description' => 'Four weekly ingredient drops for common staples and quick meal packs.', 'price' => 86000),
            array('id' => 'family-6', 'title' => 'Family of 6 monthly plan', 'description' => 'Balanced staples, proteins, vegetables, and spice restocks.', 'price' => 124000),
        ),
        'banners' => array(
            array('theme' => 'market-fresh', 'title' => 'Shop nearest market first', 'copy' => 'Auto-match to the closest location and cut delivery distance before checkout.'),
            array('theme' => 'cook-fast', 'title' => 'Cook faster with pre-built baskets', 'copy' => 'Tailor rice, stew, and soup ingredient packs in a few taps.'),
            array('theme' => 'family-save', 'title' => 'Plan family meals month by month', 'copy' => 'Bundle staples and save time, transport cost, and repeat effort.'),
        ),
    );
}

register_activation_hook(__FILE__, 'tafid_marketplace_activate');

function tafid_marketplace_activate() {
    global $wpdb;

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();
    $markets_table   = tafid_marketplace_table('markets');
    $items_table     = tafid_marketplace_table('market_items');
    $customers_table = tafid_marketplace_table('customers');
    $partners_table  = tafid_marketplace_table('partners');
    $orders_table    = tafid_marketplace_table('orders');

    $sql = "
    CREATE TABLE {$markets_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        slug varchar(100) NOT NULL,
        name varchar(191) NOT NULL,
        city varchar(100) NOT NULL,
        country varchar(100) NOT NULL,
        lat decimal(10,7) NOT NULL,
        lng decimal(10,7) NOT NULL,
        eta varchar(50) NOT NULL,
        specialty text NOT NULL,
        description text NOT NULL DEFAULT '',
        image_url varchar(255) NOT NULL DEFAULT '',
        is_active tinyint(1) NOT NULL DEFAULT 1,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY slug (slug)
    ) {$charset_collate};

    CREATE TABLE {$items_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        market_id bigint(20) unsigned NOT NULL,
        item_slug varchar(100) NOT NULL,
        name varchar(191) NOT NULL,
        unit varchar(100) NOT NULL,
        category varchar(100) NOT NULL DEFAULT '',
        availability varchar(100) NOT NULL DEFAULT '',
        image_url varchar(255) NOT NULL DEFAULT '',
        price int(11) NOT NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY market_id (market_id)
    ) {$charset_collate};

    CREATE TABLE {$customers_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        user_numeric_id bigint(20) unsigned NOT NULL,
        provider varchar(50) NOT NULL,
        full_name varchar(191) NOT NULL,
        email varchar(191) NOT NULL,
        phone varchar(50) NOT NULL,
        city varchar(100) NOT NULL,
        referral_code varchar(100) DEFAULT '',
        journey varchar(100) NOT NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY user_numeric_id (user_numeric_id),
        KEY email (email)
    ) {$charset_collate};

    CREATE TABLE {$partners_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        partner_numeric_id bigint(20) unsigned NOT NULL,
        partner_type varchar(50) NOT NULL,
        provider varchar(50) DEFAULT '',
        business_name varchar(191) DEFAULT '',
        first_name varchar(100) DEFAULT '',
        last_name varchar(100) DEFAULT '',
        email varchar(191) NOT NULL,
        phone varchar(50) NOT NULL,
        city varchar(100) NOT NULL,
        country varchar(100) NOT NULL,
        company_name varchar(191) DEFAULT '',
        vehicle_type varchar(50) DEFAULT '',
        id_type varchar(100) NOT NULL,
        id_number varchar(100) NOT NULL,
        referral_code varchar(100) DEFAULT '',
        status varchar(50) NOT NULL DEFAULT 'pending_verification',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY partner_numeric_id (partner_numeric_id),
        KEY email (email)
    ) {$charset_collate};

    CREATE TABLE {$orders_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        order_number bigint(20) unsigned NOT NULL,
        customer_numeric_id bigint(20) unsigned DEFAULT NULL,
        wp_user_id bigint(20) unsigned DEFAULT NULL,
        market_id bigint(20) unsigned NOT NULL,
        billing_name varchar(191) NOT NULL DEFAULT '',
        billing_email varchar(191) NOT NULL DEFAULT '',
        billing_phone varchar(50) NOT NULL DEFAULT '',
        billing_address text NOT NULL,
        delivery_note text,
        payment_method varchar(50) NOT NULL,
        referral_attribution varchar(191) DEFAULT '',
        products_total int(11) NOT NULL,
        delivery_km decimal(10,2) NOT NULL DEFAULT 0,
        delivery_fee int(11) NOT NULL,
        total_amount int(11) NOT NULL,
        cart_payload longtext NOT NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY order_number (order_number),
        KEY market_id (market_id),
        KEY wp_user_id (wp_user_id)
    ) {$charset_collate};
    ";

    dbDelta($sql);

    if (!get_option(TAFID_MARKETPLACE_OPTION_KEY)) {
        add_option(TAFID_MARKETPLACE_OPTION_KEY, tafid_marketplace_defaults());
    }

    tafid_marketplace_seed_markets();
    tafid_marketplace_enterprise_activate();
}

function tafid_marketplace_seed_markets() {
    global $wpdb;

    $markets_table = tafid_marketplace_table('markets');
    $items_table   = tafid_marketplace_table('market_items');

    $count = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$markets_table}");
    if ($count > 0) {
        return;
    }

    foreach (tafid_marketplace_seed_definition() as $market) {
        $wpdb->insert(
            $markets_table,
            array(
                'slug'      => $market['slug'],
                'name'      => $market['name'],
                'city'      => $market['city'],
                'country'   => $market['country'],
                'lat'       => $market['lat'],
                'lng'       => $market['lng'],
                'eta'       => $market['eta'],
                'specialty' => $market['specialty'],
                'is_active' => 1,
            ),
            array('%s', '%s', '%s', '%s', '%f', '%f', '%s', '%s', '%d')
        );

        $market_id = (int) $wpdb->insert_id;
        foreach ($market['items'] as $item) {
            $wpdb->insert(
                $items_table,
                array(
                    'market_id' => $market_id,
                    'item_slug' => $item['slug'],
                    'name'      => $item['name'],
                    'unit'      => $item['unit'],
                    'category'     => $item['category'] ?? '',
                    'availability' => $item['availability'] ?? 'In stock',
                    'image_url'     => $item['image_url'] ?? '',
                    'price'         => $item['price'],
                    'is_active'     => isset($item['is_active']) ? (int) $item['is_active'] : 1,
                ),
                array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d')
            );
        }
    }
}

function tafid_marketplace_get_markets_with_items() {
    global $wpdb;

    $markets_table = tafid_marketplace_table('markets');
    $items_table   = tafid_marketplace_table('market_items');

    $markets = $wpdb->get_results("SELECT * FROM {$markets_table} WHERE is_active = 1 ORDER BY name ASC", ARRAY_A);
    if (!$markets) {
        return array();
    }

    foreach ($markets as &$market) {
        $market['id']   = (int) $market['id'];
        $market['lat']  = (float) $market['lat'];
        $market['lng']  = (float) $market['lng'];
        $market['items'] = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT id, item_slug AS slug, name, unit, category, availability, image_url, price FROM {$items_table} WHERE market_id = %d AND is_active = 1 ORDER BY name ASC",
                $market['id']
            ),
            ARRAY_A
        );
        foreach ($market['items'] as &$item) {
            $item['id']    = (int) $item['id'];
            $item['price'] = (int) $item['price'];
        }
    }

    return $markets;
}

function tafid_marketplace_get_frontend_payload() {
    $catalog  = tafid_marketplace_static_catalog();
    $settings = tafid_marketplace_option();

    return array_merge(array(
        'pluginActive' => true,
        'ajaxUrl'      => admin_url('admin-ajax.php'),
        'nonce'        => wp_create_nonce('tafid_marketplace_nonce'),
        'siteUrl'      => home_url('/'),
        'settings'     => $settings,
        'cities'       => $catalog['cities'],
        'recipes'      => $catalog['recipes'],
        'dietPlans'    => $catalog['dietPlans'],
        'familyPlans'  => $catalog['familyPlans'],
        'banners'      => $catalog['banners'],
        'markets'      => tafid_marketplace_get_markets_with_items(),
        'adminMetrics' => tafid_marketplace_admin_metrics(),
    ), tafid_marketplace_enterprise_frontend_payload());
}

function tafid_marketplace_admin_metrics() {
    global $wpdb;

    return array(
        'customers'       => (int) $wpdb->get_var("SELECT COUNT(*) FROM " . tafid_marketplace_table('customers')),
        'partners'        => (int) $wpdb->get_var("SELECT COUNT(*) FROM " . tafid_marketplace_table('partners')),
        'orders'          => (int) $wpdb->get_var("SELECT COUNT(*) FROM " . tafid_marketplace_table('orders')),
        'markets'         => (int) $wpdb->get_var("SELECT COUNT(*) FROM " . tafid_marketplace_table('markets')),
        'supportRequests' => (int) $wpdb->get_var("SELECT COUNT(*) FROM " . tafid_marketplace_table('support_requests')),
    );
}

function tafid_marketplace_random_numeric_id($digits = 8) {
    $min = (int) pow(10, $digits - 1);
    $max = (int) pow(10, $digits) - 1;
    return (string) wp_rand($min, $max);
}

function tafid_marketplace_generate_unique_numeric_id($table, $column, $digits = 8) {
    global $wpdb;

    do {
        $numeric_id = tafid_marketplace_random_numeric_id($digits);
        $exists     = $wpdb->get_var($wpdb->prepare("SELECT {$column} FROM {$table} WHERE {$column} = %s LIMIT 1", $numeric_id));
    } while ($exists);

    return $numeric_id;
}

function tafid_marketplace_generate_unique_order_number() {
    $table = tafid_marketplace_table('orders');
    return tafid_marketplace_generate_unique_numeric_id($table, 'order_number', 10);
}

function tafid_marketplace_haversine_km($lat1, $lng1, $lat2, $lng2) {
    $earth_radius = 6371;
    $delta_lat    = deg2rad($lat2 - $lat1);
    $delta_lng    = deg2rad($lng2 - $lng1);
    $a            = sin($delta_lat / 2) * sin($delta_lat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($delta_lng / 2) * sin($delta_lng / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earth_radius * $c;
}

add_action('admin_init', 'tafid_marketplace_register_settings');

add_action('admin_menu', 'tafid_marketplace_admin_menu');
function tafid_marketplace_admin_menu() {
    add_menu_page('Tafid Marketplace', 'Tafid Marketplace', 'manage_options', 'tafid-marketplace', 'tafid_marketplace_admin_overview', 'dashicons-store', 56);
    add_submenu_page('tafid-marketplace', 'Markets', 'Markets', 'manage_options', 'tafid-marketplace-markets', 'tafid_marketplace_admin_markets');
    add_submenu_page('tafid-marketplace', 'Products', 'Products', 'manage_options', 'tafid-marketplace-products', 'tafid_marketplace_admin_products');
}

function tafid_marketplace_admin_overview() {
    echo '<div class="wrap"><h1>Tafid Marketplace</h1><p>Marketplace administration overview.</p></div>';
}

function tafid_marketplace_admin_markets() {
    include __DIR__ . '/admin/markets.php';
}

function tafid_marketplace_admin_products() {
    include __DIR__ . '/admin/items.php';
}

add_action('admin_post_tafid_import_items', 'tafid_marketplace_handle_csv_import');
function tafid_marketplace_handle_csv_import() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized', '403');
    }

    if (empty($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'tafid_import_items')) {
        wp_die('Invalid nonce', '400');
    }

    if (empty($_FILES['items_csv']) || $_FILES['items_csv']['error'] !== UPLOAD_ERR_OK) {
        wp_redirect(admin_url('admin.php?page=tafid-marketplace-products&import_error=1'));
        exit;
    }

    global $wpdb;
    $markets_table = tafid_marketplace_table('markets');
    $items_table   = tafid_marketplace_table('market_items');

    $file = fopen($_FILES['items_csv']['tmp_name'], 'r');
    if (!$file) {
        wp_redirect(admin_url('admin.php?page=tafid-marketplace-products&import_error=1'));
        exit;
    }

    $header = fgetcsv($file);
    if (!$header) {
        fclose($file);
        wp_redirect(admin_url('admin.php?page=tafid-marketplace-products&import_error=1'));
        exit;
    }

    $map = array();
    foreach ($header as $i => $col) {
        $map[strtolower(trim($col))] = $i;
    }

    // require minimal headers
    $required = array('market_slug','item_slug','name','price');
    foreach ($required as $h) {
        if (!isset($map[$h])) {
            fclose($file);
            wp_redirect(admin_url('admin.php?page=tafid-marketplace-products&import_error=1'));
            exit;
        }
    }

    $inserted = $updated = $skipped = 0;
    while (($row = fgetcsv($file)) !== false) {
        $market_slug = isset($map['market_slug']) ? sanitize_title(trim($row[$map['market_slug']])) : '';
        if (!$market_slug) {
            $skipped++;
            continue;
        }
        $market_id = (int) $wpdb->get_var($wpdb->prepare("SELECT id FROM {$markets_table} WHERE slug = %s", $market_slug));
        if (!$market_id) {
            $skipped++;
            continue;
        }

        $item_slug    = isset($map['item_slug']) ? sanitize_title(trim($row[$map['item_slug']])) : '';
        $name         = isset($map['name']) ? sanitize_text_field(trim($row[$map['name']])) : '';
        $unit         = isset($map['unit']) ? sanitize_text_field(trim($row[$map['unit']])) : '';
        $category     = isset($map['category']) ? sanitize_text_field(trim($row[$map['category']])) : '';
        $availability = isset($map['availability']) ? sanitize_text_field(trim($row[$map['availability']])) : '';
        $image_url    = isset($map['image_url']) ? esc_url_raw(trim($row[$map['image_url']])) : '';
        $price_raw    = isset($map['price']) ? trim($row[$map['price']]) : '';
        $price        = is_numeric($price_raw) ? intval($price_raw) : null;
        $is_active    = isset($map['is_active']) ? intval($row[$map['is_active']]) : 1;

        if (!$item_slug || !$name || $price === null || $price < 0) {
            $skipped++;
            continue;
        }

        $existing_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$items_table} WHERE market_id = %d AND item_slug = %s", $market_id, $item_slug));
        $data = array(
            'market_id'    => $market_id,
            'item_slug'    => $item_slug,
            'name'         => $name,
            'unit'         => $unit,
            'category'     => $category,
            'availability' => $availability,
            'image_url'    => $image_url,
            'price'        => $price,
            'is_active'    => $is_active,
        );

        if ($existing_id) {
            $wpdb->update($items_table, $data, array('id' => $existing_id), array('%d','%s','%s','%s','%s','%s','%s','%d','%d'), array('%d'));
            $updated++;
        } else {
            $wpdb->insert($items_table, $data, array('%d','%s','%s','%s','%s','%s','%s','%d','%d'));
            $inserted++;
        }
    }

    fclose($file);

    $redirect = admin_url('admin.php?page=tafid-marketplace-products') . '&imported=' . $inserted . '&updated=' . $updated . '&skipped=' . $skipped;
    wp_redirect($redirect);
    exit;
}

add_action('admin_enqueue_scripts', 'tafid_marketplace_admin_assets');
function tafid_marketplace_admin_assets($hook) {
    wp_enqueue_script('tafid-marketplace-admin', plugins_url('admin/js/admin.js', __FILE__), array(), TAFID_MARKETPLACE_VERSION, true);
    wp_localize_script('tafid-marketplace-admin', 'tafidMarketplaceAdmin', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('tafid_admin_nonce'),
    ));
}

// Markets CRUD
add_action('wp_ajax_tafid_admin_list_markets', 'tafid_admin_list_markets');
function tafid_admin_list_markets() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $markets_table = tafid_marketplace_table('markets');
    $rows = $wpdb->get_results("SELECT * FROM {$markets_table} ORDER BY name ASC", ARRAY_A);
    foreach ($rows as &$r) {
        $r['id'] = (int) $r['id'];
        $r['lat'] = (float) $r['lat'];
        $r['lng'] = (float) $r['lng'];
        $r['is_active'] = (int) $r['is_active'];
    }
    wp_send_json_success($rows);
}

add_action('wp_ajax_tafid_admin_get_market', 'tafid_admin_get_market');
function tafid_admin_get_market() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $id = intval($_REQUEST['id'] ?? 0);
    if (!$id) {
        wp_send_json_error('Invalid id', 400);
    }
    $markets_table = tafid_marketplace_table('markets');
    $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$markets_table} WHERE id = %d", $id), ARRAY_A);
    if (!$row) {
        wp_send_json_error('Not found', 404);
    }
    $row['id'] = (int) $row['id'];
    wp_send_json_success($row);
}

add_action('wp_ajax_tafid_admin_save_market', 'tafid_admin_save_market');
function tafid_admin_save_market() {
    if (!current_user_can('manage_options') || empty($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'tafid_admin_nonce')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $markets_table = tafid_marketplace_table('markets');
    // validation
    $slug = sanitize_title($_POST['slug'] ?? '');
    $name = sanitize_text_field($_POST['name'] ?? '');
    if (!$slug || !$name) {
        wp_send_json_error('Missing required fields: slug and name', 400);
    }

    $data = array(
        'slug' => $slug,
        'name' => $name,
        'city' => sanitize_text_field($_POST['city'] ?? ''),
        'country' => sanitize_text_field($_POST['country'] ?? ''),
        'lat' => floatval($_POST['lat'] ?? 0),
        'lng' => floatval($_POST['lng'] ?? 0),
        'eta' => sanitize_text_field($_POST['eta'] ?? ''),
        'specialty' => sanitize_textarea_field($_POST['specialty'] ?? ''),
        'description' => sanitize_textarea_field($_POST['description'] ?? ''),
        'image_url' => esc_url_raw($_POST['image_url'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? intval($_POST['is_active']) : 1,
    );

    $id = intval($_POST['id'] ?? 0);
    // ensure slug uniqueness
    $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$markets_table} WHERE slug = %s", $slug));
    if ($existing && (!$id || $existing != $id)) {
        wp_send_json_error('Slug already in use', 400);
    }

    if ($id) {
        $wpdb->update($markets_table, $data, array('id' => $id));
        wp_send_json_success(array('id' => $id));
    }
    $wpdb->insert($markets_table, $data);
    wp_send_json_success(array('id' => (int) $wpdb->insert_id));
}

add_action('wp_ajax_tafid_admin_delete_market', 'tafid_admin_delete_market');
function tafid_admin_delete_market() {
    if (!current_user_can('manage_options') || empty($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'tafid_admin_nonce')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $markets_table = tafid_marketplace_table('markets');
    $id = intval($_POST['id'] ?? 0);
    if (!$id) {
        wp_send_json_error('Invalid id', 400);
    }
    $wpdb->update($markets_table, array('is_active' => 0), array('id' => $id));
    wp_send_json_success();
}

// Items CRUD
add_action('wp_ajax_tafid_admin_list_items', 'tafid_admin_list_items');
function tafid_admin_list_items() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $items_table = tafid_marketplace_table('market_items');
    $market_id = isset($_GET['market_id']) ? intval($_GET['market_id']) : 0;
    if ($market_id) {
        $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$items_table} WHERE market_id = %d ORDER BY name ASC", $market_id), ARRAY_A);
    } else {
        $rows = $wpdb->get_results("SELECT * FROM {$items_table} ORDER BY name ASC", ARRAY_A);
    }
    foreach ($rows as &$r) {
        $r['id'] = (int) $r['id'];
        $r['market_id'] = (int) $r['market_id'];
        $r['price'] = (int) $r['price'];
        $r['is_active'] = isset($r['is_active']) ? (int) $r['is_active'] : 1;
    }
    wp_send_json_success($rows);
}

add_action('wp_ajax_tafid_admin_save_item', 'tafid_admin_save_item');
function tafid_admin_save_item() {
    if (!current_user_can('manage_options') || empty($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'tafid_admin_nonce')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $items_table = tafid_marketplace_table('market_items');
    // validate and sanitize
    $market_id = intval($_POST['market_id'] ?? 0);
    $item_slug = sanitize_title($_POST['item_slug'] ?? '');
    $name = sanitize_text_field($_POST['name'] ?? '');
    $price_raw = $_POST['price'] ?? '';
    $price = is_numeric($price_raw) ? intval($price_raw) : null;

    if (!$market_id || !$item_slug || !$name || $price === null || $price < 0) {
        wp_send_json_error('Missing or invalid required fields (market, item_slug, name, price)', 400);
    }

    // check market exists
    $markets_table = tafid_marketplace_table('markets');
    $exists_market = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$markets_table} WHERE id = %d AND is_active = 1", $market_id));
    if (!$exists_market) {
        wp_send_json_error('Referenced market does not exist', 400);
    }

    $data = array(
        'market_id' => $market_id,
        'item_slug' => $item_slug,
        'name' => $name,
        'unit' => sanitize_text_field($_POST['unit'] ?? ''),
        'category' => sanitize_text_field($_POST['category'] ?? ''),
        'availability' => sanitize_text_field($_POST['availability'] ?? ''),
        'image_url' => esc_url_raw($_POST['image_url'] ?? ''),
        'price' => $price,
        'is_active' => isset($_POST['is_active']) ? intval($_POST['is_active']) : 1,
    );

    $id = intval($_POST['id'] ?? 0);
    // ensure uniqueness of item_slug within market
    $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$items_table} WHERE market_id = %d AND item_slug = %s", $market_id, $item_slug));
    if ($existing && (!$id || $existing != $id)) {
        wp_send_json_error('Item slug already exists for this market', 400);
    }

    if ($id) {
        $wpdb->update($items_table, $data, array('id' => $id));
        wp_send_json_success(array('id' => $id));
    }
    $wpdb->insert($items_table, $data);
    wp_send_json_success(array('id' => (int) $wpdb->insert_id));
}

add_action('wp_ajax_tafid_admin_delete_item', 'tafid_admin_delete_item');
function tafid_admin_delete_item() {
    if (!current_user_can('manage_options') || empty($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'tafid_admin_nonce')) {
        wp_send_json_error('Unauthorized', 403);
    }
    global $wpdb;
    $items_table = tafid_marketplace_table('market_items');
    $id = intval($_POST['id'] ?? 0);
    if (!$id) {
        wp_send_json_error('Invalid id', 400);
    }
    $wpdb->update($items_table, array('is_active' => 0), array('id' => $id));
    wp_send_json_success();
}

function tafid_marketplace_register_settings() {
    register_setting('tafid_marketplace_settings_group', TAFID_MARKETPLACE_OPTION_KEY, 'tafid_marketplace_sanitize_settings');
}

function tafid_marketplace_sanitize_settings($input) {
    $defaults = tafid_marketplace_defaults();

    $sanitized = array(
        'delivery_rate_per_km' => isset($input['delivery_rate_per_km']) ? max(0, absint($input['delivery_rate_per_km'])) : $defaults['delivery_rate_per_km'],
        'notice_message'       => isset($input['notice_message']) ? sanitize_text_field($input['notice_message']) : $defaults['notice_message'],
        'banner_theme'         => isset($input['banner_theme']) ? sanitize_key($input['banner_theme']) : $defaults['banner_theme'],
        'music_url'            => isset($input['music_url']) ? esc_url_raw($input['music_url']) : '',
    );

    return tafid_marketplace_enterprise_sanitize_settings($input, $sanitized);
}

add_action('admin_menu', 'tafid_marketplace_register_admin_menu');

function tafid_marketplace_register_admin_menu() {
    add_menu_page(
        'Tafid Marketplace',
        'Tafid Marketplace',
        'tafid_manage_marketplace',
        'tafid-marketplace',
        'tafid_marketplace_render_dashboard_page',
        'dashicons-store',
        26
    );

    add_submenu_page('tafid-marketplace', 'Dashboard', 'Dashboard', 'tafid_manage_marketplace', 'tafid-marketplace', 'tafid_marketplace_render_dashboard_page');
    add_submenu_page('tafid-marketplace', 'Customers', 'Customers', 'tafid_manage_marketplace', 'tafid-marketplace-customers', 'tafid_marketplace_render_customers_page');
    add_submenu_page('tafid-marketplace', 'Partners', 'Partners', 'tafid_review_partners', 'tafid-marketplace-partners', 'tafid_marketplace_render_partners_page');
    add_submenu_page('tafid-marketplace', 'Orders', 'Orders', 'tafid_manage_orders', 'tafid-marketplace-orders', 'tafid_marketplace_render_orders_page');
    add_submenu_page('tafid-marketplace', 'Markets', 'Markets', 'tafid_manage_marketplace', 'tafid-marketplace-markets', 'tafid_marketplace_render_markets_page');
    add_submenu_page('tafid-marketplace', 'Settings', 'Settings', 'manage_options', 'tafid-marketplace-settings', 'tafid_marketplace_render_settings_page');
}

function tafid_marketplace_admin_page_start($title) {
    echo '<div class="wrap">';
    echo '<h1>' . esc_html($title) . '</h1>';
    echo '<style>
        .tafid-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:20px 0;}
        .tafid-card{background:#fff;border:1px solid #dcdcde;border-radius:12px;padding:16px;}
        .tafid-card strong{display:block;font-size:24px;margin-bottom:6px;}
        .tafid-table{width:100%;border-collapse:collapse;background:#fff;}
        .tafid-table th,.tafid-table td{padding:12px;border:1px solid #dcdcde;text-align:left;vertical-align:top;}
        .tafid-muted{color:#646970;}
        @media (max-width: 960px){.tafid-grid{grid-template-columns:1fr 1fr;}}
    </style>';
}

function tafid_marketplace_admin_page_end() {
    echo '</div>';
}

function tafid_marketplace_render_dashboard_page() {
    global $wpdb;

    $metrics     = tafid_marketplace_admin_metrics();
    $orders_table = tafid_marketplace_table('orders');
    $recent_orders = $wpdb->get_results("SELECT order_number, payment_method, total_amount, created_at FROM {$orders_table} ORDER BY created_at DESC LIMIT 5", ARRAY_A);
    $settings    = tafid_marketplace_option();
    $export_url  = wp_nonce_url(admin_url('admin-post.php?action=tafid_marketplace_export'), 'tafid_marketplace_export');

    tafid_marketplace_admin_page_start('Tafid Marketplace Dashboard');

    echo '<p class="tafid-muted">Marketplace metrics, recent activity, and export tools for the Tafid WordPress build.</p>';
    echo '<div class="tafid-grid">';
    echo '<div class="tafid-card"><strong>' . esc_html($metrics['customers']) . '</strong><span>Customers</span></div>';
    echo '<div class="tafid-card"><strong>' . esc_html($metrics['partners']) . '</strong><span>Partners</span></div>';
    echo '<div class="tafid-card"><strong>' . esc_html($metrics['orders']) . '</strong><span>Orders</span></div>';
    echo '<div class="tafid-card"><strong>' . esc_html($metrics['markets']) . '</strong><span>Markets</span></div>';
    echo '<div class="tafid-card"><strong>' . esc_html($metrics['supportRequests']) . '</strong><span>Support Requests</span></div>';
    echo '</div>';

    echo '<div class="tafid-card">';
    echo '<h2>Active Frontend Settings</h2>';
    echo '<p><strong>Delivery rate per KM:</strong> N' . esc_html(number_format_i18n((int) $settings['delivery_rate_per_km'])) . '</p>';
    echo '<p><strong>Notice bar:</strong> ' . esc_html($settings['notice_message']) . '</p>';
    echo '<p><strong>Banner theme:</strong> ' . esc_html($settings['banner_theme']) . '</p>';
    echo '<p><strong>Music URL:</strong> ' . ($settings['music_url'] ? esc_html($settings['music_url']) : 'Not set') . '</p>';
    echo '<p><a class="button button-primary" href="' . esc_url($export_url) . '">Export JSON snapshot</a></p>';
    echo '</div>';

    tafid_marketplace_enterprise_render_dashboard_summary();

    echo '<h2>Recent Orders</h2>';
    echo '<table class="tafid-table"><thead><tr><th>Order Number</th><th>Payment</th><th>Total</th><th>Created</th></tr></thead><tbody>';
    if ($recent_orders) {
        foreach ($recent_orders as $order) {
            echo '<tr>';
            echo '<td>' . esc_html($order['order_number']) . '</td>';
            echo '<td>' . esc_html($order['payment_method']) . '</td>';
            echo '<td>N' . esc_html(number_format_i18n((int) $order['total_amount'])) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $order['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="4">No orders yet.</td></tr>';
    }
    echo '</tbody></table>';

    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_customers_page() {
    global $wpdb;

    $rows = $wpdb->get_results("SELECT user_numeric_id, provider, full_name, email, phone, city, journey, created_at FROM " . tafid_marketplace_table('customers') . " ORDER BY created_at DESC", ARRAY_A);

    tafid_marketplace_admin_page_start('Customers');
    echo '<table class="tafid-table"><thead><tr><th>User ID</th><th>Name</th><th>Provider</th><th>Email</th><th>Phone</th><th>City</th><th>Journey</th><th>Created</th></tr></thead><tbody>';
    if ($rows) {
        foreach ($rows as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row['user_numeric_id']) . '</td>';
            echo '<td>' . esc_html($row['full_name']) . '</td>';
            echo '<td>' . esc_html($row['provider']) . '</td>';
            echo '<td>' . esc_html($row['email']) . '</td>';
            echo '<td>' . esc_html($row['phone']) . '</td>';
            echo '<td>' . esc_html($row['city']) . '</td>';
            echo '<td>' . esc_html($row['journey']) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="8">No customer signups yet.</td></tr>';
    }
    echo '</tbody></table>';
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_partners_page() {
    global $wpdb;

    $rows = $wpdb->get_results("SELECT id, partner_numeric_id, partner_type, provider, business_name, first_name, last_name, email, phone, city, company_name, vehicle_type, status, activation_notes, document_original_name, created_at FROM " . tafid_marketplace_table('partners') . " ORDER BY created_at DESC", ARRAY_A);

    tafid_marketplace_admin_page_start('Partners');

    if (!empty($_GET['tafid_partner_status'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Partner status updated.</p></div>';
    }

    echo '<table class="tafid-table"><thead><tr><th>Partner ID</th><th>Type</th><th>Name</th><th>Provider</th><th>Email</th><th>Phone</th><th>City</th><th>Company</th><th>Vehicle</th><th>ID Document</th><th>Status</th><th>Actions</th><th>Created</th></tr></thead><tbody>';
    if ($rows) {
        foreach ($rows as $row) {
            $name = trim($row['business_name'] ?: ($row['first_name'] . ' ' . $row['last_name']));
            echo '<tr>';
            echo '<td>' . esc_html($row['partner_numeric_id']) . '</td>';
            echo '<td>' . esc_html($row['partner_type']) . '</td>';
            echo '<td>' . esc_html($name) . '</td>';
            echo '<td>' . esc_html($row['provider']) . '</td>';
            echo '<td>' . esc_html($row['email']) . '</td>';
            echo '<td>' . esc_html($row['phone']) . '</td>';
            echo '<td>' . esc_html($row['city']) . '</td>';
            echo '<td>' . esc_html($row['company_name']) . '</td>';
            echo '<td>' . esc_html($row['vehicle_type']) . '</td>';
            echo '<td>' . tafid_marketplace_enterprise_partner_document_link((int) $row['id'], $row['document_original_name']) . '</td>';
            echo '<td>' . esc_html($row['status']);
            if (!empty($row['activation_notes'])) {
                echo '<br><span class="tafid-muted">' . esc_html($row['activation_notes']) . '</span>';
            }
            echo '</td>';
            echo '<td>' . tafid_marketplace_enterprise_partner_action_links((int) $row['id'], $row['status']) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="13">No partner applications yet.</td></tr>';
    }
    echo '</tbody></table>';
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_orders_page() {
    global $wpdb;

    $market_map = array();
    foreach (tafid_marketplace_get_markets_with_items() as $market) {
        $market_map[$market['id']] = $market['name'];
    }

    $rows = $wpdb->get_results("SELECT order_number, customer_numeric_id, market_id, payment_method, payment_provider, payment_status, payment_reference, products_total, delivery_fee, total_amount, created_at FROM " . tafid_marketplace_table('orders') . " ORDER BY created_at DESC", ARRAY_A);

    tafid_marketplace_admin_page_start('Orders');
    echo '<table class="tafid-table"><thead><tr><th>Order Number</th><th>Customer ID</th><th>Market</th><th>Payment</th><th>Gateway</th><th>Status</th><th>Reference</th><th>Products</th><th>Delivery</th><th>Total</th><th>Created</th></tr></thead><tbody>';
    if ($rows) {
        foreach ($rows as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row['order_number']) . '</td>';
            echo '<td>' . esc_html($row['customer_numeric_id']) . '</td>';
            echo '<td>' . esc_html(isset($market_map[(int) $row['market_id']]) ? $market_map[(int) $row['market_id']] : 'Unknown market') . '</td>';
            echo '<td>' . esc_html($row['payment_method']) . '</td>';
            echo '<td>' . esc_html($row['payment_provider']) . '</td>';
            echo '<td>' . esc_html($row['payment_status']) . '</td>';
            echo '<td>' . esc_html($row['payment_reference']) . '</td>';
            echo '<td>N' . esc_html(number_format_i18n((int) $row['products_total'])) . '</td>';
            echo '<td>N' . esc_html(number_format_i18n((int) $row['delivery_fee'])) . '</td>';
            echo '<td>N' . esc_html(number_format_i18n((int) $row['total_amount'])) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="11">No orders yet.</td></tr>';
    }
    echo '</tbody></table>';
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_markets_page() {
    $markets = tafid_marketplace_get_markets_with_items();

    tafid_marketplace_admin_page_start('Markets');
    foreach ($markets as $market) {
        echo '<div class="tafid-card" style="margin-bottom:16px;">';
        echo '<h2>' . esc_html($market['name']) . '</h2>';
        echo '<p>' . esc_html($market['city'] . ', ' . $market['country']) . ' | ' . esc_html($market['specialty']) . '</p>';
        echo '<table class="tafid-table"><thead><tr><th>Item</th><th>Unit</th><th>Price</th></tr></thead><tbody>';
        foreach ($market['items'] as $item) {
            echo '<tr>';
            echo '<td>' . esc_html($item['name']) . '</td>';
            echo '<td>' . esc_html($item['unit']) . '</td>';
            echo '<td>N' . esc_html(number_format_i18n((int) $item['price'])) . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
        echo '</div>';
    }
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_settings_page() {
    $settings = tafid_marketplace_option();

    tafid_marketplace_admin_page_start('Tafid Marketplace Settings');
    echo '<form method="post" action="options.php">';
    settings_fields('tafid_marketplace_settings_group');
    echo '<table class="form-table" role="presentation">';
    echo '<tr><th scope="row"><label for="tafid-delivery-rate">Delivery rate per KM</label></th><td><input id="tafid-delivery-rate" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[delivery_rate_per_km]" type="number" min="0" value="' . esc_attr($settings['delivery_rate_per_km']) . '" class="regular-text" /></td></tr>';
    echo '<tr><th scope="row"><label for="tafid-notice-message">Notice bar message</label></th><td><input id="tafid-notice-message" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[notice_message]" type="text" value="' . esc_attr($settings['notice_message']) . '" class="regular-text" /></td></tr>';
    echo '<tr><th scope="row"><label for="tafid-banner-theme">Banner theme</label></th><td><select id="tafid-banner-theme" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[banner_theme]"><option value="market-fresh"' . selected($settings['banner_theme'], 'market-fresh', false) . '>Market Fresh</option><option value="cook-fast"' . selected($settings['banner_theme'], 'cook-fast', false) . '>Cook Fast</option><option value="family-save"' . selected($settings['banner_theme'], 'family-save', false) . '>Family Save</option></select></td></tr>';
    echo '<tr><th scope="row"><label for="tafid-music-url">Background music URL</label></th><td><input id="tafid-music-url" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[music_url]" type="url" value="' . esc_attr($settings['music_url']) . '" class="regular-text" /><p class="description">Upload an audio file to the Media Library and paste its URL here.</p></td></tr>';
    tafid_marketplace_enterprise_render_settings_rows($settings);
    echo '</table>';
    submit_button('Save Tafid Settings');
    echo '</form>';
    tafid_marketplace_admin_page_end();
}

add_action('admin_post_tafid_marketplace_export', 'tafid_marketplace_export_snapshot');

function tafid_marketplace_export_snapshot() {
    if (!current_user_can('tafid_manage_marketplace') && !current_user_can('manage_options')) {
        wp_die('Not allowed.');
    }

    check_admin_referer('tafid_marketplace_export');

    global $wpdb;

    $payload = array_merge(array(
        'exported_at' => current_time('mysql'),
        'settings'    => tafid_marketplace_option(),
        'customers'   => $wpdb->get_results("SELECT * FROM " . tafid_marketplace_table('customers') . " ORDER BY created_at DESC", ARRAY_A),
        'partners'    => $wpdb->get_results("SELECT * FROM " . tafid_marketplace_table('partners') . " ORDER BY created_at DESC", ARRAY_A),
        'orders'      => $wpdb->get_results("SELECT * FROM " . tafid_marketplace_table('orders') . " ORDER BY created_at DESC", ARRAY_A),
        'markets'     => tafid_marketplace_get_markets_with_items(),
    ), tafid_marketplace_enterprise_export_payload());

    nocache_headers();
    header('Content-Type: application/json; charset=' . get_option('blog_charset'));
    header('Content-Disposition: attachment; filename=tafid-marketplace-export.json');
    echo wp_json_encode($payload, JSON_PRETTY_PRINT);
    exit;
}

add_action('wp_ajax_nopriv_tafid_customer_signup', 'tafid_marketplace_handle_customer_signup');
add_action('wp_ajax_tafid_customer_signup', 'tafid_marketplace_handle_customer_signup');
add_action('wp_ajax_nopriv_tafid_partner_signup', 'tafid_marketplace_handle_partner_signup');
add_action('wp_ajax_tafid_partner_signup', 'tafid_marketplace_handle_partner_signup');
add_action('wp_ajax_nopriv_tafid_place_order', 'tafid_marketplace_handle_place_order');
add_action('wp_ajax_tafid_place_order', 'tafid_marketplace_handle_place_order');

function tafid_marketplace_verify_ajax_request() {
    check_ajax_referer('tafid_marketplace_nonce', 'nonce');
}

function tafid_marketplace_handle_customer_signup() {
    tafid_marketplace_verify_ajax_request();

    global $wpdb;

    $full_name     = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email         = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone         = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $city          = sanitize_text_field(wp_unslash($_POST['city'] ?? ''));
    $referral_code = sanitize_text_field(wp_unslash($_POST['referralCode'] ?? ''));
    $journey       = sanitize_text_field(wp_unslash($_POST['journey'] ?? ''));
    $provider      = sanitize_text_field(wp_unslash($_POST['provider'] ?? 'Email'));

    if (!$full_name || !$email || !$phone || !$city || !$journey) {
        wp_send_json_error(array('message' => 'Complete every required customer field.'), 400);
    }

    $current_user_id = get_current_user_id();
    if ($current_user_id) {
        $provider = get_user_meta($current_user_id, 'tafid_last_auth_provider', true) ?: $provider;
    }

    $prepared_user = tafid_marketplace_enterprise_prepare_profile_user($email, $full_name, 'tafid_customer', $provider, $phone);
    if (is_wp_error($prepared_user)) {
        wp_send_json_error(array('message' => $prepared_user->get_error_message()), 500);
    }

    $wp_user_id        = (int) $prepared_user['user_id'];
    $provider_user_key = 'tafid_' . sanitize_key(strtolower($provider)) . '_provider_id';
    $provider_user_id  = $wp_user_id ? (string) get_user_meta($wp_user_id, $provider_user_key, true) : '';
    $email_verified    = $wp_user_id ? (int) get_user_meta($wp_user_id, 'tafid_email_verified', true) : 0;
    $table             = tafid_marketplace_table('customers');
    $existing          = $wpdb->get_row($wpdb->prepare("SELECT id, user_numeric_id FROM {$table} WHERE email = %s LIMIT 1", $email), ARRAY_A);

    $data = array(
        'wp_user_id'            => $wp_user_id,
        'provider'              => $provider,
        'auth_provider_user_id' => $provider_user_id,
        'full_name'             => $full_name,
        'email'                 => $email,
        'email_verified'        => $email_verified,
        'phone'                 => $phone,
        'city'                  => $city,
        'referral_code'         => $referral_code,
        'journey'               => $journey,
    );

    if ($existing) {
        $numeric_id = $existing['user_numeric_id'];
        $wpdb->update($table, $data, array('id' => (int) $existing['id']));
    } else {
        $numeric_id = tafid_marketplace_generate_unique_numeric_id($table, 'user_numeric_id', 8);
        $wpdb->insert($table, array_merge(array('user_numeric_id' => $numeric_id), $data));
    }

    if ((!$existing && !$wpdb->insert_id) || $wpdb->last_error) {
        wp_send_json_error(array('message' => 'Customer signup could not be saved.'), 500);
    }

    tafid_marketplace_enterprise_log_event(
        'customer.profile.saved',
        'Customer profile saved successfully.',
        array(
            'actor_user_id' => $wp_user_id,
            'actor_type'    => $wp_user_id ? 'user' : 'system',
            'entity_type'   => 'customer',
            'entity_id'     => $numeric_id,
        )
    );

    $message = 'Customer account created successfully.';
    if (!empty($prepared_user['notification'])) {
        $message .= ' ' . $prepared_user['notification'];
    }

    wp_send_json_success(
        array(
            'userId'       => (string) $numeric_id,
            'referralLink' => add_query_arg('ref', $numeric_id, home_url('/')),
            'message'      => $message,
        )
    );
}

function tafid_marketplace_handle_partner_signup() {
    tafid_marketplace_verify_ajax_request();

    global $wpdb;

    $partner_type   = sanitize_key(wp_unslash($_POST['partnerType'] ?? ''));
    $provider       = sanitize_text_field(wp_unslash($_POST['provider'] ?? ''));
    $business_name  = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $first_name     = sanitize_text_field(wp_unslash($_POST['firstName'] ?? ''));
    $last_name      = sanitize_text_field(wp_unslash($_POST['lastName'] ?? ''));
    $email          = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone          = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $city           = sanitize_text_field(wp_unslash($_POST['city'] ?? ''));
    $country        = sanitize_text_field(wp_unslash($_POST['country'] ?? ''));
    $company_name   = sanitize_text_field(wp_unslash($_POST['companyName'] ?? ''));
    $vehicle_type   = sanitize_text_field(wp_unslash($_POST['vehicleType'] ?? ''));
    $id_type        = sanitize_text_field(wp_unslash($_POST['idType'] ?? ''));
    $id_number      = sanitize_text_field(wp_unslash($_POST['idNumber'] ?? ''));
    $referral_code  = sanitize_text_field(wp_unslash($_POST['referralCode'] ?? ''));

    if (!$partner_type || !$email || !$phone || !$city || !$country || !$id_type || !$id_number) {
        wp_send_json_error(array('message' => 'Complete every required partner field.'), 400);
    }

    $role_map = array(
        'food_vendor'     => 'tafid_food_vendor',
        'delivery_vendor' => 'tafid_delivery_vendor',
        'market_agent'    => 'tafid_market_agent',
    );

    if (!isset($role_map[$partner_type])) {
        wp_send_json_error(array('message' => 'The selected partner category is invalid.'), 400);
    }

    $display_name = $business_name ?: trim($first_name . ' ' . $last_name);
    $current_user_id = get_current_user_id();
    if ($current_user_id) {
        $provider = get_user_meta($current_user_id, 'tafid_last_auth_provider', true) ?: $provider;
    }

    $prepared_user = tafid_marketplace_enterprise_prepare_profile_user($email, $display_name, $role_map[$partner_type], $provider, $phone);
    if (is_wp_error($prepared_user)) {
        wp_send_json_error(array('message' => $prepared_user->get_error_message()), 500);
    }

    $document = tafid_marketplace_enterprise_store_partner_document($_FILES['governmentId'] ?? array());
    if (is_wp_error($document)) {
        wp_send_json_error(array('message' => $document->get_error_message()), 400);
    }

    $wp_user_id        = (int) $prepared_user['user_id'];
    $email_verified    = $wp_user_id ? (int) get_user_meta($wp_user_id, 'tafid_email_verified', true) : 0;
    $table             = tafid_marketplace_table('partners');
    $existing          = $wpdb->get_row($wpdb->prepare("SELECT id, partner_numeric_id FROM {$table} WHERE email = %s AND partner_type = %s LIMIT 1", $email, $partner_type), ARRAY_A);

    $data = array(
        'wp_user_id'             => $wp_user_id,
        'partner_type'           => $partner_type,
        'provider'               => $provider,
        'business_name'          => $business_name,
        'first_name'             => $first_name,
        'last_name'              => $last_name,
        'email'                  => $email,
        'email_verified'         => $email_verified,
        'phone'                  => $phone,
        'city'                   => $city,
        'country'                => $country,
        'company_name'           => $company_name,
        'vehicle_type'           => $vehicle_type,
        'id_type'                => $id_type,
        'id_number'              => $id_number,
        'document_path'          => $document['path'],
        'document_original_name' => $document['original_name'],
        'document_mime'          => $document['mime'],
        'document_size'          => $document['size'],
        'referral_code'          => $referral_code,
        'status'                 => 'pending_verification',
        'activation_notes'       => '',
    );

    if ($existing) {
        $numeric_id = $existing['partner_numeric_id'];
        $wpdb->update($table, $data, array('id' => (int) $existing['id']));
    } else {
        $numeric_id = tafid_marketplace_generate_unique_numeric_id($table, 'partner_numeric_id', 8);
        $wpdb->insert($table, array_merge(array('partner_numeric_id' => $numeric_id), $data));
    }

    if ((!$existing && !$wpdb->insert_id) || $wpdb->last_error) {
        wp_send_json_error(array('message' => 'Partner application could not be saved.'), 500);
    }

    tafid_marketplace_enterprise_log_event(
        'partner.application.saved',
        'Partner application saved successfully.',
        array(
            'actor_user_id' => $wp_user_id,
            'actor_type'    => $wp_user_id ? 'user' : 'system',
            'entity_type'   => 'partner',
            'entity_id'     => $numeric_id,
            'metadata'      => array('partner_type' => $partner_type),
        )
    );

    $message = 'Partner application submitted successfully.';
    if (!empty($prepared_user['notification'])) {
        $message .= ' ' . $prepared_user['notification'];
    }

    wp_send_json_success(
        array(
            'partnerId'      => (string) $numeric_id,
            'status'         => 'Pending verification',
            'dashboardRoute' => function_exists('tafid_marketplace_page_url_by_slug') ? tafid_marketplace_page_url_by_slug('dashboard', home_url('/dashboard/')) : home_url('/dashboard/'),
            'message'        => $message,
        )
    );
}

function tafid_marketplace_handle_place_order() {
    tafid_marketplace_verify_ajax_request();

    global $wpdb;

    $market_id             = absint($_POST['marketId'] ?? 0);
    $billing_name          = sanitize_text_field(wp_unslash($_POST['billingName'] ?? ''));
    $billing_email         = sanitize_email(wp_unslash($_POST['billingEmail'] ?? ''));
    $billing_phone         = sanitize_text_field(wp_unslash($_POST['billingPhone'] ?? ''));
    $billing_address       = sanitize_text_field(wp_unslash($_POST['billingAddress'] ?? ''));
    $delivery_note         = sanitize_text_field(wp_unslash($_POST['deliveryNote'] ?? ''));
    $payment_method        = sanitize_text_field(wp_unslash($_POST['paymentMethod'] ?? ''));
    $referral_attribution  = sanitize_text_field(wp_unslash($_POST['referralAttribution'] ?? ''));
    $customer_numeric_id   = sanitize_text_field(wp_unslash($_POST['customerId'] ?? ''));
    $user_lat              = isset($_POST['userLat']) ? (float) wp_unslash($_POST['userLat']) : null;
    $user_lng              = isset($_POST['userLng']) ? (float) wp_unslash($_POST['userLng']) : null;
    $raw_cart              = wp_unslash($_POST['cart'] ?? '[]');
    $cart                  = json_decode($raw_cart, true);

    if (!$market_id || !$billing_name || !$billing_email || !$billing_phone || !$billing_address || !$payment_method || !is_array($cart) || empty($cart)) {
        wp_send_json_error(array('message' => 'Checkout requires billing details, a market, a payment option, and cart items.'), 400);
    }

    $market = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, name, lat, lng FROM " . tafid_marketplace_table('markets') . " WHERE id = %d LIMIT 1",
            $market_id
        ),
        ARRAY_A
    );

    if (!$market) {
        wp_send_json_error(array('message' => 'Selected market could not be found.'), 404);
    }

    $products_total = 0;
    foreach ($cart as $item) {
        $quantity = isset($item['quantity']) ? max(1, absint($item['quantity'])) : 1;
        $price    = isset($item['price']) ? absint($item['price']) : 0;
        $products_total += $quantity * $price;
    }

    $settings    = tafid_marketplace_option();
    $delivery_km = 0;
    if (null !== $user_lat && null !== $user_lng) {
        $delivery_km = tafid_marketplace_haversine_km($user_lat, $user_lng, (float) $market['lat'], (float) $market['lng']);
    }
    $delivery_fee = (int) round($delivery_km * (int) $settings['delivery_rate_per_km']);
    $total_amount = $products_total + $delivery_fee;
    $order_number = tafid_marketplace_generate_unique_order_number();
    $payment_provider = in_array($payment_method, array('Card', 'USSD'), true) ? $settings['payment_gateway'] : '';
    $payment_reference = $payment_provider ? tafid_marketplace_enterprise_create_payment_reference($order_number) : '';
    $payment_status = 'pending';
    $current_wp_user_id = get_current_user_id();

    if ('Bank Transfer' === $payment_method) {
        $payment_status = 'awaiting_transfer';
    } elseif (!tafid_marketplace_enterprise_payment_provider_configured($payment_provider, $settings)) {
        wp_send_json_error(array('message' => 'Card or USSD checkout is temporarily unavailable. Please choose bank transfer or try again later.'), 400);
    }

    $wpdb->insert(
        tafid_marketplace_table('orders'),
        array(
            'order_number'           => $order_number,
            'customer_numeric_id'    => $customer_numeric_id ? absint($customer_numeric_id) : null,
            'wp_user_id'             => $current_wp_user_id ? $current_wp_user_id : null,
            'market_id'              => $market_id,
            'billing_name'           => $billing_name,
            'billing_email'          => $billing_email,
            'billing_phone'          => $billing_phone,
            'billing_address'        => $billing_address,
            'delivery_note'          => $delivery_note,
            'payment_method'         => $payment_method,
            'payment_provider'       => $payment_provider,
            'payment_reference'      => $payment_reference,
            'payment_status'         => $payment_status,
            'payment_channel'        => '',
            'gateway_customer_email' => $billing_email,
            'referral_attribution'   => $referral_attribution,
            'products_total'         => $products_total,
            'delivery_km'            => round($delivery_km, 2),
            'delivery_fee'           => $delivery_fee,
            'total_amount'           => $total_amount,
            'cart_payload'           => wp_json_encode($cart),
        )
    );

    if (!$wpdb->insert_id) {
        wp_send_json_error(array('message' => 'Order could not be saved.'), 500);
    }

    tafid_marketplace_enterprise_log_event(
        'order.created',
        'Order created successfully.',
        array(
            'entity_type' => 'order',
            'entity_id'   => $order_number,
            'metadata'    => array('payment_method' => $payment_method, 'market_id' => $market_id),
        )
    );

    $payment_copy = 'Proceed to secure checkout.';
    $checkout_url = '';
    if ('Bank Transfer' === $payment_method) {
        $payment_copy = sprintf(
            'Transfer to %s, account name %s, account number %s.',
            $settings['bank_name'],
            $settings['bank_account_name'],
            $settings['bank_account_number']
        );
    } else {
        $payment = tafid_marketplace_enterprise_initialize_payment(
            array(
                'order_number'      => $order_number,
                'market_id'         => $market_id,
                'payment_reference' => $payment_reference,
                'payment_method'    => $payment_method,
                'total_amount'      => $total_amount,
                'billing_email'     => $billing_email,
                'billing_name'      => $billing_name,
                'phone'             => $billing_phone,
            )
        );

        if (is_wp_error($payment)) {
            $wpdb->update(
                tafid_marketplace_table('orders'),
                array('payment_status' => 'gateway_failed'),
                array('order_number' => $order_number),
                array('%s'),
                array('%d')
            );

            tafid_marketplace_enterprise_log_event(
                'payment.initialize_failed',
                $payment->get_error_message(),
                array(
                    'entity_type' => 'order',
                    'entity_id'   => $order_number,
                    'severity'    => 'error',
                    'metadata'    => array('provider' => $payment_provider),
                )
            );

            wp_send_json_error(array('message' => $payment->get_error_message()), 500);
        }

        $checkout_url = $payment['checkoutUrl'];
        $payment_copy = 'Redirecting to ' . ucfirst($payment['provider']) . ' for secure hosted checkout.';
    }

    wp_send_json_success(
        array(
            'orderNumber'  => (string) $order_number,
            'productsTotal'=> $products_total,
            'deliveryKm'   => round($delivery_km, 2),
            'deliveryFee'  => $delivery_fee,
            'totalAmount'  => $total_amount,
            'paymentCopy'  => $payment_copy,
            'paymentStatus'=> $payment_status,
            'checkoutUrl'  => $checkout_url,
            'createdAt'    => current_time('mysql'),
            'marketName'   => $market['name'],
        )
    );
}

