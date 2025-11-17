<?php
   $args = [
    'post_type' => 'stay-listing',
    'posts_per_page' => 3,
    'paged' => 1,
    'post_status'    => 'publish', // Ensures only published posts are queried
    'orderby'        => 'Available', // Sort by the value of the ACF field
    'order'          => 'ASC', 
   ];
    $query = new WP_Query($args);
    $total = wp_count_posts('stay-listing')->publish;
?>

<section>
    <div class="bread-crumb-holder flex-sb">
        <div class="bread-crumb flex-ac">
            <a href="/schlepp/stay" class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.00033 11.5837L2.91699 7.50033M2.91699 7.50033L7.00033 3.41699M2.91699 7.50033H11.0837" stroke="#66635A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="ml-h">Stay</span>
            </a>
            <span class="spacer"> / </span>
            <h2>Property units</h2>
        </div>
    </div>

    <ul class="grid grid-3 main-listing">
        <?php if($query->have_posts(  )):?>
        <?php while($query->have_posts(  )): $query->the_post();?>
        <?php get_template_part('templates-parts/stay', 'list') ?>
        <?php endwhile;?>
        <?php endif;?>
    </ul>
</section>
<div class="flex-c-c mt-6">
    <div class="btn primary-btn load-more"><button  class="load-more-stay" onclick="loadMoreStay('<?php echo $total;?>')">Load more</button></div>
</div>
