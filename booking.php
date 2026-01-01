<?php
$checkinout = [];
if (!empty($_GET['checkinout'])) {
	$checkinout = splitDateRange($_GET['checkinout']);
}
$total_guest = 1;
if (!empty($_GET['total_guest'])) {
	$total_guest =  intval($_GET['total_guest'] ?? 1);
}
$property_id =$_GET['property_id'] ?? '';
$checkin = $checkinout['start'] ?? '';
$checkout = $checkinout['end'] ?? '';
$adult = $_GET['adult'];
$children = $_GET['children'];
$baby = $_GET['baby'];
$nights = getNights($checkin, $checkout);

$property = $db->posts()->where('status','published')->where('id',$property_id)->fetch();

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
Page banner START -->
<section class="py-0">
	<div class="container">
		<!-- Card START -->
		<div class="card bg-light overflow-hidden px-sm-5">
			<div class="row align-items-center g-4">

				<!-- Content -->
				<div class="col-sm-9">
					<div class="card-body">
						<!-- Breadcrumb -->
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb breadcrumb-dots mb-0">
								<li class="breadcrumb-item"><a href="<?= SITE_URL; ?>"><i class="bi bi-house me-1"></i> Home</a></li>
								<li class="breadcrumb-item">Property detail</li>
								<li class="breadcrumb-item active">Booking</li>
							</ol>
						</nav>
						<!-- Title -->
						<h1 class="m-0 h2 card-title">Review your Booking</h1>
					</div>
				</div>	

				<!-- Image -->
				<div class="col-sm-3 text-end d-none d-sm-block">
					<img src="assets/images/element/17.svg" class="mb-n4" alt="">
				</div>
			</div>
		</div>
		<!-- Card END -->
	</div>
</section>
<!-- =======================
Page banner END -->
<section>
   <div class="container">
      <div class="row g-4 g-lg-5">
         <!-- Left side content START -->
         <div class="col-xl-7">
            <div class="vstack gap-3">
               <!-- Hotel information START -->
               <div class="card shadow">
                  <!-- Card header -->
                  <div class="card-header p-4 border-bottom">
                     <!-- Title -->
                     <h3 class="mb-0"><i class="fa-solid fa-hotel me-2"></i>Booking Details</h3>
                  </div>
                  <!-- Card body START -->
                  <div class="card-body p-4">
                     <!-- Card list START -->
                     <div class="card mb-4">
                        <div class="row align-items-center">
                           <!-- Image -->
                           <div class="col-sm-6 col-md-3">
                              
                              <?php
                              if(!empty($property['featured_image'])){?>
                              <img src="<?= IMAGE_URL.$property['featured_image']; ?>" class="card-img" alt="<?= $property['name'] ?>">
                            <?php
                              }
                               ?>
                           </div>
                           <!-- Card Body -->
                           <div class="col-sm-6 col-md-9">
                              <div class="card-body pt-3 pt-sm-0 p-0">
                                 <!-- Title -->
                                 <h5 class="card-title">
                                    <a href="<?= SITE_URL.$property['slug'] ?>"><?= $property['name'] ??''; ?></a>
                                 </h5>
                                 <p class="small mb-2">
                                    <i class="bi bi-geo-alt me-2"></i> <?= $property['address'].",".$property['city'].",".$property['country'];?>                                         
                                 </p>
                                 <!-- Rating -->
                                 <?php
                                    $rating = floatval($property['rating']); 

                                    $fullStars  = floor($rating);
                                    $halfStar   = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                                    $emptyStars = 5 - ($fullStars + $halfStar);
                                    ?>

                                    <ul class="list-inline mb-2">
                                        <li class="list-inline-item me-1 h6 fw-light mb-0">
                                            <i class="bi bi-arrow-right me-2"></i><?= $rating ?>
                                        </li>

                                        <!-- Full Stars -->
                                        <?php for ($i = 0; $i < $fullStars; $i++): ?>
                                            <li class="list-inline-item me-0 small">
                                                <i class="fa-solid fa-star text-warning"></i>
                                            </li>
                                        <?php endfor; ?>

                                        <!-- Half Star -->
                                        <?php if ($halfStar): ?>
                                            <li class="list-inline-item me-0 small">
                                                <i class="fa-solid fa-star-half-alt text-warning"></i>
                                            </li>
                                        <?php endif; ?>

                                        <!-- Empty Stars -->
                                        <?php for ($i = 0; $i < $emptyStars; $i++): ?>
                                            <li class="list-inline-item me-0 small">
                                                <i class="fa-regular fa-star text-warning"></i>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                              </div>
                           </div>
                           <div class="card">
                              <div class="card-body px-0">
                                 <div class="row">
                                    <div class="col-md-6 text-start">
                                       <h6><span class="me-2">
                                          <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                          </span>Check In :
                                       </h6>
                                    </div>
                                    <div class="col-md-6 text-end">
                                       <h6>
                                       <?php  
                                        $date = DateTime::createFromFormat('d-m-Y', $checkin);
                                        echo strtoupper($date->format('d M'));   
                                        ?></h6>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6 text-start">
                                       <h6><span class="me-2">
                                          <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                          </span>Check Out :
                                       </h6>
                                    </div>
                                    <div class="col-md-6 text-end">
                                       <h6>
                                        <?php  
                                        $date = DateTime::createFromFormat('d-m-Y', $checkout);
                                        echo strtoupper($date->format('d M'));   
                                        ?>
                                    </h6>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6 text-start">
                                      
                                        <h6><span class="me-2">
                                         <i class="fa-solid fa-moon"></i>
                                          </span>Nights :
                                       </h6>
                                    </div>
                                    <div class="col-md-6 text-end">
                                       <h6><?= $nights." Night's"; ?></h6>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6 text-start">
                                       <h6><span class="me-2">
                                          <i class="fa-solid fa-people-line"></i>
                                          </span>Guests :
                                       </h6>
                                    </div>
                                    <div class="col-md-6 text-end">
                                       <h6><?php 
                                       if($total_guest > 1){
                                            echo $total_guest." Guest's";
                                       }else{
                                        echo $total_guest." Guest";
                                       }
                                       ?></h6>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Card END -->
                  </div>
                  <!-- Card body END -->
               </div>
               <!-- Hotel information END -->
               <div class="card shadow">
                  <div class="card-body">
                     <div class="row">
                        <div class="col-md-12">
                           <ul class="list-group list-group-borderless">
                              <li class="list-group-item p-0 d-flex justify-content-between align-items-center">
                                 <span class="h6 fw-light mb-0">Property Charges</span>
                                 <span class="fs-5 currency">
                                       <span><?= CURRENCY ?></span>
                                       <span><?= $property['price'] ?? ''; ?></span>
                                 </span>
                              </li>
                              <li class="list-group-item p-0 d-flex justify-content-between align-items-center">
                                 <span class="h6 fw-light mb-0">Discount<span class="badge text-bg-danger smaller mb-0 ms-2"><?= $property['offer_percent'] ?? ''; ?>% off</span></span>
                                 <span class="fs-5 text-success currency">
                                    <span><?= CURRENCY ?></span>
                                    <span><?= $property['price'] * ($property['offer_percent'] / 100); ?></span>
                                </span>	
                              </li>
                              <li class="list-group-item p-0 d-flex justify-content-between align-items-center">
                                 <span class="h6 fw-light mb-0">Total Price</span>
                               
                                  <span class="fs-5 mb-0 currency">
                                    <span><?= CURRENCY ?></span>
                                    <span><?php
                                    $pro_price = $property['price'] - ($property['price'] * $property['offer_percent'] / 100);
                                    $final_price =  $pro_price * $nights;
                                    echo $final_price;
                                    ?></span>
                                </span>
                              </li>
                           </ul>
                        </div>
                        <div class="col-md-12">
                           <div class="d-flex justify-content-between align-items-center">
                              <span class="h5 mb-0">Payable Now</span>
                              <span class="h5 mb-0 currency">
                                <span><?= CURRENCY ?></span>
                                <span><?php
                                $pro_price = $property['price'] - ($property['price'] * $property['offer_percent'] / 100);
                                $final_price =  $pro_price * $nights;
                                echo $final_price;
                                ?></span>
                              </span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Left side content END -->
         <!-- Right side content START -->
         <aside class="col-xl-5">
            <div id="sentinel"></div>
            <div class="row g-4 sticky-top ">
               <!-- Guest detail START -->
               <div class="card shadow">
                  <!-- Card header -->
                  <div class="card-header border-bottom p-4">
                     <h4 class="card-title mb-0"><i class="bi bi-people-fill me-2"></i>Guest Details</h4>
                  </div>
                  <!-- Card body START -->
                  <div class="card-body p-4">
                     <div class="" id="responseMsg"></div>
                     <!-- Form START -->
                     <form action="" class="row g-4" id="booking_form" method="POST" enctype="multipart/form-data">
                        <?php
                        if(!empty($_SESSION['user'])){?>
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <div class="row mt-4">
                            <div class="col-lg-12">
                               <p class="mb-2">Name : <?= $user['name']; ?></p>
                               <p class="mb-2">Email : <?= $user['email']; ?></p>
                               <p class="mb-2">Phone : <?= $user['phone']; ?></p>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                        <input type="hidden" name="price" value="<?= $final_price; ?>">
                        <input type="hidden" name="checkin" value="<?= $checkin ?>">
                        <input type="hidden" name="checkout" value="<?= $checkout ?>">
                        <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                        <input type="hidden" name="total_guest" value="<?= $total_guest ?>">
                        <input type="hidden" name="adult" value="<?= $adult ?>">
                        <input type="hidden" name="children" value="<?= $children ?>">
                        <input type="hidden" name="baby" value="<?= $baby ?>">
                        <div class="col-md-12 mt-2">
                           <label class="form-label">Special request</label>
                           <textarea rows="2" class="form-control form-control-lg" name="special_request"></textarea>
                        </div>
                        <div class="col-md-12 mt-2">
                            <?php 
                            if(!empty($_SESSION['user'])){?>
                            <button type="submit" class="btn btn-primary w-100 mt-3"> Pay </button>
                            <?php

                            }else{?>
                                <button type="button" class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#alertModal">
                                    Pay
                                </button>
                                <?php
                            }
                            ?>
                        </div>
                     </form>
                  </div>
                  <!-- Card body END -->
               </div>
               <!-- Guest detail END -->
            </div>
         </aside>
         <!-- Right side content END -->
      </div>
      <!-- Row END -->
   </div>
</section>


<?php 
if (empty($_SESSION['user'])){?>
 <!-- Modal -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <p>Please <a href="<?= SITE_URL."login" ?>">login</a> or <a href="<?= SITE_URL."register" ?>">register</a></p>
        <div class="text-end">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
    </div>
  </div>
</div>
<?php
}
?>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>
<script>
document.getElementById("booking_form").addEventListener("submit", function(e) {
    e.preventDefault();
    // Confirm box
    if (!confirm("Are you sure you want to complete this booking?")) {
        return; // Stop submission
    }
    const formData = new FormData(this);

    fetch("<?= SITE_URL."ajax/booking_save.php"; ?>", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
         window.location.href = `<?= SITE_URL ?>booking-success?booking_id=${data.booking_id}`;
      } else {
            document.getElementById("responseMsg").innerHTML =
               `<div class="alert alert-danger">${data.message}</div>`;
      }
    })
    .catch(err => console.log(err));
});
</script>
</body>
</html>