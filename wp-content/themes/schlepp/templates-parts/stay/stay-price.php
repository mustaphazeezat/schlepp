<h2 class="">
    N<?php $price = get_field('price'); echo number_format($price); ?><span>/<?php echo strtolower(get_field('stay_type')) == 'for rent' ? 'year':'night'?></span>
</h2>
<?php if( strtolower(get_field('stay_type')) == 'for rent'): ?>
    <div class="btn primary-btn mt-2h">
        <a href="enquire-modal">Enquire</a>
    </div>
<?php elseif( strtolower(get_field('stay_type')) == 'short stay'): ?>
    <div class="res-form-wrapper">
        <form action="" class="reserve-form" id="reserve-form" autocomplete="off"
        <?php
            $count;
            $period;
            $stay = get_field('min_stay');
            ?> 
            <?php if( have_rows('min_stay') ): ?>
                <?php while( have_rows('min_stay') ): the_row(); 

                    // Get sub field values.
                    $count =  get_sub_field('count'); 
                    $period =  get_sub_field('period'); 
                    ?>
                    
                    
                <?php endwhile; ?>
            <?php endif; ?>
            data-minstay="<?php echo $count ?>" 
            data-minPeriod="<?php echo $period; ?>"
            data-price = "<?php $price = get_field('price'); echo $price; ?>"
            data-product = "<?php echo the_title(); ?>"
        >
            <div class="input-holder">
                <label for="">Check in</label>
                <input class="date-picker-holder" id="checkin" name="CheckIn" placeholder="Select date" required>
            </div>
            <div class="input-holder">
                <label for="">Check out</label>
                <input class="date-picker-holder" id="checkout" name="CheckOut" placeholder="Select date" required>
            </div>

            <div class="input-holder input-select">
                <label for="">guest</label>
                <input class="date-picker-holder" id="guest" name="noGuest" placeholder="Select guest" required>
                <button type="button" class="drop-btn" uk-toggle="target: #drop-select">button</button>
                <div uk-dropdown="mode: click" class="drop-select"  id="drop-select">
                   <div class="flex-sb py-1 guest-type">
                        <p class="label">
                            <span>Adult</span> <br>
                            <span>Age 13+</span>
                        </p>
                        <div class="flex-ac">
                            <button class="decrement">-</button>
                            <span class="selected-value adult">0</span>
                            <button class="increment">+</button>
                        </div>
                   </div>
                   <div class="flex-sb py-1 guest-type">
                        <p class="label">
                            <span>children</span> <br>
                            <span>Age 2-12</span>
                        </p>
                        <div class="flex-ac">
                            <button class="decrement">-</button>
                            <span class="selected-value child">0</span>
                            <button class="increment">+</button>
                        </div>
                   </div>
                   <div class="flex-sb py-1 guest-type">
                        <p class="label">
                            <span>infant</span> <br>
                            <span>Under 2</span>
                        </p>
                        <div class="flex-ac">
                            <button class="decrement">-</button>
                            <span class="selected-value inf">0</span>
                            <button class="increment">+</button>
                        </div>
                   </div>
                   <div class="btn primary-btn">
                        <button>close</button>
                   </div>
                </div>
            </div>
            <p class="warning-text">warning</p>
            <div class="btn primary-btn mt-2h" >
                <button name="submit" type="submit">Reserve</button>
            </div>
        </form>
        <div class="reservation-details">
            <h3>Price Breakdown</h3>
            <p class="rent-price flex-sb">
                <span>N<?php $price = get_field('price'); echo number_format($price); ?>/nightx<span id="no-days"></span></span><span id="price" ></span>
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
               <span id="total"></span>
            </p>
        </div>
    </div>
<?php endif; ?>

