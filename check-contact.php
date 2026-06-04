<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require('wp-load.php');

global $wp_query, $post;
$post = get_post(13); // Contact page ID
$wp_query->queried_object = $post;
$wp_query->queried_object_id = 13;
$wp_query->is_page = true;
$wp_query->is_singular = true;

echo do_shortcode('[fluentform id="4"]');
