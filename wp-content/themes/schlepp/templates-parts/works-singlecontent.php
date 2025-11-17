
<?php if( have_posts() ): while(have_posts() ): the_post();?>
<?php $image = get_field('post_image'); ?>
<div class="post-hero">
    <div class="image-holder"><img src="<?php echo $image ?>" alt="" width="130" /></div>
</div>
<div class="single-works">
    <div class="wp-block-group no-pb"><div class="max-width"><h2><?php the_title(); ?></h2></div></div>
    <?php the_content(); ?>
</div>

<?php endwhile; else: endif; ?>
