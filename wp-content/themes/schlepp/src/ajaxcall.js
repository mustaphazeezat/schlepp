let page = 1
function loadMorePost(total){
    var data = {
        action: 'loadMore_action',
        page: page + 1
    };
    jQuery.ajax({
    url: MYSCRIPT.ajaxUrl,
    type: 'POST',
    data: data,
    beforeSend : function ( xhr ) {
        $('.load-more-post').innerText = "Loading..."
        $('.load-more-post').attr("disabled", "disabled");
    },
    success: function( res ) {
            $('.blog-list').append(res);
            $('.load-more-post').innerText = "Load more"
            page = page++
            const postLength = 9 + (page * 9)
            if (postLength >= +total ){
                $('.load-more-post').hide()
            }
            $('.load-more-post').removeAttr("disabled");
           
        },
    });
    
};

function loadMoreStay(total){
    var data = {
        action: 'loadMoreStay_action',
        page: page + 1
    };
    jQuery.ajax({
    url: MYSCRIPT.ajaxUrl,
    type: 'POST',
    data: data,
    beforeSend : function ( xhr ) {
        $('.load-more-stay').innerText = "Loading..."
        $('.load-more-stay').attr("disabled", "disabled");
    },
    success: function( res ) {
            $('.main-listing').append(res);
            $('.load-more-stay').innerText = "Load more"
            page = page++
            const postLength = 3 + (page * 3)
            if (postLength >= +total ){
                $('.load-more-stay').hide()
            }
            $('.load-more-stay').removeAttr("disabled");
           
        },
    });
    
};

