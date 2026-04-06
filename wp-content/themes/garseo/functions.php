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

/* -------- Post Views Counter -------- */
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

function get_post_view($postID) {
    $count_key = 'post_views_count';
    return get_post_meta($postID, $count_key, true);
}

function track_post_views($post_id) {
    if (!is_single()) return;
    if (empty($post_id)) {
        global $post;
        $post_id = $post->ID;
    }
    set_post_view($post_id);
}
add_action('wp_head', 'track_post_views');

/* -------- Theme Includes -------- */
require_once get_template_directory() . '/inc/classes/class-main.php';

if ( is_admin() ){ 
    require_once get_template_directory() . '/inc/admin/admin-init.php';
}

garseo()->require_folder('inc');
garseo()->require_folder('inc/classes');
garseo()->require_folder('inc/theme-options');
garseo()->require_folder('template-parts/widgets');

if ( class_exists('Woocommerce') ) {
    garseo()->require_folder('woocommerce');
}

/* ============================================================
   CUSTOM POST TYPE: PRODUCTS
   (clean, non-conflicting, archive: /products/, single: /products/name/)
   ============================================================ */
function garseo_register_products_cpt() {

    $labels = array(
        'name'               => 'Products',
        'singular_name'      => 'Product',
        'menu_name'          => 'Products',
        'name_admin_bar'     => 'Product',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Product',
        'new_item'           => 'New Product',
        'edit_item'          => 'Edit Product',
        'view_item'          => 'View Product',
        'all_items'          => 'All Products',
        'search_items'       => 'Search Products',
        'not_found'          => 'No products found',
        'not_found_in_trash' => 'No products found in Trash',
    );

    $args = array(
        'labels'            => $labels,
        'public'            => true,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'products'), 
        'capability_type'   => 'post',
        'has_archive'       => true,
        'hierarchical'      => false,
        'menu_position'     => 5,
        'menu_icon'         => 'dashicons-cart',
        'supports'          => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
            'page-attributes',
            'custom-fields'
        ),
        'show_in_rest'      => true, // Gutenberg + Elementor support
    );

    register_post_type('products', $args);
}
add_action('init', 'garseo_register_products_cpt');

/* ============================================================
   END OF FILE
   ============================================================ */
// Enable Garseo Page Options for Products CPT
function garseo_enable_page_options_for_products($post_types) {
    $post_types[] = 'products'; // <- your CPT slug
    return $post_types;
}
add_filter('garseo_metabox_post_types', 'garseo_enable_page_options_for_products');



/**
 * Enable Garseo Page Options metabox for our 'products' CPT
 */
add_filter( 'garseo_metabox_post_types', function( $post_types ) {
    // make sure it's an array
    if ( ! is_array( $post_types ) ) {
        $post_types = (array) $post_types;
    }

    // Add 'products' only once
    if ( ! in_array( 'products', $post_types, true ) ) {
        $post_types[] = 'products';
    }

    return $post_types;
});




add_action('wp_head', function () {
  if (is_page() && get_post_type() === 'page') {
    global $post;
    echo '<link rel="canonical" href="' . esc_url(get_permalink($post)) . '" />' . "\n";
  }
});



// function rakonex_enqueue_assets() {

//     // Tailwind CDN
//     wp_enqueue_script(
//         'tailwindcdn',
//         'https://cdn.tailwindcss.com?plugins=forms,container-queries',
//         array(),
//         null,
//         false
//     );

//     // Google Fonts


//     // Material Icons
//     wp_enqueue_style(
//         'material-icons',
//         'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
//         array(),
//         null
//     );
// }
// add_action('wp_enqueue_scripts', 'rakonex_enqueue_assets');


// wp_enqueue_style(
//     'rakonex-style',
//     get_template_directory_uri() . '/assets/css/rakonex.css',
//     array(),
//     '1.0'
// );




