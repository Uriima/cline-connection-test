<?php
get_header();
$options = cookonline_tafid_get_meal_options();
$first_key = array_key_first($options);
?>
<main class="site-main" id="siteMain" data-cook-page="meals">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('GET MEAL', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Choose how you want to continue', 'cookonline-tafid'); ?></h1>
            </div>

            <div class="meal-tabs card" id="mealTabs" data-default-tab="<?php echo esc_attr($first_key); ?>">
                <div class="meal-tabs__list" role="tablist" aria-label="<?php esc_attr_e('Get Meal options', 'cookonline-tafid'); ?>">
                    <?php foreach ($options as $key => $option) : ?>
                        <button class="meal-tab<?php echo $key === $first_key ? ' is-active' : ''; ?>" type="button" role="tab" data-tab-target="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $key === $first_key ? 'true' : 'false'; ?>">
                            <span class="meal-tab__title"><?php echo esc_html($option['title']); ?></span>
                            <span class="meal-tab__copy"><?php echo esc_html($option['description']); ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="meal-tabs__panels">
                    <?php foreach ($options as $key => $option) : ?>
                        <section class="meal-panel<?php echo $key === $first_key ? ' is-active' : ''; ?>" data-tab-panel="<?php echo esc_attr($key); ?>" role="tabpanel">
                            <h2><?php echo esc_html($option['title']); ?></h2>
                            <p><?php echo esc_html($option['description']); ?></p>
                            <a class="button button-primary" href="<?php echo esc_url($option['href']); ?>"><?php echo esc_html($option['cta']); ?></a>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

