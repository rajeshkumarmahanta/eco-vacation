<?php
$price = $post['price'];
$percent = $post['offer_percent'];

$discountAmount = ($price * $percent) / 100; // % of price
$finalPrice = $price - $discountAmount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("include/seo.php"); ?>
    <?php include("include/stylesheet.php"); ?>
</head>

<body class="has-navbar-mobile">

<?php include("include/header.php"); ?>

<!-- **************** MAIN CONTENT START **************** -->
<main>

	<!-- =======================
Main Banner END -->
<section class="py-3 py-sm-0">
	<div class="container">
		<!-- Offcanvas button for search -->
		<button class="btn btn-primary d-sm-none w-100 mb-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditsearch" aria-controls="offcanvasEditsearch"><i class="bi bi-pencil-square me-2"></i>Edit Search</button>

		<!-- Search with offcanvas START -->
		<div class="offcanvas-sm offcanvas-top" tabindex="-1" id="offcanvasEditsearch" aria-labelledby="offcanvasEditsearchLabel">
			<div class="offcanvas-header">
				<h5 class="offcanvas-title" id="offcanvasEditsearchLabel">Edit search</h5>
				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasEditsearch" aria-label="Close"></button>
			</div>
			<div class="offcanvas-body p-2">
				<div class="bg-light p-4 rounded w-100">
					<form class="bg-mode shadow rounded-3 position-relative p-4 pe-md-5 pb-5 pb-md-4 mb-4" method="GET" action="<?=SITE_URL."properties"; ?>" id="searchForm">
			<div class="row g-4 align-items-center">
				<!-- Location -->
				<div class="col-lg-4">
					<div class="form-control-border form-control-transparent form-fs-md d-flex">
						<!-- Icon -->
						<i class="bi bi-geo-alt fs-3 me-2 mt-2"></i>
						<!-- Select input -->
						<div class="flex-grow-1">
							<label class="form-label">Location</label>
							<select class="form-select js-choice" name="location" data-search-enabled="true">
								<?php
								$locations = $db->cities()->order('city ASC');
								if (count($locations) > 0) {
									foreach ($locations as $location) { ?>
										<option value="<?= $location['city']; ?>"><?= $location['city']; ?></option>
									<?php
									}
								} else { ?>
									<option value="" disabled>No cities available</option>
								<?php
								}
								?>
							</select>
						</div>
					</div>
				</div>
				<!-- Check in -->
				<div class="col-lg-4">
					<div class="d-flex">
						<!-- Icon -->
						<i class="bi bi-calendar fs-3 me-2 mt-2"></i>
						<!-- Date input -->
						<div class="form-control-border form-control-transparent form-fs-md">
							<label class="form-label">Check in - out</label>
							<!-- <input type="text" class="form-control flatpickr" data-mode="range" data-date-format="j-n-Y" placeholder="Select date" id="checkinout" value="</?= $_GET['checkinout'] ?? ''; ?>" name="checkinout"> -->
							<input type="text"
								class="form-control flatpickr"
								data-mode="range"
								data-date-format="j-n-Y"
								placeholder="Select date"
								id="checkinout"
								name="checkinout">

						</div>
					</div>
				</div>

				<!-- Guest -->
				<div class="col-lg-4">
					<div class="form-control-border form-control-transparent form-fs-md d-flex">
						<!-- Icon -->
						<i class="bi bi-person fs-3 me-2 mt-2"></i>
						<!-- Dropdown input -->
						<div class="w-100">
							<label class="form-label">Guests</label>
							<div class="guest-selector">
								<div class="position-relative">

									<!-- TOTAL GUEST -->
									<div class="input-trigger" id="guestTrigger">
										<input 
											type="text" 
											class="form-control" 
											readonly 
											name="total_guest" 
											id="summaryText"
											value="<?= $_GET['total_guest'] ?? '1 Guest'; ?>"
											style="height: 54px; margin-top: -1.2rem;">
                                            </div>

                                            <!-- DROPDOWN PANEL -->
                                            <div class="dropdown-panel" id="dropdownPanel">

                                                <!-- ADULTS -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Adults</h6>
                                                        <small>+13 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="adultsDecrement" type="button">−</button>
                                                        <input class="counter-display" id="adultsCount" name="adult" type="text"
                                                            value="<?= $_GET['adult'] ?? 1; ?>" readonly>
                                                        <button class="counter-btn" id="adultsIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                                <!-- CHILDREN -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Children</h6>
                                                        <small>From 2 to 12 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="childrenDecrement" type="button">−</button>
                                                        <input class="counter-display" id="childrenCount" name="children" type="text"
                                                            value="<?= $_GET['children'] ?? 0; ?>" readonly>
                                                        <button class="counter-btn" id="childrenIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                                <!-- BABIES -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Babies</h6>
                                                        <small>-2 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="babiesDecrement" type="button">−</button>
                                                        <input class="counter-display" id="babiesCount" name="baby" type="text"
                                                            value="<?= $_GET['baby'] ?? 0; ?>" readonly>
                                                        <button class="counter-btn" id="babiesIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Button -->
                    <div class="btn-position-md-middle">
                        <button type="submit" class="icon-lg btn btn-round btn-primary mb-0" name="search_btn"><i class="bi bi-search fa-fw"></i></button>
                    </div>
                </form>
				</div>
			</div>
		</div>
		<!-- Search with offcanvas END -->
	</div>
</section>

		<!-- =======================
Title and Tabs START -->
<!-- =======================
Main Title START -->
<section class="py-0 pt-sm-5">
	<div class="container position-relative">
		<!-- Title and button START -->
		<div class="row mb-3">
			<div class="col-12">
				<!-- Meta -->
				<div class="d-lg-flex justify-content-lg-between mb-1">
					<!-- Title -->
					<div class="mb-2 mb-lg-0">
						<h1 class="fs-2"><?= !empty($post['name']) ? $post['name'] : $post['title']; ?></h1>
						<!-- Location -->
						<p class="fw-bold mb-0"><i class="bi bi-geo-alt me-2"></i> <?= $post['address'].",".$post['city'].",".$post['country'];?>
						</p>
					</div>

				</div>
			</div>
		</div>
		<!-- Title and button END -->
	</div>
</section>
<!-- =======================
Main Title END -->

<!-- =======================
Image gallery START -->
<section class="card-grid pt-0 property-gallery">
	<div class="container py-4">

    <!-- Main Image -->
    <div class="main-gallery mb-4">
        <?php 
        if(!empty($post['featured_image'])){?>
        <a href="<?= IMAGE_URL.$post['featured_image']; ?>" class="glightbox" data-gallery="travel-gallery">
            <img id="mainImage" src="<?= IMAGE_URL.$post['featured_image']; ?>" alt="Main">
        </a>
        <?php
        }
        ?>
    </div>

    <!-- Thumbnail Slider -->
    <div class="thumb-slider" id="thumbSlider">
         <?php 
        if(!empty($post['featured_image'])){?>
        <div>
            <img data-full="<?= IMAGE_URL.$post['featured_image']; ?>" src="<?= IMAGE_URL.$post['featured_image']; ?>">
        </div>
        <?php
        }
        ?>
         <?php
        if(!empty($post['slider'])){
        $slider_images = json_decode($post['slider']);
        foreach($slider_images as $slider){?>
         <div>
            <img data-full="<?= IMAGE_URL.$slider; ?>" src="<?= IMAGE_URL.$slider; ?>">
        </div>
        <?php
            }
        }
        ?>
    </div>
</div>

</section>
<!-- =======================
Image gallery END -->

<!-- =======================
About hotel START -->
<section class="pt-0">
	<div class="container" data-sticky-container>

		<div class="row g-4 g-xl-5">
			<!-- Content START -->
			<div class="col-xl-7 order-1">
				<div class="vstack gap-3">

					<!-- About hotel START -->
					<div class="card bg-transparent">
						<!-- Card header -->
						<div class="card-header border-bottom bg-transparent px-0 pt-0">
							<h3 class="mb-0">About This Property</h3>
						</div>

						<!-- Card body START -->
						<div class="card-body pt-4 p-0">
							

							<p class="mb-3">
								<?php 
								if($post['short_description']){
									echo $post['short_description'];
								}
								?>
							</p>
							
							<div class="collapse" id="collapseContent">
								<?php 
								if($post['content']){
									echo $post['content'];
								}
								?>
							</div>
							<a class="p-0 mb-4 mt-2 btn-more d-flex align-items-center collapsed" data-bs-toggle="collapse" href="#collapseContent" role="button" aria-expanded="false" aria-controls="collapseContent">
								See <span class="see-more ms-1">more</span><span class="see-less ms-1">less</span><i class="fa-solid fa-angle-down ms-2"></i>
							</a>

						</div>
						<!-- Card body END -->
					</div>
					<!-- About hotel START -->

					<!-- Amenities START -->
					<div class="card bg-transparent">
						<!-- Card header -->
						<div class="card-header border-bottom bg-transparent px-0 pt-0">
							<h3 class="card-title mb-0">Property Details</h3>
						</div>

						<!-- Card body START -->
						<div class="card-body pt-4 p-0">
							<div class="row g-4">
								<!-- Activities -->
								<div class="col-sm-6">
									<!-- List -->
									<ul class="list-group list-group-borderless mt-2 mb-0">
										<?php
										if(!empty($post['property_type'])){?>
										<li class="list-group-item pb-0">
											<i class="fa-solid fa-check-circle text-success me-2"></i>Property Type : <?= $post['property_type']; ?>
										</li>
										<?php
										}
										?>
										<?php
										if(!empty($post['bedrooms'])){?>
										<li class="list-group-item pb-0">
											<i class="fa-solid fa-check-circle text-success me-2"></i>Number of Bedrooms : <?= $post['bedrooms']; ?>
										</li>
										<?php
										}
										?>
										<?php
										if(!empty($post['bathrooms'])){?>
										<li class="list-group-item pb-0">
											<i class="fa-solid fa-check-circle text-success me-2"></i>Number of Bathrooms : <?= $post['bathrooms']; ?>
										</li>
										<?php
										}
										?>
										<?php
										if(!empty($post['area'])){?>
										<li class="list-group-item pb-0">
											<i class="fa-solid fa-check-circle text-success me-2"></i>Area : <?= $post['area']; ?>
										</li>
										<?php
										}
										?>
									
									</ul>
								</div>
	
							</div>
						</div>
						<!-- Card body END -->
					</div>
					<!-- Amenities END -->
				</div>	
			</div>
			<!-- Content END -->

			<!-- Right side content START -->
			<aside class="col-xl-5 order-xl-2">
				<div data-sticky data-margin-top="100" data-sticky-for="1199">
					<!-- Book now START -->
					<div class="card card-body border">
						
						<!-- Title -->
						<div class="d-sm-flex justify-content-sm-between align-items-center mb-3">
							<div>
								<span>Price start at</span>
								<h4 class="card-title mb-0 currency">
								<span class=""><?= CURRENCY; ?></span>
								<span class=""><?= $finalPrice; ?></span></h4>
							</div>
						</div>		

						<!-- Rating -->
					<?php
					$rating = floatval($post['rating']); 

					$fullStars  = floor($rating);
					$halfStar   = ($rating - $fullStars) >= 0.5 ? 1 : 0;
					$emptyStars = 5 - ($fullStars + $halfStar);
					?>

					<ul class="list-inline mb-2">
						<li class="list-inline-item me-1 h6 fw-light mb-0">
							<i class="bi bi-arrow-right me-2"></i><?= $rating ?>
						</li>

						<!-- Full Stars -->
						<?php for ($i = 0; $i < $fullStars; $i++): ?>
							<li class="list-inline-item me-0 small">
								<i class="fa-solid fa-star text-warning"></i>
							</li>
						<?php endfor; ?>

						<!-- Half Star -->
						<?php if ($halfStar): ?>
							<li class="list-inline-item me-0 small">
								<i class="fa-solid fa-star-half-alt text-warning"></i>
							</li>
						<?php endif; ?>

						<!-- Empty Stars -->
						<?php for ($i = 0; $i < $emptyStars; $i++): ?>
							<li class="list-inline-item me-0 small">
								<i class="fa-regular fa-star text-warning"></i>
							</li>
						<?php endfor; ?>
					</ul>

						
						<form action="<?= SITE_URL."booking" ?>" class="" method="GET">
							<input type="hidden" name="property_id" value="<?= $post['id']; ?>">
							<div class="row">
								<div class="col-lg-6 col-12 col-sm-12 col-md-6">
									<label class="form-label">Check in - out</label>
									<input type="text"
										class="form-control flatpickr "
										data-mode="range"
										data-date-format="j-n-Y"
										placeholder="Select date"
										id="checkinout"
										name="checkinout">
								</div>
								<div class="col-lg-6 col-12 col-sm-12 col-md-6">
								<div class="w-100">
								<label class="form-label">Guests</label>
								<div class="guest-selector">
									<div class="position-relative">
									<!-- TOTAL GUEST -->
									<div class="input-trigger" id="guestTrigger">
										<input 
											type="text" 
											class="form-control" 
											readonly 
											name="total_guest" 
											id="summaryText"
											value="<?= $_GET['total_guest'] ?? '1 Guest'; ?>">
                                            </div>

                                            <!-- DROPDOWN PANEL -->
                                            <div class="dropdown-panel" id="dropdownPanel">

                                                <!-- ADULTS -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Adults</h6>
                                                        <small>+13 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="adultsDecrement" type="button">−</button>
                                                        <input class="counter-display" id="adultsCount" name="adult" type="text"
                                                            value="<?= $_GET['adult'] ?? 1; ?>" readonly>
                                                        <button class="counter-btn" id="adultsIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                                <!-- CHILDREN -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Children</h6>
                                                        <small>From 2 to 12 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="childrenDecrement" type="button">−</button>
                                                        <input class="counter-display" id="childrenCount" name="children" type="text"
                                                            value="<?= $_GET['children'] ?? 0; ?>" readonly>
                                                        <button class="counter-btn" id="childrenIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                                <!-- BABIES -->
                                                <div class="guest-item">
                                                    <div class="guest-info">
                                                        <h6>Babies</h6>
                                                        <small>-2 Y.O</small>
                                                    </div>
                                                    <div class="counter-controls">
                                                        <button class="counter-btn" id="babiesDecrement" type="button">−</button>
                                                        <input class="counter-display" id="babiesCount" name="baby" type="text"
                                                            value="<?= $_GET['baby'] ?? 0; ?>" readonly>
                                                        <button class="counter-btn" id="babiesIncrement" type="button">+</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
								</div>
							</div>
							<div class="d-grid mt-4">
								<button type="submit" class="btn btn-lg btn-primary">Book</button>
							</div>
                            </div>
                        </div>
						</form>
					</div>
					<!-- Book now END -->
				</div>	
			</aside>
			<!-- Right side content END -->
		</div> <!-- Row END -->
	</div>
</section>
<!-- =======================
About hotel END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>
<script>
    var picker = e.select('.flatpickr');
    if (e.isVariableDefined(picker)) {
        var element = e.selectAll('.flatpickr');
        element.forEach(function(item) {

            var mode = item.getAttribute('data-mode') == 'multiple' ? 'multiple' :
                item.getAttribute('data-mode') == 'range' ? 'range' : 'single';

            var enableTime = item.getAttribute('data-enableTime') == 'true';
            var noCalendar = item.getAttribute('data-noCalendar') == 'true';
            var inline = item.getAttribute('data-inline') == 'true';

            var dateFormat = item.getAttribute('data-date-format') ?
                item.getAttribute('data-date-format') :
                enableTime ? "h:i K" : "d M";

            // PHP value passed to JS through data attribute
            var getDateRange = item.getAttribute('data-default-range');

            var minDate = "today";
            var defaultDate;

            if (getDateRange == "" || getDateRange == null) {
                // IF EMPTY → SET DEFAULT NEXT 3 DAYS
                var today = new Date();
                var next3Days = new Date();
                next3Days.setDate(today.getDate() + 3);
                defaultDate = [today, next3Days];
            } else {
                // IF NOT EMPTY → CONVERT PHP VALUE (dd-mm-yyyy to yyyy-mm-dd)
                var parts = getDateRange.split(" to ");
                var start = parts[0].split("-").reverse().join("-");
                var end = parts[1].split("-").reverse().join("-");
                defaultDate = [start, end];
            }

            flatpickr(item, {
                mode: mode,
                enableTime: enableTime,
                noCalendar: noCalendar,
                inline: inline,
                animate: "false",
                position: "top",
                dateFormat: dateFormat,
                disableMobile: "true",
                minDate: minDate,
                defaultDate: defaultDate
            });

        });
    }
</script>
<script>
class GuestSelector {
	constructor(container) {
		this.container = container;

		// Load initial values from input fields (PHP GET compatible)
		this.counts = {
			adults: parseInt(container.querySelector('#adultsCount').value) || 1,
			children: parseInt(container.querySelector('#childrenCount').value) || 0,
			babies: parseInt(container.querySelector('#babiesCount').value) || 0
		};

		this.elements = {
			trigger: container.querySelector('#guestTrigger'),
			panel: container.querySelector('#dropdownPanel'),
			summaryText: container.querySelector('#summaryText'),
			inputs: {
				adults: container.querySelector('#adultsCount'),
				children: container.querySelector('#childrenCount'),
				babies: container.querySelector('#babiesCount')
			},
			incrementBtns: {
				adults: container.querySelector('#adultsIncrement'),
				children: container.querySelector('#childrenIncrement'),
				babies: container.querySelector('#babiesIncrement')
			},
			decrementBtns: {
				adults: container.querySelector('#adultsDecrement'),
				children: container.querySelector('#childrenDecrement'),
				babies: container.querySelector('#babiesDecrement')
			}
		};

		this.init();
	}

	init() {
		this.setupEventListeners();
		this.updateSummary();
		this.updateButtonStates();
	}

	setupEventListeners() {
		// Toggle dropdown
		this.elements.trigger.addEventListener('click', (e) => {
			e.stopPropagation();
			this.toggleDropdown();
		});

		// Close when clicking outside
		document.addEventListener('click', (e) => {
			if (!this.container.contains(e.target)) {
				this.closeDropdown();
			}
		});

		// Add + and - buttons
		['adults', 'children', 'babies'].forEach(type => {
			this.elements.incrementBtns[type].addEventListener('click', () => {
				this.increment(type);
			});

			this.elements.decrementBtns[type].addEventListener('click', () => {
				this.decrement(type);
			});
		});
	}

	increment(type) {
		const max = { adults: 20, children: 10, babies: 10 };
		if (this.counts[type] < max[type]) {
			this.counts[type]++;
			this.updateDisplay(type);
			this.updateSummary();
			this.updateButtonStates();
		}
	}

	decrement(type) {
		const min = { adults: 1, children: 0, babies: 0 };
		if (this.counts[type] > min[type]) {
			this.counts[type]--;
			this.updateDisplay(type);
			this.updateSummary();
			this.updateButtonStates();
		}
	}

	updateDisplay(type) {
		this.elements.inputs[type].value = this.counts[type];
	}

	updateSummary() {
		const total = this.counts.adults + this.counts.children + this.counts.babies;
		const text = total === 1 ? 'Guest' : 'Guests';
		this.elements.summaryText.value = `${total} ${text}`;
	}

	updateButtonStates() {
		const min = { adults: 1, children: 0, babies: 0 };
		const max = { adults: 20, children: 10, babies: 10 };

		['adults', 'children', 'babies'].forEach(type => {
			this.elements.decrementBtns[type].disabled = this.counts[type] <= min[type];
			this.elements.incrementBtns[type].disabled = this.counts[type] >= max[type];
		});
	}

	toggleDropdown() {
		if (this.elements.panel.classList.contains('show')) {
			this.closeDropdown();
		} else {
			this.openDropdown();
		}
	}

	openDropdown() {
		this.elements.panel.classList.add('show');
		this.elements.trigger.classList.add('active');
	}

	closeDropdown() {
		this.elements.panel.classList.remove('show');
		this.elements.trigger.classList.remove('active');
	}
}

// Initialize after DOM ready
document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.guest-selector').forEach(container => {
		new GuestSelector(container);
	});
});
</script>
<script>
    let lightbox;

    function initLightbox() {
        if (lightbox) {
            lightbox.destroy();
        }

        lightbox = GLightbox({
            selector: '.glightbox'
        });
    }

    // Init on page load
    initLightbox();

    // Thumbnail Click
    document.querySelectorAll('#thumbSlider img').forEach(img => {
        img.addEventListener('click', function () {

            let full = this.getAttribute('data-full');

            // Change main image
            document.getElementById('mainImage').src = full;

            // Update lightbox href
            document.querySelector('.main-gallery a').href = full;

            // Reinitialize lightbox for new updated link
            initLightbox();
        });
    });

    // Initialize Tiny Slider
    var slider = tns({
        container: '#thumbSlider',
        items: 5,
        slideBy: 1,
        autoplay: false,
        mouseDrag: true,
        gutter: 10,
        controls: true,
        nav: false,
        controlsPosition: 'bottom'
    });
</script>

</body>
</html>