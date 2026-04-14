<?php

add_action('wp_ajax_ufp_fetch_users', 'ufp_fetch_users');
add_action('wp_ajax_nopriv_ufp_fetch_users', 'ufp_fetch_users');

function ufp_fetch_users()
{

    // STEP 1: Nonce check
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ufp_nonce')) {
        wp_send_json_error('Security check failed');
    }

    // STEP 2: No user input here, but still good practice
    // (if query params exist → sanitize)

    // STEP 3: Call external API or Handles external API call
    $response = ufp_get_users_from_api();

    // STEP 4: Error handling
    if (is_wp_error($response)) {
        error_log('API ERROR: ' . $response->get_error_message());
        wp_send_json_error('Failed to fetch users');
    }

    // STEP 5: Decode means Convert API response json into → PHP array
    $body = wp_remote_retrieve_body($response); //API response json
    // error_log("BODY:"); //for debugging to check if we are getting json response from API or not in wp-content/debug.log file
    // error_log($body); //for debugging to check if we are getting json response from API or not in wp-content/debug.log file
    $data = json_decode($body, true); // Convert json to PHP array
    // error_log("DECODED DATA:");
    //error_log(print_r($data, true));

    if (!$data) {
        wp_send_json_error('Invalid API response');
    }

    // STEP 6: Sanitization
    $clean_data = [];

    foreach ($data as $user) {
        $clean_data[] = [
            'name'  => sanitize_text_field($user['name']),
            'email' => sanitize_email($user['email']),
            'company' => sanitize_text_field($user['company']['catchPhrase']),
            'companyname' => sanitize_text_field($user['company']['name'])
        ];
    }

    // STEP 7: Return (Send data back to JS  using wp_send_json_success)
    wp_send_json_success($clean_data);
    //error_log("FINAL CLEAN DATA:");
    //error_log(print_r($clean_data, true));
}
