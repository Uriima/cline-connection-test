<?php
get_header();

$selected_location = sanitize_key(wp_unslash($_GET['location'] ?? ''));
$selected_market = sanitize_key(wp_unslash($_GET['market'] ?? ''));
$location_options = cookonline_tafid_market_location_options();
$market_options = cookonline_tafid_port_harcourt_markets();
$categories = cookonline_tafid_market_categories();
$market_context = ('port-harcourt' === $selected_location && isset($market_options[$selected_market])) ? cookonline_tafid_market_context($selected_market) : null;
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="page-section">
        <div class="page-container">
            <?php if (!$selected_location) : ?>
                <article class="card info-card market-selector-card">
                    <p class="eyebrow"><?php esc_html_e('MARKETS', 'cookonline-tafid'); ?></p>
                    <h1><?php esc_html_e('Choose your shopping location', 'cookonline-tafid'); ?></h1>
                    <p class="lead"><?php esc_html_e('Select your city to see available local markets.', 'cookonline-tafid'); ?></p>
                    <form class="form-stack market-selector-form" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" data-market-location-form>
                        <label class="field field-full">
                            <span><?php esc_html_e('Shopping location', 'cookonline-tafid'); ?></span>
                            <span class="cook-select-wrap">
                                <select class="cook-select" name="location" required>
                                    <?php foreach ($location_options as $value => $label) : ?>
                                        <option value="<?php echo esc_attr($value); ?>"<?php selected($selected_location, $value); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </span>
                        </label>
                        <button class="button button-primary market-selector-submit" type="submit"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></button>
                    </form>
                </article>
            <?php elseif ('port-harcourt' === $selected_location && !$selected_market) : ?>
                <article class="card info-card market-selector-card">
                    <p class="eyebrow"><?php esc_html_e('PORT HARCOURT IS ACTIVE', 'cookonline-tafid'); ?></p>
                    <h1><?php esc_html_e('Choose a Port Harcourt Market', 'cookonline-tafid'); ?></h1>
                    <form class="form-stack market-selector-form" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>" data-market-selector-form>
                        <input type="hidden" name="location" value="port-harcourt">
                        <label class="field field-full">
                            <span><?php esc_html_e('Select market', 'cookonline-tafid'); ?></span>
                            <span class="cook-select-wrap">
                                <select class="cook-select" name="market" required>
                                    <option value=""><?php esc_html_e('Select market', 'cookonline-tafid'); ?></option>
                                    <?php foreach ($market_options as $value => $label) : ?>
                                        <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </span>
                        </label>
                        <button class="button button-primary market-selector-submit" type="submit"><?php esc_html_e('Shop selected market', 'cookonline-tafid'); ?></button>
                    </form>
                </article>
            <?php elseif (in_array($selected_location, array('lagos', 'abuja'), true)) : ?>
                <article class="card info-card">
                    <p class="eyebrow"><?php echo esc_html(strtoupper(str_replace('-', ' ', $selected_location))); ?></p>
                    <h1><?php echo esc_html(sprintf(__('CookOnline is coming soon to %s.', 'cookonline-tafid'), $location_options[$selected_location])); ?></h1>
                    <p class="lead"><?php esc_html_e('We are preparing local-market ingredient shopping for your city.', 'cookonline-tafid'); ?></p>
                    <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>"><?php esc_html_e('Back to location selection', 'cookonline-tafid'); ?></a>
                </article>
            <?php elseif ($market_context) : ?>
                <section class="market-catalogue">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php echo esc_html(strtoupper($market_context['context'])); ?></p>
                        <h1><?php echo esc_html($market_context['name'] . ' ingredients'); ?></h1>
                    </div>

                    <div class="catalogue-toolbar card">
                        <form class="catalogue-toolbar__search" method="get" action="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>">
                            <input type="hidden" name="location" value="<?php echo esc_attr($selected_location); ?>">
                            <input type="hidden" name="market" value="<?php echo esc_attr($selected_market); ?>">
                            <label class="screen-reader-text" for="marketProductSearch"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></label>
                            <input id="marketProductSearch" type="search" name="q" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>" value="<?php echo esc_attr(wp_unslash($_GET['q'] ?? '')); ?>" data-product-search>
                        </form>

                        <div class="catalogue-toolbar__meta">
                            <span class="chip"><?php echo esc_html($location_options[$selected_location] ?? ''); ?></span>
                            <span class="chip"><?php echo esc_html($market_context['name']); ?></span>
                            <a class="chip chip--link" href="<?php echo esc_url(add_query_arg('location', 'port-harcourt', cookonline_tafid_page_url('markets'))); ?>"><?php esc_html_e('Change market', 'cookonline-tafid'); ?></a>
                        </div>

                        <div class="catalogue-toolbar__categories" data-category-row>
                            <?php foreach ($categories as $slug => $label) : ?>
                                <button type="button" class="chip chip--category<?php echo 'all' === $slug ? ' is-active' : ''; ?>" data-category-filter="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="catalogue-toolbar__filters">
                            <label class="field">
                                <span><?php esc_html_e('Sort', 'cookonline-tafid'); ?></span>
                                <select data-sort-select>
                                    <option value="default"><?php esc_html_e('Featured', 'cookonline-tafid'); ?></option>
                                    <option value="price-asc"><?php esc_html_e('Price: low to high', 'cookonline-tafid'); ?></option>
                                    <option value="price-desc"><?php esc_html_e('Price: high to low', 'cookonline-tafid'); ?></option>
                                    <option value="name-asc"><?php esc_html_e('Name: A to Z', 'cookonline-tafid'); ?></option>
                                </select>
                            </label>
                            <label class="field">
                                <span><?php esc_html_e('Availability', 'cookonline-tafid'); ?></span>
                                <select data-availability-filter>
                                    <option value="all"><?php esc_html_e('All items', 'cookonline-tafid'); ?></option>
                                    <option value="in"><?php esc_html_e('In stock only', 'cookonline-tafid'); ?></option>
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="product-grid" id="marketProductGrid">
                        <?php foreach ($market_context['products'] as $product) : ?>
                            <article class="product-card" data-product-card data-name="<?php echo esc_attr(strtolower($product['name'])); ?>" data-category="<?php echo esc_attr($product['category']); ?>" data-price="<?php echo esc_attr($product['price']); ?>" data-stock="<?php echo esc_attr($product['stock']); ?>">
                                <div class="product-card__media">
                                    <img src="<?php echo esc_url(cookonline_tafid_asset_url('assets/images/placeholder.svg')); ?>" alt="">
                                </div>
                                <span class="product-card__tag"><?php echo esc_html($product['tag']); ?></span>
                                <h2><?php echo esc_html($product['name']); ?></h2>
                                <p class="product-card__unit"><?php echo esc_html($categories[$product['category']] . ' · ' . $product['unit']); ?></p>
                                <p class="product-card__price"><?php echo esc_html(cookonline_tafid_ngn($product['price'])); ?></p>
                                <?php if ('out' === $product['stock']) : ?>
                                    <span class="stock-pill stock-pill--out"><?php esc_html_e('Out of stock', 'cookonline-tafid'); ?></span>
                                <?php else : ?>
                                    <div class="product-card__actions" data-cart-controls data-product-key="<?php echo esc_attr($product['slug']); ?>" data-product-name="<?php echo esc_attr($product['name']); ?>" data-product-price="<?php echo esc_attr($product['price']); ?>" data-product-unit="<?php echo esc_attr($product['unit']); ?>" data-product-category="<?php echo esc_attr($categories[$product['category']]); ?>" data-product-source="<?php echo esc_attr($market_context['name']); ?>">
                                        <button type="button" class="button button-primary button-small" data-add-to-cart><?php esc_html_e('Add', 'cookonline-tafid'); ?></button>
                                        <div class="quantity-stepper" hidden>
                                            <button type="button" class="stepper-button" data-qty-minus>-</button>
                                            <span class="stepper-count" data-qty-count>1</span>
                                            <button type="button" class="stepper-button" data-qty-plus>+</button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php else : ?>
                <article class="card info-card">
                    <h1><?php esc_html_e('Select a valid market to continue.', 'cookonline-tafid'); ?></h1>
                    <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>"><?php esc_html_e('Back to location selection', 'cookonline-tafid'); ?></a>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();

