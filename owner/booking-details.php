<?php
include("check_login.php");
$ownerId = $owner['id'];
$properties = json_decode($owner['properties'], true);
$booking_id = $_GET['booking_id'];
$booking = $db->booking()->where('id', $booking_id)->fetch();
$property = $db->posts()->where('id',$booking['property_id'])->fetch();
$user = $db->users()->where('id',$booking['user_id'])->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    include("seo.php");
    include("style.php");
    ?>
</head>

<body>

<!-- Header START -->
<?php 
include("header.php");
?>
<!-- Header END -->

<!-- **************** MAIN CONTENT START **************** -->
<main>
	
<!-- =======================
Content START -->
<section class="pt-0">
	<div class="container vstack gap-4">
		<div class="row">
			<div class="col-12">
				<div class="card shadow-sm mb-4">
                    <div class="card-header border-bottom">
                        <h5 class="mb-0">Booking Details</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <strong>Booking ID:</strong><br>
                                <?= "#BKID".$booking['id'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Property :</strong><br>
                                <?= $property['title'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>User:</strong><br>
                                <?= $user['name'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Total Guests:</strong><br>
                                <?= $booking['total_guest'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Adults:</strong><br>
                                <?= $booking['adult'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Children:</strong><br>
                                <?= $booking['children'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Babies:</strong><br>
                                <?= $booking['babies'] ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Check-in:</strong><br>
                                <?= date('d M Y', strtotime($booking['checkin'])) ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Check-out:</strong><br>
                                <?= date('d M Y', strtotime($booking['checkout'])) ?>
                            </div>

                            <div class="col-md-4">
                                <strong>Price:</strong><br>
                                <p class="currency">
                                    <span><?= CURRENCY ?></span>
                                    <span><?= $booking['price'] ?></span>
                                </p>
                            </div>

                            <div class="col-md-4">
                                <strong>Payment Status:</strong><br>
                                <span class="badge bg-primary">
                                    <?= ucfirst($booking['payment_status']) ?>
                                </span>
                            </div>

                            <div class="col-md-4">
                                <strong>Created At:</strong><br>
                               <?= date('d M Y h:i A', strtotime($booking['created_at'])); ?>
                            </div>

                            <div class="col-md-12">
                                <strong>Special Request:</strong><br>
                                <?= $booking['special_request'] ?: 'N/A' ?>
                            </div>

                        </div>
                    </div>
                </div>

			</div>
		</div>
	</div>
</section>
<!-- =======================
Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php 
include("footer.php");
include("script.php");
?>
</body>


</html>