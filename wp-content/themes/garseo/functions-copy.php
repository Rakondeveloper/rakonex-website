<?php
/**
 * Theme functions: init, enqueue scripts and styles, include required files and widgets.
 *
 * @package Case-Themes
 * @since Garseo 1.0
 */

if(!defined('DEV_MODE')){ define('DEV_MODE', true); }

if(!defined('THEME_DEV_MODE_ELEMENTS') && is_user_logged_in()){
    define('THEME_DEV_MODE_ELEMENTS', true);
}

 function set_post_view($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if ($count == '') {
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    } else {
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
    
// Hiển thị số lượt xem bài viết
function get_post_view($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    return $count; 
}

// Gọi hàm đếm lượt xem khi bài viết được load
function track_post_views($post_id) {
    if (!is_single()) return;
    if (empty($post_id)) {
        global $post;
        $post_id = $post->ID;
    }
    set_post_view($post_id);
}
add_action('wp_head', 'track_post_views');
require_once get_template_directory() . '/inc/classes/class-main.php';

if ( is_admin() ){ 
	require_once get_template_directory() . '/inc/admin/admin-init.php'; }
 
/**
 * Theme Require
*/
garseo()->require_folder('inc');
garseo()->require_folder('inc/classes');
garseo()->require_folder('inc/theme-options');
garseo()->require_folder('template-parts/widgets');
if(class_exists('Woocommerce')){
    garseo()->require_folder('woocommerce');
}




//Anith
// functions.php (or a small plugin)
add_action('init', function() {
    $labels = [
        'name'               => 'Product',
        'singular_name'      => 'Product',
        'menu_name'          => 'Product',
        'name_admin_bar'     => 'Product',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
        'new_item'           => 'New Product',
        'edit_item'          => 'Edit Product',
        'view_item'          => 'View Product',
        'all_items'          => 'All Product',
        'search_items'       => 'Search Product',
        'not_found'          => 'No products found',
        'not_found_in_trash' => 'No products found in Trash',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => ['slug' => 'product'],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes', 'custom-fields'],
        'show_in_rest'       => true, // Gutenberg & Elementor compatibility
    ];

    register_post_type('product', $args);
});
