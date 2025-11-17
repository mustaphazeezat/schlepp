<?php if( strtolower(get_field('stay_type')) == 'for rent'): ?>
    <div id="enquire-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h2 class="uk-modal-title text-center">Enquire</h2>
        <button class="uk-modal-close" type="button"></button>
        <?php echo FrmFormsController::get_form_shortcode( array( 'id' => 2 ) ); ?>
    </div>
</div>
<?php elseif( strtolower(get_field('stay_type')) == 'short stay'): ?>
    <div id="reserve-modal" uk-modal>
        <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
            <h2 class="uk-modal-title">Payment</h2>
            <?php $images = get_field('images'); ?>
            <div class="modal-main-content">
                <div class="modal-image">
                    <img src="<?php echo esc_url($images[0]['url']); ?>" alt="<?php echo esc_attr($images[0]['alt']); ?>" />
                </div>
                <div class="modal-details">
                    <h2><?php echo wp_kses_post(the_field('property_name')); ?></h2>
                    <div class="field-details">
                        <h3>Trip details</h3>
                        <div class="detail-item flex-sb">
                            <p>
                                <span class="label">Dates</span>
                                <span id="selected-date"></span>
                            </p>
                            <button>edit</button>
                        </div>
                        <div class="detail-item flex-sb">
                            <p>
                                <span class="label">No. of Guests</span>
                                <span id="no-guest"></span>
                            </p>
                            <button>edit</button>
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
                <a href="#payment-modal" uk-toggle>Pay</a>
            </div>
        </div>
    </div
   
<?php endif; ?>

<div id="payment-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical">
        <h2 class="uk-modal-title">Payment</h2>
        <form action="">
            <input type="hidden" name="user_email" value="<?php echo $email; ?>"> 
            <input type="hidden" name="amount" value="<?php echo $amount; ?>"> 
            <input type="hidden" name="cartid" value="<?php echo $cartid; ?>"> 
            <button type="submit" name="pay_now" id="pay-now" title="Pay now">Pay now</button> 
        </form>
    </div>
</div