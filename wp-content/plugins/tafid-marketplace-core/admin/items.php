<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap">
    <h1>Products</h1>
    <p>Manage market products (bulk import, edit pricing, availability).</p>

    <?php if (!empty($_GET['import_error'])): ?>
        <div class="notice notice-error"><p>Import failed. Please check the CSV file and try again.</p></div>
    <?php endif; ?>

    <?php if (!empty($_GET['imported']) || !empty($_GET['updated']) || !empty($_GET['skipped'])): ?>
        <div class="notice notice-success">
            <p>Import results: Inserted: <?php echo intval($_GET['imported'] ?? 0); ?>, Updated: <?php echo intval($_GET['updated'] ?? 0); ?>, Skipped: <?php echo intval($_GET['skipped'] ?? 0); ?>.</p>
        </div>
    <?php endif; ?>

    <h2>Add / Edit Product</h2>
    <form id="tafid-item-form">
        <?php
        global $wpdb;
        $markets_table = tafid_marketplace_table('markets');
        $markets = $wpdb->get_results("SELECT id, slug, name FROM {$markets_table} WHERE is_active = 1 ORDER BY name ASC", ARRAY_A);
        ?>
        <input type="hidden" id="item_id" name="id" value="" />
        <table class="form-table">
            <tr><th><label for="item_market">Market</label></th><td>
                <select id="item_market" name="market_id">
                    <option value="">-- select market --</option>
                    <?php foreach ($markets as $m): ?>
                        <option value="<?php echo intval($m['id']); ?>"><?php echo esc_html($m['name']); ?> (<?php echo esc_html($m['slug']); ?>)</option>
                    <?php endforeach; ?>
                </select>
            </td></tr>
            <tr><th><label for="item_slug">Item slug</label></th><td><input id="item_slug" name="item_slug" class="regular-text" required></td></tr>
            <tr><th><label for="item_name">Name</label></th><td><input id="item_name" name="name" class="regular-text" required></td></tr>
            <tr><th><label for="item_unit">Unit</label></th><td><input id="item_unit" name="unit" class="regular-text"></td></tr>
            <tr><th><label for="item_category">Category</label></th><td><input id="item_category" name="category" class="regular-text"></td></tr>
            <tr><th><label for="item_availability">Availability</label></th><td><input id="item_availability" name="availability" class="regular-text"></td></tr>
            <tr><th><label for="item_image_url">Image URL</label></th><td><input id="item_image_url" name="image_url" class="regular-text"></td></tr>
            <tr><th><label for="item_price">Price</label></th><td><input id="item_price" name="price" type="number" class="regular-text"></td></tr>
            <tr><th><label for="item_is_active">Active</label></th><td><input type="checkbox" id="item_is_active" name="is_active" checked></td></tr>
        </table>
        <p class="submit"><button id="tafid-item-save" class="button button-primary">Save product</button></p>
    </form>

    <h2>Bulk CSV Import</h2>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
        <?php wp_nonce_field('tafid_import_items'); ?>
        <input type="hidden" name="action" value="tafid_import_items" />
        <table class="form-table">
            <tr>
                <th scope="row"><label for="items_csv">CSV file</label></th>
                <td><input type="file" name="items_csv" id="items_csv" accept=".csv" required /></td>
            </tr>
            <tr>
                <th scope="row">CSV format</th>
                <td>
                    <p class="description">Expected headers: <code>market_slug,item_slug,name,unit,category,availability,image_url,price,is_active</code></p>
                </td>
            </tr>
        </table>
        <p class="submit"><button type="submit" class="button button-primary">Upload and import</button></p>
    </form>
    <div id="tafid-items-app" data-market-id=""></div>
</div>
