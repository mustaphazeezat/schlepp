<div class="btn primary-btn">
    <button type="button" id="pay-pop">Pay</button>
</div>
<input type="hidden" name="reference-key" id="reference-key">

<script>
    async function useExternalApi(formData){
        const res = await fetch("<?php echo home_url(); ?>/wp-json/fsd/v1/fetch-external-api", {
            method: "POST",
            headers: {
            "Content-Type": "application/json"
            },
            body: JSON.stringify(formData)
        });
        const data = JSON.parse(await res.json())
        if (data.status) {
            const popup = new PaystackPop()
            document.cookie = "schlepp_ref="+data.data.reference
            jQuery( "#pay-form" ).get(0).reset()
            UIkit.modal("#payment-modal").hide()
            jQuery("#reference-key").val(data.data.reference)
            window.open(data.data.authorization_url, '_blank');
        }
    }


    jQuery( "#pay-form" ).on( "submit", function(event) {
        event.preventDefault()

        const params = new URLSearchParams(window.location.search);
        const total = params.get('total');
        const amount = +this.amount.value
        const baseUrl = window.location.href+"&verify=true"

        jQuery("#pay-pop").text('Loading...')

        const data = {  email: this.email.value,
                        amount: amount * 100,
                        reference: "schlepp_" + ((Math.floor(Math.random() * 5000000) + 10001)),
                        callback_url: "https://jetpack.com/blog/wordpress-rest-api"
                    }   
      useExternalApi(data)
    } );
    // const updatedData = {
    //     checkin: "2025-3-23",
    //     checkout: "2025-3-25",
    //     email: "mustaphazeezat@gmail.com",
    //     guest: "1",
    //     guestad: "1",
    //     guestch: "0",
    //     guestin: "0",
    //     name: "Azeezat Mustapha",
    //     phone_number: "07031334141",
    //     price: "N439,918",
    //     product: "The Nook 2",
    //     reference: "schlepp_2098672",
    //     stay: "2",
    //     total: "481913.9",
    //     trxref: "schlepp_2098672",
    //     verify: "true"
    // }

    // jQuery("#pay-pop").on("click", function(event) {
    //     event.preventDefault()
    //     createBooking(updatedData)
    // })

    function createBooking(data) {
        jQuery.ajax({
            type: "POST",
            url: "<?php echo get_rest_url(null, 'fsd/v1/create-booking'); ?>",
            data: data,
            success: function(response) {
                console.log(response)
                    jQuery(".payment-loading").hide()
                jQuery(".payment-successfull").css('display', 'flex')
            },
            error: function() {

                console.log("there was an error")
            }
        })

    }
    
</script>