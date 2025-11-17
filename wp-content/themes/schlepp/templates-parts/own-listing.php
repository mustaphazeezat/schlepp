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

<ul class="grid grid-3">
    <?php if($query->have_posts(  )):?>
    <?php while($query->have_posts(  )): $query->the_post();?>
        <li class="list-card">
            <a class="" href="<?php the_permalink( );?>">
                <?php $images = get_field('images'); 
                    if( $images ): ?>
                        <img src="<?php echo $images[0] ?>" alt="">

                <?php endif; ?>
                
                <div class="details">
                    <p class="status-card "><?php echo wp_kses_post(the_field('status')); ?> </p>
                    <h3 class="title medium-text-24">  <?php the_title(); ?> </h3>
                    <p class="price">
                        <?php $currency = get_field('currency'); 
                            if( $currency === 'Dollars' ): ?>
                                <?php echo '$'; ?>
                            <?php else:  ?>
                                <?php echo '₦'; ?>
                        <?php endif; ?>
                        <?php $number_of_beds = get_field('number_of_beds');
                            $max = max($number_of_beds);
                            $min = min($number_of_beds);
                            $minbedPrice = 'price_of_' .$min. '_bed' ;
                            $maxbedPrice = 'price_of_' .$max. '_bed' ;
                            if( count($number_of_beds)>1  ): ?>
                                <span>
                                    <?php echo wp_kses_post(the_field($minbedPrice)); ?> - <?php echo wp_kses_post(the_field($maxbedPrice)); ?>
                                </span>
                            <?php else: ?>
                                <?php $bedPrice = 'price_of_' . $number_of_beds[0]. '_bed' ; ?>
                                <?php echo wp_kses_post(the_field($bedPrice)); ?>
                            <?php endif; ?>
                    </p>
                    <p class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_945_1218)">
                            <path d="M11.1791 5.64227C11.1791 8.42851 6.99969 11.6791 6.99969 11.6791C6.99969 11.6791 2.82031 8.42851 2.82031 5.64227C2.82031 3.3659 4.72332 1.46289 6.99969 1.46289C9.27605 1.46289 11.1791 3.3659 11.1791 5.64227Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.99957 7.03625C7.76898 7.03625 8.3927 6.41253 8.3927 5.64312C8.3927 4.87372 7.76898 4.25 6.99957 4.25C6.23017 4.25 5.60645 4.87372 5.60645 5.64312C5.60645 6.41253 6.23017 7.03625 6.99957 7.03625Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.7866 10.2852H11.6435L13.0366 13.5358H0.962891L2.35602 10.2852H3.21297" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_945_1218">
                            <rect width="14" height="14" fill="white" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                        </svg>
                        <span><?php echo wp_kses_post(the_field('location')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.39289 13.5366H0.962891V4.71351L4.67789 1.46289L8.39289 4.71351V13.5366Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.39307 13.5364H13.0368V7.03516H8.39307" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.67773 13.5372V11.6797" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.28467 8.89258H6.07092" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.28467 6.10742H6.07092" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span><?php echo wp_kses_post(the_field('type')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_945_1234)">
                            <path d="M12.1079 1.46289H1.89164C1.37871 1.46289 0.962891 1.87871 0.962891 2.39164V12.6079C0.962891 13.1208 1.37871 13.5366 1.89164 13.5366H12.1079C12.6208 13.5366 13.0366 13.1208 13.0366 12.6079V2.39164C13.0366 1.87871 12.6208 1.46289 12.1079 1.46289Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.99967 4.24914H3.28467V1.46289" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.715 1.46289V4.24914H7V1.46289" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M0.962891 6.57031H13.0366" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_945_1234">
                            <rect width="14" height="14" fill="white" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                        </svg>
                        <span>
                            <?php
                            $number_of_beds = get_field('number_of_beds');
                            if( $number_of_beds ): ?>
                                <?php foreach( $number_of_beds as $key => $number_of_bed ): ?>
                                    <?php echo $number_of_bed; ?><?php if( count($number_of_beds)>1 and count($number_of_beds) > $key ): ?>,<?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </span>
                        
                    </p>
                </div>
            </a>
        </li>
    <?php endwhile;?>
    <?php endif;?>
</ul>