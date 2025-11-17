
<div class="verify-payment-wrapper>
    <?php if( !$post_verify_status): ?>
    <div>
        <p class="text-center medium-text-20">
        You have successfully paid <span id="total1"></span> for <span id="no-days1"></span>nights at <?php echo wp_kses_post(the_field('property_name')); ?> from <span id="selected-date"></span> for <span id="no-guest"></span>.
        </p> 
        <p class="text-center">We will forward receipt of your payment to your email shortly. <br> We look forward to having you.</p>
    </div>
    <?php else: ?>
        <p class="text-center medium-text-20">
            Your payment was not successful
        </p> 
    <?php endif; ?>
</div>

<script>
    const reference = $.cookie("schlepp_ref")
    async function verifySuccefulPayment(){
        const res = await fetch("<?php echo home_url( ); ?>/wp-json/fsd/v1/payment_verification", {
            method: "POST",
            headers: {
            "Content-Type": "application/json"
            },
            body: JSON.stringify({reference: reference})
        });
        const data = JSON.parse(await res.json())
        if (data.status) {
            
        }
    }
    verifySuccefulPayment()
</script>