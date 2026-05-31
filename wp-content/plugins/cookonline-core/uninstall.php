<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }
if ( ! defined( 'COOKONLINE_CORE_DELETE_DATA' ) || ! COOKONLINE_CORE_DELETE_DATA ) { return; }
delete_option( 'cookonline_core_settings' );
foreach ( array( 'cookonline_market', 'cookonline_product' ) as $type ) { $posts = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ); foreach ( $posts as $id ) { wp_delete_post( $id, true ); } }
