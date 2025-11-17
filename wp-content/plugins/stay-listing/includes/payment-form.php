<?php

add_shortcode( 'pay', 'show_payment_button' );

function show_payment_button(){
    include MY_PLUGIN_PATH . '/includes/templates/pay-button.php';
}