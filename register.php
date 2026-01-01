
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

		<section class="p-0">
			<div class="container my-4">
				<div class="row justify-content-center align-items-center m-auto">
					<div class="col-12">
						<div class="bg-mode shadow rounded-3 overflow-hidden">
							<div class="row g-0">
								<!-- Information -->
								<div class="col-lg-12">
									<div class="p-4 p-sm-6">
										<!-- Logo -->
										<?php
										$favicon = $db->website_settings()->where("id", 1)->fetch();
										?>
										<a href="<?= SITE_URL; ?>">
											<img class="h-50px mb-4" src="<?= IMAGE_URL . $favicon['favicon'] ?>" alt="logo">
										</a>
										<!-- Title -->
										<h1 class="mb-2 h3">Create new account</h1>
										<p class="mb-0">Already a member?<a href="<?= SITE_URL . "login" ?>"> Log in</a></p>

										<!-- Form START -->
										<form class="mt-4 text-start" action="" id="signupForm" method="post">
											<div class="row">
												<!-- Name -->
												<div class="mb-3 col-md-6">
													<label class="form-label">Full Name</label>
													<input type="text" class="form-control" name="name" placeholder="Enter your full name">
												</div>

												<!-- Email -->
												<div class="mb-3 col-md-6">
													<label class="form-label">Email Address</label>
													<input type="email" class="form-control" name="email" placeholder="Enter your email">
												</div>
											</div>

											<div class="row">
												<!-- Phone -->
												<div class="mb-3 col-md-6">
													<label class="form-label">Phone Number</label>
													<input type="tel" class="form-control" name="phone" placeholder="Enter your phone number">
												</div>

												<!-- Nationality -->
												<div class="mb-3 col-md-6">
													<label class="form-label">Nationality</label>
													<input type="text" class="form-control" name="nationality" placeholder="Enter your nationality">
												</div>
											</div>

											<div class="row">
												<!-- Gender as Radio Buttons -->
												<div class="mb-3 col-md-6">
													<label class="form-label d-block">Gender</label>
													<div class="form-check form-check-inline">
														<input class="form-check-input" type="radio" name="gender" id="genderMale" checked="" value="Male">
														<label class="form-check-label" for="genderMale">Male</label>
													</div>
													<div class="form-check form-check-inline">
														<input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
														<label class="form-check-label" for="genderFemale">Female</label>
													</div>
													<div class="form-check form-check-inline">
														<input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other">
														<label class="form-check-label" for="genderOther">Other</label>
													</div>
												</div>

												<!-- Birthdate -->
												<div class="mb-3 col-md-6">
													<label class="form-label">Birthdate</label>
													<input type="text" class="form-control flatpickr" data-mode="single" data-date-format="j-n-Y" name="birthday" placeholder="Enter date of birth" readonly="readonly">
												</div>
											</div>
											<div class="mb-3 position-relative">
												<label class="form-label">Password</label>
												<input class="form-control" type="password" id="psw-input" name="password" placeholder="Enter your password">

											</div>

											<!-- Address -->
											<div class="mb-3">
												<label class="form-label">Address</label>
												<textarea class="form-control" name="address" rows="3" placeholder="Enter your address"></textarea>
											</div>
											<div class="mb-3">
												<label class="form-label d-block">CAPTCHA Verification</label>
												<div class="d-flex align-items-center">
													<img src="captcha.php" alt="CAPTCHA" id="captchaImage" class="me-3 border rounded" height="40">
													<button type="button" class="btn btn-outline-secondary btn-sm" onclick="refreshCaptcha()">↻ Refresh</button>
												</div>
												<input type="text" class="form-control mt-2" name="captcha" placeholder="Enter the characters shown above" required>
											</div>
											<!-- Button -->
											<div>
												<button type="submit" name="add_user" class="btn btn-primary w-100 mb-0">Sign Up</button>
											</div>

											<div class="text-primary-hover text-body mt-3 text-center">
												Copyrights ©2025 Eco Vacations. Build by
												<a href="#" class="text-body">streamlinesolutions.ltd.</a>
											</div>
										</form>
										<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content text-center" style="background: #111827; color: #fff; border-radius: 12px;">
												<div class="modal-body">
													<div id="alertIcon" class="mb-3 fs-1"></div>
													<h5 class="text-light" id="alertMessage"></h5>
												</div>
												<div class="modal-footer border-0 justify-content-center">
													<button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">OK</button>
												</div>
												</div>
											</div>
											</div>
										<!-- Form END -->
									</div>
								</div>
							</div>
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
<script>
// ✅ Bootstrap Modal instance
const modalElement = document.getElementById("alertModal");
const alertModal = new bootstrap.Modal(modalElement);

function showAlert(message, type = "info") {
  const icon = {
    success: '<i class="bi bi-check-circle-fill text-success"></i>',
    error: '<i class="bi bi-x-circle-fill text-danger"></i>',
    warning: '<i class="bi bi-exclamation-triangle-fill text-warning"></i>',
    info: '<i class="bi bi-info-circle-fill text-info"></i>'
  };
  document.getElementById("alertIcon").innerHTML = icon[type] || icon.info;
  document.getElementById("alertMessage").textContent = message;
  alertModal.show();
}

document.getElementById("signupForm").addEventListener("submit", function(e) {
  e.preventDefault();
  const form = this;
  const fd = new FormData(form);

  // ✅ JS Validation
  const name = fd.get("name").trim();
  const email = fd.get("email").trim();
  const phone = fd.get("phone").trim();
  const password = fd.get("password").trim();
  const captcha = fd.get("captcha").trim();

  if (!name || !email || !phone || !password || !captcha)
    return showAlert("All fields are required!", "warning");

  if (!/^[0-9]{10}$/.test(phone))
    return showAlert("Phone number must be 10 digits!", "warning");

  if (password.length < 6)
    return showAlert("Password must be at least 6 characters!", "warning");

  // ✅ Send data via AJAX
  fetch("<?= SITE_URL . 'ajax/register.php'; ?>", {
    method: "POST",
    body: fd
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === "success") {
      showAlert(data.message, "success");
      form.reset();
      refreshCaptcha();
    } else {
      showAlert(data.message, "error");
    }
  })
  .catch(() => showAlert("Something went wrong!", "error"));
});

function refreshCaptcha() {
  document.getElementById("captchaImage").src = "captcha.php?" + Date.now();
}
</script>

</body>

</html>