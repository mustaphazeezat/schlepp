<?php
add_action('init', 'create_bookings_page');

add_action('rest_api_init', 'create_rest_endpoint');

add_action('add_meta_boxes', 'create_meta_box');

add_filter('manage_booking_posts_columns', 'custom_booking_columns');

add_action('manage_booking_posts_custom_column', 'fill_booking_columns', 10, 2);

add_action('admin_init', 'setup_search');

add_action('save_post', 'save_booking_meta');

function save_booking_meta($post_id)
{
    // Ensure it's not an auto-save
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // Ensure it's a 'booking' post type
    if (get_post_type($post_id) !== 'booking') return;

    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) return;

    // Get submitted booking details
    $apartment = $_POST['apartment'] ?? '';
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';

    // Prevent overlapping bookings
    if (is_date_booked($apartment, $checkin, $checkout, $post_id)) {
        remove_action('save_post', 'save_booking_meta'); // Prevent infinite loop
        
        // Move post to draft and show an error
        wp_update_post([
            'ID' => $post_id,
            'post_status' => 'draft'
        ]);

        // Show error message
        add_action('admin_notices', function () {
            echo '<div class="error"><p><strong>Error:</strong> The selected check-in and check-out dates overlap with an existing booking for this property.</p></div>';
        });

        add_action('save_post', 'save_booking_meta'); // Re-enable the action
        return;
    }

    // Save each field
    $fields = ['apartment', 'email', 'phone_number', 'name', 'stay', 'amount', 'checkin', 'checkout', 'guest', 'guestad', 'guestch', 'guestin', 'reference'];
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}



function create_bookings_page()
{

      // Create booking after payment verification

      $args = [

            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'menu_position' => 30,
            'publicly_queryable' => false,
            'labels' => [

                  'name' => 'Bookings',
                  'singular_name' => 'Booking',
                  'edit_item' => 'View booking',
                    'add_new' => 'Add New Booking',
                    'add_new_item' => 'Create New Booking',
                    'edit_item' => 'Edit Booking',

            ],
            'supports' => ['title', 'editor', 'custom-fields'],
            'capability_type' => 'post',
            'capabilities' => array(
                  'create_posts' => true,
            ),
            'map_meta_cap' => true
            
      ];

      register_post_type('booking', $args);
}
function setup_search()
{

      // Only apply filter to submissions page

      global $typenow;

      if ($typenow === 'booking') {

            add_filter('posts_search', 'booking_search_override', 10, 2);
      }
}

function booking_search_override($search, $query)
{
      // Override the booking page search to include custom meta data

      global $wpdb;

      if ($query->is_main_query() && !empty($query->query['s'])) {
            $sql    = "
              or exists (
                  select * from {$wpdb->postmeta} where post_id={$wpdb->posts}.ID
                  and meta_key in ('name','email','reference', 'phone_number')
                  and meta_value like %s
              )
          ";
            $like   = '%' . $wpdb->esc_like($query->query['s']) . '%';
            $search = preg_replace(
                  "#\({$wpdb->posts}.post_title LIKE [^)]+\)\K#",
                  $wpdb->prepare($sql, $like),
                  $search
            );
      }

      return $search;
}

function fill_booking_columns($column, $post_id)
{
      // Return meta data for individual posts on table

      switch ($column) {

            case 'apartment':
                  echo esc_html(get_post_meta($post_id, 'apartment', true));
                  break;

            case 'email':
                  echo esc_html(get_post_meta($post_id, 'email', true));
                  break;

            case 'first_name':
                  echo esc_html(get_post_meta($post_id, 'first_name', true));
                  break;
                  
            case 'last_name':
                  echo esc_html(get_post_meta($post_id, 'last_name', true));
                  break;
                  
            case 'phone_number':
                  echo esc_html(get_post_meta($post_id, 'phone_number', true));
                  break;

            case 'stay':
                  echo esc_html(get_post_meta($post_id, 'stay', true));
                  break;
                  
            case 'total':
                  echo esc_html(get_post_meta($post_id, 'total', true));
                  break;

            case 'checkin':
                  echo esc_html(get_post_meta($post_id, 'checkin', true));
                  break;
                  
            case 'checkout':
                  echo esc_html(get_post_meta($post_id, 'checkout', true));
                  break;
                  
            case 'guest':
                  echo esc_html(get_post_meta($post_id, 'guest', true));
                  break;

            case 'guestad':
                  echo esc_html(get_post_meta($post_id, 'guestad', true));
                  break;
                  
            case 'guestch':
                  echo esc_html(get_post_meta($post_id, 'guestch', true));
                  break;
                  
            case 'guestin':
                  echo esc_html(get_post_meta($post_id, 'guestin', true));
                  break;
                  
            case 'reference':
                  echo esc_html(get_post_meta($post_id, 'reference', true));
                  break;
      }
}
function custom_booking_columns($columns)
{
      // Edit the columns for the booking table

      $columns = array(

            'cb' => $columns['cb'],
            'apartment' => __('Apartment', 'stay-listing-plugin'),
            'email' => __('Email', 'stay-listing-plugin'),
            'checkin' => __('Check in', 'stay-listing-plugin'),
            'checkout' => __('Check out', 'stay-listing-plugin'),
            'stay' => __('No. of stay', 'stay-listing-plugin'),
            'date' => 'Date',

      );

      return $columns;
}

function create_meta_box()
{
      // Create custom meta box to display submission

      add_meta_box('custom_booking', 'Booking', 'display_booking', 'booking');
}
function display_booking($post)
{
    $fields = [
        'apartment' => 'Apartment',
        'email' => 'Email',
        'phone_number' => 'Phone Number',
        'name' => 'Name',
        'stay' => 'Number of Nights',
        'amount' => 'Amount Paid',
        'checkin' => 'Check-in Date',
        'checkout' => 'Check-out Date',
        'guest' => 'Total Guests',
        'guestad' => 'Adults',
        'guestch' => 'Children',
        'guestin' => 'Infants',
        'reference' => 'Payment Reference',
    ];

    // Get existing check-in and check-out dates
    $checkin = get_post_meta($post->ID, 'checkin', true);
    $checkout = get_post_meta($post->ID, 'checkout', true);
    $apartment = get_post_meta($post->ID, 'apartment', true);

    // Check if the date is already booked
    $is_booked = is_date_booked($apartment, $checkin, $checkout, $post->ID);

    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);

        // Disable check-in and check-out fields if the property is already booked
        $readonly = ($key === 'checkin' || $key === 'checkout') && $is_booked ? 'readonly' : '';

        echo "<tr>
                <th><label for='{$key}'>{$label}</label></th>
                <td><input type='text' id='{$key}' name='{$key}' value='{$value}' class='regular-text' {$readonly} /></td>
              </tr>";
    }
    echo '</table>';

    // Notify the admin if dates are locked
    if ($is_booked) {
        echo '<p style="color: red;"><strong>Check-in and Check-out dates cannot be edited because this property is already booked for these dates.</strong></p>';
    }
}
function is_date_booked($apartment, $checkin, $checkout, $current_booking_id = null)
{
    $args = [
        'post_type' => 'booking',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => [
            'relation' => 'AND',
            [
                'key' => 'apartment',
                'value' => $apartment,
                'compare' => '='
            ],
            [
                'relation' => 'OR',
                [
                    'key' => 'checkin',
                    'value' => $checkout,
                    'compare' => '<', // Check-in must be before another checkout
                    'type' => 'DATE'
                ],
                [
                    'key' => 'checkout',
                    'value' => $checkin,
                    'compare' => '>',
                    'type' => 'DATE'
                ]
            ]
        ]
    ];

    $query = new WP_Query($args);
    $is_booked = false;

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();

            // Ignore the current booking being edited
            if ($current_booking_id && $post_id == $current_booking_id) {
                continue;
            }

            $is_booked = true;
            break;
        }
    }

    wp_reset_postdata();
    return $is_booked;
}



function create_rest_endpoint()
{

      // Create endpoint for front end to connect to WordPress securely to post form data
      register_rest_route('fsd/v1', '/create-booking', array(

            'methods' => 'POST',
            'callback' => 'create_booking',
            'permission_callback' => '__return_true'

      ));
      // Create endpoint for front end to connect to WordPress securely to post form data
      register_rest_route('fsd/v1', '/get-bookings', array(

            'methods' => 'GET',
            'callback' => 'get_bookings'

      ));
}

function create_booking($req){
    $postarr = [

        'post_title' => $req['product'] . $req['checkin'],
        'post_type' => 'booking',
        'post_status' => 'publish'
        

    ];
  $post_id = wp_insert_post($postarr);
  
 
  $fields = [
      'email'=> $req["email"],
      'phone_number'=> $req["phone_number"],
      'amount'=> $req["total"],
      'reference'=> $req["reference"],
      'name'=> $req["name"],
      'apartment' => $req["product"],
      'stay' => $req["stay"],
      'checkin' => $req["checkin"],
      'checkout' => $req["checkout"],
      'guest' => $req["guest"],
      'guestad' => $req["guestad"],
      'guestch' => $req["guestch"],
      'guestin' => $req["guestin"],
      'created_by'  => $req["name"]
      ];

  foreach ($fields as $label => $value){
     
     add_post_meta($post_id, $label, $value);
  }
   // Send the email message
      $headers = [];

      $admin_email = get_bloginfo('admin_email');
      $admin_name = get_bloginfo('name');
      // Set recipient email
      $recipient_email = $req["email"];
      $headers[] = "From: {$admin_name} <{$admin_email}>";
      $headers[] = "Reply-to: {$req["name"]} <{$recipient_email}>";
      $headers[] = "Content-Type: text/html";

      $subject = "New booking from {$recipient_email}";

      $message = '';
      $message = "<h1>Message has been sent from {$recipient_email}</h1>";
      
      wp_mail($recipient_email, $subject, $message, $headers);
  
 return new WP_Rest_Response("Booking created successfully", 200);
}

function get_bookings(){
  $dateArray = array();
   $args = [
    'post_type' => 'booking',
    'posts_per_page' => -1,
    'post_status' => 'publish' // Only get published posts
   ];
    $query = new WP_Query($args);
    
    
    
    if($query->have_posts(  )){
        while ($query->have_posts()){ 
            $query->the_post();
            $dateArray[] =  (object)[
                    'start' => get_post_meta(get_the_ID(),'checkin',true),
                    'end' => get_post_meta(get_the_ID(),'checkout',true),
                    'property' => get_post_meta(get_the_ID(),'apartment',true),
            ];
            

        }
    
    } 
     // Reset Post Data
    wp_reset_postdata();
    
    return new WP_REST_Response($dateArray, 200);;
}







