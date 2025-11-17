<?php
    $post_title = ($_GET['product']);
    $post_total = ($_GET['total']);
    $post_verify = ($_GET['verify']);
    $post_verify_status = ($_GET['veri_status']);
   $post = get_page_by_title($post_title, OBJECT, 'stay-listing');

?>
<div class="payment-page" id="payment-page">
    <div class="bread-crumb-holder">
        <div class="bread-crumb flex-ac">
            <a href="#" class="flex-ac" id="back-to-product">
                        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.00033 11.5837L2.91699 7.50033M2.91699 7.50033L7.00033 3.41699M2.91699 7.50033H11.0837" stroke="#66635A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="ml-h">Property list</span>
            </a>
            <span class="spacer"> / </span>
            <h2>Property details</h2>
        </div>
    
    </div>
    <?php if( !$post_verify): ?>
        <div class="payment-info">
            <h2 class="title">Payment</h2>
            <?php $images = get_field('images'); ?>
            <div class="main-content">
                <div class="image">
                    <img src="<?php echo esc_url($images[0]['url']); ?>" alt="<?php echo esc_attr($images[0]['alt']); ?>" />
                </div>
                <div class="details">
                    <h2><?php echo wp_kses_post(the_field('property_name')); ?></h2>
                    <div class="field-details">
                        <h3>Trip details</h3>
                        <div class="detail-item flex-sb">
                            <p>
                                <span class="label">Dates</span>
                                <span id="selected-date"></span>
                            </p>
                            <button id="back-to-date">edit</button>
                        </div>
                        <div class="detail-item flex-sb">
                            <p>
                                <span class="label">No. of Guests</span>
                                <span id="no-guest"></span>
                            </p>
                            <button id="back-to-guest">edit</button>
                        </div>
                        <div class="detail-item">
                            <p>
                                <span class="label">Check-in Time</span>
                                <span><?php echo carbon_get_theme_option( 'stay_checkin' ); ?></span>
                            </p>
                            
                        </div>
                    </div>
                    <div class="reservation-details-modal">
                        <h3>Price Breakdown</h3>
                        <p class="rent-price flex-sb">
                            <span>N<?php $price = get_field('price'); echo number_format($price); ?>/nightx<span id="no-days1"></span></span><span id="price1" ></span>
                        </p>
                        <?php if( get_field('extra_service_charge') ): ?>
                            <?php while( the_repeater_field('extra_service_charge') ): ?>
                                <p class="services" data-title="<?php the_sub_field('service'); ?>" data-service="<?php the_sub_field('charges'); ?>" data-rate="<?php echo strtolower(get_sub_field('rate')) == 'percentage' ? 'percentage' : ''; ?>">
                                    <span><?php the_sub_field('service'); ?></span>
                                    <span>
                                        <?php if( strtolower(get_sub_field('rate')) == 'exact'): ?>
                                            N<?php $charge = get_sub_field('charges'); echo number_format($charge); ?>
                                        <?php elseif( strtolower(get_sub_field('rate')) == 'percentage'): ?>
                                            <?php the_sub_field('charges'); ?>%
                                        <?php endif; ?>
                                    </span>
                                </p>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <p class="total">
                        <span>Total</span> 
                        <span id="total1"></span>
                        </p>
                    </div>
                </div>
            </div>
           
            <div class="btn primary-btn">
                <!-- <button id="pay">Pay</button> -->
                <a href="#payment-modal" uk-toggle>Reserve</a>
            
            </div>
            
        </div>
    <?php else: ?>
        <div>
        <?php if( !$post_verify_status): ?>
            <?php echo do_shortcode( '[verification]' ); ?>
           
        </div>
        <?php else: ?>
            <p class="text-center medium-text-20">
                Your payment was not successful
           </p> 
        <?php endif; ?>
    <?php endif; ?>
</div>
<div id="payment-modal" uk-modal>
        <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
            <h2 class="uk-modal-title">Payment</h2>
            <form action="" class="reserve-form" id="pay-form">
            <div class="grid grid-2">
					<div class="input-holder">
						<label for="">First name*</label>
						<input type="text" name="first_name" placeholder="Enter first name" id="first_name" required>
					</div>
					<div class="input-holder">
						<label for="">Last name*</label>
						<input type="text" name="last_name" placeholder="Enter last name" id="last_name" required>
					</div>
				</div>
				<div class="input-holder">
						<label for="">Phone number*</label>
						<input type="tel" name="phone_number" placeholder="Enter phone number" id="phone_number" required>
					</div>
				<div class="input-holder">
					<label for="">Email*</label>
					<input type="email" name="email" id="email" placeholder="Enter your email" value="" required> 
				</div>
                    
                  <input type="hidden" name="amount" value="<?php echo $post_total; ?>"> 
                    <?php echo do_shortcode( '[pay]' ); ?>
                </form>
        </div>
    </div>
