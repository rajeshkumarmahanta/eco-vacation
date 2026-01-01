<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
if (isset($_POST['create_city'])) {
    try{
    // Insert into posts table
    $insert = $db->cities()->insert([
        'city' => $_POST['city'],
        'country' => $_POST['country'],
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'City created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_city");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create city.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_city");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=view_city");
}
}
if (isset($_POST['create_country'])) {
    try{
    // Insert into posts table
    $insert = $db->country()->insert([
        'name' => $_POST['country'],
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Country created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_country");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create Country.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_country");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=view_country");
}
}
if (isset($_POST['edit_city'])) {
    try{
    $update_id = $_POST['update_id'];
    $cities = $db->cities()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $cities->update([
        'city' => $_POST['city'],
        'country' => $_POST['country'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'City update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=edit_city&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update city.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=edit_city&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=edit_city&&id=$update_id");
}
}
if (isset($_POST['edit_country'])) {
    try{
    $update_id = $_POST['update_id'];
    $country = $db->country()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $country->update([
        'name' => $_POST['country'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Country update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=edit_country&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update country.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=edit_country&&id=$update_id");
    }
}catch(Exception $e){
        $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=edit_country&&id=$update_id");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_city') {
    try{
    $delete_id = $_GET['id'];
    
    $delete = $db->cities()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'City delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_city");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete city.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_city");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=view_city");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_country') {
    try{
    $delete_id = $_GET['id'];
    $delete = $db->country()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Country delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_country");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete country.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("location.php?pageview=view_country");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("location.php?pageview=view_country");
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
            <div class="col-lg-12 mb-2">
                   <div class="card rounded-3 border p-3 pb-2">
                <!-- Nav links START -->
                <div class="offcanvas-xl offcanvas-end mt-xl-3" tabindex="-1" id="dashboardMenu">
                    <div class="offcanvas-header border-bottom p-3">
                        <h5 class="offcanvas-title">Menu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#dashboardMenu" aria-label="Close"></button>
                    </div>
                    <!-- Offcanvas body -->
                    <div class="offcanvas-body p-3 p-xl-0">
                        <!-- Nav item -->
                        <div class="navbar navbar-expand-xl">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link <?php if(empty($_GET['pageview'])) { echo "active"; } ?>" href="location.php">
                                        <i class="bi bi-geo-alt-fill me-2"></i>Locations
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_country') { echo "active"; } ?>" href="location.php?pageview=add_country">
                                        <i class="bi bi-plus me-1"></i>Add Country
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_city') { echo "active"; } ?>" href="location.php?pageview=add_city">
                                    <i class="bi bi-plus me-1"></i>Add City
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='view_country') { echo "active"; } ?>" href="location.php?pageview=view_country">
                                    <i class="bi bi-plus me-1"></i>View Country
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='view_city') { echo "active"; } ?>" href="location.php?pageview=view_city">
                                    <i class="bi bi-plus me-1"></i>View City
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Nav links END -->
            </div>
            </div>
                <div class="col-lg-12">
                   <?php
                   include("include/alert.php");
                   ?>
             <?php
                if(empty($_GET['pageview'])){?>
                 <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Location Details</h5>
                                </div>
                                <div class="card-body">
                                <table class="datatable display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Country</th>
                                        <th>City</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $cities = $db->cities()->order("id desc");
                                    $sl=1;
                                    if(count($cities)>0){
                                        foreach($cities as $city){
                                            ?>
                                            <tr>
                                                <td><?= $sl++;?></td>
                                                <td><?=$city['country'];?></td>
                                                <td><?=$city['city'];?></td>
                                            </tr>
                                        <?php
                                        }
                                    }else{?>
                                        <tr colspan="6">
                                            <td>No cities available.</td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                 </div>
                <?php
                }
                ?>
                <?php
                 if(isset($_GET['pageview']) && $_GET['pageview']=='view_country'){?>
                    <div class="card shadow">
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">Country</h5>
                        </div>
                        <div class="card-body">
                        <table class="datatable display">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Country</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $countries = $db->country()->order("id desc");
                            $sl=1;
                            if(count($countries)>0){
                                foreach($countries as $country){
                                    ?>
                                    <tr>
                                        <td><?= $sl++;?></td>
                                        <td><?=$country['name'];?></td>
                                            <td><a href="location.php?pageview=edit_country&&id=<?=$country['id'];?>" class="btn btn-primary"><i class="fas fa-edit"></i></a></td>
                                        <td><a href="location.php?pageview=delete_country&&id=<?=$country['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                    </tr>
                                <?php
                                }
                            }else{?>
                                <tr colspan="6">
                                    <td>No country available.</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                 </div>
                 <?php } ?>
                <?php
                 if(isset($_GET['pageview']) && $_GET['pageview']=='view_city'){?>
                    <div class="card shadow">
                        <div class="card-header border-bottom">
                            <h5 class="card-header-title">City</h5>
                        </div>
                        <div class="card-body">
                        <table class="datatable display">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cities = $db->cities()->order("id desc");
                            $sl=1;
                            if(count($cities)>0){
                                foreach($cities as $city){
                                    ?>
                                    <tr>
                                        <td><?= $sl++;?></td>
                                        <td><?=$city['country'];?></td>
                                        <td><?=$city['city'];?></td>
                                        <td><a href="location.php?pageview=edit_city&&id=<?=$city['id'];?>" class="btn btn-primary"><i class="fas fa-edit"></i></a></td>
                                        <td><a href="location.php?pageview=delete_city&&id=<?=$city['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                    </tr>
                                <?php
                                }
                            }else{?>
                                <tr colspan="6">
                                    <td>No city available.</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                 </div>
                 <?php } ?>
                    <?php
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_country'){?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                     <a href="javascript:window.history.back();" class="btn btn-primary">Back</a>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Country</label>
                                                <input type="text" name="country" class="form-control" placeholder="Enter Country">
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="create_country" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                    ?>
                    <?php
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_city'){?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                     <a href="javascript:window.history.back();" class="btn btn-primary">Back</a>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Country</label>
                                                 <select name="country" id="" class="form-select">
                                                    <?php
                                                    $countries = $db->country()->order("id desc");
                                                    if(count($countries)>0){
                                                        foreach($countries as $country){?>
                                                           <option value="<?= $country['name'];?>"><?= $country['name'];?></option>
                                                        <?php
                                                        }
                                                    }else{?>
                                                         <option value="" disabled selected>No country found</option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">City</label>
                                                <input type="text" name="city" class="form-control" placeholder="Enter city">
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="create_city" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                    ?>
                   <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_city'){
                        $id = $_GET['id']?? 1 ;
                        $city = $db->cities()->where("id", $id)->fetch();
                        ?>
                           <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <a href="javascript:window.history.back();" class="btn btn-primary">Back</a>
                                </div>
                                <div class="card-body">
                                   
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <input type="hidden" name="update_id" value="<?=$city['id'];?>">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Country</label>
                                                <select name="country" id="" class="form-select">
                                                    <?php
                                                    $countries = $db->country()->order("id desc");
                                                    if(count($countries)>0){
                                                        foreach($countries as $country){?>
                                                           <option value="<?= $country['name'];?>" <?php
                                                           if($country['name']==$city['country']){
                                                          echo "selected";
                                                           } ?>><?= $country['name'];?></option>
                                                        <?php
                                                        }
                                                    }else{?>
                                                        <option value="" disabled selected>No country found</option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">City</label>
                                                <input type="text" name="city" value="<?=$city['city'];?>" class="form-control" placeholder="Enter city">
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="edit_city" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                    <?php
                    }
                   ?>
                   <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_country'){
                        $id = $_GET['id']?? 1 ;
                        $country= $db->country()->where("id", $id)->fetch();
                        ?>
                           <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <a href="javascript:window.history.back();" class="btn btn-primary">Back</a>
                                </div>
                                <div class="card-body">
                                   
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <input type="hidden" name="update_id" value="<?=$country['id'];?>">
                                            
                                            <div class="col-md-6">
                                                <label class="form-label">Country</label>
                                                <input type="text" name="country" value="<?=$country['name'];?>" class="form-control" placeholder="Enter country">
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="edit_country" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                    <?php
                    }
                   ?>
                </div>
	        </div>
		</div>
		<!-- Page main content END -->
	</div>
	<!-- Page content END -->
	
	</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/script.php"); ?>

</body>

</html>