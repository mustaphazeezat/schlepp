<?php
   $args = [
    'post_type' => 'testimonial',

    ];
    $query = new WP_Query($args);
    $count = $query->found_posts
?>

<div class="customer-slideshow-container" uk-slider>
    <ul class="uk-slider-items uk-child-width-1-2@s uk-child-width-1-3@m slider-customer">
        <?php if($query->have_posts(  )):?>
        <?php while($query->have_posts(  )): $query->the_post();?>
            <li class="post-card">
                <p class="medium-text-20 testimony">
                    <?php echo wp_kses_post(the_field('testimony')); ?>
                </p>
                <h3 class="title">  <?php the_title(); ?> </h3>
                <p class="role"><?php echo wp_kses_post(the_field('role')); ?></p>
            </li>
        <?php endwhile;?>
        <?php endif;?>
    </ul>
    <p class="index-holder">1/<?php echo $count ; ?></p>
    <a class="uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
</div>