<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
$admin = $db->admin()->where("id","1")->fetch();
$setting = $db->website_settings()->where("id","1")->fetch();
if (isset($_POST['save_admin'])) {
    try {
        // collect form data
        $update_id = $_POST['update_id'];
        $name = $_POST['name'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $location = $_POST['location'];
        $birthday = $_POST['birthday'];
		
        // fetch admin record by id
        
        // if (!$admin_data) {
        //     throw new Exception("Admin not found.");
        // }

        // handle image
        if (!empty($_FILES['profile_image']['name'])) {
            $imageName = updateImage($_FILES['profile_image'], $_POST['profile_image_old']);
        } else {
            $imageName = $_POST['profile_image_old'];
        }
		$admin_data = $db->admin()->where("id", $update_id)->fetch();
        // update data using NotORM
        $update = $admin_data->update([
            "name" => $name,
            "username" => $username,
            "email" => $email,
            "phone" => $phone,
            "location" => $location,
            "birthday" => $birthday,
            "image" => $imageName
        ]);

        // message via cookie
        if ($update) {
            $cookie = [
                'color' => 'success',
                'msg' => "Profile updated successfully!"
            ];
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => "No changes made or update failed!"
            ];
        }

        // set cookie + redirect
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("setting.php");

    } catch (Exception $e) {
        $cookie = [
            'color' => 'danger',
            'msg' => $e->getMessage()
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("setting.php");
    }
}
if (isset($_POST['save_pwd'])) {
    $update_id = $_POST['update_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
try{
    $admin_data = $db->admin()->where("id", $update_id)->fetch();

    if ($admin_data) {
        if ($current_password==$admin_data['password']) {
            // $hashedPassword = $new_password;
            $update = $admin_data->update(["password" => $new_password]);

            $cookie = [
                'color' => 'success',
                'msg' => 'Password changed successfully!'
            ];
			   setcookie('alert_data', json_encode($cookie), time() + 5, "/");
			 redirectTo("setting.php");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Current password is incorrect.'
            ];
			   setcookie('alert_data', json_encode($cookie), time() + 5, "/");
			    redirectTo("setting.php");
        }
    } else {
        $cookie = [
            'color' => 'danger',
            'msg' => 'Admin not found.'
        ];
		   setcookie('alert_data', json_encode($cookie), time() + 5, "/");
		    redirectTo("setting.php");
    }
}catch(Exception $e){
$cookie = [
		'color' => 'danger',
		'msg' =>  $e->getMessage()
	];
		setcookie('alert_data', json_encode($cookie), time() + 5, "/");
		redirectTo("setting.php");
}
	
}
if (isset($_POST['save_settings'])) {
    try {
        $update_id = $_POST['update_id'];
        $setting_data = $db->website_settings()->where("id", $update_id)->fetch();

        // Handle image uploads
        $header_logo = !empty($_FILES['header_logo']['name']) ? updateImage($_FILES['header_logo'], $setting_data['header_logo']) : $_POST['header_logo_old'];
        $footer_logo = !empty($_FILES['footer_logo']['name']) ? updateImage($_FILES['footer_logo'], $setting_data['footer_logo']) : $_POST['footer_logo_old'];
        $favicon     = !empty($_FILES['favicon']['name']) ? updateImage($_FILES['favicon'], $setting_data['favicon']) : $_POST['favicon_old'];

        // Update values
        $update = $setting_data->update([
            "site_name"         => $_POST['site_name'],
            "header_logo"       => $header_logo,
            "footer_logo"       => $footer_logo,
            "favicon"           => $favicon,
            "footer_text"       => $_POST['footer_text'],
            "meta_title"        => $_POST['meta_title'],
            "meta_description"  => $_POST['meta_description'],
            "meta_keywords"     => $_POST['meta_keywords'],
            "contact_email"     => $_POST['contact_email'],
            "contact_phone"     => $_POST['contact_phone'],
            "address"           => $_POST['address'],
            "copyright_text"    => $_POST['copyright_text'],
            "updated_at"        => date("Y-m-d H:i:s")
        ]);

        if ($update) {
            $cookie = ['color' => 'success', 'msg' => 'Website settings updated successfully!'];
			setcookie('alert_data', json_encode($cookie), time() + 5, "/");
		redirectTo("setting.php");
        } else {
            $cookie = ['color' => 'danger', 'msg' => 'Update failed!'];
			setcookie('alert_data', json_encode($cookie), time() + 5, "/");
		redirectTo("setting.php");
        }
    } catch (Exception $e) {
        $cookie = ['color' => 'danger', 'msg' => $e->getMessage()];
		setcookie('alert_data', json_encode($cookie), time() + 5, "/");
		redirectTo("setting.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Eco Vacations</title>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<?php include("include/seo.php"); ?>
	<?php include("include/stylesheet.php"); ?>
</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
	
	<!-- Sidebar START -->
<?php include("include/sidebar.php"); ?>
	<!-- Sidebar END -->
	
	<!-- Page content START -->
	<div class="page-content">
	
		<!-- Top bar START -->
		<?php include("include/header.php"); ?>
		<!-- Top bar END -->
	
		<!-- Page main content START -->
		<div class="page-content-wrapper p-xxl-4">
            
            <div class="container vstack gap-4">
		<!-- Title START -->
		<div class="row">
			<div class="col-12">
				<h1 class="fs-4 mb-0"><i class="bi bi-gear fa-fw me-1"></i>Settings</h1>
			</div>
		</div>
		<!-- Title END -->

		<!-- Tabs START -->
		<div class="row g-4">
			<div class="col-12">
				<div class="bg-light pb-0 px-2 px-lg-0 rounded-top">
					<ul class="nav nav-tabs nav-bottom-line nav-responsive border-0 nav-justified" role="tablist">
						<li class="nav-item" role="presentation"> <a class="nav-link mb-0 active" data-bs-toggle="tab" href="#tab-1" aria-selected="true" role="tab"><i class="fa-solid fa-user me-2"></i>Edit Profile</a> </li>
						<li class="nav-item" role="presentation"> <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-2" aria-selected="false" role="tab" tabindex="-1"><i class="fa-solid fa-lock me-2"></i>Update Password</a> </li>
						<li class="nav-item" role="presentation"> <a class="nav-link mb-0" data-bs-toggle="tab" href="#tab-3" aria-selected="false" role="tab" tabindex="-1"><i class="fa-solid fa-globe me-2"></i>Website Settings</a> </li>
					</ul>
				</div>
			</div>
		</div>	
		<!-- Tabs END -->

		<!-- Tabs Content START -->
		<div class="row g-4">
			<div class="col-12">
				<div class="tab-content">
					<!-- Tab content 1 START -->
					<div class="tab-pane active show" id="tab-1" role="tabpanel">
						<div class="row g-4">
							<!-- Edit profile START -->
							<div class="col-12">
								  <?php
									include("include/alert.php");
									?>
								<div class="card border">
									<div class="card-header border-bottom">
										<h5 class="card-header-title">Edit Profile</h5>
									</div>
									<div class="card-body">
										<!-- Full name -->
										<form action="" method="post" enctype="multipart/form-data">
											<input type="hidden" value="<?php echo $admin['id']; ?>" name="update_id">
												<div class="row">
													<!-- Name -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Name</label>
													<input type="text" name="name" class="form-control" value="<?php echo $admin['name']; ?>" placeholder="Name">
													</div>
													<div class="col-md-6 mb-3">
													<label class="form-label">Username</label>
													<input type="text" name="username" class="form-control" value="<?php echo $admin['username']; ?>" placeholder="Name">
													</div>
													<!-- Email -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Email</label>
													<input type="email" name="email" class="form-control" value="<?php echo $admin['email']; ?>" placeholder="Enter your email id">
													</div>

													<!-- Phone -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Mobile number</label>
													<input type="text" name="phone" class="form-control" value="<?php echo $admin['phone']; ?>" placeholder="Enter your mobile number">
													</div>

													<!-- Location -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Location</label>
													<input type="text" name="location" class="form-control" value="<?php echo $admin['location']; ?>" placeholder="Enter your location">
													</div>

													<!-- Birthday -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Birthday</label>
													<input type="date" name="birthday" class="form-control" value="<?php echo $admin['birthday']; ?>">
													</div>

													<!-- Profile Picture -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Profile picture</label>
													<input type="file" name="profile_image" class="form-control">
													<input type="hidden" name="profile_image_old" value="<?php echo $admin['image']; ?>">
													</div>
													<div class="col-md-6 mb-3">
													<img src="<?=IMAGE_URL.$admin['image'];?>" class="p-2 card rounded rounded-circle  border w-25" alt="">
													</div>
												</div>

												<!-- Save button -->
												<div class="d-flex justify-content-end mt-4">
													<button type="submit" name="save_admin" class="btn btn-primary">Save change</button>
												</div>
										</form>
									</div>
								</div>
							</div>
							<!-- Edit profile END -->
						</div>
					</div>
					<!-- Tab content 1 END -->

					<!-- Tab content 2 START -->
					<div class="tab-pane" id="tab-2" role="tabpanel">
						<div class="card border mb-4">
							<!-- Card header -->
							<div class="card-header bg-transparent border-bottom">
								<h5 class="card-header-title">Update password</h5>
							</div>
		
							<!-- Form START -->
							<div class="card-body">
								<form action="" method="post" enctype="multipart/form-data">
									<input type="hidden" value="<?php echo $admin['id']; ?>" name="update_id">

									<div class="row">
										<!-- Current Password -->
										<div class="col-md-6 mb-3 position-relative">
										<label class="form-label">Current password</label>
										<input type="password" id="current_password" value="<?php echo $admin['password']; ?>" name="current_password" class="form-control" placeholder="Enter current password">
										<i class="fa-solid fa-eye position-absolute top-50 end-0 translate-middle-y me-4"
											style="cursor:pointer;margin-top: 15px;"
											onclick="togglePwd('current_password', this)"></i>
										</div>

										<!-- New Password -->
										<div class="col-md-6 mb-3 position-relative">
										<label class="form-label">New password</label>
										<input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password">
										<i class="fa-solid fa-eye position-absolute top-50 end-0 translate-middle-y me-4"
											style="cursor:pointer;margin-top: 15px;"
											onclick="togglePwd('new_password', this)"></i>
										</div>
									</div>

									<!-- Save button -->
									<div class="d-flex justify-content-end mt-4">
										<button type="submit" name="save_pwd" class="btn btn-primary">Save change</button>
									</div>
									</form>

							</div>
							<!-- Form END -->
						</div>
					</div>
					<!-- Tab content 2 END -->

					<!-- Tab content 3 START -->
					<div class="tab-pane" id="tab-3" role="tabpanel">
						<div class="row g-4">
							<!-- Linked account START -->
							<div class="col-lg-12">
								<div class="card border rounded-3">
									<!-- Card header -->
									<div class="card-header border-bottom">
										<h5 class="card-header-title">Website settings</h5>
									</div>
									<!-- Card body START -->
									<div class="card-body pb-0">
											<form action="" method="post" enctype="multipart/form-data">
												<input type="hidden" name="update_id" value="<?php echo $setting['id']; ?>">

												<div class="row">
													<!-- Site Name -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Site Name</label>
													<input type="text" name="site_name" class="form-control" value="<?php echo $setting['site_name']; ?>" placeholder="Enter site name">
													</div>
													<!-- Contact Email -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Contact Email</label>
													<input type="email" name="contact_email" class="form-control" value="<?php echo $setting['contact_email']; ?>" placeholder="Enter contact email">
													</div>

													<!-- Header Logo -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Header Logo</label>
													<input type="file" name="header_logo" class="form-control">
													<input type="hidden" name="header_logo_old" value="<?php echo $setting['header_logo']; ?>">
													
													</div>
														<div class="col-md-6 mb-3 d-flex align-items-center justify-content-start">
															<?php if(!empty($setting['header_logo'])): ?>
																<img src="<?= IMAGE_URL.$setting['header_logo']; ?>" class="p-2 card rounded border w-50 mt-4">
															<?php endif; ?>
														</div>
													<!-- Footer Logo -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Footer Logo</label>
													<input type="file" name="footer_logo" class="form-control">
													<input type="hidden" name="footer_logo_old" value="<?php echo $setting['footer_logo']; ?>">
													
													</div>
														<div class="col-md-6 mb-3 d-flex align-items-center justify-content-start">
															<?php if(!empty($setting['footer_logo'])): ?>
																<img src="<?= IMAGE_URL.$setting['footer_logo']; ?>" class="p-2 card rounded border w-50 mt-4">
															<?php endif; ?>
														</div>
													<!-- Favicon -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Favicon</label>
													<input type="file" name="favicon" class="form-control">
													<input type="hidden" name="favicon_old" value="<?php echo $setting['favicon']; ?>">
													
													</div>
														<div class="col-md-6 mb-3 d-flex align-items-center justify-content-start">
																<?php if(!empty($setting['favicon'])): ?>
																<img src="<?= IMAGE_URL.$setting['favicon']; ?>" class="p-2 card rounded border mt-4">
															<?php endif; ?>
														</div>
													<!-- Footer Text -->
													<div class="col-md-12 mb-3">
													<label class="form-label">Footer Text</label>
													<textarea name="footer_text" class="form-control" rows="3" placeholder="Enter footer text"><?php echo $setting['footer_text']; ?></textarea>
													</div>

													<!-- Meta Title -->
													<div class="col-md-12 mb-3">
													<label class="form-label">Meta Title</label>
													<input type="text" name="meta_title" class="form-control" value="<?php echo $setting['meta_title']; ?>" placeholder="Enter meta title">
													</div>

													<!-- Meta Description -->
													<div class="col-md-12 mb-3">
													<label class="form-label">Meta Description</label>
													<input type="text" name="meta_description" class="form-control" value="<?php echo $setting['meta_description']; ?>" placeholder="Enter meta description">
													</div>

													<!-- Meta Keywords -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Meta Keywords</label>
													<input type="text" name="meta_keywords" class="form-control" value="<?php echo $setting['meta_keywords']; ?>" placeholder="Enter meta keywords">
													</div>

												

													<!-- Contact Phone -->
													<div class="col-md-6 mb-3">
													<label class="form-label">Contact Phone</label>
													<input type="text" name="contact_phone" class="form-control" value="<?php echo $setting['contact_phone']; ?>" placeholder="Enter contact number">
													</div>

													<!-- Address -->
													<div class="col-md-12 mb-3">
													<label class="form-label">Address</label>
													<textarea name="address" class="form-control" rows="2" placeholder="Enter address"><?php echo $setting['address']; ?></textarea>
													</div>

													<!-- Copyright -->
													<div class="col-md-12 mb-3">
													<label class="form-label">Copyright Text</label>
													<input type="text" name="copyright_text" class="form-control" value="<?php echo $setting['copyright_text']; ?>" placeholder="Enter copyright text">
													</div>
												</div>

												<!-- Save button -->
												<div class="d-flex justify-content-end mt-4">
													<button type="submit" name="save_settings" class="btn btn-primary">
													<i class="fa-solid fa-floppy-disk me-2"></i>Save Changes
													</button>
												</div>
												</form>
									</div>
									<!-- Card body END -->
								</div>
							</div>
							<!-- Linked account END -->
							<!-- Active logs END -->
						</div>
					</div>
					<!-- Tab content 3 END -->
				</div>
			</div>
		</div>
		<!-- Tabs Content END -->
	</div>    

		</div>
		<!-- Page main content END -->
	</div>
	<!-- Page content END -->
	
	</main>
<!-- **************** MAIN CONTENT END **************** -->
<script>
function togglePwd(id, icon) {
  const input = document.getElementById(id);
  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>
<?php include("include/script.php"); ?>

</body>

</html>