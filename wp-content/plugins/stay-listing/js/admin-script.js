jQuery(document).ready(function($) {
    // Tab Navigation
    $(".tab-link").click(function() {
        $(".tab-link").removeClass("active");
        $(".tab-content").removeClass("active");
        $(this).addClass("active");
        $("#" + $(this).data("tab")).addClass("active");
    });

    // Load Bookings via AJAX
    function loadBookings(page = 1) {
        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: { action: "fetch_bookings", page: page },
            success: function(response) {
                $("#booking-list").html(response);
            }
        });
    }

    loadBookings();
    // Handle Pagination Clicks
    // Handle Pagination Clicks (Event Delegation)
    $(document).on("click", ".prev-page, .next-page", function() {
        let page = $(this).data("page");
        loadBookings(page);
    });

    // Submit New Booking Form
    $("#add-booking-form").submit(function(e) {
        e.preventDefault();

        let bookingId = $("#booking_id").val();
        let action = bookingId ? "update_booking_admin" : "create_booking_admin";
       
        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: $(this).serialize() + "&action=" + action,
            success: function(response) {
                
                alert(bookingId ? "Booking Updated!" : "Booking Created!");
                loadBookings();
                $("#add-booking").removeClass("active");
                $("#all-bookings").addClass("active");
                $("#add-booking-form")[0].reset()
                $("#booking_id").val(""); // Reset form mode
            }
        });
    });
   
   
    $('#checkin, #checkout').val('').prop('disabled', true);
    $('#booking_property').change(function () {
        let propertyID = $(this).val();
        let selectedText = $("#booking_property option:selected").text();
        $("#apartment_name").val(selectedText);
        if (propertyID) {
            $.ajax({
                url: ajaxurl,
                type: "POST",
                data: { action: "get_booked_dates" , property_id: selectedText},
                success: function(response) {
                    if (response.success) {
                        if (response.data.length>0) {
                            let bookedDates = response.data;
                            disableBookedDates(bookedDates);
                        }else{
                            showCalendarDates()
                        }
                    }
                }
            });
        }
    });
    function getNumberOfDays(checkInDate, checkOutDate) {
        // Parse the dates into Date objects
        const checkIn = new Date(checkInDate);
        const checkOut = new Date(checkOutDate);
    
        // Ensure check-out date is after check-in date
        if (checkOut < checkIn) {
            throw new Error('Check-out date must be after check-in date.');
        }
    
        // Calculate the difference in time (in milliseconds)
        const timeDifference = checkOut - checkIn;
    
        // Convert time difference from milliseconds to days
        const numberOfDays = Math.round(timeDifference / (1000 * 60 * 60 * 24));
    
        // Return the number of days
        return numberOfDays;
    }
    // Normalize the checkinFixed date
    function normalizeDate(date) {
        var normalizedDate = new Date(date);
        normalizedDate.setHours(0, 0, 0, 0); // Set time to 00:00:00
        return normalizedDate;
    }
    function showCalendarDates(){
        let checkin = $('#checkin');
        let checkout = $('#checkout');
        checkin.prop('disabled', false);
        var checkinDate, checkoutDate;
        let minStay = 1;
        $("#checkin").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: 0, // Disable past dates
            changeMonth: true,
            changeYear: true,
            showMonthAfterYear: true,
            closeText: "Close",
            showButtonPanel: true,
            onSelect: function(dateText) {
                checkinDate = $(this).datepicker('getDate');
                // Set the minDate for the checkout datepicker to be the day after the selected check-in date
                const setCheckout = 86400000 * minStay
                $("#checkout").datepicker("option", "minDate", new Date(checkinDate.getTime() + setCheckout)); // +1 day in ms
                // Clear the checkout date if it’s before the new checkin date
                var currentCheckout = $("#checkout").datepicker("getDate");
                if (currentCheckout && currentCheckout <= checkinDate) {
                    $("#checkout").datepicker("setDate", null);
                    checkoutDate = null;
                }
                if (checkoutDate != null) {
                    console.log(checkoutDate)
                }
                // Refresh the checkout datepicker to apply new range styles
                
                $("#checkout").datepicker("refresh");
                checkout.prop('disabled', false);
            }
        });
        $("#checkout").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: minStay, // Initially, at least one day after today
            changeMonth: true,
            changeYear: true,
            showMonthAfterYear: true,
            closeText: "Close",
            showButtonPanel: true,
            beforeShow: function() {
                const setCheckout = 86400000 * minStay
                if (checkinDate) {
                    $(this).datepicker("option", "minDate", new Date(checkinDate.getTime() + setCheckout)); // +1 day in ms
                }
            },
            beforeShowDay: function(date) {
    
                if (!checkinDate ) {
                    return [true, '']; // If check-in date is not set, return true for all dates
                }
                
                var cssClass = '';
                if (date.getTime() === checkinDate.getTime()) {
                    cssClass = 'range-start';
                } else if (checkoutDate && date.getTime() === checkoutDate.getTime()) {
                    cssClass = 'range-end';
                } else if (checkoutDate && date > checkinDate && date < checkoutDate) {
                    cssClass = 'in-range';
                }
    
                return [true, cssClass];
            },
            onSelect: function(dateText){
                $("#checkout").datepicker("refresh"); // Refresh to apply the styles
            }
          
        });
    }
    function disableBookedDates(bookedDates, checkinFixed, checkoutFixed) {

        let checkin = $('#checkin');
        let checkout = $('#checkout');
        checkin.prop('disabled', false);
        if (checkinFixed) {
            var checkinDate = normalizeDate(new Date(checkinFixed)), checkoutDate = normalizeDate(new Date(checkoutFixed));
        }else{
            var checkinDate, checkoutDate;
        }
        var checkinDate, checkoutDate;
        let minStay = 1;
        // Function to check if a date is within the booked ranges
        function isDateBooked(date) {
            
            for (var i = 0; i < bookedDates.length; i++) {
                var startDate = new Date(bookedDates[i].start);
                var endDate = new Date(bookedDates[i].end);
                if (date >= startDate && date <= endDate) {
                   
                    return true;
                }
            }
            return false;
        }
        function isRangeOverlap(startDate, endDate) {
            for (var i = 0; i < bookedDates.length; i++) {
                var bookedStart = new Date(bookedDates[i].start);
                var bookedEnd = new Date(bookedDates[i].end);
    
                // Check if the range overlaps with booked dates
                if ((startDate >= bookedStart && startDate <= bookedEnd) || 
                    (endDate >= bookedStart && endDate <= bookedEnd) || 
                    (startDate <= bookedStart && endDate >= bookedEnd)) {
                    return true;
                }
            }
            return false;
        }
        function getNextBookedDate(checkinDate) {
            let nextBooked = null;
        
            for (let i = 0; i < bookedDates.length; i++) {
                let booked = new Date(bookedDates[i].start);
                if (booked > checkinDate) {
                    if (!nextBooked || booked < nextBooked) {
                        nextBooked = booked;
                    }
                }
            }
            return nextBooked;
        }
         // Destroy existing datepicker instances before reinitializing
    checkin.datepicker("destroy");
    checkout.datepicker("destroy");
        $("#checkin").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: 0, // Disable past dates
            defaultDate: checkinFixed ? checkinFixed: getNextBookedDate(new Date()),
            changeMonth: true,
            changeYear: true,
            showMonthAfterYear: true,
            closeText: "Close",
            showButtonPanel: true,
            beforeShowDay: function(date) {
                if (isDateBooked(date)) {
                    return [false, 'booked-date', 'Unavailable'];
                }
                return [true, ''];
            },
            onSelect: function(dateText) {
                checkinDate = $(this).datepicker('getDate');
                // Set the minDate for the checkout datepicker to be the day after the selected check-in date
                const setCheckout = 86400000 * minStay
                $("#checkout").datepicker("option", "minDate", new Date(checkinDate.getTime() + setCheckout)); // +1 day in ms
                // Clear the checkout date if it’s before the new checkin date
                var currentCheckout = $("#checkout").datepicker("getDate");
                if (currentCheckout && currentCheckout <= checkinDate) {
                    $("#checkout").datepicker("option", "minDate", new Date(checkinDate.getTime() + setCheckout)); 
                }
                // Refresh the checkout datepicker to apply new range styles
                if (checkoutDate != null) {
                   
                    $("#no_stay").val(getNumberOfDays(checkinDate, checkoutDate));
                }
                checkout.prop('disabled', false);
                
                
                $("#checkout").datepicker("refresh");
               
            }
        });
        
        // Initialize the check-out datepicker
        $("#checkout").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: minStay, // Initially, at least one day after today
            changeMonth: true,
            changeYear: true,
            showMonthAfterYear: true,
            defaultDate: checkoutFixed ? checkoutFixed: null,
            closeText: "Close",
            showButtonPanel: true,
            beforeShowDay: function(date) {
                
                if (isDateBooked(date)) {
                    return [false, 'booked-date', 'Unavailable'];
                }
                // Get the first booked date AFTER the check-in date
                let nextBookedDate = getNextBookedDate(checkinDate);
                let timestamp = date.getTime();
                // If nextBookedDate exists and the current date is beyond it, disable it
                if (nextBookedDate && timestamp >= nextBookedDate.getTime()) {
                    return [false, 'booked-date', 'Unavailable'];
                }
                console.log(date,checkoutDate ,date.getTime() === checkinDate.getTime())
                var cssClass = '';
                if (date.getTime() === checkinDate.getTime()) {
                    cssClass = 'range-start';
                } else if (checkoutDate && date.getTime() === checkoutDate.getTime()) {
                    cssClass = 'range-end';
                } else if (checkoutDate && date > checkinDate && date < checkoutDate) {
                    cssClass = 'in-range';
                }
    
                return [true, cssClass];
            },
            onSelect: function(dateText){
                checkoutDate = $(this).datepicker('getDate');
                $("#checkout").datepicker("refresh"); // Refresh to apply the styles
                $("#no_stay").val(getNumberOfDays(checkinDate, checkoutDate));
                
            }
          
        });
        

    };


    $(".booking-filters").hide();

    // Handle dropdown clicks
    $(".filter-drop-down li").on("click", function () {
        let filterType = $(this).text().trim().toLowerCase();

        // Hide all filter fields
        $(".booking-filters label, .booking-filters input, .booking-filters select").hide();

        if (filterType === "apartments") {
            $("#filter_property").prev("label").show(); // Show Property label
            $("#filter_property").show();
        } else if (filterType === "check-in dates") {
            $("#filter_checkin").prev("label").show(); // Show Check-in label
            $("#filter_checkin").show();
        } else if (filterType === "date created") {
            $("#filter_date_created").prev("label").show(); // Show Guest label
            $("#filter_date_created").show();
        }else if (filterType === "created by admin") {
            $(".booking-filters").hide();
            fetchFilteredBookings('Admin')
        }
        if (filterType != "created by admin") {
            $(".booking-filters").slideDown();
        }
        
    });

    function fetchFilteredBookings(createdBy) {
        let property = $("#filter_property").val();
        let checkin = $("#filter_checkin").val();
        let created = $("#filter_date_created").val();

        $.ajax({
            url: ajaxurl, 
            type: "POST",
            data: {
                action: "fetch_filtered_bookings",
                apartment: property,
                checkin: checkin,
                created: created,
                createdby: createdBy ? createdBy : ''
            },
            beforeSend: function () {
                $("#booking-list").html("<tr><td colspan='6'>Loading...</td></tr>");
            },
            success: function (response) {
                $("#booking-list").html(response);
                $("#filter_property").val("");
                $("#filter_checkin").val("");
                $("#filter_date_created").val("");
            }
        });
    }
    // Function to perform a search via AJAX (separate from filters)
    function performSearch() {
        let searchQuery = $("#search_booking").val();
        let property = $("#filter_property").val();
        let checkin = $("#filter_checkin").val();
        let guest = $("#filter_guest").val();

        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: {
                action: "search_bookings",
                search_query: searchQuery,
                property: property,
                checkin: checkin,
                guest: guest
            },
            beforeSend: function () {
                $("#booking-list").html("<tr><td colspan='6'>Searching...</td></tr>");
            },
            success: function (response) {
                $("#booking-list").html(response);
                $("#clear_search").show();
            }
        });
    }

    $("#apply_filters").on("click", function () {
        fetchFilteredBookings();
    });
    // Search when clicking the search button
    $("#search_button").on("click", function () {
        performSearch();
    });

    
    // Clear filters and reload bookings
    $("#clear_filters").on("click", function () {
        $("#filter_property").val("");
        $("#filter_checkin").val("");
        $("#filter_date_created").val("");
        $(".booking-filters").hide();
        $(".booking-filters label, .booking-filters input, .booking-filters select").hide();
        fetchFilteredBookings(); // Reload default booking list
    });


    // EDIT BOOKING
    $(document).on("click", ".edit-booking", function () {
        $('#checkin').prop('disabled', false);
        $('#checkout').prop('disabled', false);

        let bookingRow = $(this).closest("tr");
        
        let bookingId = bookingRow.data("id");
        let property = bookingRow.data("property");
        let checkin = bookingRow.data("checkin");
        let checkout = bookingRow.data("checkout");
        let guest = bookingRow.data("guest");
        let email = bookingRow.data("email");
        let phone = bookingRow.data("phone");
        let stay = bookingRow.data("no_stay");
        $("#booking_id").val(bookingId);
        $("#booking_property").val(property);
        $("#checkin").val(checkin);
        $("#checkout").val(checkout);
        $("#guest_name").val(guest);
        $("#email").val(email);
        $("#phone").val(phone);
        $("#no_stay").val(stay);

        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: { action: "get_booked_dates" , property_id: property},
            success: function(response) {
                if (response.success) {
                    let filteredBookedDates = response.data.filter(item=>item.id != bookingId);
                    disableBookedDates(filteredBookedDates, checkin, checkout);
                }
            }
        });
       

        

        $(".tab-content").removeClass("active");
        $("#add-booking").addClass("active");
    });

    // back
    $(".back-btn").on("click", function (){
        $("#add-booking").removeClass("active");
        $("#all-bookings").addClass("active");
        $("#add-booking-form")[0].reset()
        $("#booking_id").val(""); // Reset form mode
    })
    $("#bookingDetailsModal").dialog({
        autoOpen: false,
        modal: true,
        width: 600,
        buttons: false,
    });
    // Detail BOOKING
    $(document).on("click", ".view-booking", function () {
        let bookingId = $(this).data("id");

        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: { action: "fetch_a_booking", id: bookingId },
            success: function(response) {
               
                $(".booking-details").html(response);
                    // Open the modal
                    $("#bookingDetailsModal").dialog("open");
            },
            error: function() {
                alert("An error occurred while fetching booking details.");
            }
        });
       
    });

    $(document).on('click', '.delete-booking', function() {
        let bookingId = $(this).data('id');
        let row = $(this).closest('tr');

        if (confirm("Are you sure you want to delete this booking?")) {
            $.ajax({
                url: ajaxurl, // WordPress AJAX URL
                type: 'POST',
                data: {
                    action: 'delete_booking',
                    booking_id: bookingId
                },
                success: function(response) {
                    if (response.success) {
                        row.fadeOut(300, function() { $(this).remove(); });
                    } else {
                        alert("Error: " + response.data.message);
                    }
                },
                error: function() {
                    alert("An error occurred while deleting the booking.");
                }
            });
        }
    });
});


