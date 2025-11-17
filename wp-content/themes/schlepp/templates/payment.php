<?php /* Template Name: Payment */ ?>
<?php
    get_header()
?>

<main>
    <h1 class="sr"> <?php the_title() ?> </h1>
    <section class="payment wp-block-group">
        <div class="main-content max-width">
            <?php get_template_part('templates-parts/payment', 'content') ?>
        </div>
    </section>
    
</main>

<?php
    get_footer()
?>