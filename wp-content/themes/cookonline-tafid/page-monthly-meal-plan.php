<?php
get_header();

$save_plan_url = is_user_logged_in()
    ? cookonline_tafid_page_url('customer-home')
    : cookonline_tafid_signup_url('monthly');
?>
<main class="site-main" id="siteMain" data-cook-page="monthly-meal-plan">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Monthly meal plan', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Preview your family meal plan before creating an account.', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Guests can estimate family meal planning first. Save and fund the plan only after account creation.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <form class="form-grid" id="monthlyPlanForm">
                        <label class="field">
                            <span><?php esc_html_e('Family size', 'cookonline-tafid'); ?></span>
                            <select id="familySizeSelect">
                                <option value="2">2</option>
                                <option value="4" selected>4</option>
                                <option value="6">6</option>
                                <option value="8">8</option>
                            </select>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Weekly meal frequency', 'cookonline-tafid'); ?></span>
                            <select id="weeklyFrequencySelect">
                                <option value="3">3 meals per week</option>
                                <option value="5" selected>5 meals per week</option>
                                <option value="7">7 meals per week</option>
                            </select>
                        </label>
                        <label class="field full-width">
                            <span><?php esc_html_e('Budget range', 'cookonline-tafid'); ?></span>
                            <select id="monthlyBudgetSelect">
                                <option value="economy"><?php esc_html_e('Economy', 'cookonline-tafid'); ?></option>
                                <option value="balanced" selected><?php esc_html_e('Balanced', 'cookonline-tafid'); ?></option>
                                <option value="premium"><?php esc_html_e('Premium', 'cookonline-tafid'); ?></option>
                            </select>
                        </label>
                    </form>
                </article>

                <aside class="card card--accent">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Preview', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Sample monthly plan summary', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="summary-card" id="monthlyPlanPreview"></div>
                    <div class="button-row">
                        <a class="button button-primary" href="<?php echo esc_url($save_plan_url); ?>"><?php esc_html_e('Create account to save plan', 'cookonline-tafid'); ?></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

