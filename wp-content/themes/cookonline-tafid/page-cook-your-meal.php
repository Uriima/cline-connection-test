<?php
get_header();
$meal_types = cookonline_get_meal_types();
$servings = cookonline_get_serving_options();
$delivery_cities = cookonline_get_delivery_cities();
?>
<main class="site-main" id="siteMain" data-cook-page="cook-your-meal">
    <section class="page-section cook-meal-page-section">
        <div class="page-container cook-meal-builder" data-cook-meal-builder data-delivery-pricing="future-distance-pricing" data-cost-per-km="<?php echo esc_attr(cookonline_get_delivery_rates()['costPerKm']); ?>" data-cost-per-mile="<?php echo esc_attr(cookonline_get_delivery_rates()['costPerMile']); ?>">
            <div class="cook-meal-hero">
                <h1><?php esc_html_e('Cook your meal', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Choose a meal, set servings, adjust ingredients, and send everything to your cart.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="cook-meal-builder-grid">
                <div class="cook-meal-builder-main">
                    <section class="cook-meal-builder-card cook-meal-form-card">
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

                            <div class="cook-meal-builder-field" data-subtype-field hidden>
                                <label for="cookMealSubtype"><span data-subtype-label><?php esc_html_e('Meal type', 'cookonline-tafid'); ?></span></label>
                                <span class="cook-select-wrap" data-subtype-select-wrap>
                                    <select class="cook-select cook-meal-builder-select" id="cookMealSubtype" data-meal-subtype required disabled>
                                        <option value=""><?php esc_html_e('Select type', 'cookonline-tafid'); ?></option>
                                    </select>
                                </span>
                                <div class="cook-meal-combobox" data-soup-combobox hidden>
                                    <input type="search" role="combobox" aria-expanded="false" aria-controls="cookSoupSuggestions" autocomplete="off" placeholder="<?php esc_attr_e('Search soup type', 'cookonline-tafid'); ?>" data-meal-subtype-search>
                                    <div class="cook-meal-combobox-menu" id="cookSoupSuggestions" role="listbox" data-meal-subtype-suggestions hidden></div>
                                </div>
                            </div>

                            <label class="cook-meal-builder-field cook-meal-servings">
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
                            <p class="cook-flow-note"><?php esc_html_e('CookOnline provides an estimated basket for your selected meal and number of adult servings. Review every suggestion before you submit.', 'cookonline-tafid'); ?></p>
                        </div>
                        <div class="cook-meal-estimate-note">
                            <strong><?php esc_html_e('CookOnline serving estimate', 'cookonline-tafid'); ?></strong>
                            <span data-meal-estimate-copy><?php esc_html_e('Select a meal type to generate a serving-based ingredient estimate.', 'cookonline-tafid'); ?></span>
                        </div>
                        <div class="cook-ingredient-list" data-ingredient-list></div>
                    </section>

                    <section class="cook-meal-builder-card cook-custom-ingredient-section">
                        <div>
                            <p class="eyebrow"><?php esc_html_e('CUSTOMISE', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Add your own ingredients', 'cookonline-tafid'); ?></h2>
                            <p class="cook-flow-note"><?php esc_html_e('Suggested ingredients are flexible. Add what you enjoy and remove anything you do not want.', 'cookonline-tafid'); ?></p>
                        </div>
                        <div class="cook-custom-ingredient-add">
                            <label class="cook-meal-builder-field">
                                <span><?php esc_html_e('Add another ingredient', 'cookonline-tafid'); ?> <em><?php esc_html_e('Optional', 'cookonline-tafid'); ?></em></span>
                                <input type="text" placeholder="<?php esc_attr_e('Type an ingredient name', 'cookonline-tafid'); ?>" data-custom-ingredient-name>
                            </label>
                            <button class="button button-secondary" type="button" data-add-custom-name><?php esc_html_e('Add ingredient', 'cookonline-tafid'); ?></button>
                        </div>
                        <div class="cook-custom-ingredient-grid" data-custom-ingredient-grid></div>
                    </section>

                    <section class="cook-meal-builder-card cook-delivery-estimate">
                        <div>
                            <p class="eyebrow"><?php esc_html_e('DELIVERY', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Port Harcourt delivery', 'cookonline-tafid'); ?></h2>
                            <p class="cook-flow-note"><?php esc_html_e('Delivery estimate will be calculated from your selected area and landmark.', 'cookonline-tafid'); ?></p>
                        </div>
                        <div class="cook-meal-builder-fields">
                            <label class="cook-meal-builder-field cook-delivery-city">
                                <span><?php esc_html_e('Delivery city', 'cookonline-tafid'); ?> <b><?php esc_html_e('Required', 'cookonline-tafid'); ?></b></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-delivery-city required>
                                        <?php foreach ($delivery_cities as $slug => $city) : ?>
                                            <option value="<?php echo esc_attr($slug); ?>" <?php selected('port-harcourt', $slug); ?> ><?php echo esc_html($city['label'] . (!empty($city['status']) ? ' — ' . $city['status'] : '')); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                            </label>
                            <div class="cook-coming-soon-banner" data-delivery-city-banner hidden>
                                <strong data-delivery-city-banner-title></strong>
                                <span><?php esc_html_e('CookOnline delivery is coming soon to this city. Please choose Port Harcourt to continue with this order.', 'cookonline-tafid'); ?></span>
                            </div>
                            <label class="cook-meal-builder-field cook-delivery-area">
                                <span><?php esc_html_e('Delivery area', 'cookonline-tafid'); ?> <b><?php esc_html_e('Required', 'cookonline-tafid'); ?></b></span>
                                <div class="cook-meal-combobox">
                                    <input type="search" role="combobox" aria-expanded="false" aria-controls="cookAreaSuggestions" autocomplete="off" placeholder="<?php esc_attr_e('Search Port Harcourt area', 'cookonline-tafid'); ?>" data-delivery-area-search>
                                    <input type="hidden" data-delivery-area>
                                    <div class="cook-meal-combobox-menu" id="cookAreaSuggestions" role="listbox" data-delivery-area-suggestions hidden></div>
                                </div>
                            </label>
                            <label class="cook-meal-builder-field cook-delivery-landmark">
                                <span><?php esc_html_e('Landmark', 'cookonline-tafid'); ?> <em><?php esc_html_e('Optional', 'cookonline-tafid'); ?></em></span>
                                <span class="cook-select-wrap">
                                    <select class="cook-select cook-meal-builder-select" data-delivery-landmark disabled>
                                        <option value=""><?php esc_html_e('Select an area first', 'cookonline-tafid'); ?></option>
                                    </select>
                                </span>
                            </label>
                            <p class="cook-distance-placeholder" data-delivery-distance><?php esc_html_e('Distance pricing will be enabled later with Google Places and address validation.', 'cookonline-tafid'); ?></p>
                        </div>
                    </section>

                    <section class="cook-meal-builder-card cook-meal-confirmation" data-order-confirmation>
                        <div>
                            <p class="eyebrow"><?php esc_html_e('CONFIRM ORDER', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Confirm your ingredient basket', 'cookonline-tafid'); ?></h2>
                            <p class="cook-flow-note"><?php esc_html_e('Review the site suggestions, your custom ingredients, quantities, variants, and delivery area before submitting.', 'cookonline-tafid'); ?></p>
                        </div>
                        <label class="cook-meal-confirmation-check">
                            <input type="checkbox" data-confirm-meal-order>
                            <span><?php esc_html_e('I have reviewed my ingredient basket and delivery selection.', 'cookonline-tafid'); ?></span>
                        </label>
                        <p class="cook-meal-confirmation-status" data-order-confirmation-status><?php esc_html_e('Confirm your reviewed basket to enable submission.', 'cookonline-tafid'); ?></p>
                    </section>
                </div>

                <aside class="cook-meal-summary">
                    <p class="eyebrow"><?php esc_html_e('SUMMARY', 'cookonline-tafid'); ?></p>
                    <h2 data-meal-summary-title><?php esc_html_e('Select a meal to begin', 'cookonline-tafid'); ?></h2>
                    <dl class="cook-meal-summary-list">
                        <div><dt><?php esc_html_e('Servings', 'cookonline-tafid'); ?></dt><dd data-meal-summary-servings>1</dd></div>
                        <div><dt><?php esc_html_e('Ingredients', 'cookonline-tafid'); ?></dt><dd data-meal-summary-count>0</dd></div>
                        <div><dt><?php esc_html_e('Delivery', 'cookonline-tafid'); ?></dt><dd data-meal-summary-delivery><?php esc_html_e('Select area', 'cookonline-tafid'); ?></dd></div>
                    </dl>
                    <p><?php esc_html_e('Estimated ingredient subtotal', 'cookonline-tafid'); ?></p>
                    <strong class="cook-meal-summary-total" data-meal-subtotal><?php echo esc_html(cookonline_tafid_ngn(0)); ?></strong>
                    <p class="cook-meal-validation notice-card notice-card--error" data-meal-validation hidden></p>
                    <button class="button button-primary" type="button" data-process-meal-order disabled><?php esc_html_e('Submit confirmed order', 'cookonline-tafid'); ?></button>
                    <div class="cook-meal-success" data-meal-cart-success hidden>
                        <p data-meal-cart-success-message><?php esc_html_e('Ingredients added to cart.', 'cookonline-tafid'); ?></p>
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
