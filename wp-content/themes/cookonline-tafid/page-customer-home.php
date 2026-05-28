<?php
get_header();

$customer_cards = array(
    array(
        'title'       => __('Cook your meal', 'cookonline-tafid'),
        'description' => __('Select a dish and get the required ingredients.', 'cookonline-tafid'),
        'url'         => cookonline_tafid_page_url('cook-your-meal'),
        'label'       => __('Cook your meal', 'cookonline-tafid'),
        'state'       => '',
    ),
    array(
        'title'       => __('Buy ingredients from local market', 'cookonline-tafid'),
        'description' => __('Shop ingredients from nearby markets.', 'cookonline-tafid'),
        'url'         => cookonline_tafid_page_url('markets'),
        'label'       => __('Buy ingredients', 'cookonline-tafid'),
        'state'       => '',
    ),
    array(
        'title'       => __('Cart', 'cookonline-tafid'),
        'description' => __('Pick up where you left off and head to checkout when ready.', 'cookonline-tafid'),
        'url'         => cookonline_tafid_page_url('cart'),
        'label'       => __('View cart', 'cookonline-tafid'),
        'state'       => '',
    ),
    array(
        'title'       => __('Order history', 'cookonline-tafid'),
        'description' => __('Your completed order timeline will appear here soon.', 'cookonline-tafid'),
        'url'         => '',
        'label'       => __('Coming soon', 'cookonline-tafid'),
        'state'       => 'placeholder',
    ),
    array(
        'title'       => __('Reorder', 'cookonline-tafid'),
        'description' => __('Quick reordering from your past baskets will be available soon.', 'cookonline-tafid'),
        'url'         => '',
        'label'       => __('Coming soon', 'cookonline-tafid'),
        'state'       => 'placeholder',
    ),
);
?>
<main class="site-main" id="siteMain" data-cook-page="customer-home">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Customer home', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('What would you like to do today?', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Start with a meal, shop ingredients, or continue with the basket you already built.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="feature-grid feature-grid--three">
                <?php foreach ($customer_cards as $card) : ?>
                    <article class="card partner-card<?php echo 'placeholder' === $card['state'] ? ' partner-card--placeholder' : ''; ?>">
                        <h2><?php echo esc_html($card['title']); ?></h2>
                        <p><?php echo esc_html($card['description']); ?></p>
                        <?php if ($card['url']) : ?>
                            <a class="button button-primary" href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['label']); ?></a>
                        <?php else : ?>
                            <span class="pill-tag"><?php echo esc_html($card['label']); ?></span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
