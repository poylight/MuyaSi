<?php
/*
Plugin Name: muyaSi chat
Description: Shows the muyaSi chat helper on every page.
Version: 1.0
Author: Muya Digital Technology
Author URI: https://digital.muyalink.com
License: MIT
*/
if (!defined('ABSPATH')) exit;

// Put your own public key in place of msi_YOUR_KEY
add_action('wp_footer', function () {
    echo '<script src="https://chat.muyalink.com/widget.js" data-key="msi_YOUR_KEY" defer></script>';
});
