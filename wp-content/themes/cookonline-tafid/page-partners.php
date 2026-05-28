<?php
get_header();

$support_page = cookonline_tafid_page_url('support');
$partner_cards = array(
    array(
        'slug'        => 'food-vendor',
        'title'       => __('Food Vendor', 'cookonline-tafid'),
        'description' => __('A person or business that cooks and sells food.', 'cookonline-tafid'),
    ),
    array(
        'slug'        => 'delivery-vendor',
        'title'       => __('Delivery Vendor', 'cookonline-tafid'),
        'description' => __('Bike or car delivery partner.', 'cookonline-tafid'),
    ),
    array(
        'slug'        => 'market-agent',
        'title'       => __('Market Agent', 'cookonline-tafid'),
        'description' => __('Buys ingredients from market and hands them over to delivery vendors.', 'cookonline-tafid'),
    ),
);
?>
<main class="site-main" id="siteMain" data-cook-page="partners">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Partners', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Partner with Tafid', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Choose the partner role that fits how you want to work with CookOnline.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="feature-grid feature-grid--three">
                <?php foreach ($partner_cards as $card) : ?>
                    <article class="card partner-card">
                        <div class="option-card__badge"><?php echo esc_html(strtoupper(substr($card['title'], 0, 1))); ?></div>
                        <h2><?php echo esc_html($card['title']); ?></h2>
                        <p><?php echo esc_html($card['description']); ?></p>
                        <a class="button button-primary" href="<?php echo esc_url(add_query_arg('partner', $card['slug'], $support_page)); ?>"><?php esc_html_e('Start partner signup', 'cookonline-tafid'); ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
