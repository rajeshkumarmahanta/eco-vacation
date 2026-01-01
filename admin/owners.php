<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
if (isset($_POST['create_owner'])) {
    try {
        // Handle image upload (optional)
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $image = uploadImage($_FILES['image']); // assumes your function returns the image path or filename
        }

        // Handle properties array safely
        $properties = isset($_POST['properties']) ? $_POST['properties'] : [];
        $properties_json = json_encode($properties); // store as JSON if multiple properties

        // Insert into owners table
        $insert = $db->owners()->insert([
            'name'       => $_POST['name'],
            'mail'       => $_POST['mail'],
            'phone'      => $_POST['phone'],
            'location'   => $_POST['location'],
            'image'      => $image,
            'password'      => $_POST['password'],
            'description'      => $_POST['description'],
            'tax_number'      => $_POST['tax_number'],
            'license_number'      => $_POST['license_number'],
            'properties' => $properties_json, // store as JSON string
        ]);

        if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Owner created successfully!'
            ];
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create owner.'
            ];
        }

        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("owners.php");

    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' => 'Error: ' . $e->getMessage()
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("owners.php");
    }
}
if (isset($_POST['edit_owner'])) {
    try {
        // Handle image upload (optional)
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $image = uploadImage($_FILES['image']); // assumes your function returns the image path or filename
        }else{
            $image = $_POST['old_image'];
        }

        // Handle properties array safely
        $properties = isset($_POST['properties']) ? $_POST['properties'] : [];
        $properties_json = json_encode($properties); // store as JSON if multiple properties
        $update_id = $_POST['update_id'];
        $owner = $db->owners()->where("id",$update_id)->fetch();
        $update = $owner->update([
            'name'       => $_POST['name'],
            'mail'       => $_POST['mail'],
            'phone'      => $_POST['phone'],
            'location'   => $_POST['location'],
            'image'      => $image,
            'password'      => $_POST['password'],
            'tax_number'      => $_POST['tax_number'],
            'license_number'      => $_POST['license_number'],
            'description'      => $_POST['description'],
            'properties' => $properties_json, // store as JSON string
        ]);

        if ($update) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Owner update successfully!'
            ];
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'No changes and failed to update owner.'
            ];
        }

        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("owners.php?pageview=edit_owner&&id=".$update_id);

    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' => 'Error: ' . $e->getMessage()
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
         redirectTo("owners.php?pageview=edit_owner&&id=".$update_id);
    }
}
if (isset($_GET['pageview']) && $_GET['pageview'] == 'delete_owner' && isset($_GET['id'])) {
    try {
        $id = $_GET['id'];

        // Run delete query (assuming you're using NotORM)
        $owner = $db->owners()->where('id', $id);
        $delete = $owner->delete(); // <-- This actually performs deletion

        if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Owner deleted successfully!'
            ];
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete owner.'
            ];
        }

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("owners.php");

    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' => 'Error: ' . $e->getMessage()
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("owners.php");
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
            <div class="row">
                <div class="col-12 mb-4 mb-sm-5">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <h1 class="h3 mb-3 mb-sm-0">Owners</h1>
                            <div class="d-flex ">
                                <a href="owners.php?pageview=add_owner" class="btn btn-primary mb-0 me-2"><i class="bi bi-plus me-2"></i>Add owner</a>
                                <a href="owners.php" class="btn btn-primary mb-0">Owners</a>
                        </div>					
					</div>
				</div>
                <div class="col-lg-12">
                   <?php
                   include("include/alert.php");
                   ?>
                   </div>
                </div>
                <div class="row g-4">
                     <?php
                if(empty($_GET['pageview'])){?>
				<!-- Card item -->
                 <?php
                 $owners = $db->owners()->order('id desc');
                 if(count($owners)>0){
                 foreach($owners as $owner){?>
                <div class="col-md-6 col-lg-4 col-xxl-3">
					<div class="card border h-100">
						<!-- Dropdown button -->
						<div class="dropdown position-absolute top-0 end-0 m-3">
							<a href="#" class="btn btn-sm btn-light btn-round small mb-0" role="button" id="dropdownShare2" data-bs-toggle="dropdown" aria-expanded="false">
								<i class="bi bi-three-dots fa-fw"></i>
							</a>
							<!-- dropdown button -->
							<ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare2">
								<li><a class="dropdown-item" href="owners.php?pageview=edit_owner&&id=<?=$owner['id'];?>" ><i class="bi bi-pencil-square fa-fw me-2"></i>Edit</a></li>
								<li><a class="dropdown-item" href="owners.php?pageview=delete_owner&&id=<?=$owner['id'];?>" onclick="return confirm('Are you sure to delete ?')"><i class="bi bi-trash fa-fw me-2" ></i>Remove</a></li>
							</ul>
						</div>
						<!-- Card body -->
						<div class="card-body text-center pb-0">
							<!-- Avatar Image -->
							<div class="avatar avatar-xl flex-shrink-0 mb-3">
                                <?php 
                                    if(!empty($owner['image'])){?>
                                        <img class="avatar-img rounded-circle" src="<?=IMAGE_URL.$owner['image'];?>" alt="avatar">
                                    <?php
                                    }else{?>
                                        <div class="avatar-img rounded-circle bg-<?=getRandomBootstrapColor();?> bg-opacity-10">
                                            <span class="text-<?=getRandomBootstrapColor();?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
                                              <?=  getInitials($owner['name']);?>
                                            </span>
                                    </div>
                                      
                                    <?php
                                    }
                                ?>
								
							</div>
							<!-- Title -->
							<h5 class="mb-1"><?=$owner['name'];?></h5>
							<small><i class="bi bi-geo-alt me-1"></i><?=$owner['location']?></small>
							<!-- Info and rating -->
							<div class="d-flex justify-content-between mt-3">
								<h6 class="mb-0 small"><span class="fw-light">Total property:</span> 
                                <?php
                                    $assign_properties = json_decode($owner['properties'], true);
                                    // Ensure it's an array before counting
                                    if (is_array($assign_properties)) {
                                        $count_assigned = count($assign_properties);
                                        echo $count_assigned;
                                    } else {
                                        echo "0";
                                    }
                                ?></h6>
                              
								<h6 class="mb-0 small">4.3<i class="fa-solid fa-star text-warning ms-1"></i></h6>
							</div>
						</div>
						<!-- card footer -->
						<div class="card-footer d-flex gap-3 align-items-center">
							<a href="owners.php?pageview=view_owner&&id=<?=$owner['id'];?>" class="btn btn-sm btn-primary-soft mb-0 w-100">View detail</a>
							<a href="owners.php?pageview=delete_owner&&id=<?=$owner['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-sm btn-light flex-shrink-0 mb-0"><i class="bi bi-trash"></i></a>
						</div>
					</div>
				</div>
                <?php
                 }
                }else{
                    echo "<p class='text-danger'>No owners found.</p>";
                }
                 ?>
				
                <?php } ?>
                <?php if(!empty($_GET['pageview']) && $_GET['pageview']=='add_owner'){?>
                     <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Owner Details</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Password</label>
                                                <input type="text" name="password" class="form-control" placeholder="Enter password">
                                            </div>
                                              <!-- Featured Image -->
                                            <div class="col-md-6">
                                                <label class="form-label">Image</label>
                                                <input type="file" name="image" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Location</label>
                                                <input type="text" name="location" class="form-control" placeholder="Enter location">
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="col-md-6">
                                                <label class="form-label">Mail</label>
                                                <input type="text" name="mail" class="form-control" placeholder="Enter mail">
                                            </div>

                                            <!-- Slug -->
                                            <div class="col-md-6">
                                                <label class="form-label">Phone</label>
                                                <input type="text" name="phone" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Tax Number</label>
                                                <input type="text" value="<?=$owner['tax_number'];?>" name="tax_number" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">License Number</label>
                                                <input type="text" value="<?=$owner['license_number'];?>" name="license_number" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control"><?=$owner['description'];?></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                <?php
                                                $properties = $db->posts()->where('type','property')->where('status','published');
                                                if(count($properties)>0){
                                                    foreach($properties as $property){?>
                                                    
                                                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                                          <div class="input-group mb-3">
                                                            <div class="input-group-text">
                                                                <input class="form-check-input mt-0" type="checkbox" id="property<?=$property['id'];?>" name="properties[]" value="<?=$property['id'];?>">
                                                            </div>
                                                            <label for="property<?=$property['id'];?>" class="form-control"><?=$property['name'];?></label>
                                                        </div>
                                                        </div>
                                                   
                                                
                                                <?php
                                                }
                                                }else{
                                                    echo "<p class='text-danger'>No properties found. Please add properties first.</p>";
                                                }
                                                
                                                ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="create_owner" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                <?php 
                }    
                ?>
                 <?php if(!empty($_GET['pageview']) && $_GET['pageview']=='edit_owner'){
                    $id = $_GET['id'];
                    $owner = $db->owners()->where("id",$id)->fetch();
                    ?>
                         <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Owner Details</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <input type="hidden" value="<?=$owner['id'];?>" name="update_id">
                                        <div class="row g-3">
                                            <!-- Title -->
                                            <div class="col-md-12">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" value="<?=$owner['name'];?>" class="form-control" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Password</label>
                                                <input type="text" name="password" value="<?=$owner['password'];?>" class="form-control" placeholder="Enter password">
                                            </div>
                                                 <div class="col-md-6">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" value="<?=$owner['location'];?>" name="location" class="form-control" placeholder="Enter location">
                                                </div>
                                              <!-- Featured Image -->
                                            <div class="col-md-6">
                                                <label class="form-label">Image</label>
                                                <input type="file" name="image" class="form-control">
                                                <input type="hidden" value="<?=$owner['image'];?>" name="old_image">
                                            </div>
                                            <div class="col-md-6">
                                              <?php
                                                if(!empty($owner['image'])){?>
                                                <img src="<?=IMAGE_URL.$owner['image'];?>" alt="owner image" class="img-fluid rounded mt-2" style="max-height: 100px;">
                                                <?php } ?>
                                            </div>
                                       

                                            <!-- Subtitle -->
                                            <div class="col-md-6">
                                                <label class="form-label">Mail</label>
                                                <input type="text" value="<?=$owner['mail'];?>" name="mail" class="form-control" placeholder="Enter mail">
                                            </div>

                                            <!-- Slug -->
                                            <div class="col-md-6">
                                                <label class="form-label">Phone</label>
                                                <input type="text" value="<?=$owner['phone'];?>" name="phone" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Tax Number</label>
                                                <input type="text" value="<?=$owner['tax_number'];?>" name="tax_number" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">License Number</label>
                                                <input type="text" value="<?=$owner['license_number'];?>" name="license_number" class="form-control" placeholder="Enter phone">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control"><?=$owner['description'];?></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                <?php
                                                    $selected = json_decode($owner['properties'], true);
                                                    if (!is_array($selected)) {
                                                        $selected = [];
                                                    }

                                                    $properties = $db->posts()->where('type', 'property')->where('status', 'published');

                                                    if (count($properties) > 0) {
                                                        foreach ($properties as $property) {
                                                            $checked = in_array($property['id'], $selected) ? 'checked' : '';
                                                            ?>
                                                            <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-text">
                                                                        <input class="form-check-input mt-0" <?=$checked;?> type="checkbox" id="property<?=$property['id'];?>" name="properties[]" value="<?=$property['id'];?>">
                                                                    </div>
                                                                    <label for="property<?=$property['id'];?>" class="form-control"><?=$property['name'];?></label>
                                                                </div>
                                                            </div>
                                                            <?php
                                                        }
                                                    } else {
                                                        echo "<p class='text-danger'>No properties found. Please add properties first.</p>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="edit_owner" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                    <?php } ?>
                    <?php if(!empty($_GET['pageview']) && $_GET['pageview']=='view_owner'){
                        $id=intval($_GET['id']);
                        $owner = $db->owners()->where("id",$id)->fetch();
                        ?>
                                <!-- Counter START -->
                                <div class="row g-4 mb-4">
                                    <!-- Counter item -->
                                    <div class="col-lg-4">
                                        <div class="card card-body border border-primary bg-primary bg-opacity-10 border-opacity-25 p-4 h-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <!-- Digit -->
                                                <div>
                                                    <h3 class="mb-0 fw-bold">
                                                        <?php
                                                              $assign_properties = json_decode($owner['properties'], true);
                                                              // Ensure it's an array before counting
                                                              if (is_array($assign_properties)) {
                                                                  $count_assigned = count($assign_properties);
                                                                  echo $count_assigned;
                                                              } else {
                                                                  echo "0";
                                                              }
                                                        ?>
                                                    </h3>
                                                    <span class="mb-0 h6 fw-light">Total property</span>
                                                </div>
                                                <!-- Icon -->
                                                <div class="icon-lg rounded-circle flex-shrink-0 bg-primary text-white mb-0"><i class="fa-solid fa-hotel fa-fw"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Counter item -->
                                    <div class="col-lg-4">
                                        <div class="card card-body border border-warning bg-warning bg-opacity-10 border-opacity-25 p-4 h-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <!-- Digit -->
                                                <div>
                                                    <h3 class="mb-0 fw-bold">56</h3>
                                                    <span class="mb-0 h6 fw-light">Booking this month</span>
                                                </div>
                                                <!-- Icon -->
                                                <div class="icon-lg rounded-circle flex-shrink-0 bg-warning text-white mb-0"><i class="fa-regular fa-calendar-days fa-fw"></i></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Counter item -->
                                    <div class="col-lg-4">
                                        <div class="card card-body border border-success bg-success bg-opacity-10 border-opacity-25 p-4 h-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <!-- Digit -->
                                                <div>
                                                    <h3 class="mb-0 fw-bold">$2486.95</h3>
                                                    <span class="mb-0 h6 fw-light">Earning this month</span>
                                                </div>
                                                <!-- Icon -->
                                                <div class="icon-lg rounded-circle flex-shrink-0 bg-success text-white mb-0"><i class="fa-solid fa-money-bill-trend-up fa-fw"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Counter END -->

                                <div class="row g-4 mb-5">
                                    <!-- Agent info START -->
                                    <div class="col-md-4 col-xxl-3">
                                        <div class="card bg-light">
                                            <!-- Dropdown button -->
                                            <div class="dropdown position-absolute top-0 end-0 m-3">
                                                <a href="#" class="btn btn-sm btn-white btn-round lh-lg mb-0" role="button" id="dropdownShare1" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-three-dots fa-fw"></i>
                                                </a>
                                                <!-- dropdown button -->
                                                <ul class="dropdown-menu dropdown-w-sm dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare1">
                                                    <li><a class="dropdown-item" href="#"><i class="bi bi-pencil-square fa-fw me-2"></i>Edit</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="bi bi-trash fa-fw me-2"></i>Remove</a></li>
                                                </ul>
                                            </div>
                                            <!-- Card body -->
                                            <div class="card-body text-center">
                                                <!-- Avatar Image -->
                                                <div class="avatar avatar-xl flex-shrink-0 mb-3">
                                                <?php 
                                                    if(!empty($owner['image'])){?>
                                                        <img class="avatar-img rounded-circle" src="<?=IMAGE_URL.$owner['image'];?>" alt="avatar">
                                                    <?php
                                                    }else{?>
                                                        <div class="avatar-img rounded-circle bg-<?=getRandomBootstrapColor();?> bg-opacity-10">
                                                            <span class="text-<?=getRandomBootstrapColor();?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
                                                            <?=  getInitials($owner['name']);?>
                                                            </span>
                                                    </div>
                                                    
                                                    <?php
                                                    }
                                                ?>
                                                </div>
                                                <!-- Title -->
                                                <h5 class="mb-2 text-capitalize"><?=  $owner['name'];?></h5>
                                                <!-- <ul class="list-inline small mb-0">
                                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                                    <li class="list-inline-item me-0"><i class="fa-solid fa-star text-warning"></i></li>
                                                    <li class="list-inline-item"><i class="fa-solid fa-star-half-alt text-warning"></i></li>
                                                </ul> -->
                                            </div>
                                            <!-- Card footer -->
                                            <div class="card-footer bg-light border-top">
                                                <h6 class="mb-3">Contact Details</h6>
                                                <!-- Email id -->
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                                                    <div class="ms-2 overflow-hidden">
                                                        <small>Email id</small>
                                                        <h6 class="fw-normal small mb-0"><a href="#"><?=$owner['mail'];?></a></h6>
                                                    </div>
                                                </div>

                                                <!-- Phone -->
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                                                    <div class="ms-2">
                                                        <small>Phone</small>
                                                        <h6 class="fw-normal small mb-0"><a href="#"><?=$owner['phone'];?></a></h6>
                                                    </div>
                                                </div>

                                                <!-- Phone -->
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="icon-md bg-mode h6 mb-0 rounded-circle flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                                                    <div class="ms-2">
                                                        <small>Address</small>
                                                        <h6 class="fw-normal small mb-0"><?=$owner['location'];?></h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Agent info END -->

                                    <div class="col-md-8 col-xxl-9">
                                        <!-- Personal info START -->
                                        <div class="card shadow">
                                            <!-- Card header -->
                                            <div class="card-header border-bottom">
                                                <h5 class="mb-0">Personal Information</h5>
                                            </div>
                                            <!-- Card body -->
                                            <div class="card-body">
                                                <div class="row">
                                                    <!-- Information item -->
                                                    <div class="col-md-6">
                                                        <ul class="list-group list-group-borderless">
                                                            <li class="list-group-item mb-3">
                                                                <span>Full Name:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0"><?php
                                                                    if(!empty($owner['name'])){
                                                                        echo $owner['name'];
                                                                    }else{
                                                                        echo 'N/A';
                                                                    }
                                                                    ?></span>
                                                            </li>                        
                                                            <li class="list-group-item mb-3">
                                                                <span>Mobile Number:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0"><?php
                                                                      if(!empty($owner['phone'])){
                                                                        echo $owner['phone'];
                                                                    }else{
                                                                        echo 'N/A';
                                                                    }
                                                                    ?></span>
                                                            </li>

                                                            <li class="list-group-item mb-3">
                                                                <span>License Number:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0"><?php
                                                                  if(!empty($owner['license_number'])){
                                                                    echo $owner['license_number'];
                                                                }else{
                                                                    echo 'N/A';
                                                                }
                                                                ?></span>
                                                            </li>

                                                            <li class="list-group-item mb-3">
                                                                <span>Tax Number:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0"><?php
                                                                if(!empty($owner['tax_number'])){
                                                                    echo $owner['tax_number'];
                                                                }else{
                                                                    echo 'N/A';
                                                                }
                                                                ?></span>
                                                            </li>
                                                        </ul>
                                                    </div>
                        
                                                    <!-- Information item -->
                                                    <div class="col-md-6">
                                                        <ul class="list-group list-group-borderless">
                                                            <li class="list-group-item mb-3">
                                                                <span>Email ID:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0">
                                                                    <?php
                                                                    if(!empty($owner['mail'])){
                                                                        echo $owner['mail'];
                                                                    }else{
                                                                        echo 'N/A';
                                                                    }
                                                                    ?></span>
                                                            </li>
                                                            <li class="list-group-item mb-3">
                                                                <span>Location:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0">
                                                                <?php 
                                                                if(!empty($owner['location'])){
                                                                    echo $owner['location'];
                                                                }else{
                                                                    echo 'N/A';
                                                                }    
                                                                ?></span>
                                                            </li>
                        
                                                            <li class="list-group-item mb-3">
                                                                <span>Joining Date:</span>
                                                                <span class="h6 fw-normal ms-1 mb-0"><?=formatDate($owner['created_at']);?></span>
                                                            </li>
                                                            <li class="list-group-item mb-3 d-flex align-items-center">
                                                                <span class="me-2">Password:</span>

                                                                <div class="input-group" style="width: 250px;">
                                                                    <input type="password" id="passwordInput" class="form-control"
                                                                        value="<?=htmlspecialchars($owner['password']);?>" readonly>
                                                                    <span class="input-group-text" id="toggleIcon" style="cursor:pointer;">
                                                                    <i class="bi bi-eye"></i>
                                                                    </span>
                                                                </div>
                                                                </li>
                                                        </ul>
                                                    </div>
                        
                                                    <!-- Information item -->
                                                    <div class="col-12">
                                                        <ul class="list-group list-group-borderless">
                                                            <li class="list-group-item">
                                                                <span>Description: </span>
                                                                <p class="h6 fw-normal mb-0">
                                                                <?php if(!empty($owner['description'])){
                                                                    echo $owner['description'];
                                                                }else{
                                                                    echo 'No Description';
                                                                }    
                                                                ?>
                                                                </p>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Personal info END -->
                                    </div>
                                </div> <!-- Row END -->

                                <!-- Hotel list START -->
                                <div class="row g-4">
                                    <!-- Title -->
                                    <div class="col-12">
                                        <h4 class="mb-0">Property list</h4>
                                    </div>

                                    <?php
                                        $assign_properties = json_decode($owner['properties'], true); 

                                        if (is_array($assign_properties) && count($assign_properties) > 0) {
                                            $assignedData = $db->posts()->where("type","property")->where('id', $assign_properties);
                                            foreach ($assignedData as $property) {?>
                                                <!-- Hotel item -->
                                                        <div class="col-lg-6">
                                                            <div class="card shadow p-3">
                                                                <div class="row g-4">
                                                                    <!-- Card img -->
                                                                    <div class="col-sm-3">
                                                                        <?php 
                                                                        if(!empty($property['featured_image'])){?>
                                                                        <img src="<?=IMAGE_URL.$property['featured_image'];?>" class="rounded-2 w-100 object-fit-cover" style="height: 80px;" alt="Card image">
                                                                        <?php
                                                                        }else{?>
                                                                            <img src="<?=IMAGE_URL."1761906367.jpg"?>" style="height: 80px;" class="rounded-2 w-100 object-fit-cover" alt="Card image">
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                        
                                                                    </div>
                                            
                                                                    <!-- Card body -->
                                                                    <div class="col-sm-9">
                                                                        <div class="card-body position-relative d-flex flex-column p-0 h-100">
                                                                            <!-- Buttons -->
                                                                            <div class="list-inline-item dropdown position-absolute top-0 end-0">
                                                                                <!-- Share button -->
                                                                                <a href="#" class="btn btn-sm btn-round btn-light" role="button" id="dropdownAction1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="bi bi-three-dots-vertical"></i>
                                                                                </a>
                                                                                <!-- dropdown button -->
                                                                                <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownAction1">
                                                                                    <li><a class="dropdown-item" href="properties.php?pageview=edit_property&&id=<?=$property['id'];?>"><i class="bi bi-pencil-square me-1"></i>Edit</a></li>
                                                                                    <li><a class="dropdown-item" href="properties.php?pageview=delete_property&&id=<?=$property['id'];?>" onclick="return confirm('Are you sure to delete ?')"><i class="bi bi-trash me-1"></i>Remove</a></li>
                                                                                </ul>
                                                                            </div>
                                            
                                                                            <!-- Title -->
                                                                            <h5 class="card-title mb-0 me-5"><a target="_blank" href="<?=SITE_URL.$property['slug'];?>"><?=$property['name'];?></a></h5>
                                                                            <small><i class="bi bi-geo-alt me-2"></i><?=$property['address'];?></small>
                                            
                                                                            <!-- Price and Button -->
                                                                            <div class="d-flex justify-content-between align-items-center mt-3 mt-md-auto">
                                                                                <!-- Price -->
                                                                                <div class="d-flex align-items-center">
                                                                                    <h5 class="fw-bold mb-0 me-1"><?=CURRENCY.$property['price'];?></h5>
                                                                                    <span class="mb-0 me-2">/day</span>
                                                                                </div>
                                                                                <!-- Button -->
                                                                                <a href="<?=SITE_URL.$property['slug'];?>" target="_blank" class="btn btn-sm btn-primary px-2 mb-0"><i class="bi bi-eye fa-fw me-1"></i>View</a>    
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                            <?php
                                            }
                                        } else {
                                            echo "No properties assigned.";
                                        }
                                        ?>
                                    
                                </div>
                                <!-- Hotel list END -->
                    <?php } ?>
			    </div>
	        </div>
		</div>
		<!-- Page main content END -->
	</div>
	<!-- Page content END -->
	
	</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/script.php"); ?>

<script>
document.getElementById("toggleIcon").onclick = function() {
  const input = document.getElementById("passwordInput");
  const icon = this.querySelector("i");
  if (input.type === "password") {
    input.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    input.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
};
</script>
</body>

</html>