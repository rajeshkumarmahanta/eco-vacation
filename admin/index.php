<?php include("conn.php");
include("check-login.php"); 
$total_properties = $db->posts()->where('type','property')->where('status','published')->count('*');
$totalIncome = $db->booking()
    ->sum("price");
$totalBooking =  $db->booking()->count('*');
$totaluser =  $db->users()->count('*');
$popularPropertyIds = $db->booking()
->select("property_id, COUNT(*) AS total_bookings")
->group("property_id")
->order("total_bookings DESC")
->limit(4);
$bookings = $db->booking()
    ->order('id DESC')
    ->limit(10);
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
		<?php
		 if(!empty($_GET['pageview']) && $_GET['pageview']=='booking_details'){
			$booking_id = $_GET['booking_id'];
			$booking = $db->booking()->where('id', $booking_id)->fetch();
			$property = $db->posts()->where('id',$booking['property_id'])->fetch();
			$user = $db->users()->where('id',$booking['user_id'])->fetch();?>
			<div class="card shadow-sm mb-4">
                    <div class="card-header border-bottom d-sm-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Booking Details</h5>
						<a href="javascript:history.back();" class="btn btn-primary">Back</a>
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
		 <?php
		 }
		 if(!empty($_GET['pageview']) && $_GET['pageview']=='all_bookings'){?>
			<div class="row">
				<div class="col-12 mb-4 mb-sm-5">
					<div class="d-sm-flex justify-content-between align-items-center">
						<h1 class="h3 mb-2 mb-sm-0">All Bookings</h1>
						<a href="javascript:history.back();" class="btn btn-primary">Back</a>
					</div>
				</div>
				<div class="col-12">
					<div class="card shadow">
						<div class="card-header border-bottom">
							<h5 class="card-header-title">Page Details</h5>
						</div>
						<div class="card-body">
						<!-- Hotel room list START -->
						<div class="table-responsive border-0">
						<?php
						// -------------------- PAGINATION SETUP --------------------
						$perPage = 10; // bookings per page
						$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
						$page = max($page, 1);

						$offset = ($page - 1) * $perPage;

						// Total bookings
						$totalBookings = $db->booking()->count();
						$totalPages = ceil($totalBookings / $perPage);

						// Fetch bookings with pagination
						$bookings = $db->booking()
							->order("created_at DESC")
							->limit($perPage, $offset);
						?>

						<!-- ==================== TABLE ==================== -->
						<table class="table align-middle p-4 mb-0 table-hover table-shrink">
							<thead class="table-light">
								<tr>
									<th class="border-0 rounded-start">#</th>
									<th class="border-0">Property Name</th>
									<th class="border-0">User Name</th>
									<th class="border-0">Check In</th>
									<th class="border-0">Check Out</th>
									<th class="border-0">Booking At</th>
									<th class="border-0">Status</th>
									<th class="border-0 rounded-end">Action</th>
								</tr>
							</thead>

							<tbody class="border-top-0">
								<?php
								if ($bookings->count() > 0) {

									$sl = $offset + 1;

									foreach ($bookings as $booking) {

										$property_id = $booking['property_id'];
										$user_id     = $booking['user_id'];

										$booking_property = $db->posts('id', $property_id)->fetch();
										$booking_user     = $db->users('id', $user_id)->fetch();
								?>
								<tr>
									<td><h6 class="mb-0"><?= $sl++; ?></h6></td>

									<td>
										<h6 class="mb-0">
											<a href="<?= SITE_URL . $booking_property['slug']; ?>" target="_blank">
												<?= htmlspecialchars($booking_property['title']); ?>
											</a>
										</h6>
									</td>

									<td><?= htmlspecialchars($booking_user['name']); ?></td>

									<td><?= date('d M Y', strtotime($booking['checkin'])); ?></td>
									<td><?= date('d M Y', strtotime($booking['checkout'])); ?></td>

									<td><?= date('d M Y h:i A', strtotime($booking['created_at'])); ?></td>

									<td>
										<span class="badge text-bg-success">
											<?= ucfirst($booking['payment_status']); ?>
										</span>
									</td>

									<td>
										<a href="index.php?pageview=booking_details&&booking_id=<?= $booking['id']; ?>"
										class="btn btn-sm btn-light mb-0">View</a>
									</td>
								</tr>
								<?php
									}
								} else {
								?>
								<tr>
									<td colspan="8" class="text-center text-muted py-4">
										No bookings found!
									</td>
								</tr>
								<?php } ?>
							</tbody>
						</table>

						<!-- ==================== PAGINATION ==================== -->
						<?php if ($totalPages > 1) { ?>
						<nav class="mt-4">
							<ul class="pagination justify-content-end">

								<!-- Previous -->
								<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
									<a class="page-link" href="?pageview=all_bookings&&page=<?= $page - 1 ?>">Previous</a>
								</li>

								<?php for ($i = 1; $i <= $totalPages; $i++) { ?>
									<li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
										<a class="page-link" href="?pageview=all_bookings&&page=<?= $i ?>"><?= $i ?></a>
									</li>
								<?php } ?>

								<!-- Next -->
								<li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
									<a class="page-link" href="?pageview=all_bookings&&page=<?= $page + 1 ?>">Next</a>
								</li>

							</ul>
						</nav>
						<?php } ?>

						</div>
						<!-- Hotel room list END -->
					</div>
					</div>
				</div>
			</div>


		<?php } ?>
		<?php
		 if(empty($_GET['pageview'])){?>
			<!-- Title -->
			<div class="row">
				<div class="col-12 mb-4 mb-sm-5">
					<div class="d-sm-flex justify-content-between align-items-center">
						<h1 class="h3 mb-2 mb-sm-0">Dashboard</h1>
						<div class="d-grid"><a href="index.php?pageview=all_bookings" class="btn btn-primary-soft mb-0"><i class="bi bi-plus-lg fa-fw"></i> View Bookings</a></div>				
					</div>
				</div>
			</div>

			<!-- Counter boxes START -->
			<div class="row g-4 mb-5">
				<!-- Counter item -->
				<div class="col-md-6 col-xxl-3">
					<div class="card card-body bg-warning bg-opacity-10 border border-warning border-opacity-25 p-4 h-100">
						<div class="d-flex justify-content-between align-items-center">
							<!-- Digit -->
							<div>
								<h4 class="mb-0"><?= $total_properties ?></h4>
								<span class="h6 fw-light mb-0">Total Property</span>
							</div>
							<!-- Icon -->
							<div class="icon-lg rounded-circle bg-warning text-white mb-0"><i class="fa-solid fa-hotel fa-fw"></i></div>
						</div>
					</div>
				</div>

				<!-- Counter item -->
				<div class="col-md-6 col-xxl-3">
					<div class="card card-body bg-success bg-opacity-10 border border-success border-opacity-25 p-4 h-100">
						<div class="d-flex justify-content-between align-items-center">
							<!-- Digit -->
							<div>
								<h5 class="mb-0 currency">
									<span><?= CURRENCY ?></span>
									<span><?= $totalIncome; ?></span>
								</h5 #>
								<span class="h6 fw-light mb-0">Total Incomes</span>
							</div>
							<!-- Icon -->
							<div class="icon-lg rounded-circle bg-success text-white mb-0"><i class="fa-solid fa-hand-holding-dollar fa-fw"></i></div>
						</div>
					</div>
				</div>

				<!-- Counter item -->
				<div class="col-md-6 col-xxl-3">
					<div class="card card-body bg-primary bg-opacity-10 border border-primary border-opacity-25 p-4 h-100">
						<div class="d-flex justify-content-between align-items-center">
							<!-- Digit -->
							<div>
								<h4 class="mb-0"><?= $totaluser; ?></h4>
								<span class="h6 fw-light mb-0">Total Users</span>
							</div>
							<!-- Icon -->
							<div class="icon-lg rounded-circle bg-primary text-white mb-0"><i class="fa-solid fa-user fa-fw"></i></div>
						</div>
					</div>
				</div>

				<!-- Counter item -->
				<div class="col-md-6 col-xxl-3">
					<div class="card card-body bg-info bg-opacity-10 border border-info border-opacity-25 p-4 h-100">
						<div class="d-flex justify-content-between align-items-center">
							<!-- Digit -->
							<div>
								<h4 class="mb-0"><?= $totalBooking; ?></h4>
								<span class="h6 fw-light mb-0">Total Booking</span>
							</div>
							<!-- Icon -->
							<div class="icon-lg rounded-circle bg-info text-white mb-0"><i class="fa-solid fa-building-circle-check fa-fw"></i></div>
						</div>
					</div>
				</div>
			</div>
			<!-- Counter boxes END -->

			<!-- Hotel grid START -->
			<div class="row g-4 mb-5">
				<!-- Title -->
				<div class="col-12">
					<div class="d-flex justify-content-between">
						<h4 class="mb-0">Popular Hotels</h4>
						<a href="properties.php" class="btn btn-primary-soft mb-0">View All</a>
					</div>	
				</div>
				<?php 
				if(count($popularPropertyIds)>0){
					foreach($popularPropertyIds as $property_id){
						$pp_id = $property_id['property_id'];
						$property = $db->posts()->where('id',$pp_id)->fetch(); 	
						?>
						<div class="col-lg-6">
							<div class="card shadow p-3">
								<div class="row g-4">
									<!-- Card img -->
									<div class="col-md-3">
										<?php 
										if(!empty($property['featured_image'])){?>
											<img src="<?= IMAGE_URL.$property['featured_image']; ?>" class="rounded-2" alt="<?= $property['title']; ?>">
										<?php
										}else{
											echo "N/A";
										}
										?>
										
									</div>

									<!-- Card body -->
									<div class="col-md-9">
										<div class="card-body position-relative d-flex flex-column p-0 h-100">

											<!-- Buttons -->
											<div class="list-inline-item dropdown position-absolute top-0 end-0">
												<!-- Share button -->
												<span class="btn btn-sm btn-round btn-light" role="button" data-bs-toggle="tooltip" data-bs-title="<?= $property_id['total_bookings']." Booking in this property";?>">
													<?= $property_id['total_bookings'];?>
												</span>
											</div>

											<!-- Title -->
											<h5 class="card-title mb-0 me-5"><a href="properties.php?pageview=edit_property&&id=<?= $property['id'];?>"><?= $property['title']; ?></a></h5>
											<small><i class="bi bi-geo-alt me-2"></i><?= $property['address'].",".$property['city'].",".$property['country'];?></small>

											<!-- Price and Button -->
											<div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">
												<!-- Price -->
													<?php
														if (!empty($property['offer_percent'])) { ?>
															<div class="d-flex align-items-center">
																<h6 class="fw-normal text-success mb-0 me-1 currency">
																	<span><?= CURRENCY ?></span>
																	<span><?= $property['price'] - ($property['price'] * $property['offer_percent'] / 100) ?></span>
																</h6>
																
																<span class="text-decoration-line-through currency">
																	<span><?= CURRENCY ?></span>
																	<span><?= $property['price']; ?></span>
																</span>
															</div>
														<?php
														} else { ?>
															<div class="d-flex align-items-center">
																<h6 class="fw-normal text-success mb-0 me-1 currency">
																	<span><?= CURRENCY ?></span>
																	<span><?= $property['price']; ?></span>
																</h6>
															</div>
														<?php
														}
														?>
												<!-- Button -->
												<div class="hstack gap-2 mt-3 mt-sm-0">
													<a href="properties.php?pageview=edit_property&&id=<?= $property['id'];?>" class="btn btn-sm btn-primary-soft px-2 mb-0"><i class="bi bi-pencil-square fa-fw"></i></a>
												</div>                 
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php
					}
				}else{?>
				<p>No popular property</p>
				<?php

				}?>
			</div>
			<!-- Hotel grid END -->
			
			<!-- Widget START -->
			<div class="row g-4">
				<!-- Booking Chart START -->
				<div class="col-xxl-12">
					<!-- Chart START -->
					<div class="card shadow h-100">
						<!-- Card header -->
						<div class="card-header border-bottom">
							<h5 class="card-header-title">Monthly Booking, Earnings & Guests</h5>
						</div>

						<!-- Card body -->
						<div class="card-body">
							<!-- Content -->
							<!-- Apex chart -->
							<div id="chart" class="mt-2"></div>
						</div>
					</div>
					<!-- Chart END -->
				</div>
				<div class="col-xxl-12">
					<div class="card shadow  p-3">
						<div class="card-title">
							<h5>Recent Bookings</h5>
						</div>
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
												<td> <a href="index.php?pageview=booking_details&&booking_id=<?= $booking['id']; ?>" class="btn btn-sm btn-light mb-0">View</a> </td>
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
					</div>
				</div>
				<!-- Booking Chart END -->
			</div>	
			<!-- Widget END -->
			<?php } ?>
		</div>
		<!-- Page main content END -->
	</div>
	<!-- Page content END -->
	
	</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/script.php"); ?>
<script>
fetch('<?= SITE_URL . 'ajax/booking_status_admin.php'; ?>')
.then(res => res.json())
.then(data => {

    var options = {
        chart: {
            height: 400,
            type: 'line',
            stacked: false
        },
        series: [
            {
                name: 'Total Bookings',
                type: 'column',
                data: data.bookings
            },
            {
                name: 'Total Earnings',
                type: 'line',
                data: data.earnings
            },
            {
                name: 'Total Persons',
                type: 'line',
                data: data.persons
            }
        ],
        xaxis: {
            categories: data.months
        },
        yaxis: [
            {
                title: {
                    text: 'Bookings / Persons'
                }
            },
            {
                opposite: true,
                title: {
                    text: 'Earnings'
                }
            }
        ],
        tooltip: {
            shared: true,
            intersect: false
        }
    };

    new ApexCharts(document.querySelector("#chart"), options).render();
});
</script>
</body>

</html>