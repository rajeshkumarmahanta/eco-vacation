<?php
$checkinout = [];
if (!empty($_GET['checkinout'])) {
	$checkinout = splitDateRange($_GET['checkinout']);
}
$total_guest = 1;
if (!empty($_GET['total_guest'])) {
	$total_guest = intval($_GET['total_guest'] ?? 0);
}

$checkin = $checkinout['start'] ?? '';
$checkout = $checkinout['end'] ?? '';

// Dynamic status (if status is not fixed)
$status = isset($_GET['status']) ? $_GET['status'] : 'published';
$location = $_GET['location']??'';
$hotel_name = $_GET['hotel_name'] ?? '';
$rating = $_GET['rating'] ?? [];
$maxprice = $_GET['maxprice'] ?? '';
$minprice = $_GET['minprice'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$ratingList = "'" . implode("','", $rating) . "'";


if(!empty($location)){
// Query
$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status)
	->where(
    "city LIKE '%$location%'
     OR country LIKE '%$location%'"
	);
}elseif(!empty($hotel_name)){
	$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status)
	->where(
    "title LIKE '%$hotel_name%'"
	);
}elseif(!empty($minprice) && !empty(!$maxprice)){
	$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status)
	->where(
    "price BETWEEN $minprice AND $maxprice"
	);
}elseif(!empty($rating)){
	$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status)
	->where(
    "rating IN ($ratingList)"
	);
}elseif(!empty($category_id)){
	$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status)
	->where('category_id',$category_id);
}else{
// Query
$properties = $db->posts()
	->where('type', 'property')
	->where('status', $status);
}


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
		<?php //render_breadcrumb($post['featured_image'],$meta['title'],$post['name'])
		?>

		<!-- =======================
Main Banner START -->
		<section class="pt-0">
			<div class="container">
				<!-- Background image -->
				<div class="rounded-3 p-3 p-sm-5" style="background-image: url(<?= IMAGE_URL . $post['featured_image']; ?>); background-position: center center; background-repeat: no-repeat; background-size: cover;">
					<!-- Banner title -->
					<div class="row my-2 my-xl-5">
						<div class="col-md-8 mx-auto">
							<h1 class="text-center <?= empty($post['featured_image']) ? 'text-dark' : 'text-white'; ?>"><?= $post['title']; ?></h1>
							<p class="text-center <?= empty($post['featured_image']) ? 'text-dark' : 'text-white'; ?>"><?= $post['subtitle']; ?></p>
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center bg-transparent p-0 m-0">
									<li class="breadcrumb-item"><a href="<?= SITE_URL ?>" class="<?= empty($post['featured_image']) ? 'text-dark' : 'text-white'; ?> text-decoration-underline mx-1">Home</a></li>
									<li> / </li>
									<li class="breadcrumb-item active <?= empty($post['featured_image']) ? 'text-dark' : 'text-white'; ?> mx-1" aria-current="page"><?= $post['name']; ?></li>
								</ol>
							</nav>
						</div>
					</div>

					<?php render_dynamic_form($db, "NotifyProperty"); ?>
				</div>
			</div>
		</section>
		<!-- =======================
Main Banner END -->
<section class="pt-0 pb-4">
	<div class="container">
		<!-- Booking from START -->
		<form class="bg-mode shadow rounded-3 position-relative p-4 pe-md-5 pb-5 pb-md-4 mb-4" method="GET" action="" id="searchForm">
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
										<option value="<?= $location['city']; ?>"
											<?php
											if (!empty($_GET['location'])) {
												echo $location['city'] == $_GET['location'] ? 'selected' : '';
											}
											?>><?= $location['city']; ?></option>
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
								name="checkinout"
								value="<?= $_GET['checkinout'] ?? ''; ?>"
								data-default-range="<?= $_GET['checkinout'] ?? ''; ?>">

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
</section>
		<!-- =======================
Title and Tabs START -->
		<section class="pt-0 pb-4">
			<div class="container position-relative">
				<!-- Title and button START -->
				<div class="row">
					<div class="col-12">
						<!-- Meta START -->
						<div class="d-flex justify-content-between">
							<!-- Filter collapse button -->
							<input type="checkbox" class="btn-check" id="btn-check-soft">
							<label class="btn btn-primary-soft btn-primary-check mb-0" for="btn-check-soft" data-bs-toggle="collapse" data-bs-target="#collapseFilter" aria-controls="collapseFilter">
								<i class="bi fa-fe bi-sliders me-2"></i>Show Filters
							</label>
						</div>
						<!-- Meta END -->
					</div>
				</div>
				<!-- Title and button END -->

				<!-- Collapse body START -->
				<div class="collapse" id="collapseFilter">
					<div class="card card-body bg-light p-4 mt-4 z-index-9">

						<!-- Form START -->
						<form class="row g-4" method="GET" action="" id="filterForm">
							<!-- Input item -->
							<div class="col-md-6 col-lg-4">
								<div class="form-control-borderless">
									<label class="form-label">Enter Hotel Name</label>
									<input type="text" name="hotel_name" value="<?= !empty($hotel_name) ? $hotel_name : '' ?>" class="form-control form-control-lg">
								</div>
							</div>
							<!-- Customer rating -->
							<div class="col-md-6 col-lg-4">
								<div class="form-control-borderless">
									<label class="form-label">Customer Rating</label>
									<ul class="list-inline mb-0 g-3">
										<!-- 1 -->
										<li class="list-inline-item">
											<input type="checkbox" class="btn-check" name="rating[]" value="3" id="btn-check-1">
											<label class="btn btn-white btn-primary-soft-check" for="btn-check-1">3+</label>
										</li>
										<!-- 2 -->
										<li class="list-inline-item">
											<input type="checkbox" class="btn-check" name="rating[]" value="3.5" id="btn-check-2">
											<label class="btn btn-white btn-primary-soft-check" for="btn-check-2">3.5+</label>
										</li>
										<!-- 3 -->
										<li class="list-inline-item">
											<input type="checkbox" class="btn-check" name="rating[]" value="4" id="btn-check-3">
											<label class="btn btn-white btn-primary-soft-check" for="btn-check-3">4+</label>
										</li>
										<!-- 4 -->
										<li class="list-inline-item">
											<input type="checkbox" class="btn-check" name="rating[]" value="4.5" id="btn-check-4">
											<label class="btn btn-white btn-primary-soft-check" for="btn-check-4">4.5+</label>
										</li>
									</ul>
								</div>
							</div>

							<!-- Select item -->
							<div class="col-md-6 col-lg-4">
								<div class="form-size-lg form-control-borderless">
									<label class="form-label">Hotel Type</label>

									<select class="form-select js-choice" name="category_id" data-search-enabled="true">
										<?php
										$categoriess = $db->post_category()->order('category_name ASC');
										if (count($categoriess) > 0) {
											foreach ($categoriess as $category) { ?>
												<option value="<?= $category['id']; ?>" <?= !empty($category_id) && $category_id==$category['id'] ? 'selected' : '' ?>><?= $category['category_name']; ?></option>
											<?php
											}
										} else { ?>
											<option value="" disabled>No category available</option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<!-- nouislider item -->
							<div class="col-md-6 col-lg-4">
								<div class="form-control-borderless">
									<label class="form-label">Price Range</label>
									<div class="d-flex align-items-center gap-2">
										<input type="number" name="minprice" class="form-control form-control-sm" id="minPrice" value="<?= !empty($minprice) ? $minprice : '700' ?>" min="500" max="2000">
										<span class="fw-bold">–</span>
										<input type="number" name="maxprice" class="form-control form-control-sm" id="maxPrice" value="<?= !empty($maxprice) ? $maxprice : '1500' ?>" min="500" max="2000">
									</div>

									<input type="range" class="form-range mt-3" id="priceRangeMin" min="500" max="2000" value="700" step="50">
									<input type="range" class="form-range mt-1" id="priceRangeMax" min="500" max="2000" value="1500" step="50">

									<div class="d-flex justify-content-between">
										<small>₹500</small>
										<small>₹2000</small>
									</div>
								</div>
							</div>
							<!-- Button -->
							<div class="text-end align-items-center">
								<button class="btn btn-link p-0 mb-0" type="reset">Clear all</button>
								<button class="btn btn-dark mb-0 ms-3" type="submit">Apply filter</button>
							</div>
						</form>
						<!-- Form END -->
					</div>
				</div>
				<!-- Collapse body END -->

			</div>
		</section>
		<!-- =======================
Title and Tabs END -->

		<!-- =======================
Hotel grid START -->
		<section class="pt-0">
			<div class="container">
				<div class="row g-4" id="card-container">
					<?php
					if (!empty($properties)) { ?>
						<?php foreach ($properties as $prop): ?>
							<div class="col-md-6 col-xl-4 card-prop">
								<div class="card shadow p-2 pb-0 h-100 property-card">
									<!-- Overlay -->
									<?php
									if (!empty($prop['offer_percent'])) { ?>
										<div class="position-absolute top-0 start-0 z-index-1 m-4">
											<div class="badge bg-danger text-white"><?= $prop['offer_percent'] . "% off"; ?></div>
										</div>
									<?php
									}
									?>


									<!-- Slider -->
									<div class="tiny-slider arrow-round arrow-xs arrow-dark rounded-2 overflow-hidden">
										<div class="tiny-slider-inner" data-autoplay="false" data-arrow="true" data-dots="false" data-items="1">

											<?php
											$slider_images = json_decode($prop['slider']);
											if (!empty($slider_images)) { ?>
												<!-- Slider START -->
												<div class="tiny-slider arrow-round arrow-xs arrow-dark rounded-2 overflow-hidden">
													<div class="tiny-slider-inner" data-autoplay="false" data-arrow="true" data-dots="false" data-items="1">
														<?php foreach ($slider_images as $img): ?>
															<!-- Image item -->
															<div><img src="<?= IMAGE_URL . $img ?>" alt="<?= $prop['name']; ?>"></div>
														<?php endforeach; ?>
													</div>
												</div>
												<!-- Slider END -->
											<?php
											} else { ?>
												<img src="<?= IMAGE_URL . $prop['featured_image']; ?>" alt="<?= $prop['name']; ?>">
											<?php
											}
											?>
										</div>
									</div>

									<!-- Body -->
									<div class="card-body px-3 pb-0">
										<div class="d-flex justify-content-between mb-3">
											<a class="badge bg-dark text-white"><i class="bi bi-star-fill me-2 text-warning"></i>
												<?= !empty($prop['rating']) ? $prop['rating'] : "No rating yet !" ?>
											</a>
										</div>

										<h5 class="card-title">
											<a href="<?= SITE_URL . $prop['slug']; ?>"><?= $prop['title']; ?></a>
										</h5>

										<p class="mb-2 mb-sm-3 show_guest_night">

										</p>
									</div>

									<!-- Footer -->
									<div class="card-footer pt-0">
										<div class="d-sm-flex justify-content-sm-between align-items-center">
											<?php
											if (!empty($prop['offer_percent'])) { ?>
												<div class="d-flex align-items-center">
													<h6 class="fw-normal text-success mb-0 me-1 currency">
														<span><?= CURRENCY ?></span>
														<span><?= $prop['price'] - ($prop['price'] * $prop['offer_percent'] / 100) ?></span>
													</h6>
													<span class="text-decoration-line-through currency">
														<span><?= CURRENCY ?></span>
														<span><?= $prop['price']; ?></span>
													</span>
												</div>
											<?php
											} else { ?>
												<div class="d-flex align-items-center">
													<h6 class="fw-normal text-success mb-0 me-1 currency">
														<span><?= CURRENCY ?></span>
														<span><?= $prop['price']; ?></span>
													</h6>
												</div>
											<?php
											}
											?>
											<div class="mt-2 mt-sm-0">
												<a href="<?= SITE_URL . $prop['slug']; ?>" class="btn btn-sm btn-primary-soft mb-0 w-100">
													View Detail <i class="bi bi-arrow-right ms-2"></i>
												</a>
											</div>
										</div>
									</div>

								</div>
							</div>
						<?php endforeach; ?>
					<?php
					} else {
						echo "No property available";
					}
					?>
				</div> <!-- Row END -->

				<!-- Pagination -->
				<div class="row">
					<div class="col-12">
						<nav class="mt-4 d-flex justify-content-center" aria-label="navigation">
							<ul id="pagination" class="pagination pagination-primary-soft d-inline-block d-md-flex rounded mb-0"></ul>
						</nav>
					</div>
				</div>

			</div>
		</section>
		<!-- =======================
Hotel grid END -->
	</main>
	<!-- **************** MAIN CONTENT END **************** -->

	<?php include("include/footer.php"); ?>

	<?php include("include/mobile_nav.php"); ?>

	<?php include("include/script.php"); ?>
	<script>
document.addEventListener("DOMContentLoaded", function () {
    const cardsPerPage = 9;

    const cardContainer = document.getElementById("card-container");
    const cards = Array.from(cardContainer.getElementsByClassName("card-prop"));
    const pagination = document.getElementById("pagination");

    let currentPage = 1;
    const totalPages = Math.ceil(cards.length / cardsPerPage);

    function showPage(page) {
        currentPage = page;

        // Hide all cards
        cards.forEach(card => card.style.display = "none");

        // Calculate start and end index
        let start = (page - 1) * cardsPerPage;
        let end = start + cardsPerPage;

        // Display required cards
        cards.slice(start, end).forEach(card => card.style.display = "block");

        // Render pagination
        renderPagination();
    }

    function renderPagination() {
        pagination.innerHTML = "";

        // PREV BUTTON
        let prev = document.createElement("li");
        prev.className = "page-item mb-0";
        prev.innerHTML = `<a class="page-link" href="#"><i class="fa-solid fa-angle-left"></i></a>`;
        prev.onclick = (e) => { e.preventDefault(); if (currentPage > 1) showPage(currentPage - 1); };
        pagination.appendChild(prev);

        // NUMBER BUTTONS
        for (let i = 1; i <= totalPages; i++) {
            let li = document.createElement("li");
            li.className = "page-item mb-0 " + (i === currentPage ? "active" : "");
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.onclick = (e) => { e.preventDefault(); showPage(i); };
            pagination.appendChild(li);
        }

        // NEXT BUTTON
        let next = document.createElement("li");
        next.className = "page-item mb-0";
        next.innerHTML = `<a class="page-link" href="#"><i class="fa-solid fa-angle-right"></i></a>`;
        next.onclick = (e) => { e.preventDefault(); if (currentPage < totalPages) showPage(currentPage + 1); };
        pagination.appendChild(next);
    }

    // First load
    showPage(1);
});
</script>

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
		const minInput = document.getElementById('minPrice');
		const maxInput = document.getElementById('maxPrice');
		const rangeMin = document.getElementById('priceRangeMin');
		const rangeMax = document.getElementById('priceRangeMax');

		function syncInputs() {
			if (parseInt(rangeMin.value) > parseInt(rangeMax.value)) {
				const temp = rangeMin.value;
				rangeMin.value = rangeMax.value;
				rangeMax.value = temp;
			}
			minInput.value = rangeMin.value;
			maxInput.value = rangeMax.value;
		}

		function syncRanges() {
			if (parseInt(minInput.value) > parseInt(maxInput.value)) {
				const temp = minInput.value;
				minInput.value = maxInput.value;
				maxInput.value = temp;
			}
			rangeMin.value = minInput.value;
			rangeMax.value = maxInput.value;
		}

		rangeMin.addEventListener('input', syncInputs);
		rangeMax.addEventListener('input', syncInputs);
		minInput.addEventListener('input', syncRanges);
		maxInput.addEventListener('input', syncRanges);
	</script>
	<script>
		function getDateDiff(range) {
			const [start, end] = range.split(" to ");

			const s = start.split("-").reverse().join("-");
			const e = end.split("-").reverse().join("-");

			const startDate = new Date(s);
			const endDate = new Date(e);

			return (endDate - startDate) / (1000 * 60 * 60 * 24);
		}

		// Get total guests
		let totalGuest =
			parseInt(document.querySelector('#adultsCount').value) +
			parseInt(document.querySelector('#childrenCount').value) +
			parseInt(document.querySelector('#babiesCount').value);

		let checkinout = document.getElementById('checkinout').value;
		let nights = getDateDiff(checkinout);

		// Guest text
		let guestText = totalGuest > 1 ? " Guests" : " Guest";

		// UPDATE ALL CARDS
		document.querySelectorAll('.show_guest_night').forEach(function(el) {
			el.innerHTML = nights + " Nights " + totalGuest + guestText;
		});
	</script>

</body>

</html>