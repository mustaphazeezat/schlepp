const toggler = document.querySelector('.mobile-toggler')
const header = document.querySelector('.header-cont')
const nav = document.querySelector('.navigation')
const body = document.querySelector('body')
const whatwedoList = document.querySelector('.what-we-do-list')
const infiniteScroll = document.querySelectorAll('.infinite-scroll')
const imageSlider = document.querySelectorAll('#image-slider-container')
const ownSlideShow = document.querySelector('.own-slideshow-container')
const enquireBtn = document.querySelectorAll('#enquire-btn')
const stickyFooter = document.querySelector('.main-section-footer')
const staySlider = document.querySelector('.stay-slideshow-container')
const slideElementList = document.querySelectorAll('.slide-show li')
const customerSlider = document.querySelector('.customer-slideshow-container')
const custElementList = document.querySelectorAll('.slider-customer li')
function mobileToggle() {
    toggler.addEventListener("click", function () {
        nav.classList.toggle("active")
        this.classList.toggle("show-mobile")
    })
}


$(window).scroll(function() {
    var scroll = $(window).scrollTop();
    if (scroll >= 100) {
        $('header').addClass("fixed");
    } else {
        $('header').removeClass("fixed");
    }
    
});

if (whatwedoList) {
    const container = whatwedoList.querySelectorAll('.wp-block-column')
    container.forEach(item=>{
        const link = document.createElement("a")
        const content = item.innerHTML
        link.innerHTML = content
        item.replaceChildren(link)
    })

}

function infiniteScrollFunc() {
    if (infiniteScroll.length>0) {
        infiniteScroll.forEach(elem =>{
            const mainChild =  elem.querySelector('.scroll-wrapper')
            const node = elem.querySelector('.infinite-scroll-children-wrapper')
            const item = elem.querySelectorAll('.infinite-scroll-item')
            const clone = node.cloneNode(true)
            mainChild.appendChild(clone)
            
            mainChild.style.width = (item[0].offsetWidth * item.length * 2 ) + (40  * item.length)+ 'px'
            $(window).resize(function() {
                
               mainChild.style.width = (item[0].outerWidth  * item.length * 2 )  + (40  * item.length) + 'px'
                
            })
        })
        
    }else null;
    
}
function createSlider() {
    if (imageSlider.length > 0) {
        imageSlider.forEach(slider=>{
            const sliderContainer = slider.querySelector(".wp-block-column")
            const figures = slider.querySelectorAll("figure")
            slider.classList.add("uk-position-relative")
            slider.setAttribute('uk-slider', 'center: true; autoplay: true')
            sliderContainer.classList.add("uk-slider-items", "uk-grid", "uk-child-width-1-2@s", "uk-child-width-1-3@m")
            figures.forEach(item=>{
                item.classList.add("uk-width-2-5")
            })
            
        })
        
    }
}

if (ownSlideShow) {
    const slideNavList = ownSlideShow.querySelectorAll(".slide-nav-custom li")
    const slideNav = ownSlideShow.querySelectorAll(".slide-nav-custom li a")
    slideNavList[0].classList.add('uk-active')
    ownSlideShow.addEventListener("beforeitemshow", function (e) {
        const index = e.detail[0].index;
        const elemnt = slideNavList[index]
        slideNavList.forEach(item => item.classList.remove('uk-active'))
        elemnt.classList.toggle('uk-active')
    })
    slideNav.forEach((item, index)=>{
        item.addEventListener("click", function (e) {
            e.preventDefault()
            UIkit.slideshow(ownSlideShow).show(index)
        })
    })


}

if (enquireBtn.length>0) {
    enquireBtn.forEach(item=>{
        const title = item.getAttribute("data-title")
        item.addEventListener("click", function () {
            const input = document.querySelector("#enquire-modal .property-name input")
            input.value = title
        })
    })
}
if(stickyFooter) {
    const wrappers = document.querySelectorAll('.sticky-wrapper')
    const indexHolder = document.querySelector('.index-holder')
    const mainWrapper = document.querySelector('.manage-loadway')
    const footer = document.querySelector('.main-section-footer')
    wrappers.forEach((item,index)=>{
        var observer = new IntersectionObserver(function(entries) {
            // isIntersecting is true when element and viewport are overlapping
            // isIntersecting is false when element and viewport don't overlap
            if(entries[0].isIntersecting === true)
                indexHolder.textContent =  '0' + (index+1)
            
        }, { threshold: [0.5] });
        observer.observe(item)
        
        
   })
   var observercont = new IntersectionObserver(function(entries) {
    // isIntersecting is true when element and viewport are overlapping
    // isIntersecting is false when element and viewport don't overlap
    
        if(entries[0].isIntersecting){
            footer.style.position = "fixed"
        }
        else
            footer.style.position = "relative"

        
    }, { threshold: [0.2,0.8] });
    observercont.observe(mainWrapper)

    var observerconte = new IntersectionObserver(function(entries) {
        // isIntersecting is true when element and viewport are overlapping
        // isIntersecting is false when element and viewport don't overlap
        entries.forEach((entry) => {
            if(entry.isIntersecting){
                footer.style.position = "relative"
            }
            else
                footer.style.position = "fixed"
           
          });
            
    
            
        }, { threshold: [0.9] });
    
        observerconte.observe(wrappers[3])
}
if (staySlider) { 
    const pText = staySlider.querySelector('.index-holder')
    staySlider.addEventListener('itemshow', function(event) {
        // Get the index of the current item
        var currentIndex = event.target.ariaLabel;
        pText.textContent = currentIndex.replace(' of ', '/')
    });
    
}
if (customerSlider) { 
    const pText = customerSlider.querySelector('.index-holder')
    customerSlider.addEventListener('itemshow', function(event) {
        // Get the index of the current item
        var currentIndex = event.target.ariaLabel;
        pText.textContent = currentIndex.replace(' of ', '/')
    });
    
}

// Animation for stay hero slider
function toggleClassOneByOne(elements, className, delay = 3000) {
    let index = 0;
    let forward = true; // Flag to determine direction

    function applyClass() {
        // Remove the class from the current element
        elements[index].classList.remove(className);

        // Determine the next index based on the direction
        if (forward) {
            index++;
            if (index >= elements.length) {
                forward = false;
                index = elements.length - 2; // Start moving backward
            }
        } else {
            index--;
            if (index < 0) {
                forward = true;
                index = 1; // Start moving forward
            }
        }

        // Add the class to the new current element
        elements[index].classList.add(className);

        // Schedule the next class toggle
        setTimeout(applyClass, delay);
    }

    // Start the process
    elements[index].classList.add(className); // Apply to the first element initially
    setTimeout(applyClass, delay);
}

if (slideElementList.length>0) {
    toggleClassOneByOne(slideElementList, "active") 
}
// Example booked dates range
var bookedDates = [
    { start: '2024-08-19', end: '2024-08-22' },
    { start: '2024-08-25', end: '2024-08-28' }
];
function calculateMinimumStay(period, unit, startDate) {
    let minimumStay = 0;

    if (unit === 'nights') {
        // If the unit is days, the minimum stay is simply the period in days.
        minimumStay = period;
    } else if (unit === 'months') {
        // If the unit is months, calculate the number of days considering varying month lengths.
        let currentDate = new Date(startDate);
        for (let i = 0; i < period; i++) {
            let daysInMonth = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0).getDate();
            minimumStay += daysInMonth;
            currentDate.setMonth(currentDate.getMonth() + 1);
        }
    } else {
        throw new Error("Invalid unit. Use 'days' or 'months'.");
    }

    return minimumStay;
}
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
function formatDateRange(checkInDate, checkOutDate) {
    // Parse the input dates into Date objects
    const checkIn = new Date(checkInDate);
    const checkOut = new Date(checkOutDate);
    
    // Get the month and year of both dates
    const checkInMonth = checkIn.toLocaleString('default', { month: 'short' });
    const checkInDay = checkIn.getDate();
    const checkInYear = checkIn.getFullYear();

    const checkOutMonth = checkOut.toLocaleString('default', { month: 'short' });
    const checkOutDay = checkOut.getDate();
    const checkOutYear = checkOut.getFullYear();

    // Check if the check-in and check-out dates are in the same month and year
    if (checkInMonth === checkOutMonth && checkInYear === checkOutYear) {
        // Same month and year
        return `${checkInMonth} ${checkInDay} - ${checkOutDay}`;
    } else {
        // Different month or year
        return `${checkInMonth} ${checkInDay} - ${checkOutMonth} ${checkOutDay}`;
    }
}

const reserveForm = document.querySelector('#reserve-form')
if (reserveForm) {
    const paramsNew = new URLSearchParams(window.location.search);
    const checkin = paramsNew.get('checkin'); 
    const checkout = paramsNew.get('checkout'); 
    const guest = paramsNew.get('guest');
    const guestad = paramsNew.get('guestad');
    const guestch = paramsNew.get('guestch');
    const guestin = paramsNew.get('guestin');
    const edit = paramsNew.get('edit');
    const editDate = paramsNew.get('editDate');
    const editGuest = paramsNew.get('editGuest');
    const unit = reserveForm.getAttribute('data-minstay')
    const count = reserveForm.getAttribute('data-minperiod')
    const price = reserveForm.getAttribute('data-price')
    const productName = reserveForm.getAttribute('data-product')
    const details = document.querySelector('.reservation-details')
    const serviceList = []
    let total = 0
    let startd = new Date()
    const minStay = edit?calculateMinimumStay(unit, count, checkin)  :calculateMinimumStay(unit, count, startd)
    var checkinDate, checkoutDate;
    reserveForm.submit.disabled = true
    const services = details.querySelectorAll('.services')
    services.forEach(item => serviceList.push({title: item.getAttribute('data-title'),service: item.getAttribute('data-service'), rate: item.getAttribute('data-rate')}))
    if (edit) {
        const newCheckin = new Date(checkin)
        const newCheckout = new Date(checkout)
        checkinDate = newCheckin
        checkoutDate = newCheckout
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
    $(function() {
        $(".warning-text").hide()
        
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
        
        // Initialize the check-in datepicker
        $("#checkin").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: 0, // Disable past dates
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
                    $("#checkout").datepicker("setDate", null);
                    checkoutDate = null;
                }
                if (checkoutDate != null) {
                    $("#no-days").text(getNumberOfDays(checkinDate, checkoutDate));
                    $("#price").text("N"+((getNumberOfDays(checkinDate, checkoutDate)*price).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")));
                    const initialPrice = getNumberOfDays(checkinDate, checkoutDate)*price
                    total = initialPrice
                    serviceList.forEach(item=>{
                        if (item.rate.length === 0) {
                            total = total + Number(item.service)
                        }else{
                            const tax = (item.service / 100) * initialPrice
                            
                            total = total + tax
                        }
                    })
                    $("#total").text('N' + total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"))
                    details.style.display='block'
                }
                // Refresh the checkout datepicker to apply new range styles
                $("#checkout").datepicker("refresh");
            },
        });
    
    
        // Initialize the check-out datepicker
        $("#checkout").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: minStay, // Initially, at least one day after today
            changeMonth: true,
            changeYear: true,
            showMonthAfterYear: true,
            closeText: "Close",
            showButtonPanel: true,
            beforeShow: function() {
                // Ensure the checkout datepicker is updated with the correct minDate
                $(".warning-text").hide();
                const setCheckout = 86400000 * minStay
                if (checkinDate) {
                    $(this).datepicker("option", "minDate", new Date(checkinDate.getTime() + setCheckout)); // +1 day in ms
                }
            },
            beforeShowDay: function(date) {
    
                if (!checkinDate ) {
                    return [true, '']; // If check-in date is not set, return true for all dates
                }
                if (isDateBooked(date)) {
                    return [false, 'booked-date', 'Unavailable'];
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
            onSelect: function(dateText) {
                checkoutDate = $(this).datepicker('getDate');
                
                // Check if the selected range overlaps with booked dates
                if (isRangeOverlap(checkinDate, checkoutDate)) {
                    $(".warning-text").text("The selected dates are not possible"); 
                    $(".warning-text").show(); // Show the warning message
                    reserveForm.submit.disabled = true
                    
                    // $(this).datepicker("setDate", null); // Clear the selected date
                    // checkoutDate = null;
                } else {
                    
                    $("#warning-message").hide(); // Hide the warning message
                    $("#checkout").datepicker("refresh"); // Refresh to apply the styles
                    $("#no-days").text(getNumberOfDays(checkinDate, checkoutDate));
                    $("#no-days1").text(getNumberOfDays(checkinDate, checkoutDate));
                    $("#price").text("N"+((getNumberOfDays(checkinDate, checkoutDate)*price).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")));
                    $("#price1").text("N"+((getNumberOfDays(checkinDate, checkoutDate)*price).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")));
                    const initialPrice = getNumberOfDays(checkinDate, checkoutDate)*price
                    total = initialPrice
                    serviceList.forEach(item=>{
                        if (item.rate.length === 0) {
                            total = total + Number(item.service)
                        }else{
                            const tax = (item.service / 100) * initialPrice
                            
                            total = total + tax
                        }
                    })
                    $("#total").text('N' + total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"))
                    $("#total1").text('N' + total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"))
                    details.style.display='block'
                    
                    reserveForm.submit.disabled = false
                }
            }
        });
        const newCheckin = new Date(checkin)
        const newCheckout = new Date(checkout)
        if (edit) {
            $("#checkin").datepicker('setDate', newCheckin);
            $("#checkout").datepicker('setDate', newCheckout);
            if (editDate) {
                checkinDate = newCheckin
                checkoutDate = newCheckout
                $("#checkin").datepicker("show");
            }
        }

    });
   
    let numberOfGuest = 0, numberOfadults = 0, numberOfChild = 0, numberOfInfants = 0;
    UIkit.util.on('#drop-select', 'shown', function () {
        // Select all items in the dropdown
        const allGuest = reserveForm.querySelectorAll('.guest-type')
        
        // Add click event listeners to each item
        allGuest.forEach(function (item, indx) {
            let value = 0;
            const increm = item.querySelector('.increment')
            const decrease = item.querySelector('.decrement')
            const valueText = item.querySelector('.selected-value')
            
            increm.addEventListener('click', function (event) {
                event.preventDefault(); 
               
                value = value + 1
                valueText.textContent = value;
                numberOfGuest = numberOfGuest+1
               
                reserveForm.noGuest.value = numberOfGuest
                if (indx === 0) 
                    numberOfadults = numberOfadults+1
                else if(indx === 1)
                    numberOfChild = numberOfChild+1
                else
                    numberOfInfants = numberOfInfants+1
            });
            decrease.addEventListener('click', function (event) {
                event.preventDefault(); 
                if (value != 0) {
                    value = value - 1
                    valueText.textContent = value;
                    numberOfGuest = numberOfGuest-1
                    reserveForm.noGuest.value = numberOfGuest

                    if (indx === 0) 
                        numberOfadults = numberOfadults-1
                    else if(indx === 1)
                        numberOfChild = numberOfChild-1
                    else
                        numberOfInfants = numberOfInfants-1
                }
                
            });
        });
    });
    if (edit && editGuest) {
        UIkit.dropdown('#drop-select').show();
        const allGuest = reserveForm.querySelectorAll('.guest-type')
        $(".adult").text(guestad);
        $(".child").text(guestch);
        $(".inf").text(guestin);
        $("#no-days").text(getNumberOfDays(checkinDate, checkoutDate));
        $("#price").text("N"+((getNumberOfDays(checkinDate, checkoutDate)*price).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,")));
        const initialPrice = getNumberOfDays(checkinDate, checkoutDate)*price
        total = initialPrice
        $("#total").text('N' + total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"))
        numberOfGuest = guest
        numberOfadults = guestad
        numberOfChild = guestch
        numberOfInfants = guestin
        reserveForm.noGuest.value = guest
        reserveForm.submit.disabled = false
        details.style.display='block'
    }
    reserveForm.onsubmit = (event)=> {
        event.preventDefault()
        if (reserveForm.noGuest.value === 0) 
            alert('please enter number of guest')
        else{
            const baseUrl = window.location.origin;
            const temp = "http://localhost/schlepp/payment"
            
            // Create a URLSearchParams object
            const params = new URLSearchParams();
            const price1 = "N"+((getNumberOfDays(checkinDate, checkoutDate)*price).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"))
            // Add variables to the URL
            params.append('checkin', checkinDate);
            params.append('checkout', checkoutDate);
            params.append('guest', numberOfGuest);
            params.append('guestad', numberOfadults);
            params.append('guestch', numberOfChild);
            params.append('guestin', numberOfInfants);
            params.append('product', productName);
            params.append('price', price1);
            params.append('stay', getNumberOfDays(checkinDate, checkoutDate));
            params.append('serviceList', serviceList);
            params.append('total', total);

            // Construct the full URL with parameters
            const fullUrl = `${temp}?${params.toString()}`;
            window.location.assign(fullUrl)
            // const reserveModal = document.querySelector('#reserve-modal')
        
            $("#no-guest").text(numberOfGuest);
            $("#selected-date").text(formatDateRange(checkinDate, checkoutDate));
        }
        // UIkit.modal(reserveModal).show()
        
    }
    // $( "#pay" ).on( "click", function() {
    //     const reserveModal = document.querySelector('#reserve-modal')
    //     // UIkit.modal(reserveModal).hide()
    //     console.log(paymentModal)
    //     const paymentModal = document.querySelector('#payment-modal')
    //     console.log(paymentModal)
    //     // UIkit.modal(paymentModal).show()
    //   } );
}
const paymentPage = document.querySelector('#payment-page')
if (paymentPage) {
    const params = new URLSearchParams(window.location.search);
    const checkin = params.get('checkin'); 
    const checkout = params.get('checkout'); 
    const guest = params.get('guest');
    const guestad = params.get('guestad');
    const guestch = params.get('guestch');
    const guestin = params.get('guestin');
    const product = params.get('product');
    const price = params.get('price');
    const stay = params.get('stay');
    const total = params.get('total');
    $("#no-guest").text(guest);
    $("#selected-date").text(formatDateRange(checkin, checkout));
    $("#no-days1").text(stay);
    $("#price1").text(price);
    $("#total1").text('N' + total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,"));
    const baseUrl = window.location.origin 
    const posturl =  baseUrl + "/schlepp/stay-listing/" + (product.toLocaleLowerCase()).replaceAll(" ", "-")
    const paramsback = new URLSearchParams();
    paramsback.append('checkin', checkin);
    paramsback.append('checkout', checkout);
    paramsback.append('guest', guest);
    paramsback.append('guestad', guestad);
    paramsback.append('guestch', guestch);
    paramsback.append('guestin', guestin);
    paramsback.append('edit', true);
    $( "#back-to-date" ).on( "click", function() {
        paramsback.append('editDate', true);
        const fullUrl = `${posturl}?${paramsback.toString()}`;
        window.location.assign(fullUrl)
    } );
    $( "#back-to-guest" ).on( "click", function() {
        paramsback.append('editGuest', true);
        const fullUrl = `${posturl}?${paramsback.toString()}`;
        window.location.assign(fullUrl)
    } );
    $( "#back-to-product" ).on( "click", function(e) {
        e.preventDefault()
        const fullUrl = `${posturl}?${paramsback.toString()}`;
        window.location.assign(fullUrl)
    } );
}

// fetch('/schlepp/payment_intitialization', {
//     method: 'POST',
//     headers: {
//         'Content-Type': 'application/json'
//     }
// })
// .then(response => response.json())
// .then(data => {
//     if(data.status === 'success') {
//         console.log(data)
//         alert('Payment successful');
//     } else {
//         alert('Payment verification failed');
//     }
// });


infiniteScrollFunc()
createSlider()
