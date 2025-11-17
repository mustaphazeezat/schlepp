<li class="main-list-card">
                <article class="uk-position-relative">
                    <a class="main-card-link" href="<?php the_permalink( );?>"></a>
                    <?php $images = get_field('images'); 
                        if( $images ): ?>
                            
                        <div class="uk-position-relative card-slider-holder" uk-slider>
                            <ul class="uk-slider-items">
                                <?php foreach( $images as $key => $image ): ?>
                                    <li>
                                    <?php
                                        if( !empty( $image ) ): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="uk-position-center-left uk-position-small uk-hidden-hover" href uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right uk-position-small uk-hidden-hover" href uk-slidenav-next uk-slider-item="next"></a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="details">
                        <div class="status-holder">
                        <?php $status = strtolower(get_field('status')); $type = strtolower(get_field('stay_type')); ?>
                            
                           
                            <?php  if( $type == "short stay" ): ?>
                                <p class="status-card availability" style="background-color: #826FB2; color: white;">Availble</p>
                            <?php elseif( $type == "for rent" ): ?>
                                <p class="status-card availability"
                                    style="
                                        <?php 
                                            if ($status == 'unavailable') {
                                                echo 'background-color: #A42B12; color: white;';
                                            } else {
                                                echo 'background-color: #826FB2; color: white;';
                                            }
                                        ?>"
                                    ><?php echo wp_kses_post(the_field('status')); ?></p>
                            <?php endif; ?>
                            
                            
                           
                            <p class="status-card "><?php echo wp_kses_post(the_field('stay_type')); ?> </p>
                        </div>
                        <div class="flex-sb card-title-holder">
                            <h3 class="title medium-text-24">  <?php the_title(); ?> </h3>
                            <?php  if( $type == "short stay" ): ?>
                                <p class="flex-ac">

                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_617_2467)">
                                <path d="M2.16299 2.69238C1.88148 2.69238 1.6115 2.80422 1.41245 3.00326C1.21339 3.20233 1.10156 3.4723 1.10156 3.75381V13.8374C1.10156 14.1189 1.21339 14.3889 1.41245 14.5879C1.6115 14.7869 1.88148 14.8988 2.16299 14.8988H13.8387C14.1202 14.8988 14.3902 14.7869 14.5892 14.5879C14.7883 14.3889 14.9001 14.1189 14.9001 13.8374V3.75381C14.9001 3.4723 14.7883 3.20233 14.5892 3.00326C14.3902 2.80422 14.1202 2.69238 13.8387 2.69238H11.7158" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1.10156 6.4082H14.9001" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.28516 1.10059V4.28487" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.7168 1.10059V4.28487" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.28516 2.69238H9.5923" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_617_2467">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                                </svg>
                                <span>Availability</span>
                            </p>
                            <?php endif; ?>
                            
                        </div>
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
                        <span> N<?php $price = get_field('price'); echo number_format($price); ?></span>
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
                                <?php echo wp_kses_post(the_field('number_of_beds')); ?>
                            </span>
                            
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
                                <span>Min stay</span>
                            </span>
                            <span>
                                <?php echo wp_kses_post(the_sub_field('min_stay')); ?>
                                <?php if( have_rows('min_stay') ): ?>
                                    <?php while( have_rows('min_stay') ): the_row(); 

                                        // Get sub field values.
                                        echo  get_sub_field('count'); 

                                        ?>
                                        
                                        
                                    <?php endwhile; ?>
                                <?php endif; ?>
                                <?php echo wp_kses_post(the_sub_field('min_stay')); ?>
                                <?php if( have_rows('min_stay') ): ?>
                                    <?php while( have_rows('min_stay') ): the_row(); 

                                        // Get sub field values.
                                        echo get_sub_field('period');

                                        ?>
                                        
                                        
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </span>
                            
                        </p>
                    </div>
                </article>
                
                
            </li>