<?/**
 * Plugin Name: stay-listing
 * Description: Rental booking
 * Author: Azeezat Mustapha
 * Version: 1.0.0
 * Text Domain: stay-listing
 * 
 */

if( !defined('ABSPATH')){
    exit;
}

if (!class_exists('stayListing')) {
    
    add_action('admin_menu', 'fsdapikey_register_my_api_keys_page');
    add_action('admin_enqueue_scripts', 'custom_booking_admin_assets');
    add_action('admin_menu', 'hide_default_booking_menu_from_plugin', 999);
    function hide_default_booking_menu_from_plugin() {
        remove_menu_page('edit.php?post_type=booking'); // Hides default "Booking" post type
    }
   
    


    function custom_booking_admin_assets($hook) {
            if ($hook !== 'toplevel_page_custom_booking_management') {
                return;
            }
            wp_enqueue_script( 'schlepp-jqueryui', "https://code.jquery.com/ui/1.14.0/jquery-ui.js", array(), '1.14.0', true );
            wp_enqueue_style('custom-booking-css', plugin_dir_url(__FILE__) . 'css/admin-style.css');
            wp_enqueue_script('custom-booking-js', plugin_dir_url(__FILE__) . 'js/admin-script.js', ['jquery'], null, true);
            
        }
                // API Endpoint
                add_action('rest_api_init', function () {
                    register_rest_route( 'fsd/v1', '/fetch-external-api', array(
                        'methods' => 'POST',
                        'callback' => 'fsdapikey_fetch_external_api_data',
                        'permission_callback' => '__return_true'
                    ));
                    
                });
                add_action('rest_api_init', function () {
                    
                    register_rest_route( 'fsd/v1', '/payment_verification', array(
                        'methods' => 'POST',
                        'callback' => 'verify_payment',
                        'permission_callback' => '__return_true'
                    ));
                });
    class stayListing{
        public function __construct(){
            define('MY_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
            define('MY_PLUGIN_URL', plugin_dir_path( __FILE__ ) );
            require_once(MY_PLUGIN_PATH .'/vendor/autoload.php');
        }
        public function initialize(){
            include_once MY_PLUGIN_PATH . 'includes/options-page.php';
            include_once MY_PLUGIN_PATH . 'includes/utilities.php';
            include_once MY_PLUGIN_PATH . 'includes/encryption.php';
            include_once MY_PLUGIN_PATH . 'includes/rest-endpoint.php';
            include_once MY_PLUGIN_PATH . 'includes/settings-page.php';
            include_once MY_PLUGIN_PATH . 'includes/payment-form.php';
            include_once MY_PLUGIN_PATH . 'includes/paystack-payment.php';
            include_once MY_PLUGIN_PATH . 'includes/create-booking.php';
            include_once MY_PLUGIN_PATH . 'includes/booking-options.php';
            // Hooks

                
        }
        
    }
    
    $stayListing = new stayListing;
    $stayListing ->initialize();
}




