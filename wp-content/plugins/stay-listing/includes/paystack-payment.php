<?php

add_shortcode( 'verify', 'show_payment_verification' );

function show_payment_verification(){
    include MY_PLUGIN_PATH . '/includes/templates/verify-payment.php';
}



    
