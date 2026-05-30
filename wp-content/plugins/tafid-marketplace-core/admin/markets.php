<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="wrap">
    <h1>Markets</h1>
    <p>Manage markets (add, edit, delete).</p>

    <h2 id="tafid-market-form-title">Add market</h2>
    <form id="tafid-market-form">
        <input type="hidden" name="id" id="market_id" value="" />
        <table class="form-table">
            <tr><th><label for="market_slug">Slug</label></th><td><input id="market_slug" name="slug" class="regular-text" required></td></tr>
            <tr><th><label for="market_name">Name</label></th><td><input id="market_name" name="name" class="regular-text" required></td></tr>
            <tr><th><label for="market_city">City</label></th><td><input id="market_city" name="city" class="regular-text"></td></tr>
            <tr><th><label for="market_country">Country</label></th><td><input id="market_country" name="country" class="regular-text"></td></tr>
            <tr><th><label for="market_lat">Lat</label></th><td><input id="market_lat" name="lat" class="regular-text"></td></tr>
            <tr><th><label for="market_lng">Lng</label></th><td><input id="market_lng" name="lng" class="regular-text"></td></tr>
            <tr><th><label for="market_eta">ETA</label></th><td><input id="market_eta" name="eta" class="regular-text"></td></tr>
            <tr><th><label for="market_specialty">Specialty</label></th><td><textarea id="market_specialty" name="specialty" rows="2" class="large-text"></textarea></td></tr>
            <tr><th><label for="market_description">Description</label></th><td><textarea id="market_description" name="description" rows="3" class="large-text"></textarea></td></tr>
            <tr><th><label for="market_image_url">Image URL</label></th><td><input id="market_image_url" name="image_url" class="regular-text"></td></tr>
            <tr><th><label for="market_is_active">Active</label></th><td><input type="checkbox" id="market_is_active" name="is_active" checked></td></tr>
        </table>
        <p class="submit"><button class="button button-primary" id="tafid-market-save">Save market</button></p>
    </form>

    <div id="tafid-markets-app"></div>
</div>
