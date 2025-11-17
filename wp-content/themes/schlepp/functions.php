<?php
// "dhiladvr_highestheaven
// BOH&Npd6a@x(
// dhiladvr_test_site";
add_action('after_setup_theme', 'schlepp_theme_support');

function schlepp_style(){
    $version=wp_get_theme()->get('Version');
    wp_enqueue_style('schlepp_uikit', "https://cdn.jsdelivr.net/npm/uikit@3.21.7/dist/css/uikit.min.css", array(), '3.21.7', 'all'); 
    wp_enqueue_style('schlepp_style', get_template_directory_uri() . "/style/app.css", [], $version, 'all');   
    
}

add_action('wp_enqueue_scripts', 'schlepp_style');

function schlepp_script(){
    wp_enqueue_script( 'schlepp-jquery', "https://code.jquery.com/jquery-3.4.1.min.js", array(), '3.4.1', true );
    wp_enqueue_script( 'schlepp-jqueryui', "https://code.jquery.com/ui/1.14.0/jquery-ui.js", array(), '1.14.0', true );

    wp_enqueue_script( 'schlepp-uikit', "https://cdn.jsdelivr.net/npm/uikit@3.21.7/dist/js/uikit.min.js", array(), '3.21.7', true );
    wp_enqueue_script( 'schlepp-uikiticon', "https://cdn.jsdelivr.net/npm/uikit@3.21.7/dist/js/uikit-icons.min.js", array(), '3.21.7', true );
    wp_enqueue_script('schlepp_paystack', "https://js.paystack.co/v2/inline.js", array(), '2.0', true);
    wp_enqueue_script('schlepp_app', get_template_directory_uri() . "/src/app.js", ['jquery'], '1.0', true);
    
}
add_action('wp_enqueue_scripts', 'schlepp_script');

function schlepp_theme_support(){
    add_theme_support( 'menus' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'widgets' );
    add_theme_support( 'post-thumbnails' );
}
function add_ajax_scripts() {
    wp_enqueue_script( 'wpdocs-my-script', get_template_directory_uri() . "/src/ajaxcall.js", ['jquery'], '1.0', true );
    wp_add_inline_script( 'wpdocs-my-script', 'const MYSCRIPT = ' . json_encode( array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'otherParam' => 'some value',
    ) ), 'before' );
}

add_action( 'wp_enqueue_scripts', 'add_ajax_scripts' );

function add_custom_payment_verification_endpoint() {
    add_rewrite_rule('^initialize_payment$', 'wp-content/themes/schlepp/initialize_payment.php', 'top');
}
add_action('init', 'add_custom_payment_verification_endpoint');
//Menu
register_nav_menus( 

    array(
        'main-menu' => 'Top Menu Location',
        'user-menu' => 'Top Menu Location',
        'mobile-menu' => 'Mobile Menu Location',
        'footer-menu' => 'Footer Menu Location',
    )
);
function logo_size_change(){
	remove_theme_support( 'custom-logo' );
	add_theme_support( 'custom-logo', array(
	    'height'      => 50,
	    'width'       => 300,
	    'flex-height' => true,
	    'flex-width'  => true,
	) );
}
add_action( 'after_setup_theme', 'logo_size_change', 11 );

//ADD CUSTOME IMAGE
add_image_size('blog-largest', '900', '700', true);
add_image_size('blog-large', '800', '400', true);
add_image_size('blog-small', '391', '261', false);

function my_sidebars(){
    register_sidebar( 
        array(
           'name' => 'Footer main' ,
            'id' => 'footer-main',
            'before_title' => '<h3 class="footer-title">',
            'after_title' => '</h3>'
        )
    );

    register_sidebar( 
        array(
           'name' => 'Share social media' ,
            'id' => 'share-social',
            'before_title' => '<h3 class="share">',
            'after_title' => '</h3>'
        )
    );
    
}

add_action('widgets_init', 'my_sidebars');

add_filter( 'body_class','my_body_classes' );
function my_body_classes( $classes ) {
    global $post;
    $name = $post->post_name;
    $classes[] = $name;
     
    return $classes;
     
}
function addLinkClassesWithActive( $atts, $item, $args ) {
    global $post;
    // check if the item is in the main menu
    if( $args->theme_location == 'main-menu' ) {
        // add the desired attributes:
        $atts['class'] = $post->post_title === $item->title ? 'is-active' : '';
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'addLinkClassesWithActive', 10, 3 );


///AJAXCALL FUNCTIONS ACTION
add_action( 'wp_ajax_loadMore_action', 'loadMore_action' );
add_action( 'wp_ajax_nopriv_loadMore_action', 'loadMore_action' );

function loadMore_action(){
    
    $page = $_POST['page'];
   
    $args = [
        'post_type' => 'post',
        'paged' => $page,
        'posts_per_page' => '9', 
    
    ];
    $query = new WP_Query($args);
    $response = '';
    
  if($query->have_posts()) {
    while($query->have_posts()) : $query->the_post();
      $response .= get_template_part('templates-parts/blog-content');
    endwhile;
  }

  echo $response;
  exit;
}

add_action( 'wp_ajax_loadMoreStay_action', 'loadMoreStay_action' );
add_action( 'wp_ajax_nopriv_loadMoreStay_action', 'loadMoreStay_action' );
function loadMoreStay_action(){
    
    $page = $_POST['page'];
   
    $args = [
        'post_type' => 'stay-listing',
        'paged' => $page,
        'posts_per_page' => '3', 
        'post_status'    => 'publish', // Ensures only published posts are queried
        'orderby'        => 'Available', // Sort by the value of the ACF field
        'order'          => 'ASC',
    
    ];
    $query = new WP_Query($args);
    $response = '';
    
  if($query->have_posts()) {
    while($query->have_posts()) : $query->the_post();
      $response .= get_template_part('templates-parts/stay-list');
    endwhile;
  }

  echo $response;
  exit;
}
///SHORCODE

function homeown_shortcode(){
    ob_start();
    get_template_part('templates-parts/home', 'own') ;
    return ob_get_clean();
}
add_shortcode('featured_own', 'homeown_shortcode');

function home_customer_spotlight_shortcode(){
    ob_start();
    get_template_part('templates-parts/home', 'spotlight1') ;
    return ob_get_clean();
}
add_shortcode('home_customer_spotlight', 'home_customer_spotlight_shortcode');

function homespotlight_shortcode(){
    ob_start();
    get_template_part('templates-parts/home', 'spotlight') ;
    return ob_get_clean();
}
add_shortcode('home_spotlight', 'homespotlight_shortcode');

function ownSlider_shortcode(){
    ob_start();
    get_template_part('templates-parts/own', 'slider') ;
    return ob_get_clean();
}
add_shortcode('own_slider', 'ownSlider_shortcode');
function ownListing_shortcode(){
    ob_start();
    get_template_part('templates-parts/own', 'listing') ;
    return ob_get_clean();
}
add_shortcode('own_listing', 'ownListing_shortcode');

function ownContent_shortcode(){
    ob_start();
    get_template_part('templates-parts/own', 'content') ;
    return ob_get_clean();
}
add_shortcode('own_listings', 'ownContent_shortcode');

function stayHeroSlider_shortcode(){
    ob_start();
    get_template_part('templates-parts/stay', 'hero-slider') ;
    return ob_get_clean();
}
add_shortcode('stay_hero_slideshow', 'stayHeroSlider_shortcode');
function staySlider_shortcode(){
    ob_start();
    get_template_part('templates-parts/stay', 'slider') ;
    return ob_get_clean();
}
add_shortcode('stay_slider', 'staySlider_shortcode');

function stayListing_shortcode(){
    ob_start();
    get_template_part('templates-parts/stay', 'listings') ;
    return ob_get_clean();
}
add_shortcode('stay_listings', 'stayListing_shortcode');
?>