<div class="main-content">
    <div class="flex-sb mb-1h">
        <h2><?php echo wp_kses_post(the_field('property_name')); ?></h2>
        <p class="status-card phase">
            <?php echo wp_kses_post(the_field('stay_type')); ?>
        </p>
    </div>
    <p class="flex-ac location">
        <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_945_1218)">
            <path d="M11.1791 5.64227C11.1791 8.42851 6.99969 11.6791 6.99969 11.6791C6.99969 11.6791 2.82031 8.42851 2.82031 5.64227C2.82031 3.3659 4.72332 1.46289 6.99969 1.46289C9.27605 1.46289 11.1791 3.3659 11.1791 5.64227Z" stroke="#3F3C31" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M6.99957 7.03625C7.76898 7.03625 8.3927 6.41253 8.3927 5.64312C8.3927 4.87372 7.76898 4.25 6.99957 4.25C6.23017 4.25 5.60645 4.87372 5.60645 5.64312C5.60645 6.41253 6.23017 7.03625 6.99957 7.03625Z" stroke="#3F3C31" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10.7866 10.2852H11.6435L13.0366 13.5358H0.962891L2.35602 10.2852H3.21297" stroke="#3F3C31" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <defs>
            <clipPath id="clip0_945_1218">
            <rect width="14" height="14" fill="#3F3C31" transform="translate(0 0.5)"/>
            </clipPath>
            </defs>
        </svg>
        <span><?php echo wp_kses_post(the_field('location')); ?></span>
    </p>
    <div class="about-props">
        <h3>About this space</h3>
        <div class="amen-lists">
            <p class="icon-text">
                <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_945_1234)">
                    <path d="M12.1079 1.46289H1.89164C1.37871 1.46289 0.962891 1.87871 0.962891 2.39164V12.6079C0.962891 13.1208 1.37871 13.5366 1.89164 13.5366H12.1079C12.6208 13.5366 13.0366 13.1208 13.0366 12.6079V2.39164C13.0366 1.87871 12.6208 1.46289 12.1079 1.46289Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.99967 4.24914H3.28467V1.46289" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10.715 1.46289V4.24914H7V1.46289" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M0.962891 6.57031H13.0366" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_945_1234">
                    <rect width="14" height="14" fill="#444242" transform="translate(0 0.5)"/>
                    </clipPath>
                    </defs>
                </svg>
                <span>
                    <?php the_field('number_of_beds'); ?> bedroom<?php $word = intval(get_field('number_of_beds')) > 1? 's': ''; echo $word ?>
                        
                </span>
            </p>
            <p class="icon-text">                
               
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.22266 8.40338C4.22266 7.13659 4.72589 5.92169 5.62164 5.02593C6.5174 4.13019 7.73229 3.62695 8.99909 3.62695C10.2659 3.62695 11.4808 4.13019 12.3765 5.02593C13.2723 5.92169 13.7755 7.13659 13.7755 8.40338H4.22266Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M6.61133 11.9844V13.1785" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4.82031 15.5684V16.7625" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 15.5684V16.7625" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M13.1777 15.5684V16.7625" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M11.3867 11.9844V13.1785" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 3.6265V1.23828" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span><?php echo wp_kses_post(the_field('number_of_bathrooms')); ?> Bathroom<?php $word = intval( get_field('number_of_bathrooms')) > 1? 's': ''; echo $word; ?></span>
            </p>
            <p class="icon-text">                
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.75 6.0004L14.25 7.5004M14.25 7.5004L13.125 4.7254C13.0189 4.4414 12.8292 4.19621 12.581 4.02216C12.3328 3.84811 12.0377 3.75336 11.7345 3.7504H6.3C5.99438 3.74338 5.69391 3.82991 5.43883 3.99839C5.18375 4.16688 4.98624 4.40929 4.87275 4.69315L3.75 7.5004M14.25 7.5004H3.75M14.25 7.5004C15.0784 7.5004 15.75 8.17197 15.75 9.0004V12.0004C15.75 12.8288 15.0784 13.5004 14.25 13.5004M3.75 7.5004L2.25 6.0004M3.75 7.5004C2.92157 7.5004 2.25 8.17197 2.25 9.0004V12.0004C2.25 12.8288 2.92157 13.5004 3.75 13.5004M5.25 10.5004H5.2575M12.75 10.5004H12.7575M14.25 13.5004H3.75M14.25 13.5004V15.0004M3.75 13.5004V15.0004" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span><?php echo wp_kses_post(the_field('number_of_parkings')); ?> Packing<?php $word = intval(get_field('number_of_parkings'))> 1? 's': ''; echo $word;  ?> </span>
            </p>
        </div>
        <p class="description">
            <?php echo wp_kses_post(the_field('description')); ?>
        </p>
    </div>
    <div class="about-props">
        <h3>Ammenities</h3>
        <ul class="amen-lists">
            <?php
                $amenities = get_field('amenities');
                if( $amenities ): ?>
                    <?php foreach( $amenities as $key => $amen ): ?>
                        <li class="icon-text">
                            <?php if( strtolower($amen) == strtolower('WI-FI')): ?>
                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.0018 12.572C8.76974 12.572 9.39227 11.9495 9.39227 11.1815C9.39227 10.4136 8.76974 9.79102 8.0018 9.79102C7.23387 9.79102 6.61133 10.4136 6.61133 11.1815C6.61133 11.9495 7.23387 12.572 8.0018 12.572Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.37891 8.06102C5.72405 7.70669 6.13668 7.42506 6.59243 7.23277C7.04817 7.04047 7.53782 6.94141 8.03248 6.94141C8.52713 6.94141 9.01678 7.04047 9.47253 7.23277C9.92827 7.42506 10.3409 7.70669 10.686 8.06102" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.07617 6.26741C3.72227 5.61754 4.49048 5.10182 5.33661 4.74989C6.18274 4.39797 7.0901 4.2168 8.00651 4.2168C8.9229 4.2168 9.83026 4.39797 10.6764 4.74989C11.5225 5.10182 12.2908 5.61754 12.9369 6.26741" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M1.10156 4.29242C2.00742 3.38609 3.08297 2.66713 4.26678 2.1766C5.45058 1.68608 6.71944 1.43359 8.00085 1.43359C9.28226 1.43359 10.5511 1.68608 11.735 2.1766C12.9188 2.66713 13.9943 3.38609 14.9001 4.29242" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php elseif(strtolower($amen) == strtolower('HDTV')): ?>
                                
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.66732 14H11.334M2.66732 2H13.334C14.0704 2 14.6673 2.59695 14.6673 3.33333V10C14.6673 10.7364 14.0704 11.3333 13.334 11.3333H2.66732C1.93094 11.3333 1.33398 10.7364 1.33398 10V3.33333C1.33398 2.59695 1.93094 2 2.66732 2Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>

                            <?php elseif(strtolower($amen) == 'closet'): ?>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.7764 1.10156H3.22354C2.63733 1.10156 2.16211 1.57678 2.16211 2.16299V13.8387C2.16211 14.4249 2.63733 14.9001 3.22354 14.9001H12.7764C13.3626 14.9001 13.8378 14.4249 13.8378 13.8387V2.16299C13.8378 1.57678 13.3626 1.10156 12.7764 1.10156Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 1.10156V14.9001" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10.6543 7.4707V8.53213" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5.3457 7.4707V8.53213" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php elseif(strtolower($amen) == 'refrigerator'): ?>

                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.7141 1.10156H4.28408C3.69788 1.10156 3.22266 1.57678 3.22266 2.16299V12.7773C3.22266 13.3635 3.69788 13.8387 4.28408 13.8387H11.7141C12.3003 13.8387 12.7755 13.3635 12.7755 12.7773V2.16299C12.7755 1.57678 12.3003 1.10156 11.7141 1.10156Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M3.22266 6.93945H12.7755" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5.3457 3.75586V4.28657" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.81445 13.8379V14.8993" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.1836 13.8379V14.8993" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>

                            <?php elseif(strtolower($amen) == 'washing machine'): ?>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.7764 1.10156H3.22354C2.63733 1.10156 2.16211 1.57678 2.16211 2.16299V13.8387C2.16211 14.4249 2.63733 14.9001 3.22354 14.9001H12.7764C13.3626 14.9001 13.8378 14.4249 13.8378 13.8387V2.16299C13.8378 1.57678 13.3626 1.10156 12.7764 1.10156Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.141 10.1232H10.2488C9.46841 10.1232 8.69872 9.9415 8.00069 9.59249C7.30267 9.24348 6.53297 9.06177 5.75255 9.06177H4.86043M11.185 9.59249C11.185 11.3512 9.75932 12.7768 8.00069 12.7768C6.24206 12.7768 4.81641 11.3512 4.81641 9.59249C4.81641 9.22031 4.88025 8.86305 4.9976 8.53106C5.43473 7.29429 6.61423 6.4082 8.00069 6.4082C9.75932 6.4082 11.185 7.83386 11.185 9.59249Z" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M2.16211 4.28516H13.8378" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php elseif(strtolower($amen) == 'air conditioning'): ?>

                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.00065 8H2.66732C2.3137 8 1.97456 7.85952 1.72451 7.60948C1.47446 7.35943 1.33398 7.02029 1.33398 6.66667V3.33333C1.33398 2.97971 1.47446 2.64057 1.72451 2.39052C1.97456 2.14048 2.3137 2 2.66732 2H13.334C13.6876 2 14.0267 2.14048 14.2768 2.39052C14.5268 2.64057 14.6673 2.97971 14.6673 3.33333V6.66667C14.6673 7.02029 14.5268 7.35943 14.2768 7.60948C14.0267 7.85952 13.6876 8 13.334 8H12.0007M4.00065 5.33333H12.0007M12.2006 11.8C12.4827 12.0949 12.6468 12.4831 12.6617 12.8909C12.6767 13.2987 12.5415 13.6979 12.2818 14.0127C12.022 14.3274 11.6559 14.536 11.2526 14.5988C10.8494 14.6616 10.4371 14.5742 10.094 14.3533C9.87088 14.207 9.68566 14.0099 9.55355 13.7781C9.42143 13.5463 9.34618 13.2865 9.33398 13.02V8M4.40065 10.4C4.24312 10.5545 4.12638 10.7456 4.06089 10.9563C3.99539 11.1669 3.9832 11.3906 4.0254 11.6071C4.0676 11.8236 4.16287 12.0263 4.30268 12.197C4.44248 12.3677 4.62245 12.501 4.82645 12.585C5.03045 12.669 5.2521 12.701 5.47155 12.6783C5.69099 12.6556 5.90136 12.5787 6.0838 12.4547C6.26624 12.3306 6.41505 12.1633 6.51689 11.9675C6.61873 11.7718 6.67042 11.5539 6.66732 11.3333V8" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php elseif(strtolower($amen) == strtolower('Hot water')): ?>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_617_2758)">
                                <path d="M7.33398 5.33398C8.66732 3.33398 6.00065 3.33398 7.33398 1.33398M10.334 5.33398C11.6673 3.33398 9.00065 3.33398 10.334 1.33398M4.00065 6.66732H4.00732M4.00065 9.33398H4.00732M6.66732 10.6673V8.00065M9.33398 10.6673V8.00065M12.0007 10.6673V8.00065M13.334 4.00065C13.6876 4.00065 14.0267 4.14113 14.2768 4.39118C14.5268 4.64122 14.6673 4.98036 14.6673 5.33398V12.0007C14.6673 12.3543 14.5268 12.6934 14.2768 12.9435C14.0267 13.1935 13.6876 13.334 13.334 13.334H2.66732C2.3137 13.334 1.97456 13.1935 1.72451 12.9435C1.47446 12.6934 1.33398 12.3543 1.33398 12.0007V5.33398C1.33398 4.98036 1.47446 4.64122 1.72451 4.39118C1.97456 4.14113 2.3137 4.00065 2.66732 4.00065H4.66732M3.33398 13.334V14.6673M12.6673 13.334V14.6673" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_617_2758">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                                </svg>
                            <?php elseif(strtolower($amen) == strtolower('Kitchen')): ?>

                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 1.33398V6.00065C2 6.73398 2.6 7.33398 3.33333 7.33398H6C6.35362 7.33398 6.69276 7.19351 6.94281 6.94346C7.19286 6.69341 7.33333 6.35427 7.33333 6.00065V1.33398M4.66667 1.33398V14.6673M14 10.0007V1.33398C13.1159 1.33398 12.2681 1.68517 11.643 2.3103C11.0179 2.93542 10.6667 3.78326 10.6667 4.66732V8.66732C10.6667 9.40065 11.2667 10.0007 12 10.0007H14ZM14 10.0007V14.6673" stroke="#444242" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>

                            <?php endif; ?>
                            <span><?php echo $amen; ?></span>
                        </li>
                    <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    <div class="about-props">
        <h3>Contact</h3>
        <div class="contact-card">
            <div class="logo-holder"> 
                <img src="/schlepp/wp-content/themes/schlepp/assets/images/schlepp-logo.svg" alt="Schlepp logo">
            </div>
            <div class="contact-card-text">
                <p class="review flex-ac">

                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.45513 2.01146L8.93185 4.99275C8.96544 5.06842 9.01827 5.13396 9.08508 5.18285C9.15189 5.23173 9.23036 5.26226 9.31263 5.27137L12.5725 5.75432C12.667 5.76645 12.7559 5.80519 12.8291 5.86601C12.9023 5.92683 12.9567 6.00722 12.9859 6.09778C13.0152 6.18835 13.0179 6.28537 12.9941 6.37749C12.9703 6.46963 12.9207 6.55306 12.8511 6.61806L10.5014 8.94922C10.4415 9.00525 10.3965 9.07538 10.3705 9.15325C10.3445 9.23111 10.3385 9.31422 10.3528 9.39502L10.9193 12.6735C10.9358 12.7677 10.9254 12.8646 10.8894 12.9532C10.8535 13.0418 10.7934 13.1185 10.7159 13.1747C10.6386 13.2308 10.5469 13.2641 10.4515 13.2708C10.3561 13.2773 10.2608 13.2571 10.1763 13.2121L7.24152 11.6611C7.16638 11.6243 7.08376 11.6051 7.00005 11.6051C6.91633 11.6051 6.83373 11.6243 6.75857 11.6611L3.82372 13.2121C3.73929 13.2571 3.64395 13.2773 3.54856 13.2708C3.45317 13.2641 3.36155 13.2308 3.28414 13.1747C3.20672 13.1185 3.14661 13.0418 3.11065 12.9532C3.07469 12.8646 3.06432 12.7677 3.08072 12.6735L3.64726 9.35787C3.66162 9.27707 3.65554 9.19396 3.62959 9.1161C3.60364 9.03823 3.55863 8.9681 3.49866 8.91207L1.12106 6.61806C1.05072 6.55128 1.00125 6.46553 0.978651 6.37122C0.956049 6.27689 0.961283 6.17804 0.993718 6.08663C1.02615 5.99522 1.0844 5.91518 1.1614 5.8562C1.2384 5.79722 1.33085 5.76183 1.42755 5.75432L4.68746 5.27137C4.76975 5.26226 4.84821 5.23173 4.91502 5.18285C4.98183 5.13396 5.03466 5.06842 5.06825 4.99275L6.54496 2.01146C6.58517 1.92463 6.64939 1.85112 6.73003 1.7996C6.81066 1.74808 6.90436 1.7207 7.00005 1.7207C7.09574 1.7207 7.18944 1.74808 7.27007 1.7996C7.3507 1.85112 7.41492 1.92463 7.45513 2.01146Z" fill="#FFB803"/>
                    </svg>

                   <span> 4.5(10 reviews)</span>
                </p>
                <h4 class="contact-title">The Nook by Schlepp</h4>
                <p class="contact-address">123, Main street Mains, Lekki, Lagos</p>
                <div class="btn primary-btn"><a href="/get-in-touch">Contact</a></div>
            </div>
        </div>
        
   </div>
   <!-- <div class="about-props">
        <h3>Availabilities</h3>
        <div class="date-picker-holder" id="datepicker1">
        </div>
        <div id="datepicker"></div>
<p>Selected range: <span id="selected-range"></span></p>
   </div> -->
</div>