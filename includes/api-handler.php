<?php

// WordPress → External API (Using wp_remote_get to fetch data from an external API and return it to JavaScript via admin-ajax.php)

function ufp_get_users_from_api()
{

    $url = 'https://jsonplaceholder.typicode.com/users';

    $args = [
        'timeout' => 5,
        'headers' => [
            'Accept' => 'application/json'
        ]
    ];

    $response = wp_remote_get($url, $args); //makes HTTP GET request to external API and returns response

    // to check if API call is successful or not for that we will use error_log() as $response = PHP (server) so we cant console.log (console.log is used fro js browser not server layer)

    //error_log(print_r($response, true)); // for debugging to check the structure of $response we are getting from API in wp-content/debug.log file


    if (is_wp_error($response)) {
        error_log('HTTP REQUEST FAILED');
    } else {
        error_log('API HIT SUCCESS');
    }
    // Send response back to ajax handler to process and return to JS using wp_send_json_success in ajax-handler.php 

    return $response;
}
