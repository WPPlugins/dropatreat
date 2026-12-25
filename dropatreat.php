<?php
/**
 * Plugin Name: DropATreat
 * Plugin URI: https://dropatreat.com/help/
 * Description: Add a DropATreat reader support widget to your WordPress site. One-time and monthly support in English, French, and Spanish, paid straight to your own Stripe account.
 * Version: 0.1.0
 * Author: DropATreat
 * Author URI: https://dropatreat.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: dropatreat
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DROPATREAT_WIDGET_URL', 'https://dropatreat.com/widget.js');

/**
 * Default settings.
 */
function dropatreat_defaults() {
    return array(
        'handle'    => '',
        'mode'      => 'creator',
        'language'  => 'auto',
        'colour'    => 'dashboard',
        'placement' => 'after_content',
    );
}

/**
 * Get merged settings.
 */
function dropatreat_settings() {
    $saved = get_option('dropatreat_settings', array());
    if (!is_array($saved)) {
        $saved = array();
    }
    return array_merge(dropatreat_defaults(), $saved);
}

/**
 * Sanitize settings on save. The Settings API checks the nonce and the
 * manage_options capability before this runs.
 */
function dropatreat_sanitize($input) {
    $defaults = dropatreat_defaults();
    $clean = $defaults;

    if (isset($input['handle'])) {
        $handle = strtolower(trim(sanitize_text_field(wp_unslash($input['handle']))));
        // Accept a pasted page address and keep only the handle.
        $handle = preg_replace('#^(?:https?://)?(?:www\.)?dropatreat\.com(?:/|$)#', '', $handle);
        $handle = preg_split('/[\/?#]/', $handle);
        $handle = $handle[0];
        $handle = preg_replace('/[^a-z0-9-]/', '', $handle);
        $clean['handle'] = substr($handle, 0, 32);
    }

    $modes = array('creator', 'professional');
    if (isset($input['mode']) && in_array($input['mode'], $modes, true)) {
        $clean['mode'] = $input['mode'];
    }

    $languages = array('auto', 'en', 'fr', 'es');
    if (isset($input['language']) && in_array($input['language'], $languages, true)) {
        $clean['language'] = $input['language'];
    }

    $colours = array('dashboard', 'peach', 'mint', 'sky', 'berry', 'slate', 'midnight');
    if (isset($input['colour']) && in_array($input['colour'], $colours, true)) {
        $clean['colour'] = $input['colour'];
    }

    $placements = array('after_content', 'shortcode', 'both');
    if (isset($input['placement']) && in_array($input['placement'], $placements, true)) {
        $clean['placement'] = $input['placement'];
    }

    return $clean;
}

/**
 * Register the setting and the settings page.
 */
function dropatreat_register_settings() {
    register_setting('dropatreat', 'dropatreat_settings', array(
        'type'              => 'array',
        'sanitize_callback' => 'dropatreat_sanitize',
        'default'           => dropatreat_defaults(),
    ));
}
add_action('admin_init', 'dropatreat_register_settings');

function dropatreat_add_settings_page() {
    add_options_page(
        __('DropATreat', 'dropatreat'),
        __('DropATreat', 'dropatreat'),
        'manage_options',
        'dropatreat',
        'dropatreat_render_settings_page'
    );
}
add_action('admin_menu', 'dropatreat_add_settings_page');

/**
 * Render a select field.
 */
function dropatreat_select($name, $value, $options) {
    echo '<select name="dropatreat_settings[' . esc_attr($name) . ']">';
    foreach ($options as $key => $label) {
        echo '<option value="' . esc_attr($key) . '"' . selected($value, $key, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
}

/**
 * Settings page. Only users with manage_options can open it, and the form
 * posts through the Settings API, which verifies the nonce.
 */
function dropatreat_render_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $s = dropatreat_settings();
    $connected = '' !== $s['handle'];
    ?>
    <div class="wrap" style="color:#1d2327;">
        <h1 style="display:flex;align-items:center;gap:10px;color:#1d2327;">
            <?php esc_html_e('DropATreat', 'dropatreat'); ?>
            <?php if ($connected) : ?>
                <span style="background:#edfaef;color:#007017;border:1px solid #00a32a;font-size:12px;font-weight:600;padding:2px 8px;border-radius:99px;">&#9679; <?php esc_html_e('Connected', 'dropatreat'); ?></span>
            <?php else : ?>
                <span style="background:#fcf9e8;color:#996800;border:1px solid #dba617;font-size:12px;font-weight:600;padding:2px 8px;border-radius:99px;">&#9675; <?php esc_html_e('Not configured', 'dropatreat'); ?></span>
            <?php endif; ?>
        </h1>
        <?php if (!$connected) : ?>
            <div class="notice notice-info inline" style="margin:12px 0;color:#1d2327;">
                <p style="color:#1d2327;">
                    <?php esc_html_e('Need a creator handle? Create your free page at', 'dropatreat'); ?>
                    <a href="https://dropatreat.com" target="_blank" rel="noopener noreferrer">dropatreat.com</a>
                    <?php esc_html_e('(flat 3% fee, no monthly cost), then enter your handle below.', 'dropatreat'); ?>
                </p>
            </div>
        <?php else : ?>
            <div class="notice notice-success inline" style="margin:12px 0;color:#1d2327;">
                <p style="color:#1d2327;"><?php esc_html_e('Your widget is ready. It appears after each post by default, or place it anywhere with the shortcode below.', 'dropatreat'); ?></p>
            </div>
        <?php endif; ?>
        <form method="post" action="options.php">
            <?php settings_fields('dropatreat'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="dropatreat-handle"><?php esc_html_e('Your handle', 'dropatreat'); ?></label></th>
                    <td>
                        <span style="display:inline-flex;align-items:center;border:1px solid #8c8f94;border-radius:4px;background:#f6f7f7;overflow:hidden;">
                            <span style="padding:0 8px;color:#50575e;font-size:13px;">dropatreat.com/</span>
                            <input type="text" id="dropatreat-handle" class="regular-text"
                                   style="border:0;border-left:1px solid #8c8f94;border-radius:0;box-shadow:none;margin:0;color:#1d2327;"
                                   name="dropatreat_settings[handle]"
                                   value="<?php echo esc_attr($s['handle']); ?>"
                                   placeholder="your-handle" autocomplete="off">
                        </span>
                        <p class="description" style="color:#50575e;">
                            <?php esc_html_e('Enter only your creator handle, not the full URL.', 'dropatreat'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Mode', 'dropatreat'); ?></th>
                    <td>
                        <?php dropatreat_select('mode', $s['mode'], array(
                            'creator'      => __('Creator (treats)', 'dropatreat'),
                            'professional' => __('Professional (calm, no emoji)', 'dropatreat'),
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Language', 'dropatreat'); ?></th>
                    <td>
                        <?php dropatreat_select('language', $s['language'], array(
                            'auto' => __('Match my site language', 'dropatreat'),
                            'en'   => 'English',
                            'fr'   => 'Français',
                            'es'   => 'Español',
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Colour', 'dropatreat'); ?></th>
                    <td>
                        <?php dropatreat_select('colour', $s['colour'], array(
                            'dashboard' => __('Use my dashboard colour', 'dropatreat'),
                            'peach'     => __('Peach', 'dropatreat'),
                            'mint'      => __('Mint', 'dropatreat'),
                            'sky'       => __('Sky', 'dropatreat'),
                            'berry'     => __('Berry', 'dropatreat'),
                            'slate'     => __('Slate', 'dropatreat'),
                            'midnight'  => __('Midnight', 'dropatreat'),
                        )); ?>
                        <p class="description" style="color:#50575e;">
                            <?php esc_html_e('Your dashboard colour is the default. Picking a colour here overrides it on this site only.', 'dropatreat'); ?>
                        </p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e('Placement', 'dropatreat'); ?></th>
                    <td>
                        <?php dropatreat_select('placement', $s['placement'], array(
                            'after_content' => __('After each post', 'dropatreat'),
                            'shortcode'     => __('Shortcode only: [dropatreat]', 'dropatreat'),
                            'both'          => __('After each post, plus shortcode', 'dropatreat'),
                        )); ?>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <div class="card" style="max-width:680px;margin-top:20px;padding:16px 20px;color:#1d2327;">
            <h2 style="margin-top:0;color:#1d2327;"><?php esc_html_e('Preview and usage', 'dropatreat'); ?></h2>
            <?php if ($connected) : ?>
                <p class="description" style="color:#50575e;"><?php esc_html_e('Live preview of your actual widget, loaded from DropATreat with your saved settings. Save changes to refresh it.', 'dropatreat'); ?></p>
                <div style="padding:20px;background:#fff7ed;border:1px dashed #fdba74;border-radius:6px;margin-bottom:14px;">
                    <?php echo dropatreat_widget_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built with escaped attributes. ?>
                </div>
            <?php else : ?>
                <p class="description" style="color:#50575e;"><?php esc_html_e('Save your handle to see a live preview of your actual widget here.', 'dropatreat'); ?></p>
            <?php endif; ?>
            <p style="margin:0;color:#1d2327;">
                <strong><?php esc_html_e('Shortcode:', 'dropatreat'); ?></strong>
                <code style="padding:3px 6px;color:#1d2327;">[dropatreat]</code>
                <button type="button" class="button button-small" id="dropatreat-copy-shortcode"><?php esc_html_e('Copy', 'dropatreat'); ?></button>
            </p>
            <p class="description" style="color:#50575e;"><?php esc_html_e('Paste the shortcode in any post, page, or widget area. Choose Shortcode only or After each post, plus shortcode under Placement.', 'dropatreat'); ?></p>
        </div>
        <?php
        wp_print_inline_script_tag(
            sprintf(
                "(function(){var b=document.getElementById('dropatreat-copy-shortcode');if(!b||!navigator.clipboard){return;}var o=b.textContent;b.addEventListener('click',function(){navigator.clipboard.writeText('[dropatreat]').then(function(){b.textContent=%s;setTimeout(function(){b.textContent=o;},1500);});});})();",
                wp_json_encode(__('Copied!', 'dropatreat'))
            )
        );
        ?>
    </div>
    <?php
}

/**
 * Build the widget script tag from the saved settings.
 * Returns an empty string when no handle is saved.
 */
function dropatreat_widget_html() {
    $s = dropatreat_settings();
    if ('' === $s['handle']) {
        return '';
    }

    $lang = $s['language'];
    if ('auto' === $lang) {
        $site_lang = strtolower(substr(get_locale(), 0, 2));
        $lang = in_array($site_lang, array('en', 'fr', 'es'), true) ? $site_lang : 'en';
    }

    $attrs = array(
        'src'          => DROPATREAT_WIDGET_URL,
        'data-creator' => $s['handle'],
        'data-mode'    => $s['mode'],
        'data-lang'    => $lang,
    );
    if ('dashboard' !== $s['colour']) {
        $attrs['data-theme'] = $s['colour'];
    }

    $html = '<script';
    foreach ($attrs as $name => $value) {
        $html .= ' ' . $name . '="' . esc_attr($value) . '"';
    }
    $html .= ' async></script>';

    return $html;
}

/**
 * Shortcode: [dropatreat]
 */
function dropatreat_shortcode() {
    $s = dropatreat_settings();
    if ('after_content' === $s['placement']) {
        return '';
    }
    return dropatreat_widget_html();
}
add_shortcode('dropatreat', 'dropatreat_shortcode');

/**
 * Append the widget after single post content.
 */
function dropatreat_append_to_content($content) {
    if (is_admin() || !is_singular('post') || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    $s = dropatreat_settings();
    if ('shortcode' === $s['placement']) {
        return $content;
    }
    $widget = dropatreat_widget_html();
    if ('' === $widget) {
        return $content;
    }
    return $content . $widget;
}
add_filter('the_content', 'dropatreat_append_to_content');

/**
 * Settings link on the Plugins screen.
 */
function dropatreat_action_links($links) {
    $url = admin_url('options-general.php?page=dropatreat');
    array_unshift($links, '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'dropatreat') . '</a>');
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'dropatreat_action_links');
