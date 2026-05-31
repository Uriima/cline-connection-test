<?php
if (!defined('ABSPATH')) {
    exit;
}

$logo = get_template_directory_uri() . '/assets/images/cookonline_logo_transparent.png';
$current_url = home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''));
$sign_in_url = cookonline_tafid_sign_in_url($current_url, 'checkout', cookonline_tafid_current_referral_code());
$selected_market = sanitize_key(wp_unslash($_GET['market'] ?? ''));
$catalogue_markets = array('market-a', 'market-b', 'market-c');
$is_selected_market_catalogue = is_page('markets') && in_array($selected_market, $catalogue_markets, true);
$use_pre_market_header = !$is_selected_market_catalogue && (is_front_page() || is_page('meals') || is_page('markets'));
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
<?php if ($use_pre_market_header) : ?>
    <header class="site-header cook-header--pre-market">
        <div class="cook-pre-market-header">
            <a class="cook-pre-market-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url($logo); ?>" alt="<?php esc_attr_e('CookOnline', 'cookonline-tafid'); ?>">
            </a>

            <form class="cook-pre-market-search" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>">
                <label class="screen-reader-text" for="preMarketIngredientSearch"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></label>
                <input id="preMarketIngredientSearch" type="search" name="q" aria-label="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" value="<?php echo esc_attr(wp_unslash($_GET['q'] ?? '')); ?>">
            </form>

            <nav class="cook-pre-market-actions" aria-label="<?php esc_attr_e('Shopping shortcuts', 'cookonline-tafid'); ?>">
                <a class="cook-pre-market-button" href="<?php echo esc_url(cookonline_tafid_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                <a class="cook-pre-market-button cook-pre-market-location" href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>"><?php esc_html_e('Choose location', 'cookonline-tafid'); ?></a>
            </nav>

            <a class="cook-pre-market-button cook-pre-market-cart" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>" id="siteHeaderCart">
                <span><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                <span class="site-nav__cart-meta" id="siteHeaderCartMeta" hidden></span>
            </a>
        </div>
    </header>
<?php else : ?>
    <header class="site-header">
        <div class="site-header__inner">
            <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <img class="site-brand__image" src="<?php echo esc_url($logo); ?>" alt="<?php esc_attr_e('CookOnline', 'cookonline-tafid'); ?>">
            </a>

            <form class="site-search" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>">
                <label class="screen-reader-text" for="headerIngredientSearch"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></label>
                <input id="headerIngredientSearch" type="search" name="q" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" value="<?php echo esc_attr(wp_unslash($_GET['q'] ?? '')); ?>">
            </form>

            <nav class="site-nav" aria-label="<?php esc_attr_e('Primary navigation', 'cookonline-tafid'); ?>">
                <a href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" class="site-nav__link site-nav__link--location"><?php esc_html_e('Choose location', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url(cookonline_tafid_page_url('meals')); ?>" class="site-nav__link"><?php esc_html_e('Meals', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" class="site-nav__link"><?php esc_html_e('Buy Ingredients', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url(cookonline_tafid_page_url('partners')); ?>" class="site-nav__link"><?php esc_html_e('Partners', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url(home_url('/support/')); ?>" class="site-nav__link"><?php esc_html_e('Support', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url($sign_in_url); ?>" class="site-nav__action"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                <a href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>" class="site-nav__cart" id="siteHeaderCart">
                    <span class="site-nav__cart-label"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                    <span class="site-nav__cart-meta" id="siteHeaderCartMeta" hidden></span>
                </a>
            </nav>
        </div>
    </header>
<?php endif; ?>

