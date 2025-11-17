<?php

add_action('admin_menu', 'custom_booking_admin_page');
function custom_booking_admin_page()
{
    add_menu_page(
        'Bookings Management', // Page Title
        'Bookings', // Menu Title
        'manage_options', // Capability
        'custom_booking_management', // Menu Slug
        'custom_booking_page_html', // Callback Function
        'dashicons-calendar-alt', // Icon
        25 // Position
    );
}



function custom_booking_page_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }
?>
    <div class="wrap custom-booking-admin">
        <h1>Stay Booking Management</h1>
        <div class="booking-nav">
            <button class="tab-link active" data-tab="all-bookings">All Bookings</button>
            <button class="tab-link" data-tab="add-booking">Add Booking</button>
        </div>

        <div id="all-bookings" class="tab-content active">
            <h2>All Bookings</h2>
            <div class="action-section">
                <div class="filter-drop-down">
                    <button class="filter-button">Filter by</button>
                    <div class="filter-drop">
                        <ul>
                            <li data-filter="property">Apartments</li>
                            <li data-filter="checkin">Check-in Dates</li>
                            <li data-filter="date_created">Date created</li>
                            <li data-filter="created_by">Created by Admin</li>
                        </ul>
                        <button id="clear_filters">Clear Filters</button>
                    </div>
                </div>
                <div class="search-container">
                    <input type="text" id="search_booking" placeholder="Search by guest name, email, payment reference, phone number">
                    <button id="search_button">Search</button>
                    
                </div>
            </div>

            <div class="booking-filters" style="display: none;">
                <div class="input-holder no-border">
                    <label for="filter_property">Property</label>
                    <select id="filter_property">
                        <option value="">All Properties</option>
                        <?php
                        $properties = get_posts([
                            'post_type' => 'stay-listing',
                            'posts_per_page' => -1
                        ]);
                        foreach ($properties as $property) {
                            echo '<option value="' . esc_html($property->post_title) . '">' . esc_html($property->post_title) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="input-holder no-border">
                    <label for="filter_checkin">Check-in Date</label>
                    <input type="date" id="filter_checkin">
                </div>

                <div class="input-holder no-border">
                    <label for="filter_date_created">Created Date</label>
                    <input type="date" id="filter_date_created">
                </div>
                

                <button id="apply_filters">Apply Filters</button>

            </div>

            <table class="widefat fixed">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Guest name</th>
                        <th>No. of stay</th>
                        <th>Date created</th>
                    </tr>
                </thead>
                <tbody id="booking-list">
                    <!-- AJAX Content will load here -->
                </tbody>
            </table>
            <!-- Modal (Hidden by Default) -->
            <div id="bookingDetailsModal" title="Booking Details" style="display:none;">
               <ul class="booking-details">

               </ul>
            </div>
        </div>

        <div id="add-booking" class="tab-content">
            <h2 class="booking-text">Add New Booking</h2>
            <form id="add-booking-form">
                <button class="back-btn" type="button">
                    Go back
                </button>
            <input type="hidden" id="booking_id" name="booking_id">
            <input type="hidden" id="no_stay" name="no_stay" >
                <div class="input-holder">
                    <label>Property</label>
                    <select name="booking_property" id="booking_property" required>
                        <option value="">Select a Property</option>
                        <?php
                        $properties = get_posts([
                            'post_type' => 'stay-listing',
                            'posts_per_page' => -1
                        ]);

                        foreach ($properties as $property) {
                            echo '<option value="' . esc_html($property->post_title) . '">' . esc_html($property->post_title) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <input type="text" id="apartment_name" name="apartment_name" hidden>
                <div class="input-holder">
                    <label>Check-in Date</label>
                    <input class="date-picker-holder" id="checkin" name="checkin" autoComplete="nope" required>
                </div>
                <div class="input-holder">
                    <label>Check-out Date</label>
                    <input class="date-picker-holder" id="checkout" name="checkout"  autoComplete="nope" required>
                </div>
                
                <div class="input-holder">
                    <label>Guest Name</label>
                    <input type="text" name="guest_name" id="guest_name" required>
                </div>
                <div class="input-holder">
                    <label>Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="input-holder">
                    <label>Phone number</label>
                    <input type="tel" name="phone" id="phone" required>
                </div>
                <button type="submit">Create Booking</button>
            </form>
        </div>
        
    </div>
<?php
}

function fetch_bookings()
{
    $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $posts_per_page = 20; 
    $args = [
        'post_type' => 'booking',
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'post_status' => 'publish'
    ];
    $query = new WP_Query($args);
    $total_pages = $query->max_num_pages;

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            echo "<tr class='table-row' data-id='" . get_the_ID() . "' 
        data-property='" . esc_attr(get_post_meta(get_the_ID(), 'apartment', true)) . "' 
        data-checkin='" . esc_attr(get_post_meta(get_the_ID(), 'checkin', true)) . "' 
        data-email='" . esc_attr(get_post_meta(get_the_ID(), 'email', true)) . "'
        data-phone='" . esc_attr(get_post_meta(get_the_ID(), 'phone_number', true)) . "'
        data-checkout='" . esc_attr(get_post_meta(get_the_ID(), 'checkout', true)) . "' 
        data-guest='" . esc_attr(get_post_meta(get_the_ID(), 'name', true)) . "'>
        
        <td>
            <span class='title-text'>" . get_post_meta(get_the_ID(), 'apartment', true). "</span>
            <span class='action-buttons'>
                <button class='view-booking' data-id='" . get_the_ID() . "'>View</button>
                <button class='edit-booking' data-id='" . get_the_ID() . "'>Edit</button>
                <button class='delete-booking' data-id='" . get_the_ID() . "'>Delete</button>
            </span>
        </td>
        
        <td>" . get_post_meta(get_the_ID(), 'checkin', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'checkout', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'name', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'stay', true) . "</td>
        <td>"  . get_the_date('d/m/Y') . ' at ' . get_the_time('g:i a'). "</td> 

      </tr>";
        }
         // Pagination Controls
         echo "<tr><td colspan='6' class='pagination-container'>
         <button class='prev-page' data-page='" . max(1, $paged - 1) . "' " . ($paged == 1 ? "disabled" : "") . ">Previous</button>
         <span class='pagination-text'>Page $paged of $total_pages</span>
         <button class='next-page' data-page='" . min($total_pages, $paged + 1) . "' " . ($paged >= $total_pages ? "disabled" : "") . ">Next</button>
       </td></tr>";

        wp_reset_postdata();
    } else {
        echo "<tr><td colspan='6'>No bookings found.</td></tr>";
    }
    wp_die();
}
add_action('wp_ajax_fetch_bookings', 'fetch_bookings');

function create_booking_admin()
{
    $checkin  = sanitize_text_field($_POST["checkin"]);
    $checkout = sanitize_text_field($_POST["checkout"]);

    // Calculate stay duration in days
    $checkin_date  = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);
    $stay_duration = $checkin_date->diff($checkout_date)->days; // Difference in days

    $postarr = [
        'post_title'  => sanitize_text_field($_POST['apartment_name']) . ' - ' . $checkin,
        'post_type'   => 'booking',
        'post_status' => 'publish'
    ];

    $post_id = wp_insert_post($postarr);

    $fields = [
        'email'      => $_POST["email"],
        'phone_number' => $_POST["phone"],
        'apartment'  => $_POST["apartment_name"],
        'checkin'    => $checkin,
        'checkout'   => $checkout,
        'name'       => $_POST["guest_name"],
        'stay'       => $stay_duration, // Calculated stay duration
        'created_by' => 'Admin'
    ];

    foreach ($fields as $key => $value) {
        add_post_meta($post_id, $key, sanitize_text_field($value));
    }

    echo "Success";
    wp_die();
}

add_action('wp_ajax_create_booking_admin', 'create_booking_admin');




function get_booked_dates()
{
    if (!isset($_POST['property_id'])) {
        wp_send_json_error('No property selected');
    }

    $property_id = $_POST['property_id'];


    $bookings = new WP_Query([
        'post_type' => 'booking',
        'meta_query' => [
            [
                'key' => 'apartment',
                'value' => $property_id,
                'compare' => '='
            ]
        ]
    ]);

    $booked_dates = [];

    while ($bookings->have_posts()) {
        $bookings->the_post();
        $checkin  = get_post_meta(get_the_ID(), 'checkin', true);
        $checkout = get_post_meta(get_the_ID(), 'checkout', true);
        $id = get_the_ID();

        if ($checkin && $checkout) {
            $booked_dates[] = ['start' => $checkin, 'end' => $checkout, 'id'=>$id];
        }
    }

    wp_reset_postdata();

    wp_send_json_success($booked_dates);
}

add_action('wp_ajax_get_booked_dates', 'get_booked_dates');

function fetch_filtered_bookings()
{
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Unauthorized request']);
    }

    $property_id = isset($_POST['apartment']) ? sanitize_text_field($_POST['apartment']) : '';
    $checkin = isset($_POST['checkin']) ? sanitize_text_field($_POST['checkin']) : '';
    $created = isset($_POST['created']) ? sanitize_text_field($_POST['created']) : '';
    $createdby = isset($_POST['createdby']) ? sanitize_text_field($_POST['createdby']) : '';

    $meta_query = ['relation' => 'AND'];
    $date_query = [];

    if (!empty($created)) {
        $date_query[] = [
            'after'     => $created . ' 00:00:00',
            'before'    => $created . ' 23:59:59',
            'inclusive' => true
        ];
    }

    if (!empty($property_id)) {
        $meta_query[] = [
            'key' => 'apartment',
            'value' => $property_id,
            'compare' => 'LIKE'
        ];
    }

    if (!empty($checkin)) {
        $meta_query[] = [
            'key' => 'checkin',
            'value' => $checkin,
            'compare' => '='
        ];
    }

    
    if (!empty($createdby)) {
        $meta_query[] = [
            'key' => 'created_by',
            'value' => $createdby,
            'compare' => '='
        ];
    }

    $query = new WP_Query([
        'post_type' => 'booking',
        'posts_per_page' => -1,
        'meta_query'     => count($meta_query) > 1 ? $meta_query : [],
        'date_query'     => count($date_query) > 0 ? $date_query : []
    ]);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            echo "<tr class='table-row' data-id='" . get_the_ID() . "' 
        data-property='" . esc_attr(get_post_meta(get_the_ID(), 'apartment', true)) . "' 
        data-checkin='" . esc_attr(get_post_meta(get_the_ID(), 'checkin', true)) . "' 
        data-email='" . esc_attr(get_post_meta(get_the_ID(), 'email', true)) . "'
        data-phone='" . esc_attr(get_post_meta(get_the_ID(), 'phone_number', true)) . "'
        data-checkout='" . esc_attr(get_post_meta(get_the_ID(), 'checkout', true)) . "' 
        data-guest='" . esc_attr(get_post_meta(get_the_ID(), 'name', true)) . "'>
        
        <td>
            <span class='title-text'>" . get_post_meta(get_the_ID(), 'apartment', true). "</span>
            <span class='action-buttons'>
                <button class='view-booking' data-id='" . get_the_ID() . "'>View</button>
                <button class='edit-booking' data-id='" . get_the_ID() . "'>Edit</button>
                <button class='delete-booking' data-id='" . get_the_ID() . "'>Delete</button>
            </span>
        </td>
        
        <td>" . get_post_meta(get_the_ID(), 'checkin', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'checkout', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'name', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'stay', true) . "</td>
        <td>" . get_the_date('d/m/Y') . ' at ' . get_the_time('g:i a') . "</td> 

      </tr>";
        }
    } else {
        echo '<tr><td colspan="6">No bookings found.</td></tr>';
    }

    wp_die();
}

add_action('wp_ajax_fetch_filtered_bookings', 'fetch_filtered_bookings');


function search_bookings()
{
    $search_query = isset($_POST['search_query']) ? sanitize_text_field($_POST['search_query']) : '';
    $property = isset($_POST['property']) ? sanitize_text_field($_POST['property']) : '';
    $checkin = isset($_POST['checkin']) ? sanitize_text_field($_POST['checkin']) : '';
    $guest = isset($_POST['guest']) ? sanitize_text_field($_POST['guest']) : '';

    $meta_query = ['relation' => 'AND'];

    if (!empty($search_query)) {
        $meta_query[] = [
            'relation' => 'OR',
            [
                'key' => 'guest_name',
                'value' => $search_query,
                'compare' => 'LIKE'
            ],
            [
                'key' => 'email',
                'value' => $search_query,
                'compare' => 'LIKE'
            ],
            [
                'key' => 'reference_number',
                'value' => $search_query,
                'compare' => 'LIKE'
            ],
            [
                'key' => 'phone_number',
                'value' => $search_query,
                'compare' => 'LIKE'
            ]
        ];
    }

    if (!empty($property)) {
        $meta_query[] = [
            'key' => 'apartment',
            'value' => $property,
            'compare' => '='
        ];
    }

    if (!empty($checkin)) {
        $meta_query[] = [
            'key' => 'checkin',
            'value' => $checkin,
            'compare' => '='
        ];
    }

    if (!empty($guest)) {
        $meta_query[] = [
            'key' => 'name',
            'value' => $guest,
            'compare' => 'LIKE'
        ];
    }

    $query = new WP_Query([
        'post_type' => 'booking',
        'meta_query' => $meta_query
    ]);
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            echo "<tr class='table-row' data-id='" . get_the_ID() . "' 
        data-property='" . esc_attr(get_post_meta(get_the_ID(), 'apartment', true)) . "' 
        data-checkin='" . esc_attr(get_post_meta(get_the_ID(), 'checkin', true)) . "' 
        data-email='" . esc_attr(get_post_meta(get_the_ID(), 'email', true)) . "'
        data-phone='" . esc_attr(get_post_meta(get_the_ID(), 'phone_number', true)) . "'
        data-checkout='" . esc_attr(get_post_meta(get_the_ID(), 'checkout', true)) . "' 
        data-guest='" . esc_attr(get_post_meta(get_the_ID(), 'name', true)) . "'>
        
        <td>
            <span class='title-text'>" . get_post_meta(get_the_ID(), 'apartment', true). "</span>
            <span class='action-buttons'>
                <button class='view-booking' data-id='" . get_the_ID() . "'>View</button>
                <button class='edit-booking' data-id='" . get_the_ID() . "'>Edit</button>
                <button class='delete-booking' data-id='" . get_the_ID() . "'>Delete</button>
            </span>
        </td>
        
        <td>" . get_post_meta(get_the_ID(), 'checkin', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'checkout', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'name', true) . "</td>
        <td>" . get_post_meta(get_the_ID(), 'stay', true) . "</td>
         <td>" . get_the_date('d/m/Y') . ' at ' . get_the_time('g:i a') . "</td> 

      </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No results found</td></tr>";
    }

    wp_die();
}

add_action('wp_ajax_search_bookings', 'search_bookings');


function update_booking_admin() {
    if (!isset($_POST['booking_id']) || empty($_POST['booking_id'])) {
        wp_send_json_error(['message' => 'Invalid booking ID']);
    }

    $booking_id = intval($_POST['booking_id']);
    $property = sanitize_text_field($_POST['booking_property']);
    $checkin = sanitize_text_field($_POST['checkin']);
    $checkout = sanitize_text_field($_POST['checkout']);
    $guest = sanitize_text_field($_POST['guest_name']);
    $email = sanitize_text_field($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);

    $checkin_date  = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);
    $stay_duration = $checkin_date->diff($checkout_date)->days; // Difference in days
   

    // Update existing booking
    update_post_meta($booking_id, 'apartment', $property);
    update_post_meta($booking_id, 'checkin', $checkin);
    update_post_meta($booking_id, 'checkout', $checkout);
    update_post_meta($booking_id, 'name', $guest);
    update_post_meta($booking_id, 'email', $email);
    update_post_meta($booking_id, 'phone_number', $phone);
    update_post_meta($booking_id, 'stay', $stay_duration);

    wp_send_json_success(['message' => 'Booking updated successfully']);
}

add_action('wp_ajax_update_booking_admin', 'update_booking_admin');



function fetch_a_booking()
{
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Unauthorized request']);
    }

    $booking_id = isset($_POST['id']) ? sanitize_text_field($_POST['id']) : '';

    $query = new WP_Query([
        'p' => $booking_id,
        'post_type' => 'booking', // Ensure you query the correct post type
    ]);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            echo "
                <li> <span>Apartment </span>" . get_post_meta(get_the_ID(), 'apartment', true)  . "</li>
                <li> <span>Guest name </span>" . get_post_meta(get_the_ID(), 'name', true) . "</li>
                <li> <span>Check in date </span>" . get_post_meta(get_the_ID(), 'checkin', true) . "</li>
                <li> <span>Check out date </span>" . get_post_meta(get_the_ID(), 'checkout', true) . "</li>
                 <li> <span>Guest email</span>" . get_post_meta(get_the_ID(), 'email', true) . "</li>
                 <li> <span>Phone numer</span>" . get_post_meta(get_the_ID(), 'phone_number', true) . "</li>
                 <li> <span>Number of Nights</span>" . get_post_meta(get_the_ID(), 'stay', true) . "</li>
                 <li> <span>Total guests</span>" . get_post_meta(get_the_ID(), 'guest', true) . "</li>
                 <li> <span>Adult guests</span>" . get_post_meta(get_the_ID(), 'guestad', true) . "</li>
                 <li> <span>Children guests</span>" . get_post_meta(get_the_ID(), 'guestch', true) . "</li>
                 <li> <span>Infant guests</span>" . get_post_meta(get_the_ID(), 'guestin', true) . "</li>
                 <li> <span>Payment reference</span>" . get_post_meta(get_the_ID(), 'reference', true) . "</li>
                 <li> <span>Amount paid</span>" . get_post_meta(get_the_ID(), 'amount', true) . "</li>
                 <li> <span>Created by </span>" . get_post_meta(get_the_ID(), 'created_by', true) . "</li>
                
            ";
        }
    } else {
        echo '<li colspan="6">No bookings found.</li>';
    }

    wp_die();
}

add_action('wp_ajax_fetch_a_booking', 'fetch_a_booking');



function delete_booking_admin()
{
    if (!isset($_POST['booking_id']) || !is_numeric($_POST['booking_id'])) {
        wp_send_json_error(['message' => 'Invalid booking ID']);
    }

    $booking_id = intval($_POST['booking_id']);

    if (wp_delete_post($booking_id, true)) {
        wp_send_json_success(['message' => 'Booking deleted successfully']);
    } else {
        wp_send_json_error(['message' => 'Failed to delete booking']);
    }

    wp_die();
}
add_action('wp_ajax_delete_booking', 'delete_booking_admin'); // AJAX for logged-in users
