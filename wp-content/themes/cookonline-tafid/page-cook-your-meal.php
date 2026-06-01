<?php
get_header();
$meal_types = cookonline_get_meal_types();
$servings = cookonline_get_serving_options();
$delivery_cities = cookonline_get_delivery_cities();
?>
<main class="site-main" id="siteMain" data-cook-page="cook-your-meal">
    <section class="page-section">
        <div class="page-container cook-meal-builder" data-cook-meal-builder data-delivery-pricing="future-distance-pricing" data-cost-per-km="" data-cost-per-mile="">
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('COOK YOUR MEAL', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Cook your meal', 'cookonline-tafid'); ?></h1>
                <p class="lead"><?php esc_html_e('Choose a meal type, select servings, adjust ingredients, and send everything to your cart.', 'cookonline-tafid'); ?></p>
            </div>

            <ol class="cook-flow-steps" aria-label="<?php esc_attr_e('Cook your meal progress', 'cookonline-tafid'); ?>">
                <?php foreach (array('Meal', 'Type', 'Servings', 'Ingredients', 'Delivery', 'Cart') as $index => $step) : ?>
                    <li class="cook-flow-step<?php echo 0 === $index ? ' is-active' : ''; ?>" data-builder-step="<?php echo esc_attr($index + 1); ?>"><?php echo esc_html(($index + 1) . '. ' . $step); ?></li>
                <?php endforeach; ?>
            </ol>

            <div class="cook-meal-builder-grid">
                <div class="cook-meal-builder-main">
                    <section class="cook-meal-builder-card">
                        <p class="eyebrow"><?php esc_html_e('BUILD YOUR BASKET', 'cookonline-tafid'); ?></p>
                        <div class="cook-meal-builder-fields">
                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Meal type', 'cookonline-tafid'); ?></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-meal-type required>
                                        <option value=""><?php esc_html_e('Select meal type', 'cookonline-tafid'); ?></option>
                                        <?php foreach ($meal_types as $slug => $label) : ?>
                                            <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                            </label>

                            <label class="cook-meal-builder-field" data-subtype-field hidden>
                                <span data-subtype-label><?php esc_html_e('Meal type', 'cookonline-tafid'); ?></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-meal-subtype required disabled>
                                        <option value=""><?php esc_html_e('Select type', 'cookonline-tafid'); ?></option>
                                    </select>
                                </span>
                            </label>

                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Number of servings', 'cookonline-tafid'); ?></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-serving-count required>
                                        <?php foreach ($servings as $serving) : ?>
                                            <option value="<?php echo esc_attr($serving); ?>"><?php echo esc_html(sprintf(_n('%d serving', '%d servings', $serving, 'cookonline-tafid'), $serving)); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                                <small><?php esc_html_e('1 serving means food portion for 1 adult.', 'cookonline-tafid'); ?></small>
                            </label>
                        </div>
                    </section>

                    <section class="cook-meal-builder-card cook-ingredient-builder" data-ingredient-section hidden>
                        <div>
                            <p class="eyebrow"><?php esc_html_e('INGREDIENTS', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Suggested ingredient basket', 'cookonline-tafid'); ?></h2>
                            <p class="cook-flow-note"><?php esc_html_e('Quantities scale with servings. Adjust any value or remove any ingredient before adding to cart.', 'cookonline-tafid'); ?></p>
                        </div>
                        <div class="cook-ingredient-list" data-ingredient-list></div>
                    </section>

                    <section class="cook-meal-builder-card cook-delivery-estimate">
                        <div>
                            <p class="eyebrow"><?php esc_html_e('DELIVERY', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Delivery location', 'cookonline-tafid'); ?></h2>
                            <p class="cook-flow-note"><?php esc_html_e('Delivery cost will be estimated based on distance when checkout pricing is enabled.', 'cookonline-tafid'); ?></p>
                        </div>
                        <div class="cook-meal-builder-fields">
                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Delivery city', 'cookonline-tafid'); ?></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-delivery-city required>
                                        <option value=""><?php esc_html_e('Select delivery city', 'cookonline-tafid'); ?></option>
                                        <?php foreach ($delivery_cities as $slug => $label) : ?>
                                            <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                            </label>
                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Delivery area / address', 'cookonline-tafid'); ?></span>
                                <input type="text" data-delivery-area required>
                            </label>
                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Optional landmark', 'cookonline-tafid'); ?></span>
                                <input type="text" data-delivery-landmark>
                            </label>
                            <p class="cook-distance-placeholder" data-delivery-distance><?php esc_html_e('Distance calculation: enabled later with Google Maps pricing.', 'cookonline-tafid'); ?></p>
                        </div>
                    </section>
                </div>

                <aside class="cook-meal-summary">
                    <p class="eyebrow"><?php esc_html_e('SUMMARY', 'cookonline-tafid'); ?></p>
                    <h2 data-meal-summary-title><?php esc_html_e('Select a meal to begin', 'cookonline-tafid'); ?></h2>
                    <dl class="cook-meal-summary-list">
                        <div><dt><?php esc_html_e('Servings', 'cookonline-tafid'); ?></dt><dd data-meal-summary-servings>1</dd></div>
                        <div><dt><?php esc_html_e('Ingredients', 'cookonline-tafid'); ?></dt><dd data-meal-summary-count>0</dd></div>
                        <div><dt><?php esc_html_e('Delivery', 'cookonline-tafid'); ?></dt><dd><?php esc_html_e('Distance estimate at checkout', 'cookonline-tafid'); ?></dd></div>
                    </dl>
                    <p><?php esc_html_e('Estimated ingredient subtotal', 'cookonline-tafid'); ?></p>
                    <strong class="cook-meal-summary-total" data-meal-subtotal><?php echo esc_html(cookonline_tafid_ngn(0)); ?></strong>
                    <p class="cook-meal-validation notice-card notice-card--error" data-meal-validation hidden></p>
                    <button class="button button-primary" type="button" data-process-meal-order><?php esc_html_e('Add ingredients to cart', 'cookonline-tafid'); ?></button>
                    <div class="cook-meal-success" data-meal-cart-success hidden>
                        <p><?php esc_html_e('Ingredients added to cart.', 'cookonline-tafid'); ?></p>
                        <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
                        <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('checkout')); ?>"><?php esc_html_e('Proceed to checkout', 'cookonline-tafid'); ?></a>
                        <button class="cook-meal-continue" type="button" data-continue-editing><?php esc_html_e('Continue editing', 'cookonline-tafid'); ?></button>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
