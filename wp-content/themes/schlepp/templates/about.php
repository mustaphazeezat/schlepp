<?php /* Template Name: About */ ?>
<?php
    get_header()
?>

<main>
    <h1 class="sr"> <?php the_title() ?> </h1>
    <section class="about wp-block-group">
        <div class="about-wrapper">
            <h2 class="about-title">Curious aboutSMEDAN?</h2>
            <div class="main-content">
                <?php get_template_part('templates-parts/about', 'content') ?>
            </div>
        </div>
    </section>
    
</main>

<?php
    get_footer()
?>