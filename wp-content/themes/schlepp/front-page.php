<?php
    get_header()
?>

<main>
    <h1 class="sr"> <?php the_title() ?> </h1>
    <?php get_template_part('templates-parts/home', 'content') ?>
    
</main>

<?php
    get_footer()
?>