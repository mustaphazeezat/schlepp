<?php
    get_header()
?>

<main>
<div class="wp-block-group">
    <article class="single-article">
        <div class="image-wrapper">
            <?php echo get_the_post_thumbnail( ); ?>
        </div>
        <div class="main-content">
            <div class="title-wrapper">
                <?php  echo '<p class="category">'. get_the_category( $id )[0]->name .'</p>'; ?> 
                <h1><?php the_title(); ?></h1>
                <h2><?php echo wp_kses_post(get_field('sub_title')); ?> </h2>
                <div class="post-details flex-ac">
                    <p class="author"><?php echo get_the_author_meta('display_name', $author_id); ?></p> 
                    <span class="dot"></span>
                    <time datetime="<?php echo get_the_time('Y-m-d'); ?>"><?php echo get_the_time('j  M Y'); ?></time>
                </div>
              
            </div>
            <blockquote class="excerpt">
                <?php the_excerpt(); ?>
            </blockquote>
            <div class="main-post-content"> 
                <?php if( have_posts() ): while(have_posts() ): the_post();?>

                    <?php the_content(); ?>

                <?php endwhile; else: endif; ?>
                </div>
        </div>
    </article>
</div>
<section class="wp-block-group home-blog">
        <div class="wp-block-group__inner-container">
			<div class="mb-5 flex-sb">
                <h2>More like this</h2>
                <div class="btn primary-btn">
                    <a href="/blog">View more</a>
                </div>
            </div>
			<ul class="grid grid-3" id="case-study-list">  
				<?php
				 $idd = get_queried_object_id(); 
				$args = array(
				  'post_type' => 'post',
				'post__not_in' => [intval($idd)],
					'posts_per_page' => 3
					
				);
				$query = new WP_Query($args);

				?>
       			<?php if($query->have_posts(  )):?>
                <?php while($query->have_posts(  )): $query->the_post();?>
				
				<li class="post-card">
            <article>
                <a class="" href="<?php the_permalink( );?>">
                    <div class="image-holder">
                        <?php if(has_post_thumbnail()):?>
                        <?php the_post_thumbnail('blog-small');?>
                        <?php endif;?>
                    </div>
                    
                    <div class="details">
                        <p class="date flex-ac">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_253_2411)">
                                    <path d="M2.16214 2.69287C1.88062 2.69287 1.61065 2.8047 1.41159 3.00375C1.21254 3.20281 1.10071 3.47279 1.10071 3.7543V13.8379C1.10071 14.1194 1.21254 14.3894 1.41159 14.5884C1.61065 14.7874 1.88062 14.8993 2.16214 14.8993H13.8378C14.1193 14.8993 14.3894 14.7874 14.5884 14.5884C14.7874 14.3894 14.8993 14.1194 14.8993 13.8379V3.7543C14.8993 3.47279 14.7874 3.20281 14.5884 3.00375C14.3894 2.8047 14.1193 2.69287 13.8378 2.69287H11.715" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M1.10071 6.40771H14.8993" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.28503 1.10059V4.28487" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.715 1.10059V4.28487" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M4.28503 2.69287H9.59218" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_253_2411">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <time datetime="<?php echo get_the_time('Y-m-d'); ?>"><?php echo get_the_time('M j, Y'); ?></time>
                        </p>
                        <h3 class="title medium-text-20">  <?php the_title(); ?> </h3>
                        <div class="post-details flex-ac">
                            <p class="author"><?php echo get_the_author_firstname(); ?> <?php echo get_the_author_lastname(); ?> </p>
                            <span class="dot"></span>
                            <?php  echo '<p class="category">'. get_the_category( $id )[0]->name .'</p>'; ?> 
                        </div>
                    
                    </div>
                </a>
            </article>
        </li>
                 <?php endwhile;?>
            <?php endif;?>
			</ul>
			
			
        </div>
    </section>
</main>

<?php
    get_footer()
?>