<?php

/**
 * Plugin Name: SW - Testimonials CPT
 * Plugin URI: https://www.seniors.com.co
 * Description: Custom Post Type "Testimonials" for client reviews with WPGraphQL support.
 * Version: 1.0.0
 * Author: Seniors
 * Author URI: https://www.seniors.com.co
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sw-testimonials
 * Requires PHP: 7.4
 * Requires at least: 5.8
 *
 * FEATURES:
 * - Custom Post Type: Testimonials
 * - Title = client name, featured image = client photo
 * - Custom fields: company, quote title, description, rating (1-5), order
 * - WPGraphQL support
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

define('SW_TESTIMONIALS_VERSION', '1.0.0');
define('SW_TESTIMONIALS_TEXT_DOMAIN', 'sw-testimonials');

/**
 * Register Custom Post Type: Testimonials
 */
function sw_testimonials_register_cpt()
{
    $labels = array(
        'name'                  => _x('Testimonials', 'Post Type General Name', SW_TESTIMONIALS_TEXT_DOMAIN),
        'singular_name'         => _x('Testimonial', 'Post Type Singular Name', SW_TESTIMONIALS_TEXT_DOMAIN),
        'menu_name'             => __('Testimonials', SW_TESTIMONIALS_TEXT_DOMAIN),
        'name_admin_bar'        => __('Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'all_items'             => __('All Testimonials', SW_TESTIMONIALS_TEXT_DOMAIN),
        'add_new_item'          => __('Add New Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'add_new'               => __('Add New', SW_TESTIMONIALS_TEXT_DOMAIN),
        'new_item'              => __('New Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'edit_item'             => __('Edit Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'update_item'           => __('Update Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'view_item'             => __('View Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'search_items'          => __('Search Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'not_found'             => __('Not found', SW_TESTIMONIALS_TEXT_DOMAIN),
        'not_found_in_trash'    => __('Not found in Trash', SW_TESTIMONIALS_TEXT_DOMAIN),
    );

    $args = array(
        'label'                 => __('Testimonial', SW_TESTIMONIALS_TEXT_DOMAIN),
        'description'           => __('Client testimonials and reviews', SW_TESTIMONIALS_TEXT_DOMAIN),
        'labels'                => $labels,
        'supports'              => array('title', 'thumbnail', 'revisions', 'custom-fields'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-format-quote',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );

    if (class_exists('WPGraphQL')) {
        $args['show_in_graphql'] = true;
        $args['graphql_single_name'] = 'swTestimonial';
        $args['graphql_plural_name'] = 'swTestimonials';
    }

    register_post_type('testimonial', $args);
}
add_action('init', 'sw_testimonials_register_cpt', 0);

/**
 * Add custom meta box
 */
function sw_testimonials_add_meta_box()
{
    add_meta_box(
        'testimonial_details',
        __('Testimonial Details', SW_TESTIMONIALS_TEXT_DOMAIN),
        'sw_testimonials_meta_box_callback',
        'testimonial',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'sw_testimonials_add_meta_box');

/**
 * Meta box callback
 */
function sw_testimonials_meta_box_callback($post)
{
    wp_nonce_field('sw_testimonials_save_meta', 'sw_testimonials_meta_nonce');

    $company = get_post_meta($post->ID, '_testimonial_company', true);
    $quote_title = get_post_meta($post->ID, '_testimonial_quote_title', true);
    $description = get_post_meta($post->ID, '_testimonial_description', true);
    $video_url = get_post_meta($post->ID, '_testimonial_video_url', true);
    $rating = get_post_meta($post->ID, '_testimonial_rating', true);
    $order = get_post_meta($post->ID, '_testimonial_order', true);

?>
    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="testimonial_company"><?php _e('Company', SW_TESTIMONIALS_TEXT_DOMAIN); ?></label>
            </th>
            <td>
                <input
                    type="text"
                    id="testimonial_company"
                    name="testimonial_company"
                    value="<?php echo esc_attr($company); ?>"
                    class="regular-text"
                    placeholder="<?php _e('e.g. NOMBRE DE LA EMPRESA', SW_TESTIMONIALS_TEXT_DOMAIN); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="testimonial_quote_title"><?php _e('Quote Title', SW_TESTIMONIALS_TEXT_DOMAIN); ?></label>
            </th>
            <td>
                <input
                    type="text"
                    id="testimonial_quote_title"
                    name="testimonial_quote_title"
                    value="<?php echo esc_attr($quote_title); ?>"
                    class="large-text"
                    placeholder="<?php _e('Short quote headline', SW_TESTIMONIALS_TEXT_DOMAIN); ?>" />
            </td>
        </tr>
        <tr>
            <th scope="row">
                <?php _e('Description', SW_TESTIMONIALS_TEXT_DOMAIN); ?>
            </th>
            <td>
                <textarea
                    id="testimonial_description"
                    name="testimonial_description"
                    rows="4"
                    class="large-text"
                    placeholder="<?php _e('Full testimonial text', SW_TESTIMONIALS_TEXT_DOMAIN); ?>"><?php echo esc_textarea($description); ?></textarea>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="testimonial_video_url"><?php _e('Video URL', SW_TESTIMONIALS_TEXT_DOMAIN); ?></label>
            </th>
            <td>
                <input
                    type="text"
                    id="testimonial_video_url"
                    name="testimonial_video_url"
                    value="<?php echo esc_attr($video_url); ?>"
                    class="large-text"
                    placeholder="https://youtube.com/watch?v=... or https://vimeo.com/..." />
                <p class="description">
                    <?php _e('YouTube or Vimeo video URL. Leave empty to hide.', SW_TESTIMONIALS_TEXT_DOMAIN); ?>
                </p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="testimonial_rating"><?php _e('Rating', SW_TESTIMONIALS_TEXT_DOMAIN); ?></label>
            </th>
            <td>
                <select id="testimonial_rating" name="testimonial_rating">
                    <?php for ($i = 5; $i >= 1; $i--) : ?>
                        <option value="<?php echo $i; ?>" <?php selected($rating ?: 5, $i); ?>>
                            <?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="testimonial_order"><?php _e('Order', SW_TESTIMONIALS_TEXT_DOMAIN); ?></label>
            </th>
            <td>
                <input
                    type="number"
                    id="testimonial_order"
                    name="testimonial_order"
                    value="<?php echo esc_attr($order ?: '0'); ?>"
                    min="0"
                    step="1"
                    class="small-text" />
            </td>
        </tr>
    </table>
<?php
}

/**
 * Save meta box data
 */
function sw_testimonials_save_meta($post_id)
{
    if (!isset($_POST['sw_testimonials_meta_nonce'])) return;
    if (!wp_verify_nonce($_POST['sw_testimonials_meta_nonce'], 'sw_testimonials_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['testimonial_company'])) {
        update_post_meta($post_id, '_testimonial_company', sanitize_text_field($_POST['testimonial_company']));
    }
    if (isset($_POST['testimonial_quote_title'])) {
        update_post_meta($post_id, '_testimonial_quote_title', sanitize_text_field($_POST['testimonial_quote_title']));
    }
    if (isset($_POST['testimonial_description'])) {
        update_post_meta($post_id, '_testimonial_description', sanitize_textarea_field($_POST['testimonial_description']));
    }
    if (isset($_POST['testimonial_video_url'])) {
        update_post_meta($post_id, '_testimonial_video_url', esc_url_raw($_POST['testimonial_video_url']));
    }
    if (isset($_POST['testimonial_rating'])) {
        $rating = absint($_POST['testimonial_rating']);
        update_post_meta($post_id, '_testimonial_rating', min(max($rating, 1), 5));
    }
    if (isset($_POST['testimonial_order'])) {
        update_post_meta($post_id, '_testimonial_order', absint($_POST['testimonial_order']));
    }
}
add_action('save_post_testimonial', 'sw_testimonials_save_meta');

/**
 * Admin columns
 */
function sw_testimonials_add_admin_columns($columns)
{
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['testimonial_company'] = __('Company', SW_TESTIMONIALS_TEXT_DOMAIN);
            $new_columns['testimonial_rating'] = __('Rating', SW_TESTIMONIALS_TEXT_DOMAIN);
            $new_columns['testimonial_order'] = __('Order', SW_TESTIMONIALS_TEXT_DOMAIN);
        }
    }
    return $new_columns;
}
add_filter('manage_testimonial_posts_columns', 'sw_testimonials_add_admin_columns');

function sw_testimonials_display_admin_columns($column, $post_id)
{
    switch ($column) {
        case 'testimonial_company':
            echo esc_html(get_post_meta($post_id, '_testimonial_company', true) ?: '—');
            break;
        case 'testimonial_rating':
            $rating = absint(get_post_meta($post_id, '_testimonial_rating', true) ?: 5);
            echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
            break;
        case 'testimonial_order':
            echo absint(get_post_meta($post_id, '_testimonial_order', true) ?: 0);
            break;
    }
}
add_action('manage_testimonial_posts_custom_column', 'sw_testimonials_display_admin_columns', 10, 2);

function sw_testimonials_sortable_columns($columns)
{
    $columns['testimonial_order'] = 'testimonial_order';
    return $columns;
}
add_filter('manage_edit-testimonial_sortable_columns', 'sw_testimonials_sortable_columns');

function sw_testimonials_orderby($query)
{
    if (!is_admin() || !$query->is_main_query()) return;
    if ($query->get('orderby') === 'testimonial_order') {
        $query->set('meta_key', '_testimonial_order');
        $query->set('orderby', 'meta_value_num');
    }
}
add_action('pre_get_posts', 'sw_testimonials_orderby');

/**
 * Register custom fields in WPGraphQL
 */
function sw_testimonials_register_graphql_fields()
{
    if (!class_exists('WPGraphQL')) return;

    register_graphql_object_type('SwTestimonialFields', [
        'description' => __('Testimonial custom fields', SW_TESTIMONIALS_TEXT_DOMAIN),
        'fields' => [
            'company'    => ['type' => 'String', 'description' => 'Client company name'],
            'quoteTitle' => ['type' => 'String', 'description' => 'Short quote headline'],
            'description'=> ['type' => 'String', 'description' => 'Full testimonial text'],
            'videoUrl'   => ['type' => 'String', 'description' => 'YouTube or Vimeo video URL'],
            'rating'     => ['type' => 'Integer', 'description' => 'Rating 1-5'],
            'order'      => ['type' => 'Integer', 'description' => 'Display order'],
        ],
    ]);

    register_graphql_field('SwTestimonial', 'swTestimonialFields', [
        'type' => 'SwTestimonialFields',
        'description' => __('Testimonial custom fields', SW_TESTIMONIALS_TEXT_DOMAIN),
        'resolve' => function ($post) {
            return [
                'company'     => get_post_meta($post->ID, '_testimonial_company', true) ?: '',
                'quoteTitle'  => get_post_meta($post->ID, '_testimonial_quote_title', true) ?: '',
                'description' => get_post_meta($post->ID, '_testimonial_description', true) ?: '',
                'videoUrl'    => get_post_meta($post->ID, '_testimonial_video_url', true) ?: '',
                'rating'      => absint(get_post_meta($post->ID, '_testimonial_rating', true) ?: 5),
                'order'       => absint(get_post_meta($post->ID, '_testimonial_order', true) ?: 0),
            ];
        },
    ]);
}
add_action('graphql_register_types', 'sw_testimonials_register_graphql_fields');

/**
 * Flush rewrite rules on activation/deactivation
 */
function sw_testimonials_activate()
{
    sw_testimonials_register_cpt();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'sw_testimonials_activate');

function sw_testimonials_deactivate()
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'sw_testimonials_deactivate');
