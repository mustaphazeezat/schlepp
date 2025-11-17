"use strict";

function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); if (enumerableOnly) symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; }); keys.push.apply(keys, symbols); } return keys; }

function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = arguments[i] != null ? arguments[i] : {}; if (i % 2) { ownKeys(source, true).forEach(function (key) { _defineProperty(target, key, source[key]); }); } else if (Object.getOwnPropertyDescriptors) { Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)); } else { ownKeys(source).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } } return target; }

function _defineProperty(obj, key, value) { if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }

var toggler = document.querySelector('.mobile-toggler');
var header = document.querySelector('.header-cont');
var nav = document.querySelector('.navigation');
var body = document.querySelector('body');
var whatwedoList = document.querySelector('.what-we-do-list');
var infiniteScroll = document.querySelectorAll('.infinite-scroll');
var imageSlider = document.querySelectorAll('#image-slider-container');
var ownSlideShow = document.querySelector('.own-slideshow-container');
var enquireBtn = document.querySelectorAll('#enquire-btn');
var stickyFooter = document.querySelector('.main-section-footer');
var staySlider = document.querySelector('.stay-slideshow-container');
var slideElementList = document.querySelectorAll('.slide-show li');

function mobileToggle() {
  toggler.addEventListener("click", function () {
    nav.classList.toggle("active");
    this.classList.toggle("show-mobile");
  });
}

$(window).scroll(function () {
  var scroll = $(window).scrollTop();

  if (scroll >= 100) {
    $('header').addClass("fixed");
  } else {
    $('header').removeClass("fixed");
  }
});

if (whatwedoList) {
  var container = whatwedoList.querySelectorAll('.wp-block-column');
  container.forEach(function (item) {
    var link = document.createElement("a");
    var content = item.innerHTML;
    link.innerHTML = content;
    item.replaceChildren(link);
  });
}

function infiniteScrollFunc() {
  if (infiniteScroll.length > 0) {
    infiniteScroll.forEach(function (elem) {
      var mainChild = elem.querySelector('.scroll-wrapper');
      var node = elem.querySelector('.infinite-scroll-children-wrapper');
      var item = elem.querySelectorAll('.infinite-scroll-item');
      var clone = node.cloneNode(true);
      mainChild.appendChild(clone);
      mainChild.style.width = item[0].offsetWidth * item.length * 2 + 'px';
      $(window).resize(function () {
        mainChild.style.width = item[0].outerWidth * item.length * 2 + 'px';
      });
    });
  } else null;
}

function createSlider() {
  if (imageSlider.length > 0) {
    imageSlider.forEach(function (slider) {
      var sliderContainer = slider.querySelector(".wp-block-column");
      var figures = slider.querySelectorAll("figure");
      slider.classList.add("uk-position-relative");
      slider.setAttribute('uk-slider', 'center: true; autoplay: true');
      sliderContainer.classList.add("uk-slider-items", "uk-grid", "uk-child-width-1-2@s", "uk-child-width-1-3@m");
      figures.forEach(function (item) {
        item.classList.add("uk-width-2-5");
      });
    });
  }
}

if (ownSlideShow) {
  var list = ownSlideShow.querySelectorAll(".uk-slideshow-items li");
  var inList = ownSlideShow.querySelectorAll(".uk-dotnav li a");
  list.forEach(function (item, indx) {
    var title = item.getAttribute("data-title");
    inList[indx].textContent = title;
  });
}

if (enquireBtn.length > 0) {
  enquireBtn.forEach(function (item) {
    var title = item.getAttribute("data-title");
    item.addEventListener("click", function () {
      var input = document.querySelector("#enquire-modal .property-name input");
      input.value = title;
    });
  });
}

if (stickyFooter) {
  var wrappers = document.querySelectorAll('.sticky-wrapper');
  var indexHolder = document.querySelector('.index-holder');
  var mainWrapper = document.querySelector('.manage-loadway');
  var footer = document.querySelector('.main-section-footer');
  wrappers.forEach(function (item, index) {
    var observer = new IntersectionObserver(function (entries) {
      // isIntersecting is true when element and viewport are overlapping
      // isIntersecting is false when element and viewport don't overlap
      if (entries[0].isIntersecting === true) indexHolder.textContent = '0' + (index + 1);
    }, {
      threshold: [0.5]
    });
    observer.observe(item);
  });
  var observercont = new IntersectionObserver(function (entries) {
    // isIntersecting is true when element and viewport are overlapping
    // isIntersecting is false when element and viewport don't overlap
    if (entries[0].isIntersecting) {
      footer.style.position = "fixed";
    } else footer.style.position = "relative";
  }, {
    threshold: [0.2, 0.8]
  });
  observercont.observe(mainWrapper);
  var observerconte = new IntersectionObserver(function (entries) {
    // isIntersecting is true when element and viewport are overlapping
    // isIntersecting is false when element and viewport don't overlap
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        footer.style.position = "relative";
      } else footer.style.position = "fixed";
    });
  }, {
    threshold: [0.9]
  });
  observerconte.observe(wrappers[3]);
}

if (staySlider) {
  var pText = staySlider.querySelector('.index-holder');
  staySlider.addEventListener('itemshow', function (event) {
    // Get the index of the current item
    var currentIndex = event.target.ariaLabel;
    pText.textContent = currentIndex.replace(' of ', '/');
  });
}

function toggleClassOneByOne(elements, className) {
  var delay = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : 3000;
  var index = 0;
  var forward = true; // Flag to determine direction

  function applyClass() {
    // Remove the class from the current element
    elements[index].classList.remove(className); // Determine the next index based on the direction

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
    } // Add the class to the new current element


    elements[index].classList.add(className); // Schedule the next class toggle

    setTimeout(applyClass, delay);
  } // Start the process


  elements[index].classList.add(className); // Apply to the first element initially

  setTimeout(applyClass, delay);
}

if (slideElementList.length > 0) {
  toggleClassOneByOne(slideElementList, "active");
}

var booked = [{
  startDate: "08/22/2024",
  endDate: "08/28/2024"
}];
$("#datepicker").datepicker({
  changeMonth: true,
  changeYear: true,
  hideIfNoPrevNext: true,
  numberOfMonths: 1,
  showOtherMonths: true,
  buttonText: "Choose",
  showMonthAfterYear: true,
  selectOtherMonths: true,
  yearRange: "-00:+04",
  onSelect: function onSelect(dateText, inst) {// console.log(dateText, inst)
  },
  onChangeMonthYear: function onChangeMonthYear(year, month, inst) {// console.log(year, month, inst)
  },
  onUpdateDatepicker: function onUpdateDatepicker(inst) {// console.log(inst)
    // console.log("yah")
  },
  beforeShowDay: function beforeShowDay(currentDate) {
    var thisDate = currentDate.getTime();
    var newBooked = booked.find(function (item) {
      return thisDate >= new Date(item.startDate).getTime() && thisDate <= new Date(item.endDate).getTime();
    });
    console.log(newBooked, currentDate);
    return newBooked != undefined ? [true, "", "available"] : [false, "ui-datepicker-unselectable ui-state-disabled", "not available"];
  },
  beforeShow: function beforeShow(input, inst) {
    console.log(_objectSpread({}, inst.settings, {
      defaultDate: +8
    }));
    return {
      minDate: "+9d"
    };
  }
});
$(function () {
  var dateFormat = "mm/dd/yy",
      from = $("#from").datepicker({
    defaultDate: "+1",
    changeMonth: false,
    numberOfMonths: 1,
    buttonText: "Choose",
    showButtonPanel: true
  }).on("change", function () {
    to.datepicker("option", "minDate", getDate(this));
  }),
      to = $("#to").datepicker({
    defaultDate: "+1w",
    changeMonth: false,
    numberOfMonths: 1
  }).on("change", function () {
    from.datepicker("option", "maxDate", getDate(this));
  });

  function getDate(element) {
    var date;

    try {
      date = $.datepicker.parseDate(dateFormat, element.value);
    } catch (error) {
      date = null;
    }

    return date;
  }
});
infiniteScrollFunc();
createSlider();