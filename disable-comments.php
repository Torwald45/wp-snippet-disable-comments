<?php
/**
 * WP Snippet: Disable Comments (WooCommerce Compatible)
 * 
 * Completely removes comments functionality from WordPress - both frontend
 * and backend. Blocks access to comment management pages and removes all
 * comment-related UI elements. WooCommerce product reviews remain functional.
 * 
 * @author      Torwald45
 * @link        https://github.com/Torwald45/wp-snippet-disable-comments
 * @license     GPL-2.0-or-later
 * @version     1.1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Block direct URL access to comments management page
 *
 * @return void
 */
function torwald45_discom_block_access() {
    global $pagenow;
    
    if ($pagenow === 'edit-comments.php') {
        wp_die(
            __('Comments functionality has been disabled.', 'torwald45-disable-comments'),
            __('Access Denied', 'torwald45-disable-comments'),
            array('response' => 403)
        );
    }
}
add_action('admin_init', 'torwald45_discom_block_access');

/**
 * Remove comments metabox from dashboard
 *
 * @return void
 */
function torwald45_discom_remove_dashboard_metabox() {
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
}
add_action('admin_init', 'torwald45_discom_remove_dashboard_metabox');

/**
 * Disable support for comments and trackbacks in all post types except WooCommerce products
 *
 * @return void
 */
function torwald45_discom_remove_post_type_support() {
    foreach (get_post_types() as $post_type) {
        // Skip WooCommerce products - keep reviews enabled
        if ($post_type === 'product') {
            continue;
        }
        
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
}
add_action('admin_init', 'torwald45_discom_remove_post_type_support');

/**
 * Close comments on the front-end except for WooCommerce products
 *
 * @param bool $open    Whether comments are open
 * @param int  $post_id Post ID
 * @return bool
 */
function torwald45_discom_close_frontend($open, $post_id) {
    // Allow comments (reviews) on WooCommerce products
    if (get_post_type($post_id) === 'product') {
        return $open;
    }
    
    return false;
}
add_filter('comments_open', 'torwald45_discom_close_frontend', 20, 2);
add_filter('pings_open', 'torwald45_discom_close_frontend', 20, 2);

/**
 * Hide existing comments except for WooCommerce products
 *
 * @param array $comments Array of comments
 * @param int   $post_id  Post ID
 * @return array
 */
function torwald45_discom_hide_existing($comments, $post_id) {
    // Allow comments (reviews) on WooCommerce products
    if (get_post_type($post_id) === 'product') {
        return $comments;
    }
    
    return array();
}
add_filter('comments_array', 'torwald45_discom_hide_existing', 10, 2);

/**
 * Remove comments page from admin menu
 *
 * @return void
 */
function torwald45_discom_remove_menu() {
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'torwald45_discom_remove_menu', 999);

/**
 * Remove comments link from admin bar
 *
 * @return void
 */
function torwald45_discom_remove_admin_bar() {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
}
add_action('init', 'torwald45_discom_remove_admin_bar');
