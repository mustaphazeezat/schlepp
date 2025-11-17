<?php
   $args = [
    'post_type' => 'own-listing',
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key'     => 'status',
            'value'   => 'Sold',
            'compare' => '!=',
        ))

    ];
    $args2 = [
        'post_type' => 'own-listing',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key'     => 'status',
                'value'   => 'Sold',
                'compare' => '=',
            ))
    
        ];
    $query = new WP_Query($args);
    $query2 = new WP_Query($args2);
?>

<div class="bread-crumb-holder flex-sb">
    <div class="bread-crumb flex-ac">
        <a href="/schlepp/own" class="flex-ac">
                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.00033 11.5837L2.91699 7.50033M2.91699 7.50033L7.00033 3.41699M2.91699 7.50033H11.0837" stroke="#66635A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="ml-h">Own</span>
        </a>
        <span class="spacer"> / </span>
        <h2>Property units</h2>
    </div>
   <h3>Showing all units</h3>
</div>

<ul class="grid grid-3 main-listing">
    <?php if($query->have_posts(  )):?>
    <?php while($query->have_posts(  )): $query->the_post();?>
        <li class="main-list-card">
            <article class="uk-position-relative">
                <a class="main-card-link" href="<?php the_permalink( );?>"></a>
                <?php $images = get_field('images'); 
                    if( $images ): ?>
                        
                    <div class="uk-position-relative card-slider-holder" uk-slider>
                        <ul class="uk-slider-items">
                            <?php foreach( $images as $key => $image ): ?>
                                <li>
                                    <img src="<?php echo $image ?>" alt="">
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
                    </div>
                <?php endif; ?>
                
                <div class="details">
                    <p class="status-card "><?php echo wp_kses_post(the_field('status')); ?> </p>
                    <h3 class="title medium-text-24">  <?php the_title(); ?> </h3>
                    <p class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_945_1218)">
                            <path d="M11.1791 5.64227C11.1791 8.42851 6.99969 11.6791 6.99969 11.6791C6.99969 11.6791 2.82031 8.42851 2.82031 5.64227C2.82031 3.3659 4.72332 1.46289 6.99969 1.46289C9.27605 1.46289 11.1791 3.3659 11.1791 5.64227Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.99957 7.03625C7.76898 7.03625 8.3927 6.41253 8.3927 5.64312C8.3927 4.87372 7.76898 4.25 6.99957 4.25C6.23017 4.25 5.60645 4.87372 5.60645 5.64312C5.60645 6.41253 6.23017 7.03625 6.99957 7.03625Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.7866 10.2852H11.6435L13.0366 13.5358H0.962891L2.35602 10.2852H3.21297" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_945_1218">
                            <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                        </svg>
                        <span><?php echo wp_kses_post(the_field('location')); ?></span>
                    </p>
                    <p class="flex-ac">
                       <span class="icon-text">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.1079 1.32031H1.89164C1.37871 1.32031 0.962891 1.73613 0.962891 2.24906V8.75031C0.962891 9.26326 1.37871 9.67906 1.89164 9.67906H12.1079C12.6208 9.67906 13.0366 9.26326 13.0366 8.75031V2.24906C13.0366 1.73613 12.6208 1.32031 12.1079 1.32031Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7.00008 7.35758C8.02595 7.35758 8.85758 6.52595 8.85758 5.50008C8.85758 4.47421 8.02595 3.64258 7.00008 3.64258C5.97421 3.64258 5.14258 4.47421 5.14258 5.50008C5.14258 6.52595 5.97421 7.35758 7.00008 7.35758Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.07594 5.73195C2.94771 5.73195 2.84375 5.628 2.84375 5.49977C2.84375 5.37153 2.94771 5.26758 3.07594 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.07617 5.73195C3.2044 5.73195 3.30836 5.628 3.30836 5.49977C3.30836 5.37153 3.2044 5.26758 3.07617 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.9236 5.73195C10.7953 5.73195 10.6914 5.628 10.6914 5.49977C10.6914 5.37153 10.7953 5.26758 10.9236 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.9238 5.73195C11.0521 5.73195 11.156 5.628 11.156 5.49977C11.156 5.37153 11.0521 5.26758 10.9238 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Price</span>    
                       </span>
                       <span> <?php echo wp_kses_post(the_field('price')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_492_2719)">
                                <path d="M1.65039 7.07221L12.331 2.21484" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.334 1.46289L12.3308 2.21518L11.5878 4.21199" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.8043 13.5369H10.4824V7.03566C10.4824 6.9125 10.5314 6.79438 10.6184 6.7073C10.7055 6.62022 10.8236 6.57129 10.9468 6.57129H12.3399C12.4631 6.57129 12.5812 6.62022 12.6683 6.7073C12.7554 6.79438 12.8043 6.9125 12.8043 7.03566V13.5369Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.16074 13.5364H5.83887V8.42824C5.83887 8.30508 5.88779 8.18696 5.97488 8.09988C6.06196 8.01279 6.18008 7.96387 6.30324 7.96387H7.69637C7.81953 7.96387 7.93765 8.01279 8.02473 8.09988C8.11182 8.18696 8.16074 8.30508 8.16074 8.42824V13.5364Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.51719 13.5368H1.19531V9.8218C1.19531 9.69864 1.24424 9.58052 1.33133 9.49344C1.41841 9.40635 1.53653 9.35742 1.65969 9.35742H3.05281C3.17597 9.35742 3.29409 9.40635 3.38117 9.49344C3.46826 9.58052 3.51719 9.69864 3.51719 9.8218V13.5368Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_492_2719">
                                <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span>PHASE</span>
                        </span>
                        <span>
                            <?php echo wp_kses_post(the_field('phase')); ?>
                        </span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.39289 13.5366H0.962891V4.71351L4.67789 1.46289L8.39289 4.71351V13.5366Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.39307 13.5364H13.0368V7.03516H8.39307" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.67773 13.5372V11.6797" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.28467 8.89258H6.07092" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.28467 6.10742H6.07092" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>type</span>
                        </span>
                        <span><?php echo wp_kses_post(the_field('type')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_945_1234)">
                                <path d="M12.1079 1.46289H1.89164C1.37871 1.46289 0.962891 1.87871 0.962891 2.39164V12.6079C0.962891 13.1208 1.37871 13.5366 1.89164 13.5366H12.1079C12.6208 13.5366 13.0366 13.1208 13.0366 12.6079V2.39164C13.0366 1.87871 12.6208 1.46289 12.1079 1.46289Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.99967 4.24914H3.28467V1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.715 1.46289V4.24914H7V1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M0.962891 6.57031H13.0366" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_945_1234">
                                <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span>beds</span>
                        </span>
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
                    <p class="flex-ac">
                        <span class="icon-text">
                         
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_492_2751)">
                            <path d="M8.39258 6.10664L13.0363 1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.32129 1.46289H13.0363V5.17789" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.60664 6.10664L0.962891 1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.67789 1.46289H0.962891V5.17789" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.39258 8.89258L13.0363 13.5363" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.32129 13.5363H13.0363V9.82129" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.60664 8.89258L0.962891 13.5363" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.67789 13.5363H0.962891V9.82129" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_492_2751">
                            <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                            </svg>
                            <span>size</span>
                        </span>
                        <span>
                            <?php echo wp_kses_post(the_field('size')); ?>
                        </span>
                    </p>
                </div>
            </article>
            <div class="btn primary-btn">
                <button uk-toggle="target: #enquire-modal" id="enquire-btn" type="button" data-title="<?php the_title(); ?> ">Enquire</button>
            </div>
            
        </li>
    <?php endwhile;?>
    <?php endif;?>
    <?php if($query2->have_posts(  )):?>
    <?php while($query2->have_posts(  )): $query2->the_post();?>
        <li class="main-list-card">
            <article class="uk-position-relative">
                <a class="main-card-link" href="<?php the_permalink( );?>"></a>
                <?php $images = get_field('images'); 
                    if( $images ): ?>
                        
                    <div class="uk-position-relative card-slider-holder" uk-slider>
                        <ul class="uk-slider-items">
                            <?php foreach( $images as $key => $image ): ?>
                                <li>
                                    <img src="<?php echo $image ?>" alt="">
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
    <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
                    </div>
                <?php endif; ?>
                
                <div class="details">
                    <p class="status-card "><?php echo wp_kses_post(the_field('status')); ?> </p>
                    <h3 class="title medium-text-24">  <?php the_title(); ?> </h3>
                    <p class="flex-ac">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_945_1218)">
                            <path d="M11.1791 5.64227C11.1791 8.42851 6.99969 11.6791 6.99969 11.6791C6.99969 11.6791 2.82031 8.42851 2.82031 5.64227C2.82031 3.3659 4.72332 1.46289 6.99969 1.46289C9.27605 1.46289 11.1791 3.3659 11.1791 5.64227Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.99957 7.03625C7.76898 7.03625 8.3927 6.41253 8.3927 5.64312C8.3927 4.87372 7.76898 4.25 6.99957 4.25C6.23017 4.25 5.60645 4.87372 5.60645 5.64312C5.60645 6.41253 6.23017 7.03625 6.99957 7.03625Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.7866 10.2852H11.6435L13.0366 13.5358H0.962891L2.35602 10.2852H3.21297" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_945_1218">
                            <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                        </svg>
                        <span><?php echo wp_kses_post(the_field('location')); ?></span>
                    </p>
                    <p class="flex-ac">
                       <span class="icon-text">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.1079 1.32031H1.89164C1.37871 1.32031 0.962891 1.73613 0.962891 2.24906V8.75031C0.962891 9.26326 1.37871 9.67906 1.89164 9.67906H12.1079C12.6208 9.67906 13.0366 9.26326 13.0366 8.75031V2.24906C13.0366 1.73613 12.6208 1.32031 12.1079 1.32031Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7.00008 7.35758C8.02595 7.35758 8.85758 6.52595 8.85758 5.50008C8.85758 4.47421 8.02595 3.64258 7.00008 3.64258C5.97421 3.64258 5.14258 4.47421 5.14258 5.50008C5.14258 6.52595 5.97421 7.35758 7.00008 7.35758Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.07594 5.73195C2.94771 5.73195 2.84375 5.628 2.84375 5.49977C2.84375 5.37153 2.94771 5.26758 3.07594 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3.07617 5.73195C3.2044 5.73195 3.30836 5.628 3.30836 5.49977C3.30836 5.37153 3.2044 5.26758 3.07617 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.9236 5.73195C10.7953 5.73195 10.6914 5.628 10.6914 5.49977C10.6914 5.37153 10.7953 5.26758 10.9236 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10.9238 5.73195C11.0521 5.73195 11.156 5.628 11.156 5.49977C11.156 5.37153 11.0521 5.26758 10.9238 5.26758" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Price</span>    
                       </span>
                       <span> <?php echo wp_kses_post(the_field('price')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_492_2719)">
                                <path d="M1.65039 7.07221L12.331 2.21484" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.334 1.46289L12.3308 2.21518L11.5878 4.21199" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.8043 13.5369H10.4824V7.03566C10.4824 6.9125 10.5314 6.79438 10.6184 6.7073C10.7055 6.62022 10.8236 6.57129 10.9468 6.57129H12.3399C12.4631 6.57129 12.5812 6.62022 12.6683 6.7073C12.7554 6.79438 12.8043 6.9125 12.8043 7.03566V13.5369Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.16074 13.5364H5.83887V8.42824C5.83887 8.30508 5.88779 8.18696 5.97488 8.09988C6.06196 8.01279 6.18008 7.96387 6.30324 7.96387H7.69637C7.81953 7.96387 7.93765 8.01279 8.02473 8.09988C8.11182 8.18696 8.16074 8.30508 8.16074 8.42824V13.5364Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.51719 13.5368H1.19531V9.8218C1.19531 9.69864 1.24424 9.58052 1.33133 9.49344C1.41841 9.40635 1.53653 9.35742 1.65969 9.35742H3.05281C3.17597 9.35742 3.29409 9.40635 3.38117 9.49344C3.46826 9.58052 3.51719 9.69864 3.51719 9.8218V13.5368Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_492_2719">
                                <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span>PHASE</span>
                        </span>
                        <span>
                            <?php echo wp_kses_post(the_field('phase')); ?>
                        </span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.39289 13.5366H0.962891V4.71351L4.67789 1.46289L8.39289 4.71351V13.5366Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8.39307 13.5364H13.0368V7.03516H8.39307" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.67773 13.5372V11.6797" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.28467 8.89258H6.07092" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.28467 6.10742H6.07092" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>type</span>
                        </span>
                        <span><?php echo wp_kses_post(the_field('type')); ?></span>
                    </p>
                    <p class="flex-ac">
                        <span class="icon-text">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_945_1234)">
                                <path d="M12.1079 1.46289H1.89164C1.37871 1.46289 0.962891 1.87871 0.962891 2.39164V12.6079C0.962891 13.1208 1.37871 13.5366 1.89164 13.5366H12.1079C12.6208 13.5366 13.0366 13.1208 13.0366 12.6079V2.39164C13.0366 1.87871 12.6208 1.46289 12.1079 1.46289Z" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.99967 4.24914H3.28467V1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M10.715 1.46289V4.24914H7V1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M0.962891 6.57031H13.0366" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_945_1234">
                                <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                                </clipPath>
                                </defs>
                            </svg>
                            <span>beds</span>
                        </span>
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
                    <p class="flex-ac">
                        <span class="icon-text">
                         
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_492_2751)">
                            <path d="M8.39258 6.10664L13.0363 1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.32129 1.46289H13.0363V5.17789" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.60664 6.10664L0.962891 1.46289" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.67789 1.46289H0.962891V5.17789" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.39258 8.89258L13.0363 13.5363" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.32129 13.5363H13.0363V9.82129" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.60664 8.89258L0.962891 13.5363" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4.67789 13.5363H0.962891V9.82129" stroke="#404040" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_492_2751">
                            <rect width="14" height="14" fill="#404040" transform="translate(0 0.5)"/>
                            </clipPath>
                            </defs>
                            </svg>
                            <span>size</span>
                        </span>
                        <span>
                            <?php echo wp_kses_post(the_field('size')); ?>
                        </span>
                    </p>
                </div>
            </article>
            <div class="btn primary-btn">
                <button uk-toggle="target: #enquire-modal" id="enquire-btn" type="button" data-title="<?php the_title(); ?> ">Enquire</button>
            </div>
            
        </li>
    <?php endwhile;?>
    <?php endif;?>
</ul>
<div id="enquire-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h2 class="uk-modal-title text-center">Enquire</h2>
        <button class="uk-modal-close" type="button"></button>
        <?php echo FrmFormsController::get_form_shortcode( array( 'id' => 2 ) ); ?>
    </div>
</div>