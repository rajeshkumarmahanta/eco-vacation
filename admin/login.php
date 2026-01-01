<?php
include("conn.php");
// ✅ Generate CAPTCHA only when page is loaded via GET (not POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $captcha = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
    $_SESSION['captcha'] = $captcha;
}
if (isset($_POST['admin_login'])) {
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$captcha_input = trim($_POST['captcha_input']);

if (empty($email) || empty($password) || empty($captcha_input)) {
setcookie('login_msg', "Please fill all fields including captcha.", time() + 5);
header("Location: login.php");
exit;
}

// ✅ Correct CAPTCHA validation
if (!isset($_SESSION['captcha']) || strcasecmp($_SESSION['captcha'], $captcha_input) !== 0) {
setcookie('login_msg', "Invalid captcha entered.", time() + 5);
header("Location: login.php");
exit;
}

$admin = $db->admin()->where("email", $email)->fetch();

if ($admin) {
if ($password == $admin['password']) {
	$_SESSION['admin_id'] = $admin['id'];
	$_SESSION['admin_name'] = $admin['name'];
	$_SESSION['admin_email'] = $admin['email'];

	unset($_SESSION['captcha']); // clear after login

	header("Location: index.php");
	exit;
} else {
	setcookie('login_msg', "Invalid password.", time() + 5);
	header("Location: login.php");
	exit;
}
} else {
setcookie('login_msg', "No admin found with this email.", time() + 5);
header("Location: login.php");
exit;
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
	<meta name="author" content="StackBros">
	<?php include("include/seo.php") ?>
	<?php include("include/stylesheet.php") ?>
</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
	
<!-- =======================
Main Content START -->
<section class="vh-xxl-100">
	<div class="container h-100 d-flex px-0 px-sm-4">
		<div class="row justify-content-center align-items-center m-auto">
			<div class="col-12">
				<div class="bg-mode shadow rounded-3 overflow-hidden">
					<div class="row g-0">
						<!-- Vector Image -->
						<div class="col-lg-6 d-flex align-items-center order-2 order-lg-1">
							<div class="p-3 p-lg-5">
								<img src="<?=STATIC_URL;?>images/element/signin.svg" alt="">
							</div>
							<!-- Divider -->
							<div class="vr opacity-1 d-none d-lg-block"></div>
						</div>
		
						<!-- Information -->
						<div class="col-lg-6 order-1">
							<div class="p-4 p-sm-7">
								<!-- Logo -->
								<?php
                                    $favicon =$db->website_settings()->where("id", 1)->fetch();
                                ?>
								<a href="<?=SITE_URL;?>">
									<img class="h-50px mb-4" src="<?= IMAGE_URL.$favicon['favicon'] ?>" alt="logo">
								</a>
								<!-- Title -->
								<h1 class="mb-2 h3">Welcome back</h1>
								<?php 
								if(!empty($_COOKIE['login_msg'])){?>
								<p class="text-danger"><?=$_COOKIE['login_msg'];?></p>
								<?php
								}
								?>
								<!-- Form START -->
																
								<form class="mt-4 text-start" action="" method="post">
									<!-- Email -->
									<div class="mb-3">
										<label class="form-label">Enter email id</label>
										<input type="email" name="email" class="form-control">
									</div>

									<div class="mb-3 position-relative">
										<label class="form-label">Enter password</label>
										<input class="form-control" name="password" type="password" id="psw">
										<span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
											<i class="fas fa-eye-slash p-2"
												onclick="this.classList.toggle('fa-eye-slash'); this.classList.toggle('fa-eye'); psw.type = psw.type === 'password' ? 'text' : 'password';"
												style="cursor:pointer"></i>
										</span>
									</div>

									<!-- CAPTCHA -->
									<div class="mb-3">
										<label class="form-label">Enter Captcha</label>
										<div class="row">
											<div class="col-md-4">
												<strong  readonly class="form-control rounded"><?= $_SESSION['captcha']; ?></strong>
											</div>
											<div class="col-md-6">
												<input type="text" name="captcha_input" class="form-control" placeholder="Enter captcha shown left side">
											</div>
											<div class="col-md-2">
												<button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
													<i class="fa-solid fa-rotate-right"></i>
												</button>
											</div>
										</div>
									</div>

									<div>
										<button type="submit" name="admin_login" class="btn btn-primary w-100 mb-0">Login</button>
									</div>

									<div class="text-primary-hover text-body mt-3 text-center">
										Copyrights ©2025 Eco Vacations.
										Build by <a href="#" class="text-body">streamlinesolutions.ltd.</a>.
									</div>
								</form>
								
								<!-- Form END -->
							</div>		
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- =======================
Main Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- Back to top -->
<div class="back-top"></div>

<?php include("include/script.php") ?>

</body>

</html>