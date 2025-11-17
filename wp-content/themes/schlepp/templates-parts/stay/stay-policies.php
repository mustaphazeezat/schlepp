<div class="main-content">
    <ul uk-accordion="multiple: true" class="policy-accordion">
        <li class="uk-open">
            <a class="uk-accordion-title" href>Booking and Payment Policy</a>
            <div class="uk-accordion-content">
                <p class="py-2 flex-ac">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_617_3489)">
                    <path d="M11.9993 22.3492C17.715 22.3492 22.3482 17.7159 22.3482 12.0003C22.3482 6.28474 17.715 1.65137 11.9993 1.65137C6.28377 1.65137 1.65039 6.28474 1.65039 12.0003C1.65039 17.7159 6.28377 22.3492 11.9993 22.3492Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 8.01953V11.9999L16.044 16.7126" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_617_3489">
                    <rect width="24" height="24" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>
                    <span class="ml-1">
                        Check-in Time: <?php echo carbon_get_theme_option( 'stay_checkin' ); ?>
                    </span>
                </p>
                <p class="py-2">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_617_3489)">
                        <path d="M11.9993 22.3492C17.715 22.3492 22.3482 17.7159 22.3482 12.0003C22.3482 6.28474 17.715 1.65137 11.9993 1.65137C6.28377 1.65137 1.65039 6.28474 1.65039 12.0003C1.65039 17.7159 6.28377 22.3492 11.9993 22.3492Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 8.01953V11.9999L16.044 16.7126" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                        <clipPath id="clip0_617_3489">
                        <rect width="24" height="24" fill="white"/>
                        </clipPath>
                        </defs>
                    </svg>
                    <span class="ml-1">
                        Check-out Time: <?php echo carbon_get_theme_option( 'stay_checkout' ); ?>
                    </span>
                </p>
            </div>
        </li>
        <li class="uk-open">
            <a class="uk-accordion-title" href>House Rules</a>
            <div class="uk-accordion-content">
                <?php if( carbon_get_theme_option( 'stay_smoking' )): ?>
                    <p class="py-2">
                        <svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_617_3507)">
                        <path d="M1.65039 20.7569V17.5726C1.65039 16.6933 2.36322 15.9805 3.24253 15.9805H22.3482V22.349H3.24253C2.36322 22.349 1.65039 21.6362 1.65039 20.7569Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M18.3672 15.9805V22.349" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21.429 1.65039C24.6133 5.63075 18.2447 7.22289 21.429 11.2032" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17.5755 1.65039C20.7597 5.63075 14.3912 7.22289 17.5755 11.2032" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <path d="M4.35352 6.64648L22.7383 25.0313" stroke="#444242" stroke-width="1.5" stroke-linecap="round"/>
                        <defs>
                        <clipPath id="clip0_617_3507">
                        <rect width="24" height="24" fill="white"/>
                        </clipPath>
                        </defs>
                        </svg>
                        <span class="ml-1">
                            No Smoking
                        </span>
                    </p>
                <?php endif; ?>
                <?php if( carbon_get_theme_option( 'stay_pets' )): ?>
                    <p class="py-2">
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.24253 16.8389C4.12184 16.8389 4.83468 15.7697 4.83468 14.4507C4.83468 13.1317 4.12184 12.0625 3.24253 12.0625C2.36322 12.0625 1.65039 13.1317 1.65039 14.4507C1.65039 15.7697 2.36322 16.8389 3.24253 16.8389Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.01988 9.67487C8.89919 9.67487 9.61202 8.60563 9.61202 7.28665C9.61202 5.96767 8.89919 4.89844 8.01988 4.89844C7.14057 4.89844 6.42773 5.96767 6.42773 7.28665C6.42773 8.60563 7.14057 9.67487 8.01988 9.67487Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M15.9789 9.67487C16.8582 9.67487 17.571 8.60563 17.571 7.28665C17.571 5.96767 16.8582 4.89844 15.9789 4.89844C15.0996 4.89844 14.3867 5.96767 14.3867 7.28665C14.3867 8.60563 15.0996 9.67487 15.9789 9.67487Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20.7562 16.8389C21.6355 16.8389 22.3483 15.7697 22.3483 14.4507C22.3483 13.1317 21.6355 12.0625 20.7562 12.0625C19.8769 12.0625 19.1641 13.1317 19.1641 14.4507C19.1641 15.7697 19.8769 16.8389 20.7562 16.8389Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.7755 17.635C16.7755 19.8322 14.1962 20.8193 11.9991 20.8193C9.80193 20.8193 7.22266 19.8322 7.22266 17.635C7.22266 15.4378 8.8148 12.0625 11.9991 12.0625C15.1834 12.0625 16.7755 15.4378 16.7755 17.635Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 2.85938L21.3848 21.2442" stroke="#444242" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span class="ml-1">No Pets Allowed</span>
                    </p>
                <?php endif; ?>
                <?php if( carbon_get_theme_option( 'stay_parties' )): ?>
                    <p class="py-2">
                        <svg width="25" height="27" viewBox="0 0 25 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.84961 21.6582C10.1753 25.9275 13.8945 25.4088 15.5056 24.3731C18.2308 22.6213 20.0376 22.1693 23.2491 22.4216" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.2478 10.725C16.2478 7.5817 13.3834 4.70898 9.85029 4.70898C6.31715 4.70898 3.45312 7.5817 3.45312 10.725C3.45312 13.8683 6.31715 17.3369 9.85029 17.3369C13.3834 17.3369 16.2478 13.8683 16.2478 10.725Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.89343 17.3359L7.90458 19.7433C7.47569 20.2623 7.84493 21.0463 8.51829 21.0463H11.2133C11.8816 21.0463 12.2525 20.2726 11.834 19.7517L9.89343 17.3359Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M1 0.859375L19.3848 19.2442" stroke="#444242" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span class="ml-1">No Parties and Events</span>
                    </p>
                <?php endif; ?>
            </div>
        </li>
        <li class="uk-open">
            <a class="uk-accordion-title" href>Security and Safety</a>
            <div class="uk-accordion-content">
                <?php if( carbon_get_theme_option( 'stay_emergency' )): ?>
                    <p class="py-2">
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.632 23.0875H5.77715C5.15509 23.0875 4.5585 22.8404 4.11862 22.4005C3.67876 21.9608 3.43164 21.3642 3.43164 20.742C3.43164 20.1199 3.67876 19.5234 4.11862 19.0834C4.5585 18.6437 5.15509 18.3966 5.77715 18.3966H19.0684C19.4831 18.3966 19.8809 18.2318 20.1741 17.9385C20.4674 17.6453 20.632 17.2476 20.632 16.8329V4.32344C20.632 3.90874 20.4674 3.511 20.1741 3.21776C19.8809 2.92451 19.4831 2.75977 19.0684 2.75977H5.77715C5.16577 2.75955 4.57846 2.99806 4.14035 3.42449C3.70224 3.85092 3.44794 4.43156 3.43164 5.04274V20.6796" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19.0684 18.3965V23.0876" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12.8322 14.8275C13.3623 15.0517 13.95 15.1013 14.5102 14.9693C15.0704 14.8372 15.574 14.5302 15.9481 14.0928L16.3407 13.7002C16.5115 13.5631 16.6227 13.3653 16.651 13.1481C16.6794 12.931 16.6226 12.7113 16.4927 12.5349L15.2261 11.2683C15.0498 11.1384 14.8301 11.0817 14.6129 11.11C14.3957 11.1383 14.1979 11.2495 14.0608 11.4203C13.9238 11.5911 13.726 11.7023 13.5088 11.7307C13.2916 11.759 13.0719 11.7023 12.8956 11.5723L10.869 9.54578C10.7391 9.36947 10.6824 9.14975 10.7107 8.93259C10.739 8.71542 10.8502 8.51761 11.021 8.38053C11.1918 8.24344 11.303 8.04562 11.3314 7.82845C11.3597 7.61128 11.3029 7.39157 11.173 7.21525L9.90642 5.94867C9.73012 5.81874 9.5104 5.76201 9.29323 5.79033C9.07605 5.81866 8.87824 5.92985 8.74116 6.10066L8.34852 6.4933C7.91275 6.86856 7.60698 7.37214 7.47502 7.93186C7.34305 8.49158 7.39166 9.07871 7.61389 9.60912C8.89822 11.7509 10.6905 13.5431 12.8322 14.8275Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="ml-1">Emergency Contacts</span>
                    </p>
                <?php endif; ?>
                <?php if( carbon_get_theme_option( 'stay_emergency' )): ?>
                    <p class="py-2">
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.3683 10.4707H5.63121C4.7519 10.4707 4.03906 11.1835 4.03906 12.0628V21.6157C4.03906 22.495 4.7519 23.2078 5.63121 23.2078H18.3683C19.2477 23.2078 19.9605 22.495 19.9605 21.6157V12.0628C19.9605 11.1835 19.2477 10.4707 18.3683 10.4707Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17.5727 10.4705V8.08227C17.5727 6.60434 16.9857 5.18695 15.9406 4.14192C14.8955 3.09687 13.4782 2.50977 12.0002 2.50977C10.5223 2.50977 9.10492 3.09687 8.05989 4.14192C7.01484 5.18695 6.42773 6.60434 6.42773 8.08227V10.4705" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11.9992 17.6351C12.4389 17.6351 12.7953 17.2787 12.7953 16.839C12.7953 16.3994 12.4389 16.043 11.9992 16.043C11.5595 16.043 11.2031 16.3994 11.2031 16.839C11.2031 17.2787 11.5595 17.6351 11.9992 17.6351Z" stroke="#444242" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="ml-1">Security Measures: CCTV </span>
                    </p>
                <?php endif; ?>
            </div>
        </li>
    </ul>
</div>