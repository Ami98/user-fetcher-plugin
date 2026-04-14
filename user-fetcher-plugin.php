<?php
/*
Plugin Name: User Fetcher Plugin
Description: fetch/receive/get not post data using admin-ajax to external API without page reload with Nonce security Sanitization & validation.use shortcode [user_fetcher]
Version: 1.0
Author: Ami Dalwadi
*/

// (security)
if (!defined('ABSPATH')) exit;

// Define constant
define('UFP_PATH', plugin_dir_path(__FILE__));
define('UFP_URL', plugin_dir_url(__FILE__));

/* =============================
   INCLUDE FILES
============================= */

require_once UFP_PATH . 'includes/ajax-handler.php';
require_once UFP_PATH . 'includes/api-handler.php';


/* =============================
   ENQUEUE SCRIPTS
============================= */

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('ufp-js', UFP_URL . 'assets/js/app.js', [], null, true);

    // Sends PHP data (ufp_ajax.ajax_url & ufp_ajax.nonce) → JavaScript like 
    wp_localize_script('ufp-js', 'ufp_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('ufp_nonce')
    ]);
});


// Shortcode
add_shortcode('user_fetcher', 'ufp_frontend');

function ufp_frontend()
{
    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/frontend.php';
    return ob_get_clean();
}
