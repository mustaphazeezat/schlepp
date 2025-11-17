<?php

function numToWords($number) {
    $units = array('', 'one', 'two', 'three', 'four',
                   'five', 'six', 'seven', 'eight', 'nine');

    $tens = array('', 'ten', 'twenty', 'thirty', 'forty',
                  'fifty', 'sixty', 'seventy', 'eighty', 
                  'ninety');

    $special = array('eleven', 'twelve', 'thirteen',
                     'fourteen', 'fifteen', 'sixteen',
                     'seventeen', 'eighteen', 'nineteen');

    $words = '';
    if ($number < 10) {
        $words .= $units[$number];
    } elseif ($number < 20) {
        $words .= $special[$number - 11];
    } else {
        $words .= $tens[(int)($number / 10)] . ' '
                  . $units[$number % 10];
    }

    return $words;
}
?>
<article class="wp-block-group single-product">
    <div class="max-width">
        <div class="bread-crumb-holder">
            <div class="bread-crumb flex-ac">
                <a href="/schlepp/own/own-property-units" class="flex-ac">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.00033 11.5837L2.91699 7.50033M2.91699 7.50033L7.00033 3.41699M2.91699 7.50033H11.0837" stroke="#66635A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="ml-h">Property list</span>
                </a>
                <span class="spacer"> / </span>
                <h2>Property details</h2>
            </div>
        
        </div>
        
        <?php $images = get_field('images'); 
            if( $images ): ?>
                
            <div class="property-gallery-holder">
                <ul class="property-gallery-list" uk-lightbox="animation: slide">
                    <?php foreach( $images as $key => $image ): ?>
                        <li>
                            <a class="uk-inline" href="<?php echo $image ?>">
                                <img src="<?php echo $image ?>" alt="">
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
        <div class="prop-details">
            <?php $number_of_beds = get_field('number_of_beds');
            if( count($number_of_beds)>1  ): ?>
                <ul uk-tab class="tab-list">
                    <?php foreach( $number_of_beds as $key => $number_of_bed ): ?>
                        <li><a href="#"><?php echo numToWords($number_of_bed); ?> bedroom</a></li>
                    <?php endforeach; ?>  
                </ul>
            <?php endif; ?>
            <div class="uk-switcher uk-margin">
                <?php if( in_array("1", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/', 'one') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("2", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'two') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("3", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'three') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("4", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'four') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("5", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'five') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("6", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'six') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("7", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'seven') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("8", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'eight') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("9", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'nine') ?>
                    </div>
                <?php endif; ?>
                <?php if( in_array("10", $number_of_beds)): ?>
                    <div class="tab-content">
                    <?php get_template_part('templates-parts/beds/bed', 'ten') ?>
                    </div>
                <?php endif; ?>
            </div>
                
        </div>
    </div>
</article>
<div id="enquire-modal" uk-modal>
    <div class="uk-modal-dialog uk-modal-body">
        <h2 class="uk-modal-title text-center">Enquire</h2>
        <button class="uk-modal-close" type="button"></button>
        <?php echo FrmFormsController::get_form_shortcode( array( 'id' => 2 ) ); ?>
    </div>
</div>