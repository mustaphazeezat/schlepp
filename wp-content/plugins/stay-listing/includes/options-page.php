<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('after_setup_theme', 'load_carbon_fields');
add_action( 'carbon_fields_register_fields', 'create_options_page');

function load_carbon_fields(){
    \Carbon_Fields\Carbon_Fields::boot();
}

function create_options_page(){
    $basic_options_container = Container::make( 'theme_options', __( 'Stay settings' ) )
    ->add_tab( __( 'Booking and Payment policy' ), array(
        Field::make( 'text', 'stay_checkin', __( 'Check-in Time ' ) ),
        Field::make( 'text', 'stay_checkout', __( 'Check-out Time' ) ),
    ) )
    ->add_tab( __( 'House rules' ), array(
        Field::make( 'checkbox', 'stay_smoking', 'No Smoking' )
            ->set_option_value( 'yes' ),
        Field::make( 'checkbox', 'stay_pets', 'No Pets Allowed' )
            ->set_option_value( 'yes' ),
        Field::make( 'checkbox', 'stay_parties', 'No Parties and Events' )
            ->set_option_value( 'yes' )
    ) )
     ->add_tab( __( 'Security and Safety' ), array(
        Field::make( 'checkbox', 'stay_emergency', 'No Smoking' )
            ->set_option_value( 'yes' ),
        Field::make( 'checkbox', 'stay_security', 'Security Measures: CCTV' )
            ->set_option_value( 'yes' ),
    ) );

    // Add second options page under 'Basic Options'
    // Container::make( 'theme_options', __( 'Paystack settings' ) )
    // ->set_page_parent( $basic_options_container ) // reference to a top level container
    // ->add_fields( array(
    //     Field::make( 'text', 'stay_secret_key', __( 'SECRET KEY' ) )->set_required( true ),
    //     Field::make( 'text', 'crb_twitter_link', __( 'Twitter Link' ) ),
    // ) );
   
}
