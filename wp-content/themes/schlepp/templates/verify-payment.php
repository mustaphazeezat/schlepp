<?php /* Template Name: Verify Payment */ ?>
<?php
    get_header()
?>
<?php
    $post_title = ($_GET['product']);
    $post_total = ($_GET['total']);
    $post_verify = ($_GET['verify']);
    $post_verify_status = ($_GET['veri_status']);
   $post = get_page_by_title($post_title, OBJECT, 'stay-listing');

?>

<main>
    <h1 class="sr"> <?php the_title() ?> </h1>
    <section class="payment wp-block-group">
        <div class="main-content max-width">
            
        </div>
    </section>
    
</main>

<?php
    get_footer()
?>