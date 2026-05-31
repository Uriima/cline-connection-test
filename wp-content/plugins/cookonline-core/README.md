# CookOnline Core

Fresh standalone backend plugin for the **CookOnline by Tafid** marketplace theme.

## Install

1. Upload `cookonline-core` to `wp-content/plugins/`.
2. Activate **CookOnline Core** in WordPress.
3. Open **CookOnline** in wp-admin to manage markets, ingredients, imports, and settings.

Activation seeds three Port Harcourt markets and an initial ingredient catalog only when matching records do not already exist. The plugin stores content in the fresh `cookonline_market` and `cookonline_product` post types and uses no custom database tables.

## Theme helpers

- `cookonline_core_get_active_markets( $city )`
- `cookonline_core_get_market_by_code( $city, $market_code )`
- `cookonline_core_get_active_products( $city, $market_code, $args = array() )`
- `cookonline_core_get_categories( $city, $market_code )`
- `cookonline_core_get_settings()`
- `cookonline_core_generate_customer_id( $user_id )`

## REST endpoints

- `/wp-json/cookonline/v1/markets?city=port-harcourt`
- `/wp-json/cookonline/v1/products?city=port-harcourt&market=market-a`

Uninstall preserves data unless `COOKONLINE_CORE_DELETE_DATA` is explicitly defined as `true`.
