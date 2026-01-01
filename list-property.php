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
<?=render_breadcrumb($post['featured_image'],$post['title'],$post['name'],$post['subtitle'],$display_btn=true)?>
<section class="p-0">
	<div class="container">
		<!-- Title -->
		<!-- Content START -->
		<div class="row">
			<div class="col-md-12 mx-auto">
				<div class="vstack gap-3">

					<!-- Card item START -->
					<div class="card p-0 bg-transparent">
						<!-- Card body -->
						<div class="card-body px-0">
						    <?=$post['content']?>
							<?php //render_dynamic_form($db, "review"); ?>
						</div>
					</div>
					<!-- Card item END -->


				</div>
			</div>
		</div>
		<!-- Content END -->

	</div>
</section>
<section class="process-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <p class="text-primary fw-bold mb-1">WORK PROCESS</p>
                <h2 class="display-4 fw-bold">How It Works</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            
            <!-- Process Item 1 -->
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="process-item">
                    <span class="process-number">01</span>
                    <div class="process-icon">📩</div>
                    <h6 class="mt-3"> Contact us with your property details</h6>
                    <span class="process-arrow d-none d-md-block">→</span>
                </div>
            </div>

            <!-- Process Item 2 -->
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="process-item">
                    <span class="process-number">02</span>
                    <div class="process-icon">🏠</div>
                    <h6 class="mt-3">Property inspection &amp; approval</h6>
                    <span class="process-arrow d-none d-md-block">→</span>
                </div>
            </div>

            <!-- Process Item 3 -->
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="process-item">
                    <span class="process-number">03</span>
                    <div class="process-icon">📸</div>
                    <h6 class="mt-3">Setup, photos, and marketing</h6>
                    <span class="process-arrow d-none d-md-block">→</span>
                </div>
            </div>

            <!-- Process Item 4 -->
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="process-item">
                    <span class="process-number">04</span>
                    <div class="process-icon">💰</div>
                    <h6 class="mt-3">You earn hassle-free income</h6>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Owner Testimonials</h2>
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card text-center p-4">
          <p class="mb-3">
            "Eco Vacations made my property work for me. I earn more and don’t deal with tenants anymore."
          </p>
          <h5 class="mb-0">Landlord</h5>
          <small class="text-muted">Dubai Marina</small>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="pt-0 pt-lg-5" id="form">


	<div class="container">
		<div class="row g-4 g-lg-5 align-items-center">
		    <h2> Partner With Eco Vacations Today</h2>
		    <p class="mt-1"> Fill in your details and our team will contact you. </p>
			<!-- Vector image START -->
			<div class="col-lg-6 text-center">
				<img src="assets/images/element/contact.svg" alt="">
			</div>
			<!-- Vector image END -->

			<!-- Contact form START -->
			<div class="col-lg-6">
				<div class="card bg-light p-4">
					<!-- Svg decoration -->
					<figure class="position-absolute end-0 bottom-0 mb-n4 me-n2">
						<svg class="fill-orange" width="104.2px" height="95.2px">
							<circle cx="2.6" cy="92.6" r="2.6"></circle>
							<circle cx="2.6" cy="77.6" r="2.6"></circle>
							<circle cx="2.6" cy="62.6" r="2.6"></circle>
							<circle cx="2.6" cy="47.6" r="2.6"></circle>
							<circle cx="2.6" cy="32.6" r="2.6"></circle>
							<circle cx="2.6" cy="17.6" r="2.6"></circle>
							<circle cx="2.6" cy="2.6" r="2.6"></circle>
							<circle cx="22.4" cy="92.6" r="2.6"></circle>
							<circle cx="22.4" cy="77.6" r="2.6"></circle>
							<circle cx="22.4" cy="62.6" r="2.6"></circle>
							<circle cx="22.4" cy="47.6" r="2.6"></circle>
							<circle cx="22.4" cy="32.6" r="2.6"></circle>
							<circle cx="22.4" cy="17.6" r="2.6"></circle>
							<circle cx="22.4" cy="2.6" r="2.6"></circle>
							<circle cx="42.2" cy="92.6" r="2.6"></circle>
							<circle cx="42.2" cy="77.6" r="2.6"></circle>
							<circle cx="42.2" cy="62.6" r="2.6"></circle>
							<circle cx="42.2" cy="47.6" r="2.6"></circle>
							<circle cx="42.2" cy="32.6" r="2.6"></circle>
							<circle cx="42.2" cy="17.6" r="2.6"></circle>
							<circle cx="42.2" cy="2.6" r="2.6"></circle>
							<circle cx="62" cy="92.6" r="2.6"></circle>
							<circle cx="62" cy="77.6" r="2.6"></circle>
							<circle cx="62" cy="62.6" r="2.6"></circle>
							<circle cx="62" cy="47.6" r="2.6"></circle>
							<circle cx="62" cy="32.6" r="2.6"></circle>
							<circle cx="62" cy="17.6" r="2.6"></circle>
							<circle cx="62" cy="2.6" r="2.6"></circle>
							<circle cx="81.8" cy="92.6" r="2.6"></circle>
							<circle cx="81.8" cy="77.6" r="2.6"></circle>
							<circle cx="81.8" cy="62.6" r="2.6"></circle>
							<circle cx="81.8" cy="47.6" r="2.6"></circle>
							<circle cx="81.8" cy="32.6" r="2.6"></circle>
							<circle cx="81.8" cy="17.6" r="2.6"></circle>
							<circle cx="81.8" cy="2.6" r="2.6"></circle>
							<circle cx="101.7" cy="92.6" r="2.6"></circle>
							<circle cx="101.7" cy="77.6" r="2.6"></circle>
							<circle cx="101.7" cy="62.6" r="2.6"></circle>
							<circle cx="101.7" cy="47.6" r="2.6"></circle>
							<circle cx="101.7" cy="32.6" r="2.6"></circle>
							<circle cx="101.7" cy="17.6" r="2.6"></circle>
							<circle cx="101.7" cy="2.6" r="2.6"></circle>
						</svg>
					</figure>

					<!-- Card header -->
					<!--<div class="card-header bg-light p-0 pb-3">-->
					<!--	<h3 class="mb-0">Send us message</h3>-->
					<!--</div>-->

					<!-- Card body START -->
					<div class="card-body p-0">
                        <?php render_dynamic_form($db, 9); ?>
					</div>
					<!-- Card body END -->
				</div>
			</div>
			<!-- Contact form END -->
		</div>
	</div>
</section>
<section class="py-2">
	<div class="container">
            <div class="section-title py-3">
                <h4>Trust &amp; Assurance</h4>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="trust-card">
                        <div class="icon-container">
                           <img src="<?= IMAGE_URL; ?>dubai-tourism.jpg">
                        </div>
                        <h4> Licensed by Dubai Tourism</h4>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="trust-card">
                        <div class="icon-container">
                           <img src="<?= IMAGE_URL; ?>eco.jpg">
                        </div>
                        <h4>Eco-Friendly Focus</h4>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="trust-card">
                        <div class="icon-container">
                           <img src="<?= IMAGE_URL; ?>home.jpg">
                        </div>
                        <h4>Experienced Managers</h4>
                    </div>
                </div>
                
            </div>
        </div>
</section>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>

</body>
</html>