<?php
if (empty($_SESSION['user'])) {
    $cookie = [
        'color' => 'danger',
        'msg' => "Please login or register !"
    ];
    // Set cookie for 5 seconds
    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
    redirectTo(SITE_URL . "login");
}
$user_id = $user['id'];
$bookings = $db->booking()->where("user_id", $user_id)->order("id DESC");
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
                        <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar">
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

                        <div class="card border bg-transparent">
                            <!-- Card header -->
                            <div class="card-header bg-transparent border-bottom">
                                <h4 class="card-header-title">My Bookings</h4>
                            </div>

                            <!-- Card body START -->
                            <div class="card-body p-3">
                                  <div class="tab-pane fade show active" id="tab-1">
                                        <h6>Total booking (<?= count($bookings) ?>)</h6>
                                        <?php 
                                        if(count($bookings)>0){
                                            foreach($bookings as $booking){
                                                $property = $db->posts()->where("type","property")->where('id',$booking['property_id'])->fetch();
                                            ?>
                                            <div class="card border mb-4">
                                            <!-- Card header -->
                                            <div class="card-header border-bottom d-md-flex justify-content-md-between align-items-center">
                                                <!-- Icon and Title -->
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle overflow-hidden flex-shrink-0">
                                                        <?php 
                                                        if(!empty($property['featured_image'])){?>
                                                           <img src="<?= IMAGE_URL.$property['featured_image'] ?>" class="icon-lg " alt="<?= $property['name'] ?>">
                                                        <?php
                                                        }
                                                        ?>
                                                        
                                                    </div>
                                                    <!-- Title -->
                                                    <div class="ms-2">
                                                        <h6 class="card-title mb-0"><a href="<?= SITE_URL.$property['slug'] ?? '' ?>"><?= $property['name'] ?? '' ?></a></h6>
                                                        <ul class="nav nav-divider small">
                                                            <li class="nav-item">Booking ID: <?= "BKID".$booking['id']; ?></li>
                                                           
                                                        </ul>
                                                    </div>
                                                </div>

                                                <!-- Button -->
                                                <div class="mt-2 mt-md-0">
                                                    <a href="#" class="btn btn-primary-soft mb-0">Download PDF</a>
                                                </div>
                                            </div>
                                            <!-- Card body -->
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-sm-6 col-md-4">
                                                        <span>Checkin</span>
                                                        <h6 class="mb-0"><?= $booking['checkin']; ?></h6>
                                                    </div>

                                                    <div class="col-sm-6 col-md-4">
                                                        <span>Checkout</span>
                                                        <h6 class="mb-0"><?=  $booking['checkout']; ?></h6>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <span>Booked by</span>
                                                        <h6 class="mb-0"><?= $user['name']; ?></h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                            }
                                        }else{
                                             echo "<p>No bookings yet !.</p>"; 
                                        }
                                        ?>
                                        

                                    </div>
                            </div>
                            <!-- Card body END -->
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



</body>

</html>