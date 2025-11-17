<?php
   $args = [
    'post_type' => 'own-listing',
    "posts_per_page" => 3,
    'meta_query' => array(
        array(
            'key'     => 'status',
            'value'   => 'Sold',
            'compare' => '!=',
        ))

    ];
    $query = new WP_Query($args);
?>

<div class="uk-position-relative own-slideshow-container" uk-slideshow="animation: fade; autoplay: true">
    <ul class="uk-slideshow-items">
        <?php if($query->have_posts(  )):?>
        <?php while($query->have_posts(  )): $query->the_post();?>
            <li class="" data-title="<?php the_title(); ?>">
            <?php $images = get_field('images'); 
                if( $images ): ?>
                    <img src="<?php echo $images[0] ?>" alt="" uk-cover>

            <?php endif; ?>
            <div class="text" uk-slideshow-parallax="x: 100,-100"><?php the_excerpt(); ?></div>
            </li>
        <?php endwhile;?>
        <?php endif;?>
    </ul>
    <ul class="uk-flex uk-margin slide-nav-custom">
		<?php if($query->have_posts(  )):?>
        <?php while($query->have_posts(  )): $query->the_post();?>
            <li class="">
				<a class="" href="#">
					<?php the_title(); ?>
				</a>		
            </li>
        <?php endwhile;?>
        <?php endif;?>
	</ul>
</div>