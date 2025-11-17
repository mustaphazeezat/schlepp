<article class="wp-block-group single-product">
    <div class="max-width">
        <div class="bread-crumb-holder">
            <div class="bread-crumb flex-ac">
                <a href="/schlepp/stay/stay-property-units" class="flex-ac">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.00033 11.5837L2.91699 7.50033M2.91699 7.50033L7.00033 3.41699M2.91699 7.50033H11.0837" stroke="#66635A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="ml-h">Property list</span>
                </a>
                <span class="spacer"> / </span>
                <h2>Property details</h2>
            </div>
        
        </div>
        <?php echo do_shortcode( '[pay]' ); ?>
       <article class="properties stay-property">
            <section class="prop-details-section">
                <?php $images = get_field('images'); 
                    if( $images ): ?>
                        
                    <div class="property-gallery-holder">
                        <ul class="property-gallery-list" uk-lightbox="animation: slide">
                            <?php foreach( $images as $image ): ?>
                                <li>
                                    <a class="uk-inline" href="<?php echo esc_url($image['url']); ?>">
                                        <?php
                                        if( !empty( $image ) ): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li class="button-text">
                                    <a class="uk-inline status-card" href="<?php echo $images[0] ?>">

                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_492_3085)">
                                        <path d="M1.62127 11.1741H10.3781C10.8177 11.1741 11.1741 10.8177 11.1741 10.3781V1.62127C11.1741 1.18161 10.8177 0.825195 10.3781 0.825195H1.62127C1.18161 0.825195 0.825195 1.18161 0.825195 1.62127V10.3781C0.825195 10.8177 1.18161 11.1741 1.62127 11.1741Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M1.82031 11.1737L7.63163 5.69669C7.70315 5.63712 7.79329 5.60449 7.88638 5.60449C7.97945 5.60449 8.06959 5.63712 8.14111 5.69669L11.1742 7.86996" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M4.00954 5.20364C4.66903 5.20364 5.20364 4.66903 5.20364 4.00954C5.20364 3.35005 4.66903 2.81543 4.00954 2.81543C3.35005 2.81543 2.81543 3.35005 2.81543 4.00954C2.81543 4.66903 3.35005 5.20364 4.00954 5.20364Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                        </g>
                                        <defs>
                                        <clipPath id="clip0_492_3085">
                                        <rect width="12" height="12" fill="white"/>
                                        </clipPath>
                                        </defs>
                                        </svg>
                                        <span>All images</span>
                                    </a>
                                </li>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="prop-details stay-prop-details">
                    <ul uk-tab class="tab-list stay-tab-list">
                        <li><a href="#">Overview</a></li>
                        <li><a href="#">Policies</a></li>
                        <li><a href="#">Review</a></li>
                    </ul>
                    <div class="uk-switcher uk-margin ">
                        <div class="tab-content stay-single-cont"><?php get_template_part('templates-parts/stay/stay', 'overview') ?></div>
                        <div class="tab-content stay-single-cont"><?php get_template_part('templates-parts/stay/stay', 'policies') ?></div>
                        <div class="tab-content stay-single-cont"><?php get_template_part('templates-parts/stay/stay', 'review') ?></div>
                    </div>
                </div>
            </section>
            <section class="price-section">
            <?php get_template_part('templates-parts/stay/stay', 'price') ?>
            </section>
       </article>
    </div>
</article>
<?php get_template_part('templates-parts/stay/stay', 'modal') ?>