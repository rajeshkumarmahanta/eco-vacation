<?php
if (isset($_POST['contact'])) {
try{
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    // Insert into contact_quote table
   $insert = $db->contact_quote()->insert([
        "name"       => $name,
        "email"      => $email,
        "phone"      => $phone,
        "message"    => $message,
    ]);   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Message sent!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo(SITE_URL."/contact-us");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to send message.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo(SITE_URL."/contact-us");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo(SITE_URL."/contact-us");
}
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
<?=render_breadcrumb($post['featured_image'],$post['title'],$post['name'])?>

<!-- =======================
Contact form and vector START -->
<section class="pt-0 pt-lg-5">
	<div class="container">
		<div class="row g-4 g-lg-5 align-items-center">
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
							<circle cx="2.6" cy="92.6" r="2.6"/>
							<circle cx="2.6" cy="77.6" r="2.6"/>
							<circle cx="2.6" cy="62.6" r="2.6"/>
							<circle cx="2.6" cy="47.6" r="2.6"/>
							<circle cx="2.6" cy="32.6" r="2.6"/>
							<circle cx="2.6" cy="17.6" r="2.6"/>
							<circle cx="2.6" cy="2.6" r="2.6"/>
							<circle cx="22.4" cy="92.6" r="2.6"/>
							<circle cx="22.4" cy="77.6" r="2.6"/>
							<circle cx="22.4" cy="62.6" r="2.6"/>
							<circle cx="22.4" cy="47.6" r="2.6"/>
							<circle cx="22.4" cy="32.6" r="2.6"/>
							<circle cx="22.4" cy="17.6" r="2.6"/>
							<circle cx="22.4" cy="2.6" r="2.6"/>
							<circle cx="42.2" cy="92.6" r="2.6"/>
							<circle cx="42.2" cy="77.6" r="2.6"/>
							<circle cx="42.2" cy="62.6" r="2.6"/>
							<circle cx="42.2" cy="47.6" r="2.6"/>
							<circle cx="42.2" cy="32.6" r="2.6"/>
							<circle cx="42.2" cy="17.6" r="2.6"/>
							<circle cx="42.2" cy="2.6" r="2.6"/>
							<circle cx="62" cy="92.6" r="2.6"/>
							<circle cx="62" cy="77.6" r="2.6"/>
							<circle cx="62" cy="62.6" r="2.6"/>
							<circle cx="62" cy="47.6" r="2.6"/>
							<circle cx="62" cy="32.6" r="2.6"/>
							<circle cx="62" cy="17.6" r="2.6"/>
							<circle cx="62" cy="2.6" r="2.6"/>
							<circle cx="81.8" cy="92.6" r="2.6"/>
							<circle cx="81.8" cy="77.6" r="2.6"/>
							<circle cx="81.8" cy="62.6" r="2.6"/>
							<circle cx="81.8" cy="47.6" r="2.6"/>
							<circle cx="81.8" cy="32.6" r="2.6"/>
							<circle cx="81.8" cy="17.6" r="2.6"/>
							<circle cx="81.8" cy="2.6" r="2.6"/>
							<circle cx="101.7" cy="92.6" r="2.6"/>
							<circle cx="101.7" cy="77.6" r="2.6"/>
							<circle cx="101.7" cy="62.6" r="2.6"/>
							<circle cx="101.7" cy="47.6" r="2.6"/>
							<circle cx="101.7" cy="32.6" r="2.6"/>
							<circle cx="101.7" cy="17.6" r="2.6"/>
							<circle cx="101.7" cy="2.6" r="2.6"/>
						</svg>
					</figure>

					<!-- Card header -->
					<div class="card-header bg-light p-0 pb-3">
						<h3 class="mb-0">Send us message</h3>
					</div>

					<!-- Card body START -->
					<div class="card-body p-0">
                        <?php
                        include("include/alert.php");
                        ?>
						<form id="quoteForm" class="row g-4" method="post">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label">Your name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>

                            <!-- Mobile number -->
                            <div class="col-12">
                                <label class="form-label">Mobile number *</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control" rows="3" name="message" required></textarea>
                            </div>

                            <!-- Checkbox -->
                            <div class="col-12 form-check ms-2">
                                <input type="checkbox" class="form-check-input" id="agreeCheck">
                                <label class="form-check-label" for="agreeCheck">
                                    By submitting this form you agree to our <a href="<?= SITE_URL."/terms-and-conditions" ?>">terms and conditions</a>.
                                </label>
                            </div>

                            <!-- Button -->
                            <div class="col-12">
                                <button class="btn btn-dark mb-0" name="contact" type="submit" id="submitBtn" disabled>Send Message</button>
                            </div>

                        </form>
					</div>
					<!-- Card body END -->
				</div>
			</div>
			<!-- Contact form END -->
		</div>
	</div>
</section>
<!-- =======================
Contact form and vector END -->

<!-- =======================
Map START -->
<section class="pt-0 pt-lg-5">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<iframe class="w-100 h-300px grayscale rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.00425878428698!3d40.74076684379132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sin!4v1586000412513!5m2!1sen!2sin" height="500" style="border:0;" aria-hidden="false" tabindex="0"></iframe>	
			</div>
		</div>
	</div>
</section>
<!-- =======================
Map END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>
<script>
    const check = document.getElementById("agreeCheck");
    const btn   = document.getElementById("submitBtn");

    check.addEventListener("change", function () {
        btn.disabled = !this.checked;
    });
</script>
</body>
</html>