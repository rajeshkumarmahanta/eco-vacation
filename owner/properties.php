<?php
include("check_login.php");
$ownerId = $owner['id'];
$property_ids = json_decode($owner['properties'], true);

$my_properties = $db->posts()
    ->where('type','property')
    ->where('id', $property_ids);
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

				<div class="card border">
					<!-- Card header -->
					<div class="card-header border-bottom">
						<h5 class="card-header-title">My Properties <span class="badge bg-primary bg-opacity-10 text-primary ms-2"><?= count($my_properties) ?></span></h5>
					</div>

					<!-- Card body START -->
					<div class="card-body vstack gap-3">
                        <?php
                        if(count($my_properties)>0){
                            foreach($my_properties as $property){?>
                                    <div class="card border p-2">
							<div class="row g-4">
								<!-- Card img -->
								<div class="col-md-3 col-lg-2">
                                      <?php
                                        if(!empty($property['featured_image'])){?>
                                        <img src="<?=IMAGE_URL.$property['featured_image'];?>" alt="<?=$property['title'];?>" class="rounded border p-2" style="height: 80px;width: 80px;">
                                        <?php
                                        }
                                        ?> 
                                </div>
	
								<!-- Card body -->
								<div class="col-md-9 col-lg-10">
									<div class="card-body position-relative d-flex flex-column p-0 h-100">
										<!-- Title -->
										<h5 class="card-title mb-0 me-5"><a href="hotel-detail.html"><?=$property['title'];?></a></h5>
										<small><i class="bi bi-geo-alt me-2"></i><?= $property['address'].",".$property['city'].",".$property['country'];?></small>

										<!-- Price and Button -->
										<div class="d-sm-flex justify-content-sm-between align-items-center mt-3 mt-md-auto">
											<!-- Button -->
											<div class="d-flex align-items-center">
                                                <h6 class="fw-normal text-success mb-0 me-1 currency">
                                                    <span><?= CURRENCY ?></span>
                                                    <span><?= $property['price'] - ($property['price'] * $property['offer_percent'] / 100) ?></span>
                                                </h6>
											</div>                
										</div>
									</div>
								</div>
							</div>
						</div>
                            <?php
                            }
                        }else{?>
                        <p>You have no properties yet!</p>
                        <?php
                        }
                        ?>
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