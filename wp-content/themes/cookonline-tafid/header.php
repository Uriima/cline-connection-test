<?php
if (!defined('ABSPATH')) {
    exit;
}

$logo = get_template_directory_uri() . '/assets/images/cookonline_logo_transparent.png';
$current_url = home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''));
$sign_in_url = cookonline_tafid_sign_in_url($current_url, 'checkout', cookonline_tafid_current_referral_code());
$signup_url = cookonline_tafid_signup_url('checkout', cookonline_tafid_current_referral_code(), $current_url);
$markets_url = cookonline_tafid_page_url('markets');
$catalogue_url = add_query_arg(
    array(
        'location' => 'port-harcourt',
        'market'   => 'market-a',
    ),
    $markets_url
);
$search_suggestions = array('Tomatoes', 'Pepper', 'Rice', 'Yam', 'Garri', 'Egusi', 'Crayfish', 'Chicken', 'Palm Oil', 'Maggi Cubes');
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header cook-site-header">
    <div class="cook-header-inner">
        <a class="cook-header-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo esc_url($logo); ?>" alt="<?php esc_attr_e('CookOnline', 'cookonline-tafid'); ?>">
        </a>

        <div class="cook-header-search">
            <form class="cook-search-form" method="get" action="<?php echo esc_url($markets_url); ?>">
                <label class="screen-reader-text" for="headerIngredientSearch"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></label>
                <input class="cook-search-input" id="headerIngredientSearch" type="search" name="q" aria-label="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" aria-controls="cookSearchSuggestions" aria-expanded="false" autocomplete="off" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" value="<?php echo esc_attr(wp_unslash($_GET['q'] ?? '')); ?>" data-header-search>
                <button class="cook-search-button" type="submit" aria-label="<?php esc_attr_e('Search ingredients', 'cookonline-tafid'); ?>"><svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m16 16 4 4"></path></svg></button>
            </form>
            <div class="cook-search-suggestions" id="cookSearchSuggestions" data-header-suggestions hidden>
                <p class="cook-header-dropdown-title"><?php esc_html_e('Popular ingredients', 'cookonline-tafid'); ?></p>
                <div class="cook-search-suggestions-list">
                    <?php foreach ($search_suggestions as $suggestion) : ?>
                        <a href="<?php echo esc_url(add_query_arg('q', $suggestion, $catalogue_url)); ?>"><?php echo esc_html($suggestion); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="cook-header-actions">
            <div class="cook-header-dropdown-wrap">
                <a class="cook-header-control cook-header-toggle" href="<?php echo esc_url($sign_in_url); ?>" aria-controls="cookLoginMenu" aria-expanded="false" aria-haspopup="true" data-header-login-toggle>
                    <svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20c.8-3.5 3.1-5.5 7-5.5s6.2 2 7 5.5"></path></svg>
                    <span><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></span>
                    <span class="cook-header-chevron" aria-hidden="true"></span>
                </a>
                <div class="cook-header-dropdown cook-login-menu" id="cookLoginMenu" data-header-login-menu data-header-dropdown hidden>
                    <div class="cook-header-dropdown-head">
                        <p class="cook-header-dropdown-title"><?php esc_html_e('Your CookOnline account', 'cookonline-tafid'); ?></p>
                        <button class="cook-header-dropdown-close" type="button" aria-label="<?php esc_attr_e('Close account menu', 'cookonline-tafid'); ?>" data-header-dropdown-close>&times;</button>
                    </div>
                    <a class="cook-header-dropdown-item" href="<?php echo esc_url($sign_in_url); ?>">
                        <strong><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></strong>
                        <span><?php esc_html_e('Access your cart, history, and saved plans.', 'cookonline-tafid'); ?></span>
                    </a>
                    <a class="cook-header-dropdown-item" href="<?php echo esc_url($signup_url); ?>">
                        <strong><?php esc_html_e('Create account', 'cookonline-tafid'); ?></strong>
                        <span><?php esc_html_e('Start your CookOnline account.', 'cookonline-tafid'); ?></span>
                    </a>
                </div>
            </div>

            <div class="cook-header-dropdown-wrap cook-header-dropdown-wrap--location">
                <a class="cook-header-control cook-header-toggle" href="<?php echo esc_url($markets_url); ?>" aria-controls="cookLocationMenu" aria-expanded="false" aria-haspopup="true" data-header-location-toggle>
                    <svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21s6-5.1 6-11a6 6 0 1 0-12 0c0 5.9 6 11 6 11Z"></path><circle cx="12" cy="10" r="2"></circle></svg>
                    <span><?php esc_html_e('Choose location', 'cookonline-tafid'); ?></span>
                    <span class="cook-header-chevron" aria-hidden="true"></span>
                </a>
                <div class="cook-header-dropdown cook-location-menu cook-delivery-checker" id="cookLocationMenu" data-header-location-menu data-header-dropdown hidden>
                    <div class="cook-header-dropdown-head cook-delivery-checker-head">
                        <div>
                            <p class="cook-header-dropdown-title"><?php esc_html_e('Check delivery', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Check if we deliver to you', 'cookonline-tafid'); ?></h2>
                            <span><?php esc_html_e('Choose an active CookOnline city or search your area.', 'cookonline-tafid'); ?></span>
                        </div>
                        <button class="cook-header-dropdown-close" type="button" aria-label="<?php esc_attr_e('Close location menu', 'cookonline-tafid'); ?>" data-header-dropdown-close>&times;</button>
                    </div>

                    <form class="cook-delivery-checker-form" method="get" action="<?php echo esc_url($markets_url); ?>">
                        <label for="cookDeliverySearch"><?php esc_html_e('Enter your city or area', 'cookonline-tafid'); ?></label>
                        <div class="cook-delivery-search-row">
                            <input id="cookDeliverySearch" type="search" name="delivery_area" placeholder="<?php esc_attr_e('Enter Port Harcourt area', 'cookonline-tafid'); ?>">
                            <button type="submit" aria-label="<?php esc_attr_e('Search delivery area', 'cookonline-tafid'); ?>"><svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m16 16 4 4"></path></svg></button>
                        </div>
                    </form>

                    <a class="cook-delivery-map-button" href="<?php echo esc_url(add_query_arg('location', 'port-harcourt', $markets_url)); ?>">
                        <svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21s6-5.1 6-11a6 6 0 1 0-12 0c0 5.9 6 11 6 11Z"></path><circle cx="12" cy="10" r="2"></circle></svg>
                        <?php esc_html_e('View Port Harcourt markets', 'cookonline-tafid'); ?>
                    </a>

                    <div class="cook-delivery-location-list" role="list" aria-label="<?php esc_attr_e('CookOnline delivery locations', 'cookonline-tafid'); ?>">
                        <a class="cook-delivery-location-row is-active" role="listitem" href="<?php echo esc_url(add_query_arg('location', 'port-harcourt', $markets_url)); ?>">
                            <span class="cook-delivery-location-pin" aria-hidden="true">⌖</span>
                            <span><strong><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?></strong><small><?php esc_html_e('Delivery active', 'cookonline-tafid'); ?></small></span>
                            <span class="cook-delivery-location-arrow" aria-hidden="true">›</span>
                        </a>
                        <a class="cook-delivery-location-row is-coming-soon" role="listitem" href="<?php echo esc_url(add_query_arg('location', 'lagos', $markets_url)); ?>">
                            <span class="cook-delivery-location-pin" aria-hidden="true">⌖</span>
                            <span><strong><?php esc_html_e('Lagos', 'cookonline-tafid'); ?></strong><small><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></small></span>
                            <span class="cook-delivery-location-arrow" aria-hidden="true">›</span>
                        </a>
                        <a class="cook-delivery-location-row is-coming-soon" role="listitem" href="<?php echo esc_url(add_query_arg('location', 'abuja', $markets_url)); ?>">
                            <span class="cook-delivery-location-pin" aria-hidden="true">⌖</span>
                            <span><strong><?php esc_html_e('Abuja', 'cookonline-tafid'); ?></strong><small><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></small></span>
                            <span class="cook-delivery-location-arrow" aria-hidden="true">›</span>
                        </a>
                    </div>

                    <div class="cook-delivery-checker-account">
                        <p><?php esc_html_e('Sign in or register to save delivery details for faster checkout.', 'cookonline-tafid'); ?></p>
                        <a href="<?php echo esc_url($sign_in_url); ?>"><?php esc_html_e('Sign in or register', 'cookonline-tafid'); ?></a>
                    </div>
                    <a class="cook-header-dropdown-footer" href="<?php echo esc_url($markets_url); ?>"><?php esc_html_e('View all locations', 'cookonline-tafid'); ?></a>
                </div>
            </div>
        </div>

        <a class="cook-header-control cook-cart-button" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>" id="siteHeaderCart">
            <svg class="cook-header-icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 1.9-1.4L20 8H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="17" cy="20" r="1"></circle></svg>
            <span><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
            <span class="cook-cart-button-meta" id="siteHeaderCartMeta" hidden></span>
        </a>
    </div>

    <nav class="cook-header-nav" aria-label="<?php esc_attr_e('Shopping navigation', 'cookonline-tafid'); ?>">
        <div class="cook-header-nav-inner">
            <a class="cook-header-nav-link" href="<?php echo esc_url(cookonline_tafid_page_url('meals')); ?>"><?php esc_html_e('Meals', 'cookonline-tafid'); ?></a>
            <a class="cook-header-nav-link" href="<?php echo esc_url($markets_url); ?>"><?php esc_html_e('Buy Ingredients', 'cookonline-tafid'); ?></a>
            <a class="cook-header-nav-link" href="<?php echo esc_url(cookonline_tafid_page_url('partners')); ?>"><?php esc_html_e('Partners', 'cookonline-tafid'); ?></a>
            <a class="cook-header-nav-link" href="<?php echo esc_url(home_url('/support/')); ?>"><?php esc_html_e('Support', 'cookonline-tafid'); ?></a>
        </div>
    </nav>
</header>
