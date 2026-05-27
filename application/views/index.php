<section class="p-0 full-screen md-h-700px bg-dark-gray sm-h-600px ipad-top-space-margin cover-background" data-parallax-background-ratio="0.8" style="background-image: url('https://www.tamilnadutourism.tn.gov.in/img/pages/large-desktop/ooty-1655457424_bca80f81e8391ebdaaca.webp')">
    <div class="container h-100">
        <div class="row align-items-center h-100 justify-content-center">
            <div class="col-12 position-relative text-center">
                <div class="w-700px h-700px sm-w-350px sm-h-350px mx-auto position-relative d-flex justify-content-center align-items-center">
                    <div>
                        <p class="text-black alt-font fs-26 xs-fs-17 xs-lh-26 ls-1px text-uppercase mb-25px sm-mb-15px mt-10px">
                            Explore the soul of the Western Ghats
                        </p>
                        <div class="alt-font fs-110 lh-100 xs-fs-80 xs-lh-70 mb-30px xs-mb-15px fancy-text-style-4">
                            <span class="text-white">
                                Timeless Hills
                            </span>
                        </div>
                        <div class="alt-font fs-110 lh-100 xs-fs-80 xs-lh-70 mb-30px xs-mb-15px fancy-text-style-4">
                            <span data-fancy-text='{ "effect": "rotate", "string": ["eco adventures", "sunrise points", "lush tea estates"] }' class="text-white ls-minus-2px"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-70px pb-70px sm-p-10px position-relative">
    <div class="container">
        <div class="row align-items-center xs-mb-20">
            <div class="col-lg-6 position-relative" data-anime='{ "el": "childs", "opacity": [0, 1], "rotateY": [-90, 0], "rotateZ": [-10, 0], "translateY": [80, 0], "translateZ": [50, 0], "staggervalue": 200, "duration": 800, "delay": 200, "easing": "easeOutCirc" }'>
                <span class="fs-18 fw-500 mb-20px text-base-color d-block">Our Journey Through the Blue Mountains</span>
                <h2 class="fs-50 fw-600 mb-20px alt-font text-dark-gray lh-60">Preserving the Pride of the Western Ghats</h2>
                <p class="fs-18 fw-400 mb-20px text-dark-gray mb-15px w-80 xl-w-100 lh-30">
                    Welcome to Nilgiris — a pristine jewel of the Western Ghats, where nature unfolds in its purest form. Managed with care by the Tamil Nadu Forest Department, the Nilgiris stands as a testament to the harmonious coexistence of ecological richness, cultural heritage, and sustainable stewardship.
                </p>
                <p class="fs-18 fw-400 mb-20px text-dark-gray mb-15px w-80 xl-w-100 lh-30">
                    From emerald tea plantations and ancient shola forests to cascading waterfalls and vibrant tribal communities, every element of the Nilgiris tells a story of timeless beauty and resilience. As custodians of this magnificent biosphere, we invite you to explore, appreciate, and support our efforts in conserving this living legacy — for generations to come.
                </p>
            </div>
            <div class="col-lg-6 position-relative">
                <div class="w-75 overflow-hidden position-relative xs-w-80 border-radius-4px float-end" data-anime='{ "effect": "slide", "color": "#98C76C", "direction":"rl", "easing": "easeOutQuad", "duration": 600, "delay":400}'>
                    <img class="w-100" src="<?= base_url(); ?>assets/images/home/about-1.png" alt="">
                </div>
                <div class="position-absolute left-minus-70px md-left-15px bottom-minus-50px w-55 overflow-hidden" data-bottom-top="transform: translateY(50px)" data-top-bottom="transform: translateY(-50px)" data-anime='{ "effect": "slide", "color": "#ffffff", "direction":"lr", "easing": "easeOutQuad", "duration": 600, "delay":500}'>
                    <img class="w-100 border-radius-4px" src="<?= base_url(); ?>assets/images/home/about-2.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-70px pb-70px sm-p-10px position-relative contain-background" style="background-image: url(assets/images/section-bg.png);">
    <div class="container">
        <div class="row justify-content-center mb-4 xs-mb-20px">
            <div class="col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <h2 class="fs-50 fw-600 mb-15px alt-font text-base-color">Our Accommodations</h2>
                <p class="fs-20 fw-400 mb-15px text-black">
                    Discover serene stays nestled in nature - from cozy cottages to elegant villas.
                    Each space is designed for comfort, charm, and unforgettable moments in the Nilgiris.
                </p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center sm-mb-35px" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <?php if (!empty($resorts)): ?>
                <?php foreach ($resorts as $resort): ?>
                    <div class="col mb-2 md-mb-30px">
                        <div class="services-box-style-03 border-radius-10px border overflow-hidden bg-white p-15px box-shadow-quadruple-large box-shadow-quadruple-large-hover">
                            <div class="position-relative">
                                <img src="<?php echo html_escape($resort->image_url); ?>" alt="<?php echo html_escape($resort->name); ?>" class="border-radius-10px w-100">
                                <p class="btn btn-small btn-rounded btn-white text-dark-gray btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 ls-0px fw-700 position-absolute right-25px top-25px" style="text-transform: none">
                                    From ₹<?php echo number_format($resort->price_from, 0); ?>
                                </p>
                                <?php if ($resort->epass_assistance): ?>
                                    <p class="btn btn-small btn-rounded btn-white text-dark-gray btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 ls-0px fw-700 position-absolute left-25px top-25px d-flex align-items-center" style="text-transform: none">
                                        <span style="font-size: 1.2em; line-height: 1; margin-right: 5px;">&raquo;</span> e-Pass Assistance
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="position-relative">
                                <p class="d-inline-block fs-18 fw-600 text-dark-gray text-dark-gray-hover mt-5px mb-0 lh-20px"
                                    style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 95%;">
                                    <?php echo html_escape($resort->name); ?>
                                </p>
                                <div class="gray location fs-15">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo html_escape($resort->location); ?>
                                </div>
                                <div class="property-info-box d-flex justify-content-between align-items-center mt-3 fs-15">
                                    <div class="property-info-item me-4">
                                        <i class="fas fa-bed"></i>
                                        <span data-count="<?php echo html_escape($resort->rooms); ?>"><strong>Rooms:</strong> <?php echo html_escape($resort->rooms); ?></span>
                                    </div>

                                    <div class="property-info-item">
                                        <i class="fas fa-user-friends"></i>
                                        <span data-count="<?php echo html_escape($resort->guests); ?>"><strong>Guests:</strong> <?php echo html_escape($resort->guests); ?></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-3 fs-13 justify-content-center">
                                    <?php
                                    $amenities_array = explode(',', $resort->amenities);
                                    $displayed_amenities = 0;
                                    foreach ($amenities_array as $amenity) {
                                        $amenity = trim($amenity);
                                        if ($displayed_amenities < 4) { // Display up to 4 icons directly
                                            $icon_class = '';
                                            switch ($amenity) {
                                                case 'fire':
                                                    $icon_class = 'fas fa-fire';
                                                    break;
                                                case 'coffee':
                                                    $icon_class = 'fas fa-coffee';
                                                    break;
                                                case 'utensils':
                                                    $icon_class = 'fas fa-utensils';
                                                    break;
                                                case 'heart':
                                                    $icon_class = 'fas fa-heart';
                                                    break;
                                                case 'wifi':
                                                    $icon_class = 'fas fa-wifi';
                                                    break;
                                                case 'parking':
                                                    $icon_class = 'fas fa-parking';
                                                    break;
                                                // Add more cases for other amenities you might have
                                                default:
                                                    $icon_class = ''; // No icon if not matched
                                                    break;
                                            }
                                            if (!empty($icon_class)) {
                                                echo '<div class="icon-circle border rounded-circle d-flex align-items-center justify-content-center me-2 base-color-' . html_escape($amenity) . '" style="width: 40px; height: 40px;">';
                                                echo '<i class="' . html_escape($icon_class) . '" style="font-size: 1.2em; color: var(--base-color-' . html_escape($amenity) . ');"></i>';
                                                echo '</div>';
                                                $displayed_amenities++;
                                            }
                                        }
                                    }
                                    // If more than 4 amenities, you could add a "+X more" text here if desired
                                    if (count($amenities_array) > $displayed_amenities && $displayed_amenities > 0) {
                                        echo '<span class="ms-1">+' . (count($amenities_array) - $displayed_amenities) . ' more</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-white">
                    <p>No accommodations found at the moment. Please check back later!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="row justify-content-center">
            <a href="<?= base_url() ?>stay" class="btn btn-medium btn-rounded btn-base-color btn-hover-animation-switch text-center">
                <span>
                    <span class="btn-text">View all Resort</span>
                    <span class="btn-icon"><i class="fa-solid fa-bed"></i></span>
                    <span class="btn-icon"><i class="fa-solid fa-bed"></i></span>
                </span>
            </a>
        </div>
    </div>
</section>

<section class="pt-70px pb-70px sm-p-10px position-relative">
    <div class="container">
        <div class="row justify-content-center mb-4 xs-mb-20px">
            <div class="col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <h2 class="fs-50 fw-600 mb-15px alt-font text-base-color">Our Accommodations</h2>
                <p class="fs-20 fw-400 mb-15px text-black">
                    Discover serene stays nestled in nature - from cozy cottages to elegant villas.
                    Each space is designed for comfort, charm, and unforgettable moments in the Nilgiris.
                </p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row row-cols-2 row-cols-xl-6 row-cols-lg-3 row-cols-md-3 row-cols-sm-3 align-items-center" data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col categories-style-01 text-center border-end xs-border-end-0 border-color-extra-medium-gray">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/hillstation.png" class="w-65px mx-auto" alt="Hill Stations" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Hill Stations</p>
                </div>
            </div>

            <div class="col categories-style-01 text-center border-end xs-border-end-0 border-color-extra-medium-gray">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/teaestate.png" class="w-65px mx-auto" alt="Tea Estates" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Tea Estates</p>
                </div>
            </div>

            <div class="col categories-style-01 text-center border-end xs-border-end-0 border-color-extra-medium-gray">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/wildlife.png" class="w-65px mx-auto" alt="Wildlife" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Wildlife</p>
                </div>
            </div>

            <div class="col categories-style-01 text-center border-end xs-border-end-0 border-color-extra-medium-gray">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/lakhsfalls.png" class="w-65px mx-auto" alt="Lakes & Waterfalls" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Lakes & Falls</p>
                </div>
            </div>

            <div class="col categories-style-01 text-center border-end xs-border-end-0 border-color-extra-medium-gray">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/garden.png" class="w-65px mx-auto" alt="Botanical Gardens" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Gardens</p>
                </div>
            </div>

            <div class="col categories-style-01 text-center xs-border-end-0">
                <div class="categories-box xs-border xs-border-color-extra-medium-gray mb-20px border-radius-20px sm-p-10px">
                    <div class="icon-box position-relative mb-10px">
                        <img src="assets/images/icons/adventure.png" class="w-65px mx-auto" alt="Adventure Activities" />
                    </div>
                    <p class="alt-font fs-20 fw-600 text-base-color mb-0">Adventure</p>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="pt-70px pb-70px sm-p-10px position-relative contain-background" style="background-image: url(assets/images/section-bg.png);">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <h2 class="fs-60 fw-600 mb-15px alt-font text-base-color">Forest Fresh & Locally Made</h2>
                <p class="fs-20 fw-400 mb-15px text-black">
                    Experience the essence of the Nilgiris with our handpicked local products.
                    From aromatic teas to natural crafts, each item reflects the region’s rich heritage.
                </p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row product-container">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-6 col-lg-4 product-item mb-30px">
                        <div class="shop-box bg-white border-radius-10px box-shadow-quadruple-large box-shadow-quadruple-large-hover overflow-hidden">
                            <div class="shop-image">
                                <img src="<?php echo base_url($product->image); ?>" alt="<?php echo html_escape($product->name); ?>" class="border-bottom" alt="">
                                <?php if ($product->status === 'sale'): ?>
                                    <span class="lable new">New</span>
                                <?php endif; ?>
                                <div class="shop-overlay bg-gradient-gray-light-dark-transparent"></div>
                            </div>
                            <div class="shop-footer text-center pt-20px pb-20px">
                                <p class="text-dark-gray fs-19 fw-500 mb-10px"><?php echo html_escape($product->name); ?></p>
                                <div class="price lh-22 fs-20 mb-10px fw-600 text-base-color">
                                    <?php if ($product->old_price > 0 && $product->old_price > $product->current_price): ?>
                                        <del>₹ <?php echo number_format($product->old_price, 2); ?></del>
                                    <?php endif; ?>
                                    ₹ <?php echo number_format($product->current_price, 2); ?>
                                </div>
                                <div class="product-rating mb-10px">
                                    <?php
                                    $full_stars = floor($product->rating);
                                    $half_star = ($product->rating - $full_stars) >= 0.5 ? true : false;
                                    for ($i = 0; $i < 5; $i++) {
                                        if ($i < $full_stars) {
                                            echo '<i class="bi bi-star-fill active"></i>';
                                        } elseif ($half_star && $i === $full_stars) {
                                            echo '<i class="bi bi-star-half active"></i>';
                                        } else {
                                            echo '<i class="bi bi-star"></i>'; // Empty star for remaining
                                        }
                                    }
                                    ?>
                                    <span>(<?php echo (int)$product->reviews_count; ?>)</span>
                                </div>
                                <div class="shop-buttons-wrap">
                                    <a href="javascript:void(0)" class="btn btn-medium btn-rounded btn-base-color btn-hover-animation-switch text-center">
                                        <span>
                                            <span class="btn-text">Buy Now</span>
                                            <span class="btn-icon"><i class="feather icon-feather-shopping-bag"></i></span>
                                            <span class="btn-icon"><i class="feather icon-feather-shopping-bag"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No products found at the moment. Please check back later!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="row justify-content-center">
            <a href="javascript:void(0)" class="btn btn-medium btn-rounded btn-base-color btn-hover-animation-switch text-center">
                <span>
                    <span class="btn-text">View all Products</span>
                    <span class="btn-icon"><i class="feather icon-feather-shopping-bag"></i></span>
                    <span class="btn-icon"><i class="feather icon-feather-shopping-bag"></i></span>
                </span>
            </a>
        </div>
    </div>
</section>

<section class="p-0 background-position-left-top overflow-hidden" style="background-image: url('https://craftohtml.themezaa.com/images/demo-pizza-parlor-home-bg-03.jpg')">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 pt-50px pb-50px sm-pb-0 text-center text-md-start">
                <div class="align-items-center d-block d-md-flex">
                    <span class="fs-16 text-very-light-gray text-uppercase alt-font fw-700">Testimonials</span>
                </div>
                <h3 class="alt-font text-white text-uppercase fw-700 mb-15px md-fs-40">Our happy traveller.</h3>
            </div>
            <div class="col-md-9 position-relative xs-pb-35px">
                <div class="outside-box-right-15 sm-me-0">
                    <div class="swiper base-color" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 0, "loop": true, "autoplay": { "delay": 2000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "1200": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                        <div class="swiper-wrapper text-center text-md-start">
                            <?php if (!empty($testimonials)): ?>
                                <?php foreach ($testimonials as $testimonial): ?>
                                    <div class="swiper-slide">
                                        <div class="col review-style-06 border-start sm-border-start-0 border-color-transparent-white-light">
                                            <div class="d-flex justify-content-center h-100 flex-column p-50px xl-p-30px xs-p-20px last-paragraph-no-margin">
                                                <div class="mb-10px">
                                                    <div class="d-inline-block align-middle last-paragraph-no-margin">
                                                        <div class="text-very-light-gray fw-800 fs-20"><?php echo html_escape($testimonial->reviewer_name); ?></div>
                                                    </div>
                                                    <div class="border-radius-30px bg-yellow ps-15px pe-15px fs-14 fw-700 text-dark-gray d-inline-block align-middle ms-10px">
                                                        <?php
                                                        $full_stars = floor($testimonial->rating);
                                                        $half_star = ($testimonial->rating - $full_stars) >= 0.5;
                                                        for ($i = 0; $i < 5; $i++) {
                                                            if ($i < $full_stars) {
                                                                echo '<i class="bi bi-star-fill"></i>';
                                                            } elseif ($half_star && $i === $full_stars) {
                                                                echo '<i class="bi bi-star-half"></i>';
                                                            } else {
                                                                echo '<i class="bi bi-star"></i>'; // Empty star
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                                <p class="text-white fs-16">
                                                    <?php
                                                    // Replace placeholders for bold/underline if specific phrases are used
                                                    $review_text = html_escape($testimonial->review_text);
                                                    $review_text = str_replace('<span class="text-decoration-line-bottom fw-600">amazing trip</span>', 'amazing trip', $review_text); // Example of stripping old spans
                                                    $review_text = str_replace('<span class="text-decoration-line-bottom fw-600">incredible time</span>', 'incredible time', $review_text); // Example of stripping old spans

                                                    // If you want to dynamically highlight words, you need a more robust approach
                                                    // For now, we'll just output the raw text from the DB
                                                    echo $review_text;
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="swiper-slide">
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <p>No testimonials found at the moment.</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="pt-70px pb-70px sm-p-10px overflow-hidden position-relative contain-background" style="background-image: url(assets/images/section-bg.png);">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-10 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <h2 class="fs-60 fw-600 mb-15px alt-font text-base-color">Through the Lens of Nature</h2>
                <p class="fs-20 fw-400 mb-15px text-black">
                    Explore breathtaking views, serene landscapes, and the rich heritage of Nilgiris.
                    Each frame captures the essence of this pristine mountain haven.
                </p>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="absolute-middle-left w-100 h-2px bg-base-color d-none d-sm-block"></div>
        <div class="row align-items-center">
            <div class="col-12 position-relative" data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="outside-box-right-30" data-anime='{ "translateX": [50, 0], "opacity": [1,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="swiper magic-cursor" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 45, "loop": false, "pagination": { "el": ".slider-four-slide-pagination-1", "clickable": true, "dynamicBullets": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 4 }, "768": { "slidesPerView": 3 }, "320": { "slidesPerView": 2 } }, "effect": "slide" }'>
                        <div class="swiper-wrapper align-items-center">
                            <?php if (!empty($gallery_items)): ?>
                                <?php foreach ($gallery_items as $item): ?>
                                    <div class="swiper-slide">
                                        <img src="<?= $item->image_url; ?>" class="border-radius-6px" alt="<?php echo html_escape($item->alt_text); ?>" />
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="col-12 text-center">
                                    <p>No gallery items found at the moment.</p>
                                </li>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>