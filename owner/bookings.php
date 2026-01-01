<?php
include("check_login.php");
$ownerId = $owner['id'];
$properties = json_decode($owner['properties'], true);

$bookings = $db->booking()->where('property_id', $properties)->order("id desc");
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
				<div class="card border rounded-3">
					<!-- Card header START -->
					<div class="card-header border-bottom">
						<div class="d-sm-flex justify-content-between align-items-center">
							<h5 class="mb-2 mb-sm-0">My Property Bookings</h5>
							<span class="btn btn-sm btn-primary mb-0"><?= "Total Bookings ".count($bookings) ?></span>
						</div>
					</div>
					<!-- Card header END -->

					<!-- Card body START -->
					<div class="card-body">
						<!-- Hotel room list START -->
						<div class="table-responsive border-0">
							<table class="table align-middle p-4 mb-0 table-hover table-shrink">
								<!-- Table head -->
								<thead class="table-light">
									<tr>
										<th scope="col" class="border-0 rounded-start">#</th>
										<th scope="col" class="border-0">Property Name</th>
										<th scope="col" class="border-0">User Name</th>
										<th scope="col" class="border-0">Check In </th>
										<th scope="col" class="border-0">Check Out </th>
										<th scope="col" class="border-0">Booking At</th>
										<th scope="col" class="border-0">Status</th>
										<th scope="col" class="border-0 rounded-end">Action</th>
									</tr>
								</thead>

								<!-- Table body START -->
								<tbody class="border-top-0">
								
                                    <?php 
                                    if(count($bookings)>0){
                                        $sl=1;
                                        foreach($bookings as $index=>$booking){
                                        $property_id = $booking['property_id'];
                                        $user_id = $booking['user_id'];
                                        $booking_property = $db->posts('id',$property_id)->fetch();
                                        $booking_user = $db->users('id',$user_id)->fetch();
                                        ?>
                                        <tr>
                                            <td> <h6 class="mb-0"><?= $sl++; ?></h6> </td>
                                            <td> <h6 class="mb-0"><a href="<?= SITE_URL.$booking_property['slug']; ?>" target="_blank"><?= $booking_property['title']; ?></a></h6> </td>
                                            <td> <?= $booking_user['name'] ?></td>
                                            <td><?= date('d M Y', strtotime($booking['checkin'])); ?></td>
                                            <td><?= date('d M Y', strtotime($booking['checkout'])); ?></td>
                                            <td> <?= date('d M Y h:i A', strtotime($booking['created_at'])); ?></td>
                                            <td> <div class="badge text-bg-success"><?= $booking['payment_status'] ?></div> </td>
                                            <td> <a href="<?= SITE_URL."booking-details?booking_id=".$booking_user['id']; ?>" class="btn btn-sm btn-light mb-0">View</a> </td>
									    </tr>
                                        <?php
                                        }

                                    }else{?>
                                    <p>No Booking yet!</p>
                                    <?php
                                    }
                                    ?>

								</tbody>
								<!-- Table body END -->
							</table>
						</div>
						<!-- Hotel room list END -->
					</div>
					<!-- Card body END -->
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