<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Accommodations</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url(); ?>" class="text-base-color">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Accommodations</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- <style>
    /* Map Widget */
    .map-widget {
        background-image: url('https://upload.wikimedia.org/wikipedia/commons/thumb/b/bd/Google_Maps_Logo_2020.svg/512px-Google_Maps_Logo_2020.svg.png');
        background-size: cover;
        height: 150px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border: 1px solid #ccc;
    }

    /* Hotel Card */
    .hotel-card {
        border: 1px solid #e7e7e7;
        border-radius: 12px;
        padding: 16px;
        background: #fff;
        margin-bottom: 16px;
        transition: box-shadow 0.2s;
    }

    .hotel-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .hotel-img-container {
        position: relative;
        height: 100%;
        min-height: 200px;
    }

    .hotel-img {
        width: 100%;
        height: 200px;
        /* Fixed height for consistency */
        object-fit: cover;
        border-radius: 8px;
    }

    .wishlist-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border-radius: 50%;
        padding: 5px 8px;
        cursor: pointer;
    }

    /* Typography & Badges */
    .hotel-title {
        color: #006ce4;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 0;
        text-decoration: none;
    }

    .hotel-title:hover {
        text-decoration: underline;
    }

    .star-rating i {
        color: #febb02;
        font-size: 12px;
    }

    .thumbs-up-badge {
        background-color: #febb02;
        color: #fff;
        padding: 2px 4px;
        border-radius: 2px;
        font-size: 10px;
        vertical-align: middle;
        display: inline-block;
    }

    .location-link {
        color: #006ce4;
        text-decoration: underline;
        font-size: 13px;
        font-weight: 600;
    }

    .review-box {
        background-color: #003580;
        color: white;
        font-weight: 700;
        border-radius: 5px 5px 5px 0;
        padding: 6px;
        min-width: 30px;
        text-align: center;
        font-size: 14px;
    }

    .price-strikethrough {
        color: #d4111e;
        text-decoration: line-through;
        font-size: 13px;
    }

    .price-final {
        color: #1a1a1a;
        font-size: 20px;
        font-weight: 700;
    }

    .btn-check-availability {
        background-color: #006ce4;
        color: white;
        font-weight: 500;
        padding: 8px 12px;
        border-radius: 4px;
        border: none;
        display: block;
        width: 100%;
        text-align: center;
        text-decoration: none;
    }

    .btn-check-availability:hover {
        background-color: #0057b8;
        color: white;
    }

    .room-desc {
        font-size: 12px;
        color: #333;
        margin-top: 5px;
        border-left: 2px solid #e7e7e7;
        padding-left: 8px;
    }

    .cancellation-green {
        color: #008234;
        font-weight: 700;
        font-size: 12px;
    }

    .taxes-text {
        color: #595959;
        font-size: 12px;
    }

    /* Helper for sidebar */
    .filter-box {
        background: #fff;
        border: 1px solid #e7e7e7;
        border-radius: 2px;
    }
</style>


<section class="py-5" style="background-color: #f5f5f5;">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 d-none d-lg-block">
                <div class="map-widget position-relative">
                    <button class="btn btn-primary btn-sm position-absolute">Show on map</button>
                </div>

                <div class="filter-box p-3 mb-3 shadow-sm">
                    <h6 class="fw-bold mb-3 text-dark">Filter by:</h6>
                    <hr>
                    <p class="fw-bold mb-2 small text-dark">Your budget (per night)</p>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="budget1">
                        <label class="form-check-label small" for="budget1">₹ 1,500 - ₹ 3,000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="budget2">
                        <label class="form-check-label small" for="budget2">₹ 3,000 - ₹ 6,000</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="budget3">
                        <label class="form-check-label small" for="budget3">₹ 6,000 +</label>
                    </div>

                    <hr>
                    <p class="fw-bold mb-2 small text-dark">Popular filters</p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="pop1">
                        <label class="form-check-label small" for="pop1">Breakfast included</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="pop2">
                        <label class="form-check-label small" for="pop2">Free cancellation</label>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">

                <h4 class="mb-3 fw-bold text-dark">Ooty: <?= count($accommodations); ?> properties found</h4>

                <div class="d-flex justify-content-between align-items-center mb-3 border rounded p-2 bg-white">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-dark border-secondary">
                        Sort by: Top Picks <i class="fa fa-chevron-down ms-1"></i>
                    </button>
                </div>

                <?php if (!empty($accommodations)): ?>
                    <?php foreach ($accommodations as $hotel): ?>
                        <div class="hotel-card">
                            <div class="row g-0">

                                <div class="col-md-4">
                                    <div class="hotel-img-container">
                                        <?php
                                        $img_path = (!empty($hotel->image)) ? base_url('uploads/accommodation/' . $hotel->image) : 'https://placehold.co/300x250';
                                        ?>
                                        <img src="<?= $img_path; ?>" class="hotel-img" alt="<?= $hotel->name; ?>">
                                        <span class="wishlist-icon shadow-sm"><i class="fa-regular fa-heart text-muted"></i></span>
                                    </div>
                                </div>

                                <div class="col-md-8 ps-md-3 pt-3 pt-md-0">
                                    <div class="row h-100">

                                        <div class="col-md-8">
                                            <div class="d-flex align-items-start">
                                                <h5 class="hotel-title me-2"><?= $hotel->name; ?></h5>

                                                <div class="star-rating pt-1">
                                                    <?php for ($i = 0; $i < $hotel->star_rating; $i++): ?>
                                                        <i class="fa fa-star"></i>
                                                    <?php endfor; ?>
                                                    <?php if ($hotel->is_genius): ?>
                                                        <span class="thumbs-up-badge ms-1" title="Genius Property"><i class="fa fa-thumbs-up"></i></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <span class="location-link">Ooty</span>
                                                <span class="text-muted small">
                                                    <a href="#" class="text-decoration-underline text-primary">Show on map</a> • <?= $hotel->distance_text; ?>
                                                </span>
                                            </div>

                                            <div class="room-desc ps-0 border-0 mt-3">
                                                <p class="fw-bold mb-0 text-dark" style="font-size: 13px;"><?= $hotel->room_type; ?></p>
                                                <p class="text-muted mb-1" style="font-size: 12px;"><?= $hotel->bed_info; ?></p>

                                                <?php if ($hotel->breakfast_included): ?>
                                                    <p class="cancellation-green mb-0">
                                                        <i class="fa fa-check"></i> Breakfast included
                                                    </p>
                                                <?php endif; ?>

                                                <?php if ($hotel->cancellation_policy): ?>
                                                    <p class="cancellation-green mb-0">
                                                        <i class="fa fa-check"></i> <?= $hotel->cancellation_policy; ?>
                                                    </p>
                                                <?php endif; ?>

                                                <p class="text-danger small fw-bold mb-0">Only 2 rooms left at this price on our site</p>
                                            </div>
                                        </div>

                                        <div class="col-md-4 d-flex flex-column justify-content-between align-items-end text-end">

                                            <div class="d-flex align-items-center mb-4">
                                                <div class="me-2">
                                                    <div class="fw-bold text-dark" style="font-size: 14px;"><?= $hotel->review_verdict; ?></div>
                                                    <div class="text-muted" style="font-size: 11px;"><?= $hotel->review_count; ?> reviews</div>
                                                </div>
                                                <div class="review-box"><?= $hotel->review_score; ?></div>
                                            </div>

                                            <div class="mt-auto w-100">
                                                <div class="text-muted small mb-1">1 night, <?= $hotel->max_adults; ?> adults</div>

                                                <?php if ($hotel->original_price > $hotel->selling_price): ?>
                                                    <div class="price-strikethrough">₹ <?= number_format($hotel->original_price); ?></div>
                                                <?php endif; ?>

                                                <div class="price-final">₹ <?= number_format($hotel->selling_price); ?></div>
                                                <div class="taxes-text mb-3">+ ₹ <?= number_format($hotel->taxes); ?> taxes and fees</div>

                                                <a href="#" class="btn-check-availability">
                                                    See availability <i class="fa fa-chevron-right small ms-1"></i>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        No accommodations found in Ooty at the moment.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section> -->

<section class="pt-70px pb-70px sm-p-10px position-relative">
    <div class="container">
        <div class="col-12 col-md-3">
            <div class="border rounded p-3">
                <h5 class="fs-16 fw-700 text-dark mb-10px border-bottom pb-2">Filter by:</h5>
                <div class="mb-4">
                    <h6 class="fs-14 fw-700 text-dark mb-20px">Your budget (per night)</h6>
                    <p class="mb-1">₹ 1,500 – ₹ 20,000+</p>
                    <div class="bg-light rounded" style="height: 80px; position: relative;">
                        <div class="position-absolute bottom-0 start-0 translate-middle bg-primary rounded-circle" style="width:18px;height:18px;"></div>
                        <div class="position-absolute bottom-0 end-0 translate-middle bg-primary rounded-circle" style="width:18px;height:18px;"></div>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="fs-14 fw-700 text-dark mb-0">Popular filters</h6>
                    <div class="form-check align-items-center mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Hotels</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(33)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Breakfast included</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(34)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Free cancellation</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(50)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-1">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">
                                    Very Good: 8+
                                </label>
                                <span>36</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">
                                    Hotel or similar
                                </label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(74)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Parking</label>
                                <span>89</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">No prepayment</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(75)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Private bathroom</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(87)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="fs-14 fw-700 text-dark mb-0">Bed preference</h6>
                    <div class="form-check align-items-center mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Twin beds</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(17)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Double bed</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(13)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="fs-14 fw-700 text-dark mb-0">Distance from center</h6>
                    <div class="form-check align-items-center mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Less than 1 km</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(1)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Less than 3 km</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(5)</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <div class="row">
                            <div class="col-1">
                                <input class="form-check-input" type="checkbox" />
                            </div>
                            <div class="col-7 p-0">
                                <label class="form-check-label text-start fs-14">Less than 5 km</label>
                            </div>
                            <div class="col-3">
                                <span class="fs-14 text-red">(12)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>