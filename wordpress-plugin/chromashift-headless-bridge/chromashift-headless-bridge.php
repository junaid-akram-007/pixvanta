<?php
/**
 * Plugin Name: ChromaShift Headless Bridge
 * Description: Adds ChromaShift article metadata to WordPress posts for the custom headless blog frontend.
 * Version: 1.0.0
 * Author: ChromaShift Studio
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }

function chromashift_allowed_cta_tools() {
    return array('home','compress','resize','bg-remover','jpg-to-png','jpg-to-webp','png-to-jpg','png-to-webp','svg-to-png','svg-to-jpg','webp-to-png','webp-to-jpg','png-to-ico');
}

add_action('init', function () {
    register_post_meta('post', 'chromashift_cta_tool', array(
        'type' => 'string', 'single' => true, 'default' => 'home', 'show_in_rest' => true,
        // Public read is intentional; WordPress still checks edit permissions for post updates.
        'auth_callback' => '__return_true',
        'sanitize_callback' => function ($value) {
            $value = sanitize_key($value);
            return in_array($value, chromashift_allowed_cta_tools(), true) ? $value : 'home';
        },
    ));
    register_post_meta('post', 'chromashift_read_time', array(
        'type' => 'string', 'single' => true, 'default' => '', 'show_in_rest' => true,
        'auth_callback' => '__return_true',
        'sanitize_callback' => function ($value) {
            $value = sanitize_text_field($value);
            return substr($value, 0, 40);
        },
    ));
});

add_action('add_meta_boxes', function () {
    add_meta_box('chromashift_article_settings', 'ChromaShift Article Settings', 'chromashift_render_meta_box', 'post', 'side', 'default');
});
function chromashift_render_meta_box($post) {
    wp_nonce_field('chromashift_save_article_settings', 'chromashift_article_nonce');
    $cta = get_post_meta($post->ID, 'chromashift_cta_tool', true) ?: 'home';
    $read = get_post_meta($post->ID, 'chromashift_read_time', true);
    $labels = array('home'=>'Main Image Converter','compress'=>'Image Compressor','resize'=>'Image Resizer','bg-remover'=>'Background Remover','jpg-to-png'=>'JPG to PNG','jpg-to-webp'=>'JPG to WebP','png-to-jpg'=>'PNG to JPG','png-to-webp'=>'PNG to WebP','svg-to-png'=>'SVG to PNG','svg-to-jpg'=>'SVG to JPG','webp-to-png'=>'WebP to PNG','webp-to-jpg'=>'WebP to JPG','png-to-ico'=>'PNG to ICO');
    echo '<p><label for="chromashift_cta_tool"><strong>Article call-to-action</strong></label></p><select style="width:100%" id="chromashift_cta_tool" name="chromashift_cta_tool">';
    foreach ($labels as $value => $label) { echo '<option value="' . esc_attr($value) . '" ' . selected($cta, $value, false) . '>' . esc_html($label) . '</option>'; }
    echo '</select><p><label for="chromashift_read_time"><strong>Reading time</strong></label></p><input style="width:100%" id="chromashift_read_time" name="chromashift_read_time" type="text" placeholder="5 min read" value="' . esc_attr($read) . '"><p class="description">Optional. If blank, the article page estimates reading time.</p>';
}
add_action('save_post_post', function ($post_id) {
    if (!isset($_POST['chromashift_article_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['chromashift_article_nonce'])), 'chromashift_save_article_settings')) { return; }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    $cta = isset($_POST['chromashift_cta_tool']) ? sanitize_key(wp_unslash($_POST['chromashift_cta_tool'])) : 'home';
    if (!in_array($cta, chromashift_allowed_cta_tools(), true)) { $cta = 'home'; }
    update_post_meta($post_id, 'chromashift_cta_tool', $cta);
    $read = isset($_POST['chromashift_read_time']) ? sanitize_text_field(wp_unslash($_POST['chromashift_read_time'])) : '';
    update_post_meta($post_id, 'chromashift_read_time', substr($read, 0, 40));
});
