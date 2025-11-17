<?php
   $args = [
    'post_type' => 'own-listing',
    "posts_per_page" => 5,
    'meta_query' => array(
        array(
            'key'     => 'status',
            'value'   => 'Sold',
            'compare' => '!=',
        ))

    ];
    $query = new WP_Query($args);
?>


<div class="infinite-scroll">
    <div class="scroll-wrapper">
        <ul class="infinite-scroll-children-wrapper">
            <?php if($query->have_posts(  )):?>
            <?php while($query->have_posts(  )): $query->the_post();?>
                <li class="infinite-scroll-item">
                    <a class="" href="<?php the_permalink( );?>">
                        <?php $images = get_field('images'); 
                            if( $images ): ?>
                                <img src="<?php echo $images[0] ?>" alt="">

                        <?php endif; ?>
                        
                        <div class="details">
                            <h3 class="title medium-text-20">  <?php the_title(); ?> </h3>
                            <p class="status-card "><?php echo wp_kses_post(the_field('status')); ?> </p>
                        
                        </div>
                    </a>
                </li>
            <?php endwhile;?>
            <?php endif;?>
        </ul>
    </div>
    
    
</div>