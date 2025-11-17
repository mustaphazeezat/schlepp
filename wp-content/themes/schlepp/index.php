<?php
    get_header()
?>

<?php 
   $args = array(
    'post_type' => 'post',
    'posts_per_page' => 9,
    'paged' => 1,
); 
        
    $the_query = new WP_Query( $args );
    $total = wp_count_posts()->publish;
    
?>
<main>

<section  class="wp-block-group has-global-padding is-layout-constrained wp-block-group-is-layout-constrained articles-page">
    <div class="">
        <h2 class="wp-block-heading section-title page-title text-center">Our Blog</h2>
        <div class="blog-list-wrapper">
            <h3 class="sr">Blog post list</h3>
            <ul class="blog-list">
                
                <?php if($the_query->have_posts(  )):?>
                    <?php while($the_query->have_posts(  )): $the_query->the_post();?>
                    
                    <?php get_template_part('templates-parts/blog', 'content') ?>
                
                    <?php endwhile;?>
                <?php endif;?>
            </ul>
        </div>
        <div class="flex-c-c mt-5">
        <div class="btn primary-btn"><button  class="load-more-post" onclick="loadMorePost('<?php echo $total;?>')">Load More</button></div>
        </div>
    </div>
</section>  
   

</main>

<?php
    get_footer()
?>