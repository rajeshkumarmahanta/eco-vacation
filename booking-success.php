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
$booking_id =intval($_GET['booking_id'] ?? 1);
$booking = $db->booking()->where('id',$booking_id)->fetch();
$user = $db->users()->where('id',$booking['user_id'])->fetch();
$property= $db->posts()->where('type','property')->where('id',$booking['property_id'])->fetch();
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
Main content START -->
<section class="pt-4">
	<div class="container">
		<div class="row">
			<div class="col-md-10 col-xl-8 mx-auto">

				<div class="card shadow">
					<!-- Image -->
                     <?php 
                     if(!empty($property['featured_image'])){?>

                         <img src="<?= IMAGE_URL.$property['featured_image'] ?>" class="rounded-top" alt="<?= $property['name'] ?? ""; ?>">
                        <?php
                     }
                     ?>

					<!-- Card body -->
					<div class="card-body text-center p-4">
						<!-- Title -->
						<h1 class="card-title fs-3">🎊 Congratulations! 🎊</h1>
						<p class="lead mb-3">Your Property has been booked</p>

						<!-- Second title -->
						<h5 class="text-primary mb-4"><a href="<?= SITE_URL.$property['slug']; ?>"><?= $property['name'] ?? ""; ?></a></h5>

						<!-- List -->
						<div class="row justify-content-between text-start mb-4">
							<div class="col-lg-5">
								<ul class="list-group list-group-borderless">
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-vr fa-fw me-2"></i>Booking ID:</span>
										<span class="h6 fw-normal mb-0"><?= "BKID".$booking_id ?></span>
									</li>
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-person fa-fw me-2"></i>Booked by:</span>
										<span class="h6 fw-normal mb-0"><?= $user['name'] ?? ""; ?></span>
									</li>
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-wallet2 fa-fw me-2"></i>Payment Status:</span>
										<span class="h6 fw-normal mb-0"><?= $booking['payment_status'] ?? ""; ?></span>
									</li>
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><span class="me-2"><?= CURRENCY ?></span>Total Price:</span>
										<span class="h6 fw-normal mb-0 currency">
                                            <span><?= CURRENCY ?></span>
                                            <span><?= $booking['price'] ?? ""; ?></span>
                                        </span>
									</li>
								</ul>
							</div>

							<div class="col-lg-5">
								<ul class="list-group list-group-borderless">
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i>Booking Date:</span>
										<span class="h6 fw-normal mb-0"><?= date("d F Y", strtotime($booking['created_at'])); ?></span>
									</li>
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-calendar fa-fw me-2"></i>Checkin Date:</span>
										<span class="h6 fw-normal mb-0"><?= date("d F Y", strtotime($booking['checkin'])); ?></span>
									</li>
									<li class="list-group-item d-sm-flex justify-content-between align-items-center">
										<span class="mb-0"><i class="bi bi-people fa-fw me-2"></i>Guests:</span>
										<span class="h6 fw-normal mb-0"><?= $booking['total_guest'] ?? ""; ?></span>
									</li>
								</ul>
							</div>
						</div>

						<!-- Button -->
						<div class="d-sm-flex justify-content-sm-end d-grid">
							<!-- Share button with dropdown -->
							<a href="<?= SITE_URL ?>" class="btn btn-light mb-0 me-2">Home
                            </a>
							<!-- Download button -->
							<a href="#" class="btn btn-primary mb-0">Download PDF</a>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</section>
<!-- =======================
Main content START -->
</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>

</body>
</html>