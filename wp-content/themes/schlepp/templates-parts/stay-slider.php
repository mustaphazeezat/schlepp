<?php
   $args = [
    'post_type' => 'stay-listing',
    "posts_per_page" => 4
    ];
    $query = new WP_Query($args);
?>

<div class="stay-slideshow-container" uk-slider>
    <ul class="uk-slider-items stay-slideshow uk-grid">
        <?php if($query->have_posts(  )):?>
        <?php while($query->have_posts(  )): $query->the_post();?>
        
            <li class="uk-width-4-5">
                <a href="<?php the_permalink( );?>">
                <div class="slider-item-content">
                <?php $images = get_field('images'); 
                    if( $images ): ?>
                        <img src="<?php echo $images[0] ?>" alt="" uk-cover>

                <?php endif; ?>
                <div class="text" uk-slideshow-parallax="x: 100,-100">
                    <h3 class="sr">  <?php the_title(); ?> </h3>
                    <p><?php the_excerpt(); ?></p>
                </div>
                </div> 
                </a>
            </li>
        <?php endwhile;?>
        <?php endif;?>
    </ul>
    <p class="index-holder">1/4</p>
    <a class="uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
</div>