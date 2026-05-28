<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!defined('TAFID_MARKETPLACE_ENTERPRISE_SCHEMA_VERSION')) {
    define('TAFID_MARKETPLACE_ENTERPRISE_SCHEMA_VERSION', '2.1.0');
}

if (!defined('TAFID_MARKETPLACE_AUDIT_OPTION_KEY')) {
    define('TAFID_MARKETPLACE_AUDIT_OPTION_KEY', 'tafid_marketplace_enterprise_schema_version');
}

function tafid_marketplace_enterprise_defaults() {
    return array(
        'payment_gateway'          => 'paystack',
        'payment_currency'         => 'NGN',
        'paystack_public_key'      => '',
        'paystack_secret_key'      => '',
        'flutterwave_public_key'   => '',
        'flutterwave_secret_key'   => '',
        'flutterwave_webhook_hash' => '',
        'google_client_id'         => '',
        'google_client_secret'     => '',
        'facebook_client_id'       => '',
        'facebook_client_secret'   => '',
        'bank_name'                => 'Tafid Settlement Bank',
        'bank_account_name'        => 'Tafid Marketplace',
        'bank_account_number'      => '3021456678',
    );
}

function tafid_marketplace_enterprise_activate() {
    tafid_marketplace_enterprise_sync_roles();
    tafid_marketplace_enterprise_upgrade_schema();
    tafid_marketplace_enterprise_ensure_private_upload_dir();
    update_option(TAFID_MARKETPLACE_AUDIT_OPTION_KEY, TAFID_MARKETPLACE_ENTERPRISE_SCHEMA_VERSION);
}

function tafid_marketplace_enterprise_maybe_upgrade() {
    $stored_version = get_option(TAFID_MARKETPLACE_AUDIT_OPTION_KEY, '');

    if ($stored_version === TAFID_MARKETPLACE_ENTERPRISE_SCHEMA_VERSION) {
        tafid_marketplace_enterprise_sync_roles();
        return;
    }

    tafid_marketplace_enterprise_activate();
}

function tafid_marketplace_enterprise_sync_roles() {
    $roles = array(
        'tafid_customer' => array(
            'label' => 'Tafid Customer',
            'caps'  => array(
                'read'                => true,
                'tafid_access_portal' => true,
            ),
        ),
        'tafid_food_vendor' => array(
            'label' => 'Tafid Food Vendor',
            'caps'  => array(
                'read'                => true,
                'tafid_access_portal' => true,
            ),
        ),
        'tafid_delivery_vendor' => array(
            'label' => 'Tafid Delivery Vendor',
            'caps'  => array(
                'read'                => true,
                'tafid_access_portal' => true,
            ),
        ),
        'tafid_market_agent' => array(
            'label' => 'Tafid Market Agent',
            'caps'  => array(
                'read'                => true,
                'tafid_access_portal' => true,
            ),
        ),
        'tafid_ops_manager' => array(
            'label' => 'Tafid Operations Manager',
            'caps'  => array(
                'read'                        => true,
                'tafid_access_portal'         => true,
                'tafid_manage_marketplace'    => true,
                'tafid_review_partners'       => true,
                'tafid_manage_orders'         => true,
                'tafid_view_audit_logs'       => true,
                'tafid_view_marketplace_data' => true,
            ),
        ),
    );

    foreach ($roles as $role_key => $role_definition) {
        add_role($role_key, $role_definition['label'], $role_definition['caps']);

        $role = get_role($role_key);
        if (!$role) {
            continue;
        }

        foreach ($role_definition['caps'] as $capability => $enabled) {
            if ($enabled) {
                $role->add_cap($capability);
            }
        }
    }

    $administrator = get_role('administrator');
    if ($administrator) {
        foreach (array('tafid_access_portal', 'tafid_manage_marketplace', 'tafid_review_partners', 'tafid_manage_orders', 'tafid_view_audit_logs', 'tafid_view_marketplace_data') as $capability) {
            $administrator->add_cap($capability);
        }
    }
}

function tafid_marketplace_enterprise_upgrade_schema() {
    global $wpdb;

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();
    $audit_table     = tafid_marketplace_table('audit_logs');
    $support_table   = tafid_marketplace_table('support_requests');

    $audit_sql = "
    CREATE TABLE {$audit_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        actor_user_id bigint(20) unsigned DEFAULT NULL,
        actor_type varchar(50) NOT NULL DEFAULT 'system',
        event_key varchar(191) NOT NULL,
        entity_type varchar(50) NOT NULL DEFAULT '',
        entity_id varchar(191) NOT NULL DEFAULT '',
        severity varchar(20) NOT NULL DEFAULT 'info',
        message text NOT NULL,
        metadata longtext NULL,
        ip_address varchar(100) NOT NULL DEFAULT '',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY event_key (event_key),
        KEY entity_type (entity_type),
        KEY actor_user_id (actor_user_id),
        KEY created_at (created_at)
    ) {$charset_collate};
    ";

    dbDelta($audit_sql);

    $support_sql = "
    CREATE TABLE {$support_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        request_number bigint(20) unsigned NOT NULL,
        wp_user_id bigint(20) unsigned DEFAULT NULL,
        customer_numeric_id bigint(20) unsigned DEFAULT NULL,
        partner_numeric_id bigint(20) unsigned DEFAULT NULL,
        requester_name varchar(191) NOT NULL,
        requester_email varchar(191) NOT NULL DEFAULT '',
        requester_phone varchar(50) NOT NULL DEFAULT '',
        request_type varchar(50) NOT NULL DEFAULT 'general',
        subject varchar(191) NOT NULL,
        message text NOT NULL,
        status varchar(50) NOT NULL DEFAULT 'open',
        source varchar(50) NOT NULL DEFAULT 'web',
        admin_notes text NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY request_number (request_number),
        KEY wp_user_id (wp_user_id),
        KEY customer_numeric_id (customer_numeric_id),
        KEY partner_numeric_id (partner_numeric_id),
        KEY status (status),
        KEY created_at (created_at)
    ) {$charset_collate};
    ";

    dbDelta($support_sql);

    tafid_marketplace_enterprise_maybe_add_columns(
        tafid_marketplace_table('customers'),
        array(
            'wp_user_id'            => "bigint(20) unsigned DEFAULT NULL AFTER user_numeric_id",
            'auth_provider_user_id' => "varchar(191) NOT NULL DEFAULT '' AFTER provider",
            'email_verified'        => "tinyint(1) NOT NULL DEFAULT 0 AFTER email",
            'last_login_at'         => "datetime DEFAULT NULL AFTER created_at",
        )
    );

    tafid_marketplace_enterprise_maybe_add_columns(
        tafid_marketplace_table('partners'),
        array(
            'wp_user_id'             => "bigint(20) unsigned DEFAULT NULL AFTER partner_numeric_id",
            'document_path'          => "varchar(255) NOT NULL DEFAULT '' AFTER id_number",
            'document_original_name' => "varchar(255) NOT NULL DEFAULT '' AFTER document_path",
            'document_mime'          => "varchar(120) NOT NULL DEFAULT '' AFTER document_original_name",
            'document_size'          => "bigint(20) unsigned NOT NULL DEFAULT 0 AFTER document_mime",
            'email_verified'         => "tinyint(1) NOT NULL DEFAULT 0 AFTER email",
            'activation_notes'       => "text NULL AFTER status",
        )
    );

    tafid_marketplace_enterprise_maybe_add_columns(
        tafid_marketplace_table('orders'),
        array(
            'wp_user_id'             => "bigint(20) unsigned DEFAULT NULL AFTER customer_numeric_id",
            'billing_name'           => "varchar(191) NOT NULL DEFAULT '' AFTER market_id",
            'billing_email'          => "varchar(191) NOT NULL DEFAULT '' AFTER billing_name",
            'billing_phone'          => "varchar(50) NOT NULL DEFAULT '' AFTER billing_email",
            'payment_provider'       => "varchar(50) NOT NULL DEFAULT '' AFTER payment_method",
            'payment_reference'      => "varchar(191) NOT NULL DEFAULT '' AFTER payment_provider",
            'payment_status'         => "varchar(50) NOT NULL DEFAULT 'pending' AFTER payment_reference",
            'payment_channel'        => "varchar(50) NOT NULL DEFAULT '' AFTER payment_status",
            'gateway_customer_email' => "varchar(191) NOT NULL DEFAULT '' AFTER payment_channel",
            'gateway_response'       => "longtext NULL AFTER gateway_customer_email",
            'paid_at'                => "datetime DEFAULT NULL AFTER gateway_response",
        )
    );
}

function tafid_marketplace_enterprise_maybe_add_columns($table, $columns) {
    global $wpdb;

    foreach ($columns as $column_name => $definition) {
        $exists = $wpdb->get_var($wpdb->prepare("SHOW COLUMNS FROM {$table} LIKE %s", $column_name));
        if ($exists) {
            continue;
        }

        $wpdb->query("ALTER TABLE {$table} ADD COLUMN {$column_name} {$definition}");
    }
}

function tafid_marketplace_enterprise_private_upload_dir() {
    $upload_dir = wp_upload_dir();

    return trailingslashit($upload_dir['basedir']) . 'tafid-marketplace-private';
}

function tafid_marketplace_enterprise_ensure_private_upload_dir() {
    $directory = tafid_marketplace_enterprise_private_upload_dir();

    if (!wp_mkdir_p($directory)) {
        return false;
    }

    $index_file = trailingslashit($directory) . 'index.php';
    if (!file_exists($index_file)) {
        file_put_contents($index_file, "<?php\n// Silence is golden.\n");
    }

    $htaccess = trailingslashit($directory) . '.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents($htaccess, "Deny from all\n");
    }

    $web_config = trailingslashit($directory) . 'web.config';
    if (!file_exists($web_config)) {
        file_put_contents($web_config, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration>\n  <system.webServer>\n    <authorization>\n      <remove users=\"*\" roles=\"\" verbs=\"\" />\n      <add accessType=\"Deny\" users=\"*\" />\n    </authorization>\n  </system.webServer>\n</configuration>\n");
    }

    return true;
}

function tafid_marketplace_enterprise_log_event($event_key, $message, $args = array()) {
    global $wpdb;

    $defaults = array(
        'actor_user_id' => get_current_user_id() ?: null,
        'actor_type'    => get_current_user_id() ? 'user' : 'system',
        'entity_type'   => '',
        'entity_id'     => '',
        'severity'      => 'info',
        'metadata'      => array(),
        'ip_address'    => isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '',
    );

    $payload = wp_parse_args($args, $defaults);

    $wpdb->insert(
        tafid_marketplace_table('audit_logs'),
        array(
            'actor_user_id' => $payload['actor_user_id'],
            'actor_type'    => $payload['actor_type'],
            'event_key'     => sanitize_key(str_replace('.', '_', $event_key)),
            'entity_type'   => sanitize_key($payload['entity_type']),
            'entity_id'     => sanitize_text_field((string) $payload['entity_id']),
            'severity'      => sanitize_key($payload['severity']),
            'message'       => wp_strip_all_tags($message),
            'metadata'      => !empty($payload['metadata']) ? wp_json_encode($payload['metadata']) : null,
            'ip_address'    => $payload['ip_address'],
        ),
        array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );
}

function tafid_marketplace_enterprise_recent_audit_logs($limit = 50) {
    global $wpdb;

    return $wpdb->get_results(
        $wpdb->prepare('SELECT * FROM ' . tafid_marketplace_table('audit_logs') . ' ORDER BY created_at DESC LIMIT %d', max(1, absint($limit))),
        ARRAY_A
    );
}

function tafid_marketplace_enterprise_recent_support_requests($limit = 50) {
    global $wpdb;

    return $wpdb->get_results(
        $wpdb->prepare('SELECT * FROM ' . tafid_marketplace_table('support_requests') . ' ORDER BY created_at DESC LIMIT %d', max(1, absint($limit))),
        ARRAY_A
    );
}

function tafid_marketplace_enterprise_sanitize_settings($input, $defaults) {
    $enterprise_defaults = tafid_marketplace_enterprise_defaults();
    $allowed_gateways    = array('none', 'paystack', 'flutterwave');
    $gateway             = isset($input['payment_gateway']) ? sanitize_key($input['payment_gateway']) : $enterprise_defaults['payment_gateway'];
    $currency            = isset($input['payment_currency']) ? strtoupper(substr(sanitize_text_field($input['payment_currency']), 0, 3)) : $enterprise_defaults['payment_currency'];

    if (!in_array($gateway, $allowed_gateways, true)) {
        $gateway = $enterprise_defaults['payment_gateway'];
    }

    $defaults['payment_gateway']          = $gateway;
    $defaults['payment_currency']         = $currency ?: $enterprise_defaults['payment_currency'];
    $defaults['paystack_public_key']      = isset($input['paystack_public_key']) ? sanitize_text_field($input['paystack_public_key']) : '';
    $defaults['paystack_secret_key']      = isset($input['paystack_secret_key']) ? sanitize_text_field($input['paystack_secret_key']) : '';
    $defaults['flutterwave_public_key']   = isset($input['flutterwave_public_key']) ? sanitize_text_field($input['flutterwave_public_key']) : '';
    $defaults['flutterwave_secret_key']   = isset($input['flutterwave_secret_key']) ? sanitize_text_field($input['flutterwave_secret_key']) : '';
    $defaults['flutterwave_webhook_hash'] = isset($input['flutterwave_webhook_hash']) ? sanitize_text_field($input['flutterwave_webhook_hash']) : '';
    $defaults['google_client_id']         = isset($input['google_client_id']) ? sanitize_text_field($input['google_client_id']) : '';
    $defaults['google_client_secret']     = isset($input['google_client_secret']) ? sanitize_text_field($input['google_client_secret']) : '';
    $defaults['facebook_client_id']       = isset($input['facebook_client_id']) ? sanitize_text_field($input['facebook_client_id']) : '';
    $defaults['facebook_client_secret']   = isset($input['facebook_client_secret']) ? sanitize_text_field($input['facebook_client_secret']) : '';
    $defaults['bank_name']                = isset($input['bank_name']) ? sanitize_text_field($input['bank_name']) : $enterprise_defaults['bank_name'];
    $defaults['bank_account_name']        = isset($input['bank_account_name']) ? sanitize_text_field($input['bank_account_name']) : $enterprise_defaults['bank_account_name'];
    $defaults['bank_account_number']      = isset($input['bank_account_number']) ? preg_replace('/[^0-9]/', '', (string) $input['bank_account_number']) : $enterprise_defaults['bank_account_number'];

    return $defaults;
}

function tafid_marketplace_enterprise_render_settings_rows($settings) {
    $oauth_callback      = tafid_marketplace_enterprise_oauth_callback_url();
    $payment_callback    = tafid_marketplace_enterprise_payment_callback_url();
    $paystack_webhook    = tafid_marketplace_enterprise_webhook_url('paystack');
    $flutterwave_webhook = tafid_marketplace_enterprise_webhook_url('flutterwave');

    echo '<tr><th scope="row"><label for="tafid-payment-gateway">Payment gateway</label></th><td><select id="tafid-payment-gateway" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[payment_gateway]"><option value="paystack"' . selected($settings['payment_gateway'], 'paystack', false) . '>Paystack</option><option value="flutterwave"' . selected($settings['payment_gateway'], 'flutterwave', false) . '>Flutterwave</option><option value="none"' . selected($settings['payment_gateway'], 'none', false) . '>None / manual only</option></select><p class="description">Card and hosted USSD checkout use this provider when keys are configured.</p></td></tr>';
    echo '<tr><th scope="row"><label for="tafid-payment-currency">Payment currency</label></th><td><input id="tafid-payment-currency" name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[payment_currency]" type="text" maxlength="3" value="' . esc_attr($settings['payment_currency']) . '" class="small-text" /></td></tr>';
    echo '<tr><th scope="row">Bank transfer details</th><td><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[bank_name]" type="text" value="' . esc_attr($settings['bank_name']) . '" class="regular-text" placeholder="Bank name" /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[bank_account_name]" type="text" value="' . esc_attr($settings['bank_account_name']) . '" class="regular-text" placeholder="Account name" /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[bank_account_number]" type="text" value="' . esc_attr($settings['bank_account_number']) . '" class="regular-text" placeholder="Account number" /></td></tr>';
    echo '<tr><th scope="row">Paystack keys</th><td><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[paystack_public_key]" type="text" value="' . esc_attr($settings['paystack_public_key']) . '" class="regular-text" placeholder="pk_live_or_test" /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[paystack_secret_key]" type="password" value="' . esc_attr($settings['paystack_secret_key']) . '" class="regular-text" placeholder="sk_live_or_test" /><p class="description">Webhook URL: <code>' . esc_html($paystack_webhook) . '</code></p></td></tr>';
    echo '<tr><th scope="row">Flutterwave keys</th><td><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[flutterwave_public_key]" type="text" value="' . esc_attr($settings['flutterwave_public_key']) . '" class="regular-text" placeholder="FLWPUBK..." /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[flutterwave_secret_key]" type="password" value="' . esc_attr($settings['flutterwave_secret_key']) . '" class="regular-text" placeholder="FLWSECK..." /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[flutterwave_webhook_hash]" type="text" value="' . esc_attr($settings['flutterwave_webhook_hash']) . '" class="regular-text" placeholder="Webhook secret hash" /><p class="description">Webhook URL: <code>' . esc_html($flutterwave_webhook) . '</code></p></td></tr>';
    echo '<tr><th scope="row">Google OAuth</th><td><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[google_client_id]" type="text" value="' . esc_attr($settings['google_client_id']) . '" class="regular-text" placeholder="Google client ID" /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[google_client_secret]" type="password" value="' . esc_attr($settings['google_client_secret']) . '" class="regular-text" placeholder="Google client secret" /><p class="description">Authorized redirect URI: <code>' . esc_html(add_query_arg('provider', 'google', $oauth_callback)) . '</code></p></td></tr>';
    echo '<tr><th scope="row">Facebook OAuth</th><td><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[facebook_client_id]" type="text" value="' . esc_attr($settings['facebook_client_id']) . '" class="regular-text" placeholder="Facebook app ID" /><br><input name="' . esc_attr(TAFID_MARKETPLACE_OPTION_KEY) . '[facebook_client_secret]" type="password" value="' . esc_attr($settings['facebook_client_secret']) . '" class="regular-text" placeholder="Facebook app secret" /><p class="description">Authorized redirect URI: <code>' . esc_html(add_query_arg('provider', 'facebook', $oauth_callback)) . '</code></p></td></tr>';
    echo '<tr><th scope="row">Payment callback</th><td><code>' . esc_html($payment_callback) . '</code><p class="description">Hosted checkout returns customers here after payment verification.</p></td></tr>';
}

function tafid_marketplace_enterprise_register_admin_menu() {
    add_submenu_page('tafid-marketplace', 'Audit Log', 'Audit Log', 'tafid_view_audit_logs', 'tafid-marketplace-audit', 'tafid_marketplace_render_audit_page');
    add_submenu_page('tafid-marketplace', 'Support Requests', 'Support Requests', 'tafid_manage_marketplace', 'tafid-marketplace-support', 'tafid_marketplace_render_support_requests_page');
}

function tafid_marketplace_enterprise_render_dashboard_summary() {
    $settings          = tafid_marketplace_option();
    $recent_audit_logs = tafid_marketplace_enterprise_recent_audit_logs(5);

    echo '<div class="tafid-card">';
    echo '<h2>Enterprise Controls</h2>';
    echo '<p><strong>Active payment gateway:</strong> ' . esc_html(ucfirst($settings['payment_gateway'])) . '</p>';
    echo '<p><strong>Google auth:</strong> ' . (!empty($settings['google_client_id']) ? 'Configured' : 'Not configured') . '</p>';
    echo '<p><strong>Facebook auth:</strong> ' . (!empty($settings['facebook_client_id']) ? 'Configured' : 'Not configured') . '</p>';
    echo '<p><strong>Paystack:</strong> ' . (!empty($settings['paystack_secret_key']) ? 'Configured' : 'Not configured') . '</p>';
    echo '<p><strong>Flutterwave:</strong> ' . (!empty($settings['flutterwave_secret_key']) ? 'Configured' : 'Not configured') . '</p>';
    echo '</div>';

    echo '<h2>Recent Audit Events</h2>';
    echo '<table class="tafid-table"><thead><tr><th>Event</th><th>Severity</th><th>Message</th><th>Created</th></tr></thead><tbody>';
    if ($recent_audit_logs) {
        foreach ($recent_audit_logs as $log) {
            echo '<tr>';
            echo '<td>' . esc_html($log['event_key']) . '</td>';
            echo '<td>' . esc_html($log['severity']) . '</td>';
            echo '<td>' . esc_html($log['message']) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $log['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="4">No audit events recorded yet.</td></tr>';
    }
    echo '</tbody></table>';
}

function tafid_marketplace_render_audit_page() {
    if (!current_user_can('tafid_view_audit_logs')) {
        wp_die(esc_html__('You do not have permission to view the audit log.', 'tafid-marketplace'));
    }

    $logs = tafid_marketplace_enterprise_recent_audit_logs(100);

    tafid_marketplace_admin_page_start('Audit Log');
    echo '<p class="tafid-muted">Authentication, partner verification, payment callbacks, and webhook events are recorded here.</p>';
    echo '<table class="tafid-table"><thead><tr><th>Event</th><th>Entity</th><th>Severity</th><th>Message</th><th>IP</th><th>Created</th></tr></thead><tbody>';
    if ($logs) {
        foreach ($logs as $log) {
            echo '<tr>';
            echo '<td>' . esc_html($log['event_key']) . '</td>';
            echo '<td>' . esc_html(trim($log['entity_type'] . ' ' . $log['entity_id'])) . '</td>';
            echo '<td>' . esc_html($log['severity']) . '</td>';
            echo '<td>' . esc_html($log['message']) . '</td>';
            echo '<td>' . esc_html($log['ip_address']) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $log['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="6">No audit events yet.</td></tr>';
    }
    echo '</tbody></table>';
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_render_support_requests_page() {
    if (!current_user_can('tafid_manage_marketplace')) {
        wp_die(esc_html__('You do not have permission to view support requests.', 'tafid-marketplace'));
    }

    global $wpdb;

    $rows = $wpdb->get_results(
        'SELECT id, request_number, requester_name, requester_email, requester_phone, request_type, subject, message, status, source, customer_numeric_id, partner_numeric_id, created_at, updated_at FROM ' . tafid_marketplace_table('support_requests') . ' ORDER BY created_at DESC LIMIT 200',
        ARRAY_A
    );

    tafid_marketplace_admin_page_start('Support Requests');

    if (!empty($_GET['tafid_support_status'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Support request status updated.</p></div>';
    }

    echo '<p class="tafid-muted">Customer and partner support requests submitted from the frontend are listed here for follow-up and resolution tracking.</p>';
    echo '<table class="tafid-table"><thead><tr><th>Request</th><th>Requester</th><th>Type</th><th>Message</th><th>Linked IDs</th><th>Status</th><th>Actions</th><th>Created</th></tr></thead><tbody>';
    if ($rows) {
        foreach ($rows as $row) {
            echo '<tr>';
            echo '<td><strong>' . esc_html($row['request_number']) . '</strong><br><span class="tafid-muted">' . esc_html($row['subject']) . '</span></td>';
            echo '<td>' . esc_html($row['requester_name']) . '<br><span class="tafid-muted">' . esc_html($row['requester_email']) . '</span><br><span class="tafid-muted">' . esc_html($row['requester_phone']) . '</span></td>';
            echo '<td>' . esc_html($row['request_type']) . '<br><span class="tafid-muted">' . esc_html($row['source']) . '</span></td>';
            echo '<td>' . esc_html(wp_trim_words($row['message'], 24, '...')) . '</td>';
            echo '<td>Customer: ' . esc_html(!empty($row['customer_numeric_id']) ? $row['customer_numeric_id'] : 'n/a') . '<br>Partner: ' . esc_html(!empty($row['partner_numeric_id']) ? $row['partner_numeric_id'] : 'n/a') . '</td>';
            echo '<td>' . esc_html($row['status']) . '<br><span class="tafid-muted">Updated ' . esc_html(mysql2date('Y-m-d H:i', $row['updated_at'])) . '</span></td>';
            echo '<td>' . tafid_marketplace_enterprise_support_action_links((int) $row['id'], $row['status']) . '</td>';
            echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['created_at'])) . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="8">No support requests yet.</td></tr>';
    }
    echo '</tbody></table>';
    tafid_marketplace_admin_page_end();
}

function tafid_marketplace_enterprise_export_payload() {
    return array(
        'auditLogs'       => tafid_marketplace_enterprise_recent_audit_logs(500),
        'supportRequests' => tafid_marketplace_enterprise_recent_support_requests(500),
    );
}

function tafid_marketplace_enterprise_public_url($slug = '', $args = array()) {
    $base = $slug ? home_url('/' . trim($slug, '/') . '/') : home_url('/');

    if ($slug && function_exists('tafid_marketplace_page_url_by_slug')) {
        $base = tafid_marketplace_page_url_by_slug($slug, $base);
    }

    if (!empty($args)) {
        $base = add_query_arg($args, $base);
    }

    return $base;
}

function tafid_marketplace_enterprise_current_user_payload() {
    if (!is_user_logged_in()) {
        return null;
    }

    $user             = wp_get_current_user();
    $customer_profile = tafid_marketplace_enterprise_get_customer_profile_by_user($user->ID);
    $partner_profiles = tafid_marketplace_enterprise_get_partner_profiles_by_user($user->ID);
    $orders           = tafid_marketplace_enterprise_get_orders_by_user($user->ID);
    $support_requests = tafid_marketplace_enterprise_get_support_requests_by_user($user->ID);

    return array(
        'id'              => (int) $user->ID,
        'displayName'     => $user->display_name,
        'email'           => $user->user_email,
        'roles'           => array_values($user->roles),
        'logoutUrl'       => wp_logout_url(home_url('/')),
        'dashboardUrl'    => tafid_marketplace_enterprise_public_url('dashboard'),
        'authProvider'    => get_user_meta($user->ID, 'tafid_last_auth_provider', true) ?: 'Email',
        'customerProfile' => $customer_profile,
        'partnerProfiles' => $partner_profiles,
        'orders'          => $orders,
        'supportRequests' => $support_requests,
        'summary'         => array(
            'customerProfiles' => $customer_profile ? 1 : 0,
            'partnerProfiles'  => count($partner_profiles),
            'orders'           => count($orders),
            'supportRequests'  => count($support_requests),
        ),
    );
}

function tafid_marketplace_enterprise_frontend_payload() {
    $settings = tafid_marketplace_option();

    return array(
        'auth' => array(
            'currentUser'      => tafid_marketplace_enterprise_current_user_payload(),
            'googleStartUrl'   => !empty($settings['google_client_id']) ? tafid_marketplace_enterprise_oauth_start_url('google') : '',
            'facebookStartUrl' => !empty($settings['facebook_client_id']) ? tafid_marketplace_enterprise_oauth_start_url('facebook') : '',
            'notices'          => tafid_marketplace_enterprise_frontend_notices(),
        ),
        'payments' => array(
            'provider'          => $settings['payment_gateway'],
            'currency'          => $settings['payment_currency'],
            'configured'        => tafid_marketplace_enterprise_payment_provider_configured($settings['payment_gateway'], $settings),
            'bankName'          => $settings['bank_name'],
            'bankAccountName'   => $settings['bank_account_name'],
            'bankAccountNumber' => $settings['bank_account_number'],
        ),
        'security' => array(
            'partnerUploadMaxMb' => 10,
            'partnerUploadTypes' => array('jpg', 'jpeg', 'png', 'pdf'),
        ),
    );
}

function tafid_marketplace_enterprise_frontend_notices() {
    $notices = array();

    if (!empty($_GET['tafid_auth'])) {
        $code = sanitize_key(wp_unslash($_GET['tafid_auth']));
        if ('oauth_success' === $code) {
            $provider = isset($_GET['tafid_provider']) ? sanitize_text_field(wp_unslash($_GET['tafid_provider'])) : 'social account';
            $notices[] = array('type' => 'success', 'message' => 'Signed in successfully with ' . ucfirst($provider) . '.');
        } elseif ('signup_success' === $code) {
            $notices[] = array('type' => 'success', 'message' => 'Your account is ready. You can now complete your shopping profile.');
        } elseif ('login_success' === $code) {
            $notices[] = array('type' => 'success', 'message' => 'Signed in successfully.');
        } elseif ('oauth_failed' === $code) {
            $notices[] = array('type' => 'error', 'message' => 'Social sign in could not be completed. Please try again or use email sign in.');
        } elseif ('provider_not_configured' === $code) {
            $notices[] = array('type' => 'warn', 'message' => 'That sign in option is temporarily unavailable. Please use another sign in method.');
        }
    }

    if (!empty($_GET['tafid_payment'])) {
        $status = sanitize_key(wp_unslash($_GET['tafid_payment']));
        $order  = isset($_GET['order']) ? sanitize_text_field(wp_unslash($_GET['order'])) : '';
        if ('success' === $status) {
            $notices[] = array('type' => 'success', 'message' => 'Payment verified successfully for order ' . $order . '.');
        } elseif ('failed' === $status) {
            $notices[] = array('type' => 'error', 'message' => 'Payment verification failed for order ' . $order . '.');
        } elseif ('pending' === $status) {
            $notices[] = array('type' => 'warn', 'message' => 'Payment is still pending for order ' . $order . '.');
        }
    }

    return $notices;
}

function tafid_marketplace_enterprise_oauth_start_url($provider) {
    return add_query_arg(array('action' => 'tafid_marketplace_oauth_start', 'provider' => $provider), admin_url('admin-post.php'));
}

function tafid_marketplace_enterprise_oauth_callback_url() {
    return add_query_arg('action', 'tafid_marketplace_oauth_callback', admin_url('admin-post.php'));
}

function tafid_marketplace_enterprise_payment_callback_url() {
    return add_query_arg('action', 'tafid_marketplace_payment_callback', admin_url('admin-post.php'));
}

function tafid_marketplace_enterprise_webhook_url($provider) {
    return add_query_arg('action', 'tafid_marketplace_' . sanitize_key($provider) . '_webhook', admin_url('admin-post.php'));
}

function tafid_marketplace_enterprise_handle_oauth_start() {
    $provider = isset($_GET['provider']) ? sanitize_key(wp_unslash($_GET['provider'])) : '';
    $settings = tafid_marketplace_option();

    if ('google' === $provider && empty($settings['google_client_id'])) {
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'provider_not_configured')));
        exit;
    }

    if ('facebook' === $provider && empty($settings['facebook_client_id'])) {
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'provider_not_configured')));
        exit;
    }

    $default_redirect   = tafid_marketplace_enterprise_public_url('sign-in');
    $requested_redirect = isset($_GET['redirect_to']) ? esc_url_raw(wp_unslash($_GET['redirect_to'])) : '';
    $redirect_to        = wp_validate_redirect($requested_redirect, $default_redirect);
    $state_token = wp_generate_password(40, false, false);
    set_transient(
        'tafid_oauth_state_' . $state_token,
        array(
            'provider'    => $provider,
            'redirect_to' => $redirect_to,
            'created_at'  => time(),
        ),
        10 * MINUTE_IN_SECONDS
    );

    if ('google' === $provider) {
        wp_redirect(
            add_query_arg(
                array(
                    'client_id'     => $settings['google_client_id'],
                    'redirect_uri'  => add_query_arg('provider', 'google', tafid_marketplace_enterprise_oauth_callback_url()),
                    'response_type' => 'code',
                    'scope'         => 'openid email profile',
                    'access_type'   => 'online',
                    'prompt'        => 'select_account',
                    'state'         => $state_token,
                ),
                'https://accounts.google.com/o/oauth2/v2/auth'
            )
        );
        exit;
    }

    if ('facebook' === $provider) {
        wp_redirect(
            add_query_arg(
                array(
                    'client_id'     => $settings['facebook_client_id'],
                    'redirect_uri'  => add_query_arg('provider', 'facebook', tafid_marketplace_enterprise_oauth_callback_url()),
                    'response_type' => 'code',
                    'scope'         => 'public_profile,email',
                    'state'         => $state_token,
                ),
                'https://www.facebook.com/dialog/oauth'
            )
        );
        exit;
    }

    wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'oauth_failed')));
    exit;
}

function tafid_marketplace_enterprise_handle_oauth_callback() {
    $provider   = isset($_GET['provider']) ? sanitize_key(wp_unslash($_GET['provider'])) : '';
    $state      = isset($_GET['state']) ? sanitize_text_field(wp_unslash($_GET['state'])) : '';
    $error      = isset($_GET['error']) ? sanitize_text_field(wp_unslash($_GET['error'])) : '';
    $code       = isset($_GET['code']) ? sanitize_text_field(wp_unslash($_GET['code'])) : '';
    $state_data = get_transient('tafid_oauth_state_' . $state);

    delete_transient('tafid_oauth_state_' . $state);

    if ($error || !$state_data || !$code) {
        tafid_marketplace_enterprise_log_event(
            'auth.oauth.failed',
            'Social sign-in callback failed.',
            array(
                'entity_type' => 'auth',
                'severity'    => 'error',
                'metadata'    => array('provider' => $provider, 'error' => $error),
            )
        );
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'oauth_failed')));
        exit;
    }

    $profile = tafid_marketplace_enterprise_exchange_oauth_profile($provider, $code);
    if (is_wp_error($profile)) {
        tafid_marketplace_enterprise_log_event(
            'auth.oauth.failed',
            $profile->get_error_message(),
            array(
                'entity_type' => 'auth',
                'severity'    => 'error',
                'metadata'    => array('provider' => $provider),
            )
        );
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'oauth_failed')));
        exit;
    }

    $user_id = tafid_marketplace_enterprise_find_or_create_social_user($provider, $profile);
    if (is_wp_error($user_id)) {
        tafid_marketplace_enterprise_log_event(
            'auth.oauth.failed',
            $user_id->get_error_message(),
            array(
                'entity_type' => 'auth',
                'severity'    => 'error',
                'metadata'    => array('provider' => $provider),
            )
        );
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('sign-in', array('tafid_auth' => 'oauth_failed')));
        exit;
    }

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);
    tafid_marketplace_enterprise_mark_user_last_login($user_id);

    tafid_marketplace_enterprise_log_event(
        'auth.oauth.success',
        ucfirst($provider) . ' sign-in completed successfully.',
        array(
            'actor_user_id' => $user_id,
            'actor_type'    => 'user',
            'entity_type'   => 'user',
            'entity_id'     => $user_id,
            'metadata'      => array('provider' => $provider),
        )
    );

    $redirect_target = !empty($state_data['redirect_to']) ? esc_url_raw($state_data['redirect_to']) : home_url('/');
    $redirect_target = wp_validate_redirect($redirect_target, home_url('/'));

    wp_safe_redirect(add_query_arg(array('tafid_auth' => 'oauth_success', 'tafid_provider' => $provider), $redirect_target));
    exit;
}

function tafid_marketplace_enterprise_exchange_oauth_profile($provider, $code) {
    if ('google' === $provider) {
        return tafid_marketplace_enterprise_exchange_google_profile($code);
    }

    if ('facebook' === $provider) {
        return tafid_marketplace_enterprise_exchange_facebook_profile($code);
    }

    return new WP_Error('invalid_provider', 'Unsupported social provider.');
}

function tafid_marketplace_enterprise_exchange_google_profile($code) {
    $settings = tafid_marketplace_option();
    $response = wp_remote_post(
        'https://oauth2.googleapis.com/token',
        array(
            'timeout' => 20,
            'body'    => array(
                'code'          => $code,
                'client_id'     => $settings['google_client_id'],
                'client_secret' => $settings['google_client_secret'],
                'redirect_uri'  => add_query_arg('provider', 'google', tafid_marketplace_enterprise_oauth_callback_url()),
                'grant_type'    => 'authorization_code',
            ),
        )
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($body['access_token'])) {
        return new WP_Error('google_token_failed', 'Google did not return an access token.');
    }

    $userinfo = wp_remote_get(
        'https://openidconnect.googleapis.com/v1/userinfo',
        array(
            'timeout' => 20,
            'headers' => array('Authorization' => 'Bearer ' . $body['access_token']),
        )
    );

    if (is_wp_error($userinfo)) {
        return $userinfo;
    }

    $profile = json_decode(wp_remote_retrieve_body($userinfo), true);
    if (empty($profile['email']) || empty($profile['sub'])) {
        return new WP_Error('google_profile_failed', 'Google did not return a usable profile.');
    }

    return array(
        'provider_id'    => (string) $profile['sub'],
        'email'          => sanitize_email($profile['email']),
        'name'           => sanitize_text_field($profile['name'] ?? $profile['email']),
        'first_name'     => sanitize_text_field($profile['given_name'] ?? ''),
        'last_name'      => sanitize_text_field($profile['family_name'] ?? ''),
        'email_verified' => !empty($profile['email_verified']),
    );
}

function tafid_marketplace_enterprise_exchange_facebook_profile($code) {
    $settings = tafid_marketplace_option();
    $token_response = wp_remote_get(
        add_query_arg(
            array(
                'client_id'     => $settings['facebook_client_id'],
                'client_secret' => $settings['facebook_client_secret'],
                'redirect_uri'  => add_query_arg('provider', 'facebook', tafid_marketplace_enterprise_oauth_callback_url()),
                'code'          => $code,
            ),
            'https://graph.facebook.com/oauth/access_token'
        ),
        array('timeout' => 20)
    );

    if (is_wp_error($token_response)) {
        return $token_response;
    }

    $token_body = json_decode(wp_remote_retrieve_body($token_response), true);
    if (empty($token_body['access_token'])) {
        return new WP_Error('facebook_token_failed', 'Facebook did not return an access token.');
    }

    $profile_response = wp_remote_get(
        add_query_arg(
            array(
                'fields'       => 'id,name,email,first_name,last_name',
                'access_token' => $token_body['access_token'],
            ),
            'https://graph.facebook.com/me'
        ),
        array('timeout' => 20)
    );

    if (is_wp_error($profile_response)) {
        return $profile_response;
    }

    $profile = json_decode(wp_remote_retrieve_body($profile_response), true);
    if (empty($profile['email']) || empty($profile['id'])) {
        return new WP_Error('facebook_profile_failed', 'Facebook did not return an email address. Make sure email permission is approved.');
    }

    return array(
        'provider_id'    => (string) $profile['id'],
        'email'          => sanitize_email($profile['email']),
        'name'           => sanitize_text_field($profile['name'] ?? $profile['email']),
        'first_name'     => sanitize_text_field($profile['first_name'] ?? ''),
        'last_name'      => sanitize_text_field($profile['last_name'] ?? ''),
        'email_verified' => true,
    );
}

function tafid_marketplace_enterprise_find_or_create_social_user($provider, $profile) {
    $email = sanitize_email($profile['email']);
    if (!$email) {
        return new WP_Error('missing_email', 'A verified email address is required.');
    }

    $user = get_user_by('email', $email);
    if (!$user) {
        $user_id = wp_insert_user(
            array(
                'user_login'   => tafid_marketplace_enterprise_unique_username($email),
                'user_pass'    => wp_generate_password(20, true, true),
                'user_email'   => $email,
                'display_name' => $profile['name'],
                'first_name'   => $profile['first_name'],
                'last_name'    => $profile['last_name'],
                'role'         => 'tafid_customer',
            )
        );

        if (is_wp_error($user_id)) {
            return $user_id;
        }

        $user = get_user_by('id', $user_id);
    } else {
        tafid_marketplace_enterprise_add_role_if_missing($user->ID, 'tafid_customer');
        wp_update_user(
            array(
                'ID'           => $user->ID,
                'display_name' => $profile['name'],
                'first_name'   => $profile['first_name'],
                'last_name'    => $profile['last_name'],
            )
        );
    }

    update_user_meta($user->ID, 'tafid_last_auth_provider', ucfirst($provider));
    update_user_meta($user->ID, 'tafid_' . sanitize_key($provider) . '_provider_id', $profile['provider_id']);
    update_user_meta($user->ID, 'tafid_email_verified', !empty($profile['email_verified']) ? '1' : '0');

    return (int) $user->ID;
}

function tafid_marketplace_enterprise_unique_username($email) {
    $parts = explode('@', $email);
    $base = sanitize_user($parts[0], true);
    if (!$base) {
        $base = 'tafiduser';
    }

    $candidate = $base;
    $suffix    = 1;
    while (username_exists($candidate)) {
        $candidate = $base . $suffix;
        $suffix++;
    }

    return $candidate;
}

function tafid_marketplace_enterprise_add_role_if_missing($user_id, $role) {
    $user = get_user_by('id', $user_id);
    if (!$user || in_array($role, (array) $user->roles, true)) {
        return;
    }

    $user->add_role($role);
}

function tafid_marketplace_enterprise_mark_user_last_login($user_id) {
    global $wpdb;

    update_user_meta($user_id, 'tafid_last_login_at', current_time('mysql'));

    $wpdb->update(
        tafid_marketplace_table('customers'),
        array('last_login_at' => current_time('mysql')),
        array('wp_user_id' => $user_id),
        array('%s'),
        array('%d')
    );
}

function tafid_marketplace_enterprise_get_customer_profile_by_user($user_id) {
    global $wpdb;

    $row = $wpdb->get_row(
        $wpdb->prepare(
            'SELECT user_numeric_id, provider, full_name, email, phone, city, journey, referral_code FROM ' . tafid_marketplace_table('customers') . ' WHERE wp_user_id = %d ORDER BY id DESC LIMIT 1',
            $user_id
        ),
        ARRAY_A
    );

    if (!$row) {
        return null;
    }

    return array(
        'userId'       => (string) $row['user_numeric_id'],
        'provider'     => $row['provider'],
        'name'         => $row['full_name'],
        'email'        => $row['email'],
        'phone'        => $row['phone'],
        'city'         => $row['city'],
        'journey'      => $row['journey'],
        'referralCode' => $row['referral_code'],
    );
}

function tafid_marketplace_enterprise_get_customer_ids_by_user($user_id) {
    global $wpdb;

    $ids = $wpdb->get_col(
        $wpdb->prepare(
            'SELECT user_numeric_id FROM ' . tafid_marketplace_table('customers') . ' WHERE wp_user_id = %d ORDER BY id DESC',
            $user_id
        )
    );

    return array_values(array_filter(array_map('absint', (array) $ids)));
}

function tafid_marketplace_enterprise_get_partner_profiles_by_user($user_id) {
    global $wpdb;

    $rows = $wpdb->get_results(
        $wpdb->prepare(
            'SELECT partner_numeric_id, partner_type, provider, email, phone, city, country, status FROM ' . tafid_marketplace_table('partners') . ' WHERE wp_user_id = %d ORDER BY id DESC',
            $user_id
        ),
        ARRAY_A
    );

    if (!$rows) {
        return array();
    }

    return array_map(
        static function ($row) {
            return array(
                'partnerId'   => (string) $row['partner_numeric_id'],
                'partnerType' => $row['partner_type'],
                'provider'    => $row['provider'],
                'email'       => $row['email'],
                'phone'       => $row['phone'],
                'city'        => $row['city'],
                'country'     => $row['country'],
                'status'      => $row['status'],
            );
        },
        $rows
    );
}

function tafid_marketplace_enterprise_get_partner_ids_by_user($user_id) {
    global $wpdb;

    $ids = $wpdb->get_col(
        $wpdb->prepare(
            'SELECT partner_numeric_id FROM ' . tafid_marketplace_table('partners') . ' WHERE wp_user_id = %d ORDER BY id DESC',
            $user_id
        )
    );

    return array_values(array_filter(array_map('absint', (array) $ids)));
}

function tafid_marketplace_enterprise_get_orders_by_user($user_id) {
    global $wpdb;

    $user         = get_user_by('id', $user_id);
    $customer_ids = tafid_marketplace_enterprise_get_customer_ids_by_user($user_id);
    $conditions   = array();
    $args         = array();

    if ($user_id) {
        $conditions[] = 'wp_user_id = %d';
        $args[]       = $user_id;
    }

    if ($user && !empty($user->user_email)) {
        $conditions[] = 'gateway_customer_email = %s';
        $args[]       = $user->user_email;
    }

    if ($customer_ids) {
        $conditions[] = 'customer_numeric_id IN (' . implode(', ', array_fill(0, count($customer_ids), '%d')) . ')';
        $args         = array_merge($args, $customer_ids);
    }

    if (!$conditions) {
        return array();
    }

    $rows = $wpdb->get_results(
        $wpdb->prepare(
            'SELECT order_number, market_id, payment_method, payment_status, products_total, delivery_fee, total_amount, cart_payload, created_at FROM ' . tafid_marketplace_table('orders') . ' WHERE ' . implode(' OR ', $conditions) . ' ORDER BY created_at DESC LIMIT 100',
            $args
        ),
        ARRAY_A
    );

    if (!$rows) {
        return array();
    }

    $market_map = array();
    foreach (tafid_marketplace_get_markets_with_items() as $market) {
        $market_map[(int) $market['id']] = $market['name'];
    }

    return array_map(
        static function ($row) use ($market_map) {
            $items = json_decode($row['cart_payload'], true);
            if (!is_array($items)) {
                $items = array();
            }

            return array(
                'id'            => (string) $row['order_number'],
                'marketName'    => $market_map[(int) $row['market_id']] ?? 'Selected market',
                'paymentMethod' => $row['payment_method'],
                'paymentStatus' => $row['payment_status'],
                'productsTotal' => (int) $row['products_total'],
                'deliveryFee'   => (int) $row['delivery_fee'],
                'totalAmount'   => (int) $row['total_amount'],
                'items'         => array_map(
                    static function ($item) {
                        return array(
                            'name'     => isset($item['name']) ? (string) $item['name'] : '',
                            'quantity' => isset($item['quantity']) ? (int) $item['quantity'] : 1,
                            'price'    => isset($item['price']) ? (int) $item['price'] : 0,
                        );
                    },
                    $items
                ),
                'createdAt'     => $row['created_at'],
            );
        },
        $rows
    );
}

function tafid_marketplace_enterprise_get_support_requests_by_user($user_id) {
    global $wpdb;

    $user         = get_user_by('id', $user_id);
    $customer_ids = tafid_marketplace_enterprise_get_customer_ids_by_user($user_id);
    $partner_ids  = tafid_marketplace_enterprise_get_partner_ids_by_user($user_id);
    $conditions   = array();
    $args         = array();

    if ($user_id) {
        $conditions[] = 'wp_user_id = %d';
        $args[]       = $user_id;
    }

    if ($user && !empty($user->user_email)) {
        $conditions[] = 'requester_email = %s';
        $args[]       = $user->user_email;
    }

    if ($customer_ids) {
        $conditions[] = 'customer_numeric_id IN (' . implode(', ', array_fill(0, count($customer_ids), '%d')) . ')';
        $args         = array_merge($args, $customer_ids);
    }

    if ($partner_ids) {
        $conditions[] = 'partner_numeric_id IN (' . implode(', ', array_fill(0, count($partner_ids), '%d')) . ')';
        $args         = array_merge($args, $partner_ids);
    }

    if (!$conditions) {
        return array();
    }

    $rows = $wpdb->get_results(
        $wpdb->prepare(
            'SELECT request_number, request_type, subject, message, status, source, created_at, updated_at FROM ' . tafid_marketplace_table('support_requests') . ' WHERE ' . implode(' OR ', $conditions) . ' ORDER BY created_at DESC LIMIT 100',
            $args
        ),
        ARRAY_A
    );

    if (!$rows) {
        return array();
    }

    return array_map(
        static function ($row) {
            return array(
                'id'        => (string) $row['request_number'],
                'type'      => $row['request_type'],
                'subject'   => $row['subject'],
                'message'   => $row['message'],
                'status'    => $row['status'],
                'source'    => $row['source'],
                'createdAt' => $row['created_at'],
                'updatedAt' => $row['updated_at'],
            );
        },
        $rows
    );
}

function tafid_marketplace_enterprise_prepare_profile_user($email, $display_name, $role, $provider = 'Email', $phone = '') {
    $current_user_id = get_current_user_id();
    $display_name    = trim($display_name);

    if ($current_user_id) {
        tafid_marketplace_enterprise_add_role_if_missing($current_user_id, $role);
        update_user_meta($current_user_id, 'tafid_last_auth_provider', $provider);
        return array('user_id' => $current_user_id, 'is_new' => false, 'notification' => '');
    }

    $user = get_user_by('email', $email);
    if ($user) {
        tafid_marketplace_enterprise_add_role_if_missing($user->ID, $role);
        update_user_meta($user->ID, 'tafid_last_auth_provider', $provider);
        return array('user_id' => (int) $user->ID, 'is_new' => false, 'notification' => 'An existing account was linked to this profile.');
    }

    $name_parts = preg_split('/\s+/', $display_name);
    $user_id    = wp_insert_user(
        array(
            'user_login'   => tafid_marketplace_enterprise_unique_username($email),
            'user_pass'    => wp_generate_password(18, true, true),
            'user_email'   => $email,
            'display_name' => $display_name ?: $email,
            'first_name'   => $name_parts[0] ?? '',
            'last_name'    => count($name_parts) > 1 ? implode(' ', array_slice($name_parts, 1)) : '',
            'role'         => $role,
        )
    );

    if (is_wp_error($user_id)) {
        return $user_id;
    }

    if ($phone) {
        update_user_meta($user_id, 'tafid_phone', sanitize_text_field($phone));
    }
    update_user_meta($user_id, 'tafid_last_auth_provider', $provider);

    if (function_exists('wp_send_new_user_notifications')) {
        wp_send_new_user_notifications($user_id, 'user');
    } elseif (function_exists('wp_new_user_notification')) {
        wp_new_user_notification($user_id, null, 'user');
    }

    return array(
        'user_id'      => (int) $user_id,
        'is_new'       => true,
        'notification' => 'An account was created and a password setup email was sent to this address.',
    );
}

function tafid_marketplace_enterprise_payment_provider_configured($provider, $settings = null) {
    $settings = $settings ?: tafid_marketplace_option();

    if ('paystack' === $provider) {
        return !empty($settings['paystack_public_key']) && !empty($settings['paystack_secret_key']);
    }

    if ('flutterwave' === $provider) {
        return !empty($settings['flutterwave_public_key']) && !empty($settings['flutterwave_secret_key']);
    }

    return false;
}

function tafid_marketplace_enterprise_create_payment_reference($order_number) {
    return 'TAFID-' . preg_replace('/[^0-9]/', '', (string) $order_number);
}

function tafid_marketplace_enterprise_amount_to_minor_units($amount, $currency) {
    $currency     = strtoupper($currency);
    $zero_decimal = array('JPY', 'XOF', 'XAF', 'RWF', 'GNF');

    if (in_array($currency, $zero_decimal, true)) {
        return (int) round($amount);
    }

    return (int) round($amount * 100);
}

function tafid_marketplace_enterprise_initialize_payment($order) {
    $settings = tafid_marketplace_option();
    $provider = $settings['payment_gateway'];

    if (!tafid_marketplace_enterprise_payment_provider_configured($provider, $settings)) {
        return new WP_Error('gateway_not_configured', 'The selected payment gateway is not configured yet.');
    }

    if ('paystack' === $provider) {
        return tafid_marketplace_enterprise_initialize_paystack_payment($order, $settings);
    }

    if ('flutterwave' === $provider) {
        return tafid_marketplace_enterprise_initialize_flutterwave_payment($order, $settings);
    }

    return new WP_Error('gateway_not_supported', 'A supported payment gateway has not been selected.');
}

function tafid_marketplace_enterprise_initialize_paystack_payment($order, $settings) {
    $payload = array(
        'email'        => $order['billing_email'],
        'amount'       => tafid_marketplace_enterprise_amount_to_minor_units((float) $order['total_amount'], $settings['payment_currency']),
        'currency'     => $settings['payment_currency'],
        'reference'    => $order['payment_reference'],
        'callback_url' => tafid_marketplace_enterprise_payment_callback_url(),
        'metadata'     => array(
            'order_number' => $order['order_number'],
            'market_id'    => $order['market_id'],
            'payment_mode' => $order['payment_method'],
        ),
    );

    if ('USSD' === $order['payment_method']) {
        $payload['channels'] = array('ussd');
    } elseif ('Card' === $order['payment_method']) {
        $payload['channels'] = array('card');
    }

    $response = wp_remote_post(
        'https://api.paystack.co/transaction/initialize',
        array(
            'timeout' => 25,
            'headers' => array(
                'Authorization' => 'Bearer ' . $settings['paystack_secret_key'],
                'Content-Type'  => 'application/json',
            ),
            'body'    => wp_json_encode($payload),
        )
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($body['status']) || empty($body['data']['authorization_url'])) {
        return new WP_Error('paystack_initialize_failed', 'Paystack did not return an authorization URL.');
    }

    return array('provider' => 'paystack', 'checkoutUrl' => esc_url_raw($body['data']['authorization_url']));
}

function tafid_marketplace_enterprise_initialize_flutterwave_payment($order, $settings) {
    $payment_options = 'card';
    if ('USSD' === $order['payment_method']) {
        $payment_options = 'ussd';
    }

    $payload = array(
        'tx_ref'          => $order['payment_reference'],
        'amount'          => (string) $order['total_amount'],
        'currency'        => $settings['payment_currency'],
        'redirect_url'    => tafid_marketplace_enterprise_payment_callback_url(),
        'payment_options' => $payment_options,
        'customer'        => array(
            'email'       => $order['billing_email'],
            'name'        => $order['billing_name'],
            'phonenumber' => $order['phone'],
        ),
        'customizations'  => array(
            'title'       => 'Tafid Marketplace',
            'description' => 'Order ' . $order['order_number'],
        ),
        'meta'            => array(
            'order_number' => $order['order_number'],
            'market_id'    => $order['market_id'],
            'payment_mode' => $order['payment_method'],
        ),
    );

    $response = wp_remote_post(
        'https://api.flutterwave.com/v3/payments',
        array(
            'timeout' => 25,
            'headers' => array(
                'Authorization' => 'Bearer ' . $settings['flutterwave_secret_key'],
                'Content-Type'  => 'application/json',
            ),
            'body'    => wp_json_encode($payload),
        )
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($body['status']) || empty($body['data']['link'])) {
        return new WP_Error('flutterwave_initialize_failed', 'Flutterwave did not return a checkout link.');
    }

    return array('provider' => 'flutterwave', 'checkoutUrl' => esc_url_raw($body['data']['link']));
}

function tafid_marketplace_enterprise_verify_payment($provider, $query_args) {
    if ('paystack' === $provider) {
        $reference = isset($query_args['reference']) ? sanitize_text_field($query_args['reference']) : '';
        return tafid_marketplace_enterprise_verify_paystack_reference($reference);
    }

    if ('flutterwave' === $provider) {
        $transaction_id = isset($query_args['transaction_id']) ? absint($query_args['transaction_id']) : 0;
        $tx_ref         = isset($query_args['tx_ref']) ? sanitize_text_field($query_args['tx_ref']) : '';
        return tafid_marketplace_enterprise_verify_flutterwave_reference($transaction_id, $tx_ref);
    }

    return new WP_Error('invalid_provider', 'Unsupported payment provider.');
}

function tafid_marketplace_enterprise_verify_paystack_reference($reference) {
    $settings = tafid_marketplace_option();
    if (!$reference) {
        return new WP_Error('missing_reference', 'Paystack reference is missing.');
    }

    $response = wp_remote_get(
        'https://api.paystack.co/transaction/verify/' . rawurlencode($reference),
        array(
            'timeout' => 25,
            'headers' => array('Authorization' => 'Bearer ' . $settings['paystack_secret_key']),
        )
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($body['status']) || empty($body['data']['reference'])) {
        return new WP_Error('verification_failed', 'Paystack verification failed.');
    }

    return array(
        'reference'      => sanitize_text_field($body['data']['reference']),
        'status'         => sanitize_text_field($body['data']['status'] ?? 'pending'),
        'channel'        => sanitize_text_field($body['data']['channel'] ?? ''),
        'customer_email' => sanitize_email($body['data']['customer']['email'] ?? ''),
        'provider'       => 'paystack',
        'payload'        => $body,
        'paid_at'        => sanitize_text_field($body['data']['paid_at'] ?? ''),
    );
}

function tafid_marketplace_enterprise_verify_flutterwave_reference($transaction_id, $tx_ref) {
    $settings = tafid_marketplace_option();
    $url      = '';

    if ($transaction_id > 0) {
        $url = 'https://api.flutterwave.com/v3/transactions/' . $transaction_id . '/verify';
    } elseif ($tx_ref) {
        $url = add_query_arg('tx_ref', rawurlencode($tx_ref), 'https://api.flutterwave.com/v3/transactions/verify_by_reference');
    }

    if (!$url) {
        return new WP_Error('missing_reference', 'Flutterwave reference is missing.');
    }

    $response = wp_remote_get(
        $url,
        array(
            'timeout' => 25,
            'headers' => array('Authorization' => 'Bearer ' . $settings['flutterwave_secret_key']),
        )
    );

    if (is_wp_error($response)) {
        return $response;
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($body['status']) || empty($body['data'])) {
        return new WP_Error('verification_failed', 'Flutterwave verification failed.');
    }

    $data = $body['data'];

    return array(
        'reference'      => sanitize_text_field($data['tx_ref'] ?? $tx_ref),
        'status'         => sanitize_text_field($data['status'] ?? 'pending'),
        'channel'        => sanitize_text_field($data['payment_type'] ?? ''),
        'customer_email' => sanitize_email($data['customer']['email'] ?? ''),
        'provider'       => 'flutterwave',
        'payload'        => $body,
        'paid_at'        => sanitize_text_field($data['created_at'] ?? ''),
    );
}

function tafid_marketplace_enterprise_update_order_payment($reference, $verified) {
    global $wpdb;

    $normalized_status = strtolower($verified['status']);
    $payment_status    = 'pending';
    if (in_array($normalized_status, array('success', 'successful', 'paid'), true)) {
        $payment_status = 'paid';
    } elseif (in_array($normalized_status, array('failed', 'cancelled', 'abandoned'), true)) {
        $payment_status = 'failed';
    }

    $paid_at = !empty($verified['paid_at']) && false !== strtotime($verified['paid_at']) ? gmdate('Y-m-d H:i:s', strtotime($verified['paid_at'])) : current_time('mysql');

    $wpdb->update(
        tafid_marketplace_table('orders'),
        array(
            'payment_status'         => $payment_status,
            'payment_channel'        => sanitize_text_field($verified['channel']),
            'gateway_customer_email' => sanitize_email($verified['customer_email']),
            'gateway_response'       => wp_json_encode($verified['payload']),
            'paid_at'                => $paid_at,
        ),
        array('payment_reference' => $reference),
        array('%s', '%s', '%s', '%s', '%s'),
        array('%s')
    );

    $order = $wpdb->get_row(
        $wpdb->prepare('SELECT order_number FROM ' . tafid_marketplace_table('orders') . ' WHERE payment_reference = %s LIMIT 1', $reference),
        ARRAY_A
    );

    tafid_marketplace_enterprise_log_event(
        'payment.verified',
        'Payment verification processed for order ' . ($order['order_number'] ?? $reference) . '.',
        array(
            'entity_type' => 'order',
            'entity_id'   => $order['order_number'] ?? $reference,
            'metadata'    => array('provider' => $verified['provider'], 'status' => $payment_status, 'channel' => $verified['channel']),
        )
    );

    return $order ? $order['order_number'] : '';
}

function tafid_marketplace_enterprise_handle_payment_callback() {
    $settings = tafid_marketplace_option();
    $provider = $settings['payment_gateway'];
    $verified = tafid_marketplace_enterprise_verify_payment($provider, wp_unslash($_GET));

    if (is_wp_error($verified)) {
        tafid_marketplace_enterprise_log_event(
            'payment.callback.failed',
            $verified->get_error_message(),
            array(
                'entity_type' => 'payment',
                'severity'    => 'error',
                'metadata'    => array('provider' => $provider),
            )
        );
        wp_safe_redirect(tafid_marketplace_enterprise_public_url('checkout', array('tafid_payment' => 'failed')));
        exit;
    }

    $order_number = tafid_marketplace_enterprise_update_order_payment($verified['reference'], $verified);
    $status_code  = 'pending';
    if ('paid' === strtolower($verified['status']) || 'success' === strtolower($verified['status']) || 'successful' === strtolower($verified['status'])) {
        $status_code = 'success';
    } elseif ('failed' === strtolower($verified['status'])) {
        $status_code = 'failed';
    }

    wp_safe_redirect(add_query_arg(array('tafid_payment' => $status_code, 'order' => $order_number), home_url('/')));
    exit;
}

function tafid_marketplace_enterprise_handle_paystack_webhook() {
    $settings  = tafid_marketplace_option();
    $payload   = file_get_contents('php://input');
    $signature = isset($_SERVER['HTTP_X_PAYSTACK_SIGNATURE']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'])) : '';

    if (!$signature || !hash_equals(hash_hmac('sha512', $payload, $settings['paystack_secret_key']), $signature)) {
        status_header(401);
        tafid_marketplace_enterprise_log_event('payment.webhook.rejected', 'Paystack webhook signature validation failed.', array('entity_type' => 'payment', 'severity' => 'error', 'metadata' => array('provider' => 'paystack')));
        exit;
    }

    $body      = json_decode($payload, true);
    $reference = sanitize_text_field($body['data']['reference'] ?? '');

    tafid_marketplace_enterprise_log_event('payment.webhook.received', 'Paystack webhook received.', array('entity_type' => 'payment', 'entity_id' => $reference, 'metadata' => array('provider' => 'paystack', 'event' => $body['event'] ?? '')));

    if ($reference) {
        $verified = tafid_marketplace_enterprise_verify_paystack_reference($reference);
        if (!is_wp_error($verified)) {
            tafid_marketplace_enterprise_update_order_payment($reference, $verified);
        }
    }

    status_header(200);
    echo 'ok';
    exit;
}

function tafid_marketplace_enterprise_handle_flutterwave_webhook() {
    $settings = tafid_marketplace_option();
    $payload  = file_get_contents('php://input');
    $hash     = isset($_SERVER['HTTP_VERIF_HASH']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_VERIF_HASH'])) : '';

    if (empty($settings['flutterwave_webhook_hash']) || $hash !== $settings['flutterwave_webhook_hash']) {
        status_header(401);
        tafid_marketplace_enterprise_log_event('payment.webhook.rejected', 'Flutterwave webhook hash validation failed.', array('entity_type' => 'payment', 'severity' => 'error', 'metadata' => array('provider' => 'flutterwave')));
        exit;
    }

    $body           = json_decode($payload, true);
    $transaction_id = absint($body['data']['id'] ?? 0);
    $tx_ref         = sanitize_text_field($body['data']['tx_ref'] ?? '');

    tafid_marketplace_enterprise_log_event('payment.webhook.received', 'Flutterwave webhook received.', array('entity_type' => 'payment', 'entity_id' => $tx_ref, 'metadata' => array('provider' => 'flutterwave', 'event' => $body['event'] ?? '')));

    $verified = tafid_marketplace_enterprise_verify_flutterwave_reference($transaction_id, $tx_ref);
    if (!is_wp_error($verified)) {
        tafid_marketplace_enterprise_update_order_payment($verified['reference'], $verified);
    }

    status_header(200);
    echo 'ok';
    exit;
}

function tafid_marketplace_enterprise_store_partner_document($file) {
    tafid_marketplace_enterprise_ensure_private_upload_dir();

    if (empty($file['tmp_name']) || empty($file['name'])) {
        return new WP_Error('missing_file', 'Upload a valid government ID document.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return new WP_Error('invalid_upload', 'The uploaded document is invalid.');
    }

    if ((int) $file['size'] > 10 * 1024 * 1024) {
        return new WP_Error('file_too_large', 'Government ID uploads must be 10MB or less.');
    }

    $file_info = wp_check_filetype_and_ext($file['tmp_name'], $file['name']);
    if (empty($file_info['ext']) || !in_array(strtolower($file_info['ext']), array('jpg', 'jpeg', 'png', 'pdf'), true)) {
        return new WP_Error('invalid_file_type', 'Government ID must be a JPG, PNG, or PDF file.');
    }

    $safe_name = sanitize_file_name(wp_unique_filename(tafid_marketplace_enterprise_private_upload_dir(), $file['name']));
    $target    = trailingslashit(tafid_marketplace_enterprise_private_upload_dir()) . $safe_name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return new WP_Error('file_move_failed', 'The government ID could not be stored securely.');
    }

    return array('path' => $target, 'original_name' => sanitize_file_name($file['name']), 'mime' => $file_info['type'] ?: 'application/octet-stream', 'size' => (int) $file['size']);
}

function tafid_marketplace_enterprise_partner_document_link($partner_id, $document_name) {
    if (!$document_name || !current_user_can('tafid_review_partners')) {
        return 'Not uploaded';
    }

    return '<a href="' . esc_url(wp_nonce_url(add_query_arg(array('action' => 'tafid_marketplace_download_partner_document', 'partner_id' => $partner_id), admin_url('admin-post.php')), 'tafid_partner_document_' . $partner_id)) . '">Download</a>';
}

function tafid_marketplace_enterprise_handle_partner_document_download() {
    if (!current_user_can('tafid_review_partners')) {
        wp_die(esc_html__('You do not have permission to access this file.', 'tafid-marketplace'));
    }

    $partner_id = absint($_GET['partner_id'] ?? 0);
    check_admin_referer('tafid_partner_document_' . $partner_id);

    global $wpdb;

    $partner = $wpdb->get_row(
        $wpdb->prepare('SELECT partner_numeric_id, document_path, document_original_name, document_mime FROM ' . tafid_marketplace_table('partners') . ' WHERE id = %d LIMIT 1', $partner_id),
        ARRAY_A
    );

    if (!$partner || empty($partner['document_path']) || !file_exists($partner['document_path'])) {
        wp_die(esc_html__('The requested document could not be found.', 'tafid-marketplace'));
    }

    tafid_marketplace_enterprise_log_event('partner.document.downloaded', 'A partner government ID document was downloaded.', array('entity_type' => 'partner', 'entity_id' => $partner['partner_numeric_id']));

    nocache_headers();
    header('Content-Type: ' . $partner['document_mime']);
    header('Content-Disposition: attachment; filename="' . basename($partner['document_original_name']) . '"');
    header('Content-Length: ' . filesize($partner['document_path']));
    readfile($partner['document_path']);
    exit;
}

function tafid_marketplace_enterprise_partner_status_action_url($partner_id, $status) {
    return wp_nonce_url(
        add_query_arg(
            array(
                'action'     => 'tafid_marketplace_partner_status',
                'partner_id' => $partner_id,
                'status'     => $status,
            ),
            admin_url('admin-post.php')
        ),
        'tafid_partner_status_' . $partner_id . '_' . $status
    );
}

function tafid_marketplace_enterprise_partner_action_links($partner_id, $current_status) {
    if (!current_user_can('tafid_review_partners')) {
        return '';
    }

    $statuses = array(
        'approved'             => 'Approve',
        'pending_verification' => 'Set pending',
        'rejected'             => 'Reject',
        'suspended'            => 'Suspend',
    );

    $links = array();
    foreach ($statuses as $status => $label) {
        if ($status === $current_status) {
            continue;
        }
        $links[] = '<a href="' . esc_url(tafid_marketplace_enterprise_partner_status_action_url($partner_id, $status)) . '">' . esc_html($label) . '</a>';
    }

    return implode(' | ', $links);
}

function tafid_marketplace_enterprise_handle_partner_status_update() {
    if (!current_user_can('tafid_review_partners')) {
        wp_die(esc_html__('You do not have permission to update partner status.', 'tafid-marketplace'));
    }

    $partner_id = absint($_GET['partner_id'] ?? 0);
    $status     = sanitize_key(wp_unslash($_GET['status'] ?? ''));
    $allowed    = array('approved', 'pending_verification', 'rejected', 'suspended');

    if (!$partner_id || !in_array($status, $allowed, true)) {
        wp_die(esc_html__('The partner status request is invalid.', 'tafid-marketplace'));
    }

    check_admin_referer('tafid_partner_status_' . $partner_id . '_' . $status);

    global $wpdb;

    $partner = $wpdb->get_row(
        $wpdb->prepare('SELECT partner_numeric_id, partner_type FROM ' . tafid_marketplace_table('partners') . ' WHERE id = %d LIMIT 1', $partner_id),
        ARRAY_A
    );

    if (!$partner) {
        wp_die(esc_html__('The partner application could not be found.', 'tafid-marketplace'));
    }

    $wpdb->update(
        tafid_marketplace_table('partners'),
        array(
            'status'           => $status,
            'activation_notes' => 'Status updated to ' . $status . ' on ' . current_time('mysql'),
        ),
        array('id' => $partner_id),
        array('%s', '%s'),
        array('%d')
    );

    tafid_marketplace_enterprise_log_event(
        'partner.status.updated',
        'Partner application status updated.',
        array(
            'entity_type' => 'partner',
            'entity_id'   => $partner['partner_numeric_id'],
            'metadata'    => array('status' => $status, 'partner_type' => $partner['partner_type']),
        )
    );

    wp_safe_redirect(add_query_arg(array('page' => 'tafid-marketplace-partners', 'tafid_partner_status' => 'updated'), admin_url('admin.php')));
    exit;
}

function tafid_marketplace_enterprise_support_status_action_url($request_id, $status) {
    return wp_nonce_url(
        add_query_arg(
            array(
                'action'     => 'tafid_marketplace_support_status',
                'request_id' => $request_id,
                'status'     => $status,
            ),
            admin_url('admin-post.php')
        ),
        'tafid_support_status_' . $request_id . '_' . $status
    );
}

function tafid_marketplace_enterprise_support_action_links($request_id, $current_status) {
    if (!current_user_can('tafid_manage_marketplace')) {
        return '';
    }

    $statuses = array(
        'open'        => 'Open',
        'in_progress' => 'In progress',
        'resolved'    => 'Resolve',
        'closed'      => 'Close',
    );

    $links = array();
    foreach ($statuses as $status => $label) {
        if ($status === $current_status) {
            continue;
        }
        $links[] = '<a href="' . esc_url(tafid_marketplace_enterprise_support_status_action_url($request_id, $status)) . '">' . esc_html($label) . '</a>';
    }

    return implode(' | ', $links);
}

function tafid_marketplace_enterprise_handle_support_status_update() {
    if (!current_user_can('tafid_manage_marketplace')) {
        wp_die(esc_html__('You do not have permission to update support requests.', 'tafid-marketplace'));
    }

    $request_id = absint($_GET['request_id'] ?? 0);
    $status     = sanitize_key(wp_unslash($_GET['status'] ?? ''));
    $allowed    = array('open', 'in_progress', 'resolved', 'closed');

    if (!$request_id || !in_array($status, $allowed, true)) {
        wp_die(esc_html__('The support status request is invalid.', 'tafid-marketplace'));
    }

    check_admin_referer('tafid_support_status_' . $request_id . '_' . $status);

    global $wpdb;

    $request = $wpdb->get_row(
        $wpdb->prepare('SELECT request_number FROM ' . tafid_marketplace_table('support_requests') . ' WHERE id = %d LIMIT 1', $request_id),
        ARRAY_A
    );

    if (!$request) {
        wp_die(esc_html__('The support request could not be found.', 'tafid-marketplace'));
    }

    $wpdb->update(
        tafid_marketplace_table('support_requests'),
        array(
            'status'      => $status,
            'updated_at'  => current_time('mysql'),
            'admin_notes' => 'Status updated to ' . $status . ' on ' . current_time('mysql'),
        ),
        array('id' => $request_id),
        array('%s', '%s', '%s'),
        array('%d')
    );

    tafid_marketplace_enterprise_log_event(
        'support.request.updated',
        'Support request status updated.',
        array(
            'entity_type' => 'support_request',
            'entity_id'   => $request['request_number'],
            'metadata'    => array('status' => $status),
        )
    );

    wp_safe_redirect(add_query_arg(array('page' => 'tafid-marketplace-support', 'tafid_support_status' => 'updated'), admin_url('admin.php')));
    exit;
}

function tafid_marketplace_enterprise_handle_support_request() {
    tafid_marketplace_verify_ajax_request();

    global $wpdb;

    $requester_name  = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $requester_email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $requester_phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $request_type    = sanitize_key(wp_unslash($_POST['requestType'] ?? 'general'));
    $subject         = sanitize_text_field(wp_unslash($_POST['subject'] ?? ''));
    $message         = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $customer_id     = absint($_POST['customerId'] ?? 0);
    $partner_id      = absint($_POST['partnerId'] ?? 0);
    $wp_user_id      = get_current_user_id();
    $allowed_types   = array('general', 'order', 'payment', 'delivery', 'account', 'partner');

    if (!$requester_name || !$requester_email || !$subject || !$message) {
        wp_send_json_error(array('message' => 'Complete your name, email, subject, and request details before sending support.'), 400);
    }

    if (!in_array($request_type, $allowed_types, true)) {
        $request_type = 'general';
    }

    if ($wp_user_id && !$customer_id) {
        $customer_ids = tafid_marketplace_enterprise_get_customer_ids_by_user($wp_user_id);
        if ($customer_ids) {
            $customer_id = (int) $customer_ids[0];
        }
    }

    if ($wp_user_id && !$partner_id) {
        $partner_ids = tafid_marketplace_enterprise_get_partner_ids_by_user($wp_user_id);
        if ($partner_ids) {
            $partner_id = (int) $partner_ids[0];
        }
    }

    $table          = tafid_marketplace_table('support_requests');
    $request_number = tafid_marketplace_generate_unique_numeric_id($table, 'request_number', 10);

    $wpdb->insert(
        $table,
        array(
            'request_number'      => $request_number,
            'wp_user_id'          => $wp_user_id ? $wp_user_id : 0,
            'customer_numeric_id' => $customer_id ? $customer_id : 0,
            'partner_numeric_id'  => $partner_id ? $partner_id : 0,
            'requester_name'      => $requester_name,
            'requester_email'     => $requester_email,
            'requester_phone'     => $requester_phone,
            'request_type'        => $request_type,
            'subject'             => $subject,
            'message'             => $message,
            'status'              => 'open',
            'source'              => 'website',
            'updated_at'          => current_time('mysql'),
        ),
        array('%d', '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
    );

    if (!$wpdb->insert_id || $wpdb->last_error) {
        wp_send_json_error(array('message' => 'Support request could not be saved right now.'), 500);
    }

    tafid_marketplace_enterprise_log_event(
        'support.request.created',
        'Support request submitted successfully.',
        array(
            'actor_user_id' => $wp_user_id ?: null,
            'actor_type'    => $wp_user_id ? 'user' : 'guest',
            'entity_type'   => 'support_request',
            'entity_id'     => $request_number,
            'metadata'      => array('type' => $request_type),
        )
    );

    wp_send_json_success(
        array(
            'requestNumber' => (string) $request_number,
            'status'        => 'Open',
            'createdAt'     => current_time('mysql'),
            'message'       => 'Support request submitted successfully. We will follow up through your saved contact details.',
        )
    );
}

function tafid_marketplace_enterprise_handle_email_signup() {
    tafid_marketplace_verify_ajax_request();

    $full_name = sanitize_text_field(wp_unslash($_POST['fullName'] ?? ''));
    $email     = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone     = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $password  = (string) wp_unslash($_POST['password'] ?? '');

    if (!$full_name || !$email || !$password) {
        wp_send_json_error(array('message' => 'Complete full name, email, and password to create an account.'), 400);
    }

    if (email_exists($email)) {
        wp_send_json_error(array('message' => 'An account with this email already exists. Please sign in instead.'), 409);
    }

    $user_id = wp_insert_user(
        array(
            'user_login'   => tafid_marketplace_enterprise_unique_username($email),
            'user_pass'    => $password,
            'user_email'   => $email,
            'display_name' => $full_name,
            'role'         => 'tafid_customer',
        )
    );

    if (is_wp_error($user_id)) {
        wp_send_json_error(array('message' => $user_id->get_error_message()), 500);
    }

    if ($phone) {
        update_user_meta($user_id, 'tafid_phone', $phone);
    }
    update_user_meta($user_id, 'tafid_last_auth_provider', 'Email');

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true);

    tafid_marketplace_enterprise_log_event('auth.email.signup', 'Email account created successfully.', array('actor_user_id' => $user_id, 'actor_type' => 'user', 'entity_type' => 'user', 'entity_id' => $user_id));

    wp_send_json_success(array('message' => 'Email account created successfully.', 'redirectUrl' => tafid_marketplace_enterprise_public_url('sign-up', array('tafid_auth' => 'signup_success'))));
}

function tafid_marketplace_enterprise_handle_email_login() {
    tafid_marketplace_verify_ajax_request();

    $email    = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $password = (string) wp_unslash($_POST['password'] ?? '');
    $user     = get_user_by('email', $email);

    if (!$user) {
        wp_send_json_error(array('message' => 'No account was found for this email address.'), 404);
    }

    $signed_in = wp_signon(array('user_login' => $user->user_login, 'user_password' => $password, 'remember' => true), is_ssl());
    if (is_wp_error($signed_in)) {
        tafid_marketplace_enterprise_log_event('auth.email.login_failed', 'Email login failed.', array('entity_type' => 'auth', 'severity' => 'warn', 'metadata' => array('email' => $email)));
        wp_send_json_error(array('message' => 'The email or password is incorrect.'), 401);
    }

    update_user_meta($signed_in->ID, 'tafid_last_auth_provider', 'Email');
    tafid_marketplace_enterprise_mark_user_last_login($signed_in->ID);
    tafid_marketplace_enterprise_log_event('auth.email.login', 'Email login completed successfully.', array('actor_user_id' => $signed_in->ID, 'actor_type' => 'user', 'entity_type' => 'user', 'entity_id' => $signed_in->ID));

    wp_send_json_success(array('message' => 'Signed in successfully.', 'redirectUrl' => tafid_marketplace_enterprise_public_url('dashboard', array('tafid_auth' => 'login_success'))));
}

add_action('plugins_loaded', 'tafid_marketplace_enterprise_maybe_upgrade');
add_action('admin_menu', 'tafid_marketplace_enterprise_register_admin_menu', 20);
add_action('admin_post_nopriv_tafid_marketplace_oauth_start', 'tafid_marketplace_enterprise_handle_oauth_start');
add_action('admin_post_tafid_marketplace_oauth_start', 'tafid_marketplace_enterprise_handle_oauth_start');
add_action('admin_post_nopriv_tafid_marketplace_oauth_callback', 'tafid_marketplace_enterprise_handle_oauth_callback');
add_action('admin_post_tafid_marketplace_oauth_callback', 'tafid_marketplace_enterprise_handle_oauth_callback');
add_action('admin_post_nopriv_tafid_marketplace_payment_callback', 'tafid_marketplace_enterprise_handle_payment_callback');
add_action('admin_post_tafid_marketplace_payment_callback', 'tafid_marketplace_enterprise_handle_payment_callback');
add_action('admin_post_nopriv_tafid_marketplace_paystack_webhook', 'tafid_marketplace_enterprise_handle_paystack_webhook');
add_action('admin_post_tafid_marketplace_paystack_webhook', 'tafid_marketplace_enterprise_handle_paystack_webhook');
add_action('admin_post_nopriv_tafid_marketplace_flutterwave_webhook', 'tafid_marketplace_enterprise_handle_flutterwave_webhook');
add_action('admin_post_tafid_marketplace_flutterwave_webhook', 'tafid_marketplace_enterprise_handle_flutterwave_webhook');
add_action('admin_post_tafid_marketplace_download_partner_document', 'tafid_marketplace_enterprise_handle_partner_document_download');
add_action('admin_post_tafid_marketplace_partner_status', 'tafid_marketplace_enterprise_handle_partner_status_update');
add_action('admin_post_tafid_marketplace_support_status', 'tafid_marketplace_enterprise_handle_support_status_update');
add_action('wp_ajax_nopriv_tafid_auth_email_signup', 'tafid_marketplace_enterprise_handle_email_signup');
add_action('wp_ajax_tafid_auth_email_signup', 'tafid_marketplace_enterprise_handle_email_signup');
add_action('wp_ajax_nopriv_tafid_auth_email_login', 'tafid_marketplace_enterprise_handle_email_login');
add_action('wp_ajax_tafid_auth_email_login', 'tafid_marketplace_enterprise_handle_email_login');
add_action('wp_ajax_nopriv_tafid_support_request', 'tafid_marketplace_enterprise_handle_support_request');
add_action('wp_ajax_tafid_support_request', 'tafid_marketplace_enterprise_handle_support_request');


