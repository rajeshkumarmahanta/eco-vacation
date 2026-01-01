<?php
include("check_login.php");
$ownerId = $owner['id'];
$properties = json_decode($owner['properties'], true);
$totalEarning = 0;

if (!empty($properties)) {
    $totalEarning = $db->booking()
        ->where('property_id', $properties) // ✅ NotORM auto IN
        ->sum('price');
}
$totalBookings = 0;

if (!empty($properties)) {
    $totalBookings = $db->booking()
        ->where('property_id', $properties)
        ->count('*');
}
// Date range: last 1 month from today
$end   = date('Y-m-d H:i:s');                  // NOW
$start = date('Y-m-d H:i:s', strtotime('-1 month')); // 1 month ago

$monthlyBooking = 0;

if (!empty($properties)) {
    $monthlyBooking = $db->booking()
        ->where('property_id', $properties)
        ->where('created_at BETWEEN ? AND ?', $start, $end)
        ->count('*');
}

$bookings = $db->booking()
    ->where('property_id', $properties)
    ->order('id DESC')
    ->limit(10);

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
		<!-- Title START -->
		<div class="row">
			<div class="col-12">
				<h1 class="fs-4 mb-0"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</h1>
			</div>
            <div class="col-12">
                <?php
                include("./include/alert.php");
                ?>
            </div>
		</div>	
		<!-- Title END -->

		<!-- Counter START -->
		<div class="row g-4">
			<!-- Counter item -->
			<div class="col-sm-6 col-xl-3">
				<div class="card card-body border">
					<div class="d-flex align-items-center">
						<!-- Icon -->
						<div class="icon-xl bg-success rounded-3 text-white">
							<i class="bi bi-journals"></i>
						</div>
						<!-- Content -->
						<div class="ms-3">
							<h4><?= count($properties) ?></h4>
							<span>Total Property</span>
						</div>
					</div>
				</div>
			</div>

			<!-- Counter item -->
			<div class="col-sm-6 col-xl-3">
				<div class="card card-body border">
					<div class="d-flex align-items-center">
						<!-- Icon -->
						<div class="icon-xl bg-info rounded-3 text-white">
							<i class="bi bi-graph-up-arrow"></i>
						</div>
						<!-- Content -->
						<div class="ms-3">
                            	<h4 class="currency">
                                    <span><?= CURRENCY ?></span>
                                    <span><?= $totalEarning; ?></span>
                                </h4>
							<span>Total Earning</span>
						</div>
					</div>
				</div>
			</div>

			<!-- Counter item -->
			<div class="col-sm-6 col-xl-3">
				<div class="card card-body border">
					<div class="d-flex align-items-center">
						<!-- Icon -->
						<div class="icon-xl bg-warning rounded-3 text-white">
							<i class="bi bi-bar-chart-line-fill"></i>
						</div>
						<!-- Content -->
						<div class="ms-3">
							<h4><?= $totalBookings ?></h4>
							<span>Total Booking</span>
						</div>
					</div>
				</div>
			</div>

			<!-- Counter item -->
			<div class="col-sm-6 col-xl-3">
				<div class="card card-body border">
					<div class="d-flex align-items-center">
						<!-- Icon -->
						<div class="icon-xl bg-primary rounded-3 text-white">
							<i class="bi bi-star"></i>
						</div>
						<!-- Content -->
						<div class="ms-3">
							<h4><?= $monthlyBooking; ?></h4>
							<span>This Month</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Counter END -->

		<!-- Graph START -->
		<div class="row g-4">
			<!-- Booking Chart START -->
			<div class="col-lg-7 col-xl-8">
				<!-- Chart START -->
				<div class="card border h-100">
					<!-- Card header -->
					<div class="card-header border-bottom">
						<h5 class="card-header-title">Booking Status</h5>
					</div>
					<!-- Card body -->
					<div class="card-body">
						<!-- Apex chart -->
					    <div id="bookingChart" class="mt-2"></div>
					</div>
				</div>
				<!-- Chart END -->
			</div>
			<!-- Booking Chart END -->

			<!-- Booking graph START -->
			<div class="col-lg-4">
				<div class="card border h-100">

					<!-- Card header -->
					<div class="card-header border-bottom d-flex justify-content-between align-items-center">
						<h5 class="card-header-title">Guest Type Distribution</h5>
						<a href="<?= SITE_URL."property-bookings" ?>" class="btn btn-link p-0 mb-0">View all</a>
					</div>

					<!-- Card body START -->
					<div class="card-body p-3">
						<!-- Chart -->
						<div class="col-sm-6 mx-auto">
							<div class="d-flex justify-content-center" id="guestChart"></div>
						</div>
					</div>
				</div>
			</div>
			<!-- Booking graph END -->
		</div>	
		<!-- Graph END -->

		<!-- Booking table START -->
		<div class="row">
			<div class="col-12">
				<div class="card border rounded-3">
					<!-- Card header START -->
					<div class="card-header border-bottom">
						<div class="d-sm-flex justify-content-between align-items-center">
							<h5 class="mb-2 mb-sm-0">Recent Bookings</h5>
							<a href="<?= SITE_URL."property-bookings" ?>" class="btn btn-sm btn-primary mb-0">View All</a>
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
                                            <td> <a href="<?= SITE_URL."booking-details?booking_id=".$booking['id']; ?>" class="btn btn-sm btn-light mb-0">View</a> </td>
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
		<!-- Booking table END -->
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

<script>
document.addEventListener("DOMContentLoaded", function () {

    fetch("<?= SITE_URL . 'ajax/bookings-status.php'; ?>")
        .then(res => res.json())
        .then(data => {

            if (!Array.isArray(data) || data.length === 0) {
                document.getElementById('bookingChart').innerHTML = 'No data found';
                return;
            }

            let months = [];
            let bookings = [];
            let earnings = [];

            data.forEach(row => {
                months.push(row.month);
                bookings.push(row.bookings);
                earnings.push(row.earning);
            });

            var options = {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [
                    {
                        name: 'Bookings',
                        data: bookings
                    },
                    {
                        name: 'Earnings',
                        data: earnings
                    }
                ],
                xaxis: {
                    categories: months
                },
                yaxis: [
                    {
                        title: {
                            text: 'Bookings'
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

            new ApexCharts(
                document.querySelector("#bookingChart"),
                options
            ).render();
        });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("<?= SITE_URL . 'ajax/guest-distribution.php'; ?>")
        .then(res => res.json())
        .then(data => {
            if (!data || Object.keys(data).length === 0) {
                document.getElementById('guestChart').innerHTML = 'No data found';
                return;
            }
            var options = {
                chart: {
                    type: 'donut',
                    height: 320
                },
                labels: ['Adults', 'Children', 'Babies'],
                series: [
                    data.adults,
                    data.children,
                    data.babies
                ],
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + ' Guests';
                        }
                    }
                },
                dataLabels: {
                    enabled: true
                },
            };

            new ApexCharts(
                document.querySelector("#guestChart"),
                options
            ).render();
        });
});
</script>

</body>


</html>