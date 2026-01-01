<?php
if(empty($_SESSION['user'])){
    $cookie = [
        'color' => 'danger',
        'msg' => "Please login or register !"
    ];
    // Set cookie for 5 seconds
    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
    redirectTo(SITE_URL . "login");
}

if (isset($_POST['update_user'])) {
    try {
        $update_id = $_POST['update_id'];
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $image = updateImage($_FILES['image'], $_POST['old_image'],"uploads/images/");
        } else {
            $image = $_POST['old_image'];
        }

        $post = $db->users()->where("id", $update_id)->fetch();
        // Insert into posts table
        $updated = $post->update([
            'email' => $_POST['email'],
            'name' => $_POST['name'],
            'username' => $_POST['username'],
            'phone' => $_POST['phone'],
            'image' => $image,
            'nationality' => $_POST['nationality'],
            'address' => $_POST['address'],
            'password' => $_POST['password'],
            'gender' => $_POST['gender'],
            'birthday' => $_POST['birthday'],
        ]);

        if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'User update successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . "profile");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Nothing change & failed to update User.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . "profile");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo(SITE_URL . "profile");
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
<!-- =======================
Content START -->
<section class="pt-3">
	<div class="container">
		<div class="row">

			<!-- Sidebar START -->
			<div class="col-lg-4 col-xl-3">
				<!-- Responsive offcanvas body START -->
				<div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar" >
					<!-- Offcanvas header -->
					<div class="offcanvas-header justify-content-end pb-2">
						<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
					</div>

					<!-- Offcanvas body -->
					<div class="offcanvas-body p-3 p-lg-0">
						<?php include('include/user_profile.php'); ?>
					</div>
				</div>	
				<!-- Responsive offcanvas body END -->	
			</div>
			<!-- Sidebar END -->

			<!-- Main content START -->
			<div class="col-lg-8 col-xl-9">

				<!-- Offcanvas menu button -->
				<div class="d-grid mb-0 d-lg-none w-100">
					<button class="btn btn-primary mb-4" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
						<i class="fas fa-sliders-h"></i> Menu
					</button>
				</div>

				<div class="vstack gap-4">
				
					<!-- Personal info START -->
					<div class="card border">
						<!-- Card header -->
						<div class="card-header border-bottom">
							<h4 class="card-header-title">Personal Information</h4>
						</div>

						<!-- Card body START -->
						<div class="card-body">
                            <?php
                            include("include/alert.php");
                            ?>
							<!-- Form START -->
							<form class="row g-3" action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="update_id" value="<?= $user['id'] ?>">
								<!-- Profile photo -->
								<div class="col-12">
									<label class="form-label">Upload your profile photo</label>
									<div class="d-flex align-items-center">
                                    <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                        <!-- Avatar place holder -->
                                        <?php
                                        if (!empty($user['image'])) { ?>
                                            <span class="avatar avatar-xl">
                                                <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="<?= IMAGE_URL . $user['image']; ?>" alt="">
                                            </span>
                                        <?php
                                        } else {
                                            echo "No image";
                                        }
                                        ?>
                                    </label>
                                    <!-- Upload button -->
                                    <label class="btn btn-sm btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                    <input id="uploadfile-1" name="image" class="form-control d-none" type="file">
                                    <input type="hidden" class="form-control" name="old_image" value="<?= $user['image']; ?>">
                                </div>

								</div>

								<!-- Name -->
								<div class="col-md-6">
									<label class="form-label">Full Name<span class="text-danger">*</span></label>
									<input type="text" class="form-control" name="name" value="<?= $user['name'] ?? ''; ?>" placeholder="Enter your full name">
								</div>

								<!-- Email -->
								<div class="col-md-6">
									<label class="form-label">Email address<span class="text-danger">*</span></label>
									<input type="email" name="email" class="form-control" value="<?= $user['email'] ?? ''; ?>" placeholder="Enter your email id">
								</div>
								<div class="col-md-6">
									<label class="form-label">Username<span class="text-danger">*</span></label>
									<input type="text" name="username" class="form-control" value="<?= $user['username'] ?? ''; ?>" placeholder="Enter your username">
								</div>
								<div class="col-md-6">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>

                                    <div class="input-group">
                                        <input class="form-control fakepassword" 
                                            name="password" 
                                            value="<?= $user['password'] ?? ''; ?>" 
                                            placeholder="Enter new password" 
                                            type="password" 
                                            id="psw-input">
                                        <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                                        </span>
                                    </div>
                                </div>
                                
								<!-- Mobile -->
								<div class="col-md-6">
									<label class="form-label">Mobile number<span class="text-danger">*</span></label>
									<input type="text" class="form-control" name="phone" value="<?= $user['phone'] ?? ''; ?>" placeholder="Enter your mobile number">
								</div>

								<!-- Nationality -->
								<div class="col-md-6">
									<label class="form-label">Nationality<span class="text-danger">*</span></label>
									<input type="text" class="form-control" name="nationality" value="<?= $user['nationality'] ?? ''; ?>" placeholder="Enter nationality">
								</div>

								<!-- Date of birth -->
								<div class="col-md-6">
									<label class="form-label">Date of Birth<span class="text-danger">*</span></label>
									<input type="text" class="form-control" name="birthday" value="<?= $user['birthday'] ?? ''; ?>" placeholder="Enter date of birth">
								</div>
								<!-- Gender -->
								<div class="col-md-6">
									<label class="form-label">Select Gender<span class="text-danger">*</span></label>
                                    <div class="">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="genderMale" checked="" value="Male" <?=  $user['gender'] == 'Male' ? 'checked':'' ?>>
                                            <label class="form-check-label" for="genderMale">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female" <?=  $user['gender'] == 'Female' ? 'checked':'' ?>>
                                            <label class="form-check-label" for="genderFemale">Female</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other" <?=  $user['gender'] == 'Other' ? 'checked':'' ?>>
                                            <label class="form-check-label" for="genderOther">Other</label>
                                        </div>
                                    </div>
                                </div>

								<!-- Address -->
								<div class="col-12">
									<label class="form-label">Address</label>
									<textarea class="form-control" name="address" rows="3" spellcheck="false"><?= $user['address'] ?></textarea>
								</div>

								<!-- Button -->
								<div class="col-12 text-end">
									<button type="submit" name="update_user" class="btn btn-primary mb-0">Save Changes</button>
								</div>
							</form>
							<!-- Form END -->
						</div>
						<!-- Card body END -->
					</div>
					<!-- Personal info END -->
				</div>
			</div>
			<!-- Main content END -->

		</div>
	</div>
</section>
<!-- =======================
Content END -->
</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>
<script>
    document.getElementById("togglePassword").addEventListener("click", function () {
        const input = document.getElementById("psw-input");
        const icon = document.getElementById("toggleIcon");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    });
</script>


</body>
</html>