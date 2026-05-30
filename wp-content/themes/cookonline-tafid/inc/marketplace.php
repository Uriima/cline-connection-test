<?php
if (!defined('ABSPATH')) {
    exit;
}

function cookonline_tafid_market_cpt() {
    register_post_type('cookonline_market', array(
        'labels' => array(
            'name' => __('Markets', 'cookonline-tafid'),
            'singular_name' => __('Market', 'cookonline-tafid'),
            'add_new_item' => __('Add New Market', 'cookonline-tafid'),
            'edit_item' => __('Edit Market', 'cookonline-tafid'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => 'cookonline-admin',
        'supports' => array('title', 'thumbnail'),
        'capability_type' => 'post',
        'menu_icon' => 'dashicons-store',
    ));

    register_post_type('cookonline_product', array(
        'labels' => array(
            'name' => __('Ingredients', 'cookonline-tafid'),
            'singular_name' => __('Ingredient', 'cookonline-tafid'),
            'add_new_item' => __('Add New Ingredient', 'cookonline-tafid'),
            'edit_item' => __('Edit Ingredient', 'cookonline-tafid'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => 'cookonline-admin',
        'supports' => array('title', 'thumbnail'),
        'capability_type' => 'post',
        'menu_icon' => 'dashicons-carrot',
    ));
}
add_action('init', 'cookonline_tafid_market_cpt');

add_action('admin_menu', function () {
    add_menu_page(
        __('CookOnline', 'cookonline-tafid'),
        __('CookOnline', 'cookonline-tafid'),
        'manage_options',
        'cookonline-admin',
        'cookonline_tafid_admin_overview',
        'dashicons-food',
        29
    );

    add_submenu_page(
        'cookonline-admin',
        __('Markets', 'cookonline-tafid'),
        __('Markets', 'cookonline-tafid'),
        'manage_options',
        'edit.php?post_type=cookonline_market'
    );

    add_submenu_page(
        'cookonline-admin',
        __('Ingredients', 'cookonline-tafid'),
        __('Ingredients', 'cookonline-tafid'),
        'manage_options',
        'edit.php?post_type=cookonline_product'
    );

    add_submenu_page(
        'cookonline-admin',
        __('Bulk Import', 'cookonline-tafid'),
        __('Bulk Import', 'cookonline-tafid'),
        'manage_options',
        'cookonline-bulk-import',
        'cookonline_tafid_bulk_import_page'
    );
});

function cookonline_tafid_admin_overview() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'cookonline-tafid'));
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('CookOnline Marketplace', 'cookonline-tafid'); ?></h1>
        <p><?php esc_html_e('Manage local markets, ingredient products, and CSV bulk updates for the Buy Ingredients flow.', 'cookonline-tafid'); ?></p>
        <p>
            <a class="button button-primary" href="<?php echo esc_url(admin_url('edit.php?post_type=cookonline_market')); ?>"><?php esc_html_e('Manage Markets', 'cookonline-tafid'); ?></a>
            <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=cookonline_product')); ?>"><?php esc_html_e('Manage Ingredients', 'cookonline-tafid'); ?></a>
            <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=cookonline-bulk-import')); ?>"><?php esc_html_e('Bulk Import', 'cookonline-tafid'); ?></a>
        </p>
    </div>
    <?php
}

function cookonline_tafid_market_meta_fields() {
    return array(
        'city' => array('label' => __('City / location', 'cookonline-tafid'), 'type' => 'text', 'default' => 'Port Harcourt'),
        'description' => array('label' => __('Short description', 'cookonline-tafid'), 'type' => 'textarea', 'default' => ''),
        'display_order' => array('label' => __('Display order', 'cookonline-tafid'), 'type' => 'number', 'default' => 10),
        'status' => array('label' => __('Market status label', 'cookonline-tafid'), 'type' => 'select', 'default' => 'Open', 'options' => array('Open', 'Closed')),
        'active' => array('label' => __('Active publicly', 'cookonline-tafid'), 'type' => 'select', 'default' => '1', 'options' => array('1' => __('Active', 'cookonline-tafid'), '0' => __('Inactive', 'cookonline-tafid'))),
        'image' => array('label' => __('Image URL (optional)', 'cookonline-tafid'), 'type' => 'url', 'default' => ''),
    );
}

function cookonline_tafid_product_meta_fields() {
    return array(
        'sku' => array('label' => __('SKU / code', 'cookonline-tafid'), 'type' => 'text', 'default' => ''),
        'category' => array('label' => __('Category', 'cookonline-tafid'), 'type' => 'text', 'default' => 'Rice & Grains'),
        'description' => array('label' => __('Product description', 'cookonline-tafid'), 'type' => 'textarea', 'default' => ''),
        'market_id' => array('label' => __('Market', 'cookonline-tafid'), 'type' => 'market', 'default' => ''),
        'city' => array('label' => __('City / location', 'cookonline-tafid'), 'type' => 'text', 'default' => 'Port Harcourt'),
        'unit_size' => array('label' => __('Unit / size', 'cookonline-tafid'), 'type' => 'text', 'default' => ''),
        'price' => array('label' => __('Price', 'cookonline-tafid'), 'type' => 'number', 'default' => ''),
        'sale_price' => array('label' => __('Old price (optional)', 'cookonline-tafid'), 'type' => 'number', 'default' => ''),
        'image' => array('label' => __('Product image URL (optional)', 'cookonline-tafid'), 'type' => 'url', 'default' => ''),
        'tag' => array('label' => __('Promo label (optional)', 'cookonline-tafid'), 'type' => 'text', 'default' => ''),
        'stock_status' => array('label' => __('Availability', 'cookonline-tafid'), 'type' => 'select', 'default' => 'in_stock', 'options' => array('in_stock' => __('In stock', 'cookonline-tafid'), 'out_of_stock' => __('Out of stock', 'cookonline-tafid'))),
        'active' => array('label' => __('Active publicly', 'cookonline-tafid'), 'type' => 'select', 'default' => '1', 'options' => array('1' => __('Active', 'cookonline-tafid'), '0' => __('Inactive', 'cookonline-tafid'))),
        'display_order' => array('label' => __('Display order', 'cookonline-tafid'), 'type' => 'number', 'default' => 10),
    );
}

add_action('add_meta_boxes', function () {
    add_meta_box('cookonline_market_details', __('Market details', 'cookonline-tafid'), 'cookonline_tafid_render_market_metabox', 'cookonline_market', 'normal', 'high');
    add_meta_box('cookonline_product_details', __('Ingredient details', 'cookonline-tafid'), 'cookonline_tafid_render_product_metabox', 'cookonline_product', 'normal', 'high');
});

function cookonline_tafid_render_field($post_id, $key, $field) {
    $value = get_post_meta($post_id, '_cookonline_' . $key, true);
    if ('' === $value && isset($field['default'])) {
        $value = $field['default'];
    }
    $name = 'cookonline_' . $key;
    echo '<p><label for="' . esc_attr($name) . '"><strong>' . esc_html($field['label']) . '</strong></label><br>';
    if ('textarea' === $field['type']) {
        echo '<textarea style="width:100%;min-height:80px" id="' . esc_attr($name) . '" name="' . esc_attr($name) . '">' . esc_textarea($value) . '</textarea>';
    } elseif ('select' === $field['type']) {
        echo '<select id="' . esc_attr($name) . '" name="' . esc_attr($name) . '">';
        foreach ($field['options'] as $option_value => $label) {
            if (is_int($option_value)) {
                $option_value = $label;
            }
            echo '<option value="' . esc_attr($option_value) . '"' . selected((string) $value, (string) $option_value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
    } elseif ('market' === $field['type']) {
        echo '<select id="' . esc_attr($name) . '" name="' . esc_attr($name) . '"><option value="">' . esc_html__('Select market', 'cookonline-tafid') . '</option>';
        foreach (cookonline_tafid_get_market_posts() as $market) {
            echo '<option value="' . esc_attr($market->ID) . '"' . selected((string) $value, (string) $market->ID, false) . '>' . esc_html($market->post_title) . '</option>';
        }
        echo '</select>';
    } else {
        $type = in_array($field['type'], array('text', 'number', 'url'), true) ? $field['type'] : 'text';
        $step = 'number' === $type ? ' step="0.01"' : '';
        echo '<input style="width:100%" type="' . esc_attr($type) . '"' . $step . ' id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">';
    }
    echo '</p>';
}

function cookonline_tafid_render_market_metabox($post) {
    wp_nonce_field('cookonline_market_meta', 'cookonline_market_meta_nonce');
    foreach (cookonline_tafid_market_meta_fields() as $key => $field) {
        cookonline_tafid_render_field($post->ID, $key, $field);
    }
}

function cookonline_tafid_render_product_metabox($post) {
    wp_nonce_field('cookonline_product_meta', 'cookonline_product_meta_nonce');
    foreach (cookonline_tafid_product_meta_fields() as $key => $field) {
        cookonline_tafid_render_field($post->ID, $key, $field);
    }
}

add_action('save_post_cookonline_market', function ($post_id) {
    if (!isset($_POST['cookonline_market_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cookonline_market_meta_nonce'])), 'cookonline_market_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    cookonline_tafid_save_meta_fields($post_id, cookonline_tafid_market_meta_fields());
});

add_action('save_post_cookonline_product', function ($post_id) {
    if (!isset($_POST['cookonline_product_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cookonline_product_meta_nonce'])), 'cookonline_product_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    cookonline_tafid_save_meta_fields($post_id, cookonline_tafid_product_meta_fields());
});

function cookonline_tafid_save_meta_fields($post_id, $fields) {
    foreach ($fields as $key => $field) {
        $request_key = 'cookonline_' . $key;
        $raw = wp_unslash($_POST[$request_key] ?? '');
        if ('number' === $field['type']) {
            $value = is_numeric($raw) ? (string) (float) $raw : '';
        } elseif ('url' === $field['type']) {
            $value = esc_url_raw((string) $raw);
        } elseif ('textarea' === $field['type']) {
            $value = sanitize_textarea_field((string) $raw);
        } else {
            $value = sanitize_text_field((string) $raw);
        }
        update_post_meta($post_id, '_cookonline_' . $key, $value);
    }
}

function cookonline_tafid_get_market_posts() {
    return get_posts(array(
        'post_type' => 'cookonline_market',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'meta_value_num title',
        'meta_key' => '_cookonline_display_order',
        'order' => 'ASC',
    ));
}

function cookonline_tafid_get_market_by_name($name, $city = '') {
    $posts = get_posts(array(
        'post_type' => 'cookonline_market',
        'post_status' => 'publish',
        'title' => sanitize_text_field($name),
        'posts_per_page' => 5,
    ));
    foreach ($posts as $post) {
        $market_city = (string) get_post_meta($post->ID, '_cookonline_city', true);
        if (!$city || strcasecmp($market_city, $city) === 0) {
            return $post;
        }
    }
    return null;
}

function cookonline_tafid_marketplace_payload() {
    $market_posts = cookonline_tafid_get_market_posts();
    $markets = array();

    foreach ($market_posts as $market_post) {
        if ('1' !== (string) get_post_meta($market_post->ID, '_cookonline_active', true)) {
            continue;
        }
        $products = get_posts(array(
            'post_type' => 'cookonline_product',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                array('key' => '_cookonline_market_id', 'value' => (string) $market_post->ID),
                array('key' => '_cookonline_active', 'value' => '1'),
            ),
            'orderby' => 'meta_value_num title',
            'meta_key' => '_cookonline_display_order',
            'order' => 'ASC',
        ));
        $items = array();
        foreach ($products as $product) {
            $stock_status = (string) get_post_meta($product->ID, '_cookonline_stock_status', true);
            $price = (float) get_post_meta($product->ID, '_cookonline_price', true);
            $sale_price = get_post_meta($product->ID, '_cookonline_sale_price', true);
            $image = (string) get_post_meta($product->ID, '_cookonline_image', true);
            $thumb = get_the_post_thumbnail_url($product->ID, 'medium');
            $items[] = array(
                'slug' => sanitize_title(get_post_meta($product->ID, '_cookonline_sku', true) ?: $product->post_name ?: $product->ID),
                'sku' => (string) get_post_meta($product->ID, '_cookonline_sku', true),
                'name' => get_the_title($product),
                'unit' => (string) get_post_meta($product->ID, '_cookonline_unit_size', true),
                'description' => (string) get_post_meta($product->ID, '_cookonline_description', true),
                'price' => $price,
                'oldPrice' => is_numeric($sale_price) ? (float) $sale_price : null,
                'salePrice' => is_numeric($sale_price) ? (float) $sale_price : null,
                'category' => (string) get_post_meta($product->ID, '_cookonline_category', true),
                'image' => $image ?: ($thumb ?: ''),
                'promoLabel' => (string) get_post_meta($product->ID, '_cookonline_tag', true),
                'tag' => (string) get_post_meta($product->ID, '_cookonline_tag', true),
                'availability' => in_array($stock_status, array('in_stock', 'out_of_stock'), true) ? $stock_status : 'in_stock',
                'stockStatus' => in_array($stock_status, array('in_stock', 'out_of_stock'), true) ? $stock_status : 'in_stock',
            );
        }
        $image = (string) get_post_meta($market_post->ID, '_cookonline_image', true);
        $thumb = get_the_post_thumbnail_url($market_post->ID, 'medium');
        $markets[] = array(
            'id' => $market_post->ID,
            'name' => get_the_title($market_post),
            'city' => (string) get_post_meta($market_post->ID, '_cookonline_city', true),
            'country' => 'Nigeria',
            'status' => (string) get_post_meta($market_post->ID, '_cookonline_status', true) ?: 'Open',
            'eta' => (string) get_post_meta($market_post->ID, '_cookonline_status', true) ?: 'Open',
            'specialty' => (string) get_post_meta($market_post->ID, '_cookonline_description', true),
            'image' => $image ?: ($thumb ?: ''),
            'items' => $items,
        );
    }

    return $markets;
}

function cookonline_tafid_seed_marketplace_data() {
    if (get_option('cookonline_tafid_marketplace_seeded_v2')) {
        return;
    }

    cookonline_tafid_market_cpt();

    $seed_markets = array(
        'Market A' => 'Fresh staples, vegetables, and everyday food items.',
        'Market B' => 'Popular dry goods, grains, oils, and seasonings.',
        'Market C' => 'Fresh produce, fish, meat, and soup ingredients.',
    );
    $market_ids = array();
    $order = 10;
    foreach ($seed_markets as $name => $description) {
        $existing = cookonline_tafid_get_market_by_name($name, 'Port Harcourt');
        $market_id = $existing ? $existing->ID : wp_insert_post(array(
            'post_type' => 'cookonline_market',
            'post_status' => 'publish',
            'post_title' => $name,
        ));
        if (!is_wp_error($market_id)) {
            update_post_meta($market_id, '_cookonline_city', 'Port Harcourt');
            update_post_meta($market_id, '_cookonline_description', $description);
            update_post_meta($market_id, '_cookonline_display_order', (string) $order);
            update_post_meta($market_id, '_cookonline_status', 'Open');
            update_post_meta($market_id, '_cookonline_active', '1');
            $market_ids[$name] = (int) $market_id;
            $order += 10;
        }
    }

    $products = cookonline_tafid_seed_products();
    $index = 0;
    foreach ($products as $product) {
        $market_names = array('Market A', 'Market B', 'Market C');
        if (in_array($product['category'], array('Rice & Grains', 'Tubers', 'Tomatoes & Pepper', 'Vegetables'), true)) {
            $market_name = 'Market A';
        } elseif (in_array($product['category'], array('Oils & Seasoning', 'Swallow & Flour', 'Beans & Legumes'), true)) {
            $market_name = 'Market B';
        } else {
            $market_name = 'Market C';
        }
        $market_id = $market_ids[$market_name] ?? ($market_ids[$market_names[$index % 3]] ?? 0);
        if (!$market_id) {
            continue;
        }
        cookonline_tafid_upsert_product_by_sku(array_merge($product, array(
            'city' => 'Port Harcourt',
            'market_id' => $market_id,
            'active' => '1',
            'stock_status' => 'in_stock',
            'display_order' => (string) (($index + 1) * 10),
            'image_url' => '',
        )));
        $index++;
    }

    update_option('cookonline_tafid_marketplace_seeded_v2', '1');
}
add_action('after_switch_theme', 'cookonline_tafid_seed_marketplace_data');
add_action('admin_init', 'cookonline_tafid_seed_marketplace_data');

function cookonline_tafid_seed_products() {
    return array(
        array('sku' => 'PH-LOCAL-RICE-001', 'product_name' => 'Local Rice', 'category' => 'Rice & Grains', 'unit_size' => '1 paint bucket', 'price' => '4500', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-FOREIGN-RICE-001', 'product_name' => 'Foreign Rice', 'category' => 'Rice & Grains', 'unit_size' => '1 paint bucket', 'price' => '6000', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-BEANS-001', 'product_name' => 'Beans', 'category' => 'Beans & Legumes', 'unit_size' => '1 paint bucket', 'price' => '3800', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-YAM-001', 'product_name' => 'Yam', 'category' => 'Tubers', 'unit_size' => '1 tuber', 'price' => '1800', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-SWEET-POTATOES-001', 'product_name' => 'Sweet Potatoes', 'category' => 'Tubers', 'unit_size' => '1 basket', 'price' => '2500', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-IRISH-POTATOES-001', 'product_name' => 'Irish Potatoes', 'category' => 'Tubers', 'unit_size' => '1 basket', 'price' => '3000', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-TOMATO-001', 'product_name' => 'Tomatoes', 'category' => 'Tomatoes & Pepper', 'unit_size' => '1 basket', 'price' => '4000', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-PEPPER-001', 'product_name' => 'Pepper', 'category' => 'Tomatoes & Pepper', 'unit_size' => '1 paint bucket', 'price' => '2500', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-TATASHE-001', 'product_name' => 'Tatashe', 'category' => 'Tomatoes & Pepper', 'unit_size' => '1 paint bucket', 'price' => '3000', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-ONIONS-001', 'product_name' => 'Onions', 'category' => 'Tomatoes & Pepper', 'unit_size' => '1 paint bucket', 'price' => '2800', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-UGWU-001', 'product_name' => 'Ugwu', 'category' => 'Vegetables', 'unit_size' => '1 bunch', 'price' => '500', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-OKRA-001', 'product_name' => 'Okra', 'category' => 'Vegetables', 'unit_size' => '1 bowl', 'price' => '800', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-WATERLEAF-001', 'product_name' => 'Waterleaf', 'category' => 'Vegetables', 'unit_size' => '1 bunch', 'price' => '500', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-SCENT-LEAF-001', 'product_name' => 'Scent Leaf', 'category' => 'Vegetables', 'unit_size' => '1 bunch', 'price' => '400', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-EGUSI-001', 'product_name' => 'Egusi', 'category' => 'Soup Ingredients', 'unit_size' => '1 paint bucket', 'price' => '6500', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-OGBONO-001', 'product_name' => 'Ogbono', 'category' => 'Soup Ingredients', 'unit_size' => '1 cup', 'price' => '2000', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-STOCKFISH-001', 'product_name' => 'Stockfish', 'category' => 'Soup Ingredients', 'unit_size' => '1 piece', 'price' => '3500', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-DRY-FISH-001', 'product_name' => 'Dry Fish', 'category' => 'Soup Ingredients', 'unit_size' => '1 piece', 'price' => '2500', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-CRAYFISH-CUP-001', 'product_name' => 'Crayfish', 'category' => 'Seafood & Proteins', 'unit_size' => '1 cup', 'price' => '1500', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-CRAYFISH-BUCKET-001', 'product_name' => 'Crayfish', 'category' => 'Seafood & Proteins', 'unit_size' => '1 paint bucket', 'price' => '8000', 'sale_price' => '', 'tag' => 'Soup ingredient'),
        array('sku' => 'PH-FRESH-FISH-001', 'product_name' => 'Fresh Fish', 'category' => 'Seafood & Proteins', 'unit_size' => '1 kg', 'price' => '4500', 'sale_price' => '', 'tag' => 'Fresh'),
        array('sku' => 'PH-CHICKEN-001', 'product_name' => 'Chicken', 'category' => 'Seafood & Proteins', 'unit_size' => '1 kg', 'price' => '4000', 'sale_price' => '', 'tag' => 'Protein'),
        array('sku' => 'PH-PALM-OIL-001', 'product_name' => 'Palm Oil', 'category' => 'Oils & Seasoning', 'unit_size' => '1 bottle', 'price' => '1800', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-GROUNDNUT-OIL-001', 'product_name' => 'Groundnut Oil', 'category' => 'Oils & Seasoning', 'unit_size' => '1 bottle', 'price' => '2300', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-MAGGI-001', 'product_name' => 'Maggi Cubes', 'category' => 'Oils & Seasoning', 'unit_size' => '1 pack', 'price' => '900', 'sale_price' => '', 'tag' => 'Seasoning'),
        array('sku' => 'PH-KNORR-001', 'product_name' => 'Knorr Cubes', 'category' => 'Oils & Seasoning', 'unit_size' => '1 pack', 'price' => '950', 'sale_price' => '', 'tag' => 'Seasoning'),
        array('sku' => 'PH-SALT-001', 'product_name' => 'Salt', 'category' => 'Oils & Seasoning', 'unit_size' => '1 pack', 'price' => '500', 'sale_price' => '', 'tag' => 'Seasoning'),
        array('sku' => 'PH-GARRI-001', 'product_name' => 'Garri', 'category' => 'Swallow & Flour', 'unit_size' => '1 paint bucket', 'price' => '2200', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-SEMO-001', 'product_name' => 'Semo', 'category' => 'Swallow & Flour', 'unit_size' => '1 pack', 'price' => '2000', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-POUNDO-YAM-001', 'product_name' => 'Poundo Yam', 'category' => 'Swallow & Flour', 'unit_size' => '1 pack', 'price' => '2800', 'sale_price' => '', 'tag' => 'Staple'),
        array('sku' => 'PH-WHEAT-MEAL-001', 'product_name' => 'Wheat Meal', 'category' => 'Swallow & Flour', 'unit_size' => '1 pack', 'price' => '2500', 'sale_price' => '', 'tag' => 'Staple'),
    );
}

function cookonline_tafid_upsert_product_by_sku($row) {
    $product_name = sanitize_text_field($row['product_name'] ?? '');
    if (!$product_name) {
        return new WP_Error('missing_name', __('Missing product name.', 'cookonline-tafid'));
    }

    $market_id = absint($row['market_id'] ?? 0);
    $sku = sanitize_text_field($row['sku'] ?? '');
    if (!$sku) {
        $sku = sanitize_title($product_name . '-' . $market_id);
    }

    $existing = get_posts(array(
        'post_type' => 'cookonline_product',
        'post_status' => 'any',
        'meta_query' => array(
            array('key' => '_cookonline_sku', 'value' => $sku),
        ),
        'posts_per_page' => 1,
    ));

    if (!$existing && $market_id) {
        $existing = get_posts(array(
            'post_type' => 'cookonline_product',
            'post_status' => 'any',
            'title' => $product_name,
            'meta_query' => array(
                array('key' => '_cookonline_market_id', 'value' => (string) $market_id),
            ),
            'posts_per_page' => 1,
        ));
    }

    $post_data = array(
        'post_type' => 'cookonline_product',
        'post_status' => 'publish',
        'post_title' => $product_name,
    );

    if ($existing) {
        $post_data['ID'] = $existing[0]->ID;
        $product_id = wp_update_post($post_data, true);
        $action = 'updated';
    } else {
        $product_id = wp_insert_post($post_data, true);
        $action = 'created';
    }
    if (is_wp_error($product_id)) {
        return $product_id;
    }

    $availability = $row['availability'] ?? ($row['stock_status'] ?? 'in_stock');
    $old_price = $row['old_price'] ?? ($row['sale_price'] ?? '');
    $promo_label = $row['promo_label'] ?? ($row['tag'] ?? '');
    $location = $row['location'] ?? ($row['city'] ?? 'Port Harcourt');
    $unit = $row['unit'] ?? ($row['unit_size'] ?? '');

    $meta = array(
        'sku' => $sku,
        'category' => sanitize_text_field($row['category'] ?? ''),
        'description' => sanitize_textarea_field($row['description'] ?? ''),
        'market_id' => (string) $market_id,
        'city' => sanitize_text_field($location),
        'unit_size' => sanitize_text_field($unit),
        'price' => is_numeric($row['price'] ?? '') ? (string) (float) $row['price'] : '0',
        'sale_price' => is_numeric($old_price) ? (string) (float) $old_price : '',
        'image' => esc_url_raw($row['image_url'] ?? ($row['image'] ?? '')),
        'tag' => sanitize_text_field($promo_label),
        'stock_status' => in_array($availability, array('in_stock', 'out_of_stock'), true) ? $availability : 'in_stock',
        'active' => in_array((string) ($row['active'] ?? '1'), array('1', '0'), true) ? (string) $row['active'] : '1',
        'display_order' => is_numeric($row['display_order'] ?? '') ? (string) (int) $row['display_order'] : '10',
    );
    foreach ($meta as $key => $value) {
        update_post_meta($product_id, '_cookonline_' . $key, $value);
    }
    return array('id' => $product_id, 'action' => $action);
}

function cookonline_tafid_csv_columns() {
    return array('product_name', 'description', 'category', 'location', 'market', 'unit', 'price', 'old_price', 'promo_label', 'availability', 'image_url', 'active');
}

function cookonline_tafid_csv_template_rows() {
    return array(
        array('Basket Tomatoes', 'Firm red tomatoes for stew and jollof rice.', 'Vegetables', 'Port Harcourt', 'Market A', 'per basket', '4000', '4500', 'Fresh Market Picks', 'in_stock', '', '1'),
        array('Fresh Pepper', 'Hot pepper for soups, stews, and sauces.', 'Vegetables', 'Port Harcourt', 'Market A', 'per paint bucket', '2500', '', 'Local Staples', 'in_stock', '', '1'),
        array('Local Rice', 'Everyday Nigerian rice for family meals.', 'Grains & Rice', 'Port Harcourt', 'Market B', 'per paint bucket', '4500', '5000', 'Best Value', 'in_stock', '', '1'),
        array('Dried Crayfish', 'Aromatic crayfish for soups and stews.', 'Meat & Fish', 'Port Harcourt', 'Market C', 'per cup', '1500', '', 'Soup ingredient', 'in_stock', '', '1'),
    );
}

function cookonline_tafid_legacy_csv_columns() {
    return array('sku', 'product_name', 'category', 'city', 'market_name', 'unit_size', 'price', 'sale_price', 'stock_status', 'active', 'display_order', 'image_url', 'tag');
}

add_action('admin_post_cookonline_download_product_csv_template', function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to download this template.', 'cookonline-tafid'));
    }
    check_admin_referer('cookonline_download_product_csv_template');
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="cookonline-ingredient-import-template.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, cookonline_tafid_csv_columns());
    foreach (cookonline_tafid_csv_template_rows() as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
});

function cookonline_tafid_bulk_import_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'cookonline-tafid'));
    }

    $messages = array();
    $preview = null;
    $preview_key = sanitize_key($_POST['cookonline_preview_key'] ?? '');

    if (isset($_POST['cookonline_apply_import'])) {
        check_admin_referer('cookonline_apply_import');
        $rows = get_transient('cookonline_import_' . get_current_user_id() . '_' . $preview_key);
        if (is_array($rows)) {
            $report = cookonline_tafid_apply_import_rows($rows);
            $messages = array_merge($messages, $report);
            delete_transient('cookonline_import_' . get_current_user_id() . '_' . $preview_key);
        } else {
            $messages[] = array('type' => 'error', 'text' => __('Preview expired. Upload the CSV again.', 'cookonline-tafid'));
        }
    } elseif (isset($_POST['cookonline_preview_import'])) {
        check_admin_referer('cookonline_preview_import');
        $preview = cookonline_tafid_parse_import_upload();
        if (is_wp_error($preview)) {
            $messages[] = array('type' => 'error', 'text' => $preview->get_error_message());
            $preview = null;
        } else {
            $preview_key = wp_generate_password(12, false, false);
            set_transient('cookonline_import_' . get_current_user_id() . '_' . $preview_key, $preview['rows'], HOUR_IN_SECONDS);
        }
    }

    $download_url = wp_nonce_url(admin_url('admin-post.php?action=cookonline_download_product_csv_template'), 'cookonline_download_product_csv_template');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('CookOnline Bulk Import', 'cookonline-tafid'); ?></h1>
        <p><?php esc_html_e('Download the CSV template, upload edited rows, preview them, then apply creates or updates by product name and market.', 'cookonline-tafid'); ?></p>
        <p><a class="button button-primary" href="<?php echo esc_url($download_url); ?>"><?php esc_html_e('Download CSV template', 'cookonline-tafid'); ?></a></p>
        <?php foreach ($messages as $message) : ?>
            <div class="notice notice-<?php echo 'error' === $message['type'] ? 'error' : 'success'; ?> is-dismissible"><p><?php echo esc_html($message['text']); ?></p></div>
        <?php endforeach; ?>
        <form method="post" enctype="multipart/form-data">
            <?php wp_nonce_field('cookonline_preview_import'); ?>
            <table class="form-table" role="presentation"><tr>
                <th scope="row"><label for="cookonline_csv_file"><?php esc_html_e('CSV file', 'cookonline-tafid'); ?></label></th>
                <td><input type="file" id="cookonline_csv_file" name="cookonline_csv_file" accept=".csv,text/csv" required></td>
            </tr></table>
            <?php submit_button(__('Preview import', 'cookonline-tafid'), 'primary', 'cookonline_preview_import'); ?>
        </form>
        <?php if ($preview) : ?>
            <h2><?php esc_html_e('Preview', 'cookonline-tafid'); ?></h2>
            <table class="widefat striped"><thead><tr><th><?php esc_html_e('Row', 'cookonline-tafid'); ?></th><th><?php esc_html_e('Product', 'cookonline-tafid'); ?></th><th><?php esc_html_e('Category', 'cookonline-tafid'); ?></th><th><?php esc_html_e('Market', 'cookonline-tafid'); ?></th><th><?php esc_html_e('Status', 'cookonline-tafid'); ?></th></tr></thead><tbody>
                <?php foreach ($preview['rows'] as $row) : ?>
                    <tr><td><?php echo esc_html($row['row_number']); ?></td><td><?php echo esc_html($row['product_name']); ?></td><td><?php echo esc_html($row['category'] ?? ''); ?></td><td><?php echo esc_html($row['market'] ?? ($row['market_name'] ?? '')); ?></td><td><?php echo esc_html($row['valid'] ? __('Ready', 'cookonline-tafid') : implode('; ', $row['errors'])); ?></td></tr>
                <?php endforeach; ?>
            </tbody></table>
            <form method="post">
                <?php wp_nonce_field('cookonline_apply_import'); ?>
                <input type="hidden" name="cookonline_preview_key" value="<?php echo esc_attr($preview_key); ?>">
                <?php submit_button(__('Apply import', 'cookonline-tafid'), 'primary', 'cookonline_apply_import', false, $preview['valid_count'] ? array() : array('disabled' => 'disabled')); ?>
            </form>
        <?php endif; ?>
    </div>
    <?php
}

function cookonline_tafid_parse_import_upload() {
    if (empty($_FILES['cookonline_csv_file']['tmp_name'])) {
        return new WP_Error('missing_file', __('Please upload a CSV file.', 'cookonline-tafid'));
    }
    $file = $_FILES['cookonline_csv_file'];
    $name = sanitize_file_name($file['name'] ?? '');
    $tmp_name = (string) ($file['tmp_name'] ?? '');
    $filetype = wp_check_filetype_and_ext($tmp_name, $name, array('csv' => 'text/csv'));
    $is_csv_extension = '.csv' === strtolower(substr($name, -4));
    $is_csv_type = !empty($filetype['ext']) && 'csv' === $filetype['ext'];
    if (!$is_csv_extension || (!$is_csv_type && !in_array((string) ($file['type'] ?? ''), array('text/csv', 'application/csv', 'application/vnd.ms-excel', 'text/plain'), true))) {
        return new WP_Error('invalid_type', __('Only CSV files are allowed.', 'cookonline-tafid'));
    }
    $handle = fopen($tmp_name, 'r');
    if (!$handle) {
        return new WP_Error('open_failed', __('Could not read the uploaded CSV.', 'cookonline-tafid'));
    }
    $header = fgetcsv($handle);
    $expected = cookonline_tafid_csv_columns();
    $legacy = cookonline_tafid_legacy_csv_columns();
    $header = $header ? array_map('trim', $header) : array();
    if (!$header || ($header !== $expected && $header !== $legacy)) {
        fclose($handle);
        return new WP_Error('bad_header', __('CSV columns do not match the template.', 'cookonline-tafid'));
    }
    $expected = $header;
    $rows = array();
    $row_number = 1;
    while (($values = fgetcsv($handle)) !== false) {
        $row_number++;
        $values = array_pad($values, count($expected), '');
        $row = array_combine($expected, array_slice($values, 0, count($expected)));
        $rows[] = cookonline_tafid_validate_import_row($row, $row_number);
    }
    fclose($handle);
    return array('rows' => $rows, 'valid_count' => count(array_filter($rows, function ($row) { return $row['valid']; })));
}

function cookonline_tafid_validate_import_row($row, $row_number) {
    $clean = array('row_number' => $row_number, 'errors' => array());
    foreach (array_keys($row) as $column) {
        $clean[$column] = 'image_url' === $column ? esc_url_raw($row[$column] ?? '') : sanitize_text_field($row[$column] ?? '');
    }

    if (isset($clean['city']) || isset($clean['market_name'])) {
        $clean['location'] = sanitize_text_field($clean['city'] ?? '');
        $clean['market'] = sanitize_text_field($clean['market_name'] ?? '');
        $clean['unit'] = sanitize_text_field($clean['unit_size'] ?? '');
        $clean['old_price'] = sanitize_text_field($clean['sale_price'] ?? '');
        $clean['promo_label'] = sanitize_text_field($clean['tag'] ?? '');
        $clean['availability'] = sanitize_text_field($clean['stock_status'] ?? 'in_stock');
    }

    foreach (array('product_name', 'description', 'category', 'location', 'market', 'unit', 'price', 'availability', 'active') as $required) {
        if ('' === ($clean[$required] ?? '')) {
            $clean['errors'][] = sprintf(__('Missing %s', 'cookonline-tafid'), $required);
        }
    }
    if ('' !== ($clean['price'] ?? '') && !is_numeric($clean['price'])) {
        $clean['errors'][] = __('Price must be numeric.', 'cookonline-tafid');
    }
    if ('' !== ($clean['old_price'] ?? '') && !is_numeric($clean['old_price'])) {
        $clean['errors'][] = __('Old price must be numeric.', 'cookonline-tafid');
    }
    if (!in_array(($clean['availability'] ?? ''), array('in_stock', 'out_of_stock'), true)) {
        $clean['errors'][] = __('Availability must be in_stock or out_of_stock.', 'cookonline-tafid');
    }
    if (!in_array((string) ($clean['active'] ?? ''), array('1', '0'), true)) {
        $clean['errors'][] = __('Active must be 1 or 0.', 'cookonline-tafid');
    }
    $market = cookonline_tafid_get_market_by_name($clean['market'] ?? '', $clean['location'] ?? '');
    if (!$market) {
        $clean['errors'][] = __('Market does not exist for this location.', 'cookonline-tafid');
    } else {
        $clean['market_id'] = $market->ID;
    }
    $clean['valid'] = empty($clean['errors']);
    return $clean;
}

function cookonline_tafid_apply_import_rows($rows) {
    $messages = array();
    foreach ($rows as $row) {
        if (empty($row['valid'])) {
            $messages[] = array('type' => 'error', 'text' => sprintf(__('Row %d skipped: %s', 'cookonline-tafid'), $row['row_number'], implode('; ', $row['errors'])));
            continue;
        }
        $result = cookonline_tafid_upsert_product_by_sku($row);
        if (is_wp_error($result)) {
            $messages[] = array('type' => 'error', 'text' => sprintf(__('Row %d failed: %s', 'cookonline-tafid'), $row['row_number'], $result->get_error_message()));
        } else {
            $messages[] = array('type' => 'success', 'text' => sprintf(__('Row %d %s product #%d.', 'cookonline-tafid'), $row['row_number'], $result['action'], $result['id']));
        }
    }
    return $messages;
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('cookonline_tafid_coming_soon_media', array(
        'title' => __('CookOnline Coming Soon Media', 'cookonline-tafid'),
        'description' => __('Shared Lagos and Abuja coming-soon banner media.', 'cookonline-tafid'),
        'priority' => 36,
    ));
    $wp_customize->add_setting('cookonline_tafid_coming_soon_media_type', array(
        'default' => 'none',
        'sanitize_callback' => function ($value) {
            $value = sanitize_text_field((string) $value);
            return in_array($value, array('none', 'image', 'video'), true) ? $value : 'none';
        },
    ));
    $wp_customize->add_control('cookonline_tafid_coming_soon_media_type', array(
        'section' => 'cookonline_tafid_coming_soon_media',
        'label' => __('Coming Soon media type', 'cookonline-tafid'),
        'type' => 'select',
        'choices' => array('none' => __('None', 'cookonline-tafid'), 'image' => __('Image', 'cookonline-tafid'), 'video' => __('Video URL', 'cookonline-tafid')),
    ));
    $wp_customize->add_setting('cookonline_tafid_coming_soon_banner_image', array('default' => '', 'sanitize_callback' => 'absint'));
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'cookonline_tafid_coming_soon_banner_image', array(
        'section' => 'cookonline_tafid_coming_soon_media',
        'label' => __('Coming Soon banner image', 'cookonline-tafid'),
        'mime_type' => 'image',
    )));
    $wp_customize->add_setting('cookonline_tafid_coming_soon_video_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('cookonline_tafid_coming_soon_video_url', array(
        'section' => 'cookonline_tafid_coming_soon_media',
        'label' => __('Coming Soon banner video URL', 'cookonline-tafid'),
        'type' => 'url',
    ));


    foreach (array('lagos' => __('Lagos', 'cookonline-tafid'), 'abuja' => __('Abuja', 'cookonline-tafid')) as $city_key => $city_label) {
        $wp_customize->add_setting('cookonline_tafid_coming_soon_' . $city_key . '_media_type', array(
            'default' => 'none',
            'sanitize_callback' => function ($value) {
                $value = sanitize_text_field((string) $value);
                return in_array($value, array('none', 'image', 'video'), true) ? $value : 'none';
            },
        ));
        $wp_customize->add_control('cookonline_tafid_coming_soon_' . $city_key . '_media_type', array(
            'section' => 'cookonline_tafid_coming_soon_media',
            'label' => sprintf(__('%s media type', 'cookonline-tafid'), $city_label),
            'type' => 'select',
            'choices' => array('none' => __('Use shared/fallback', 'cookonline-tafid'), 'image' => __('Image', 'cookonline-tafid'), 'video' => __('Video URL', 'cookonline-tafid')),
        ));
        $wp_customize->add_setting('cookonline_tafid_coming_soon_' . $city_key . '_image', array('default' => '', 'sanitize_callback' => 'absint'));
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'cookonline_tafid_coming_soon_' . $city_key . '_image', array(
            'section' => 'cookonline_tafid_coming_soon_media',
            'label' => sprintf(__('%s banner image', 'cookonline-tafid'), $city_label),
            'mime_type' => 'image',
        )));
        $wp_customize->add_setting('cookonline_tafid_coming_soon_' . $city_key . '_video_url', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
        $wp_customize->add_control('cookonline_tafid_coming_soon_' . $city_key . '_video_url', array(
            'section' => 'cookonline_tafid_coming_soon_media',
            'label' => sprintf(__('%s banner video URL', 'cookonline-tafid'), $city_label),
            'type' => 'url',
        ));
    }
});

function cookonline_tafid_coming_soon_media_payload() {
    $type = get_theme_mod('cookonline_tafid_coming_soon_media_type', 'none');
    $image = get_theme_mod('cookonline_tafid_coming_soon_banner_image');
    $image_url = $image ? wp_get_attachment_image_url((int) $image, 'large') : '';
    $shared = array(
        'type' => in_array($type, array('none', 'image', 'video'), true) ? $type : 'none',
        'image' => $image_url ?: '',
        'video' => esc_url_raw((string) get_theme_mod('cookonline_tafid_coming_soon_video_url', '')),
    );

    $cities = array();
    foreach (array('lagos', 'abuja') as $city_key) {
        $city_type = get_theme_mod('cookonline_tafid_coming_soon_' . $city_key . '_media_type', 'none');
        $city_image = get_theme_mod('cookonline_tafid_coming_soon_' . $city_key . '_image');
        $city_image_url = $city_image ? wp_get_attachment_image_url((int) $city_image, 'large') : '';
        $cities[$city_key] = array(
            'type' => in_array($city_type, array('none', 'image', 'video'), true) ? $city_type : 'none',
            'image' => $city_image_url ?: '',
            'video' => esc_url_raw((string) get_theme_mod('cookonline_tafid_coming_soon_' . $city_key . '_video_url', '')),
        );
    }

    $shared['cities'] = $cities;
    return $shared;
}
