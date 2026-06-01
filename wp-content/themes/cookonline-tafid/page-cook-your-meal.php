<?php
get_header();
$ingredients = array(
    array('key' => 'egusi', 'name' => 'Egusi', 'unit' => '1 paint bucket', 'price' => 6500, 'optional' => false),
    array('key' => 'pepper', 'name' => 'Pepper', 'unit' => '1 paint bucket', 'price' => 2500, 'optional' => false),
    array('key' => 'tomatoes', 'name' => 'Tomatoes', 'unit' => '1 paint bucket', 'price' => 4000, 'optional' => false),
    array('key' => 'palm-oil', 'name' => 'Palm oil', 'unit' => '1 bottle', 'price' => 1800, 'optional' => false),
    array('key' => 'crayfish', 'name' => 'Crayfish', 'unit' => '1 cup', 'price' => 1500, 'optional' => false),
    array('key' => 'stockfish', 'name' => 'Stockfish', 'unit' => '1 piece', 'price' => 3500, 'optional' => true),
    array('key' => 'dry-fish', 'name' => 'Dry fish', 'unit' => '1 piece', 'price' => 3000, 'optional' => true),
    array('key' => 'maggi-cubes', 'name' => 'Maggi cubes', 'unit' => '1 pack', 'price' => 900, 'optional' => false),
    array('key' => 'salt', 'name' => 'Salt', 'unit' => '1 pack', 'price' => 500, 'optional' => false),
    array('key' => 'ugwu', 'name' => 'Ugwu', 'unit' => '1 bunch', 'price' => 500, 'optional' => true),
);
?>
<main class="site-main" id="siteMain" data-cook-page="cook-your-meal">
    <section class="page-section">
        <div class="page-container cook-meal-flow" data-cook-meal-flow>
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('COOK YOUR MEAL', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Cook your meal', 'cookonline-tafid'); ?></h1>
                <p class="lead"><?php esc_html_e('Choose what you want to cook, select the ingredients, and place your order when you are ready.', 'cookonline-tafid'); ?></p>
            </div>

            <ol class="cook-flow-steps" aria-label="<?php esc_attr_e('Cook your meal progress', 'cookonline-tafid'); ?>">
                <?php foreach (array('Menu', 'Meal', 'Ingredients', 'Cart', 'Checkout', 'Progress', 'Delivery', 'Review') as $index => $step) : ?>
                    <li class="cook-flow-step<?php echo 0 === $index ? ' is-active' : ''; ?>" data-flow-step="<?php echo esc_attr($index + 1); ?>"><?php echo esc_html(($index + 1) . '. ' . $step); ?></li>
                <?php endforeach; ?>
            </ol>

            <div class="cook-flow-layout">
                <div class="cook-flow-main">
                    <section class="cook-flow-card" aria-labelledby="cookMenuHeading">
                        <p class="eyebrow"><?php esc_html_e('STEP 1', 'cookonline-tafid'); ?></p>
                        <h2 id="cookMenuHeading"><?php esc_html_e('Choose a food menu', 'cookonline-tafid'); ?></h2>
                        <div class="cook-flow-grid">
                            <?php foreach (array('soup' => 'Soup', 'stew' => 'Stew', 'rice' => 'Rice') as $slug => $label) : ?>
                                <button class="cook-flow-tile" type="button" data-meal-category="<?php echo esc_attr($slug); ?>">
                                    <strong><?php echo esc_html($label); ?></strong>
                                    <span aria-hidden="true">&rarr;</span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <p class="cook-flow-note" data-category-placeholder hidden><?php esc_html_e('This cooking flow is being prepared.', 'cookonline-tafid'); ?></p>
                    </section>

                    <section class="cook-flow-card" data-soup-section hidden aria-labelledby="cookSoupHeading">
                        <p class="eyebrow"><?php esc_html_e('STEP 2', 'cookonline-tafid'); ?></p>
                        <h2 id="cookSoupHeading"><?php esc_html_e('Choose a soup', 'cookonline-tafid'); ?></h2>
                        <div class="cook-flow-grid">
                            <?php foreach (array('native' => 'Native soup', 'egusi' => 'Egusi soup', 'ogbono' => 'Ogbono soup') as $slug => $label) : ?>
                                <button class="cook-flow-tile" type="button" data-soup-option="<?php echo esc_attr($slug); ?>">
                                    <strong><?php echo esc_html($label); ?></strong>
                                    <span aria-hidden="true">&rarr;</span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <p class="cook-flow-note" data-soup-placeholder hidden><?php esc_html_e('This soup ingredient basket is being prepared.', 'cookonline-tafid'); ?></p>
                    </section>

                    <section class="cook-flow-card" data-ingredient-section hidden aria-labelledby="cookIngredientHeading">
                        <p class="eyebrow"><?php esc_html_e('STEP 3', 'cookonline-tafid'); ?></p>
                        <h2 id="cookIngredientHeading"><?php esc_html_e('Egusi soup ingredients', 'cookonline-tafid'); ?></h2>
                        <p class="cook-flow-note"><?php esc_html_e('Adjust quantities before adding to cart. Optional ingredients can be removed.', 'cookonline-tafid'); ?></p>
                        <div class="cook-ingredient-list">
                            <?php foreach ($ingredients as $ingredient) : ?>
                                <article class="cook-ingredient-row" data-ingredient-row data-ingredient-key="<?php echo esc_attr($ingredient['key']); ?>" data-ingredient-name="<?php echo esc_attr($ingredient['name']); ?>" data-ingredient-unit="<?php echo esc_attr($ingredient['unit']); ?>" data-ingredient-price="<?php echo esc_attr($ingredient['price']); ?>" data-ingredient-optional="<?php echo $ingredient['optional'] ? '1' : '0'; ?>">
                                    <div>
                                        <strong><?php echo esc_html($ingredient['name']); ?></strong>
                                        <span><?php echo esc_html($ingredient['unit']); ?> · <?php echo esc_html(cookonline_tafid_ngn($ingredient['price'])); ?></span>
                                    </div>
                                    <div class="cook-ingredient-qty">
                                        <button type="button" data-ingredient-minus aria-label="<?php echo esc_attr(sprintf(__('Decrease %s quantity', 'cookonline-tafid'), $ingredient['name'])); ?>">&minus;</button>
                                        <span data-ingredient-count>1</span>
                                        <button type="button" data-ingredient-plus aria-label="<?php echo esc_attr(sprintf(__('Increase %s quantity', 'cookonline-tafid'), $ingredient['name'])); ?>">+</button>
                                    </div>
                                    <?php if ($ingredient['optional']) : ?>
                                        <button class="cook-ingredient-remove" type="button" data-ingredient-remove><?php esc_html_e('Remove', 'cookonline-tafid'); ?></button>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>

                <aside class="cook-meal-summary" aria-label="<?php esc_attr_e('Meal order summary', 'cookonline-tafid'); ?>">
                    <p class="eyebrow"><?php esc_html_e('ESTIMATE', 'cookonline-tafid'); ?></p>
                    <h2><?php esc_html_e('Egusi soup basket', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Ingredient subtotal', 'cookonline-tafid'); ?></p>
                    <strong class="cook-meal-summary-total" data-meal-subtotal><?php echo esc_html(cookonline_tafid_ngn(0)); ?></strong>
                    <button class="button button-primary" type="button" data-process-order disabled><?php esc_html_e('Process order', 'cookonline-tafid'); ?></button>
                    <div class="cook-inline-cart" data-meal-cart-summary hidden>
                        <p><?php esc_html_e('Your Egusi soup ingredients have been added to cart.', 'cookonline-tafid'); ?></p>
                        <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('checkout')); ?>"><?php esc_html_e('Proceed to checkout', 'cookonline-tafid'); ?></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
