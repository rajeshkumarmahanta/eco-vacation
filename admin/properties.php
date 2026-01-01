<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
// Handle blog selection
$selected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch all blogs for dropdown
$properties = $db->posts()->where("type", "property")->order("id DESC");

// Fetch selected blog data
$property = null;
if ($selected_id) {
    $property = $db->posts()->where("id", $selected_id)->fetch();
}
$selected_category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Fetch all blogs for dropdown
$categories = $db->post_category()->where("category_for", "property")->order("id DESC");

// Fetch selected blog data
$category = null;
if ($selected_category_id) {
    $category = $db->post_category()->where("id", $selected_category_id)->fetch();
}
if (isset($_POST['create_property'])) {
     try{
 if (isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != '') {
    $featured_image = uploadImage($_FILES['featured_image']);
}
    // Insert into posts table
    $insert = $db->posts()->insert([
        'type' => $_POST['type'],
        'name' => $_POST['name'],
        'title' => $_POST['title'],
        'video_url' => $_POST['video_url'],
        'category_id' => $_POST['category_id'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'country' => $_POST['country'],
        'price' => $_POST['price'],
        'offer_percent' => $_POST['offer_percent'],
        'property_type' => $_POST['property_type'],
        'bedrooms' => $_POST['bedrooms'],
        'bathrooms' => $_POST['bathrooms'],
        'area' => $_POST['area'],
        'is_featured' => $_POST['is_featured'],
        'display_home' => $_POST['display_home'],
        'subtitle' => $_POST['subtitle'],
        'slug' =>!empty($_POST['slug']) 
            ? slugify($_POST['slug']) 
            : slugify($_POST['title']),
        'short_description' => $_POST['short_description'],
        'content' => $_POST['content'],
        'featured_image' => $featured_image,
        'meta_title' => $_POST['meta_title'],
        'meta_keywords' => $_POST['meta_keywords'],
        'meta_description' => $_POST['meta_description'],
        'status' => $_POST['status'],
        'author' => $_POST['author'],
        'rating' => $_POST['rating'],
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Property created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create property.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php");
}
}
if (isset($_POST['edit_property'])) {
    try{
    $update_id = $_POST['update_id'];
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != '') {
        $featured_image =updateImage($_FILES['featured_image'], $_POST['old_image']);
    }else{
        $featured_image = $_POST['old_image'];
    }

$post = $db->posts()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $post->update([
        'type' => $_POST['type'],
        'name' => $_POST['name'],
        'title' => $_POST['title'],
        'video_url' => $_POST['video_url'],
        'category_id' => $_POST['category_id'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'country' => $_POST['country'],
        'price' => $_POST['price'],
        'offer_percent' => $_POST['offer_percent'],
        'property_type' => $_POST['property_type'],
        'bedrooms' => $_POST['bedrooms'],
        'bathrooms' => $_POST['bathrooms'],
        'area' => $_POST['area'],
        'is_featured' => $_POST['is_featured'],
        'display_home' => $_POST['display_home'],
        'subtitle' => $_POST['subtitle'],
        'slug' =>!empty($_POST['slug']) 
            ? slugify($_POST['slug']) 
            : slugify($_POST['title']),
        'short_description' => $_POST['short_description'],
        'content' => $_POST['content'],
        'featured_image' => $featured_image,
        'meta_title' => $_POST['meta_title'],
        'meta_keywords' => $_POST['meta_keywords'],
        'meta_description' => $_POST['meta_description'],
        'status' => $_POST['status'],
        'author' => $_POST['author'],
         'rating' => $_POST['rating'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Property update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=edit_property&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update property.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=edit_property&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php?pageview=edit_property&&id=$update_id");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_property') {
    try{
    $delete_id = $_GET['id'];
    
    $delete = $db->posts()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Property delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete property.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php");
}
}
if (isset($_POST['create_category'])) {
     try{
    $insert = $db->post_category()->insert([
        'category_name' => $_POST['category_name'],
        'category_for' => $_POST['category_for']
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Category created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=add_category");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create Category.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=add_category");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php?pageview=add_category");
}
}
if (isset($_POST['edit_category'])) {
    try{
    $update_id = $_POST['update_id'];
    $category = $db->post_category()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $category->update([
        'category_name' => $_POST['category_name'],
        'category_for' => $_POST['category_for'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Category update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=edit_category&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'No change and failed to update category.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=edit_category&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php?pageview=edit_category&&id=$update_id");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_category') {
    try{
    $delete_id = $_GET['category_id'];
    
    $delete = $db->post_category()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Category delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=category_list");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete category.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("properties.php?pageview=category_list");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("properties.php?pageview=category_list");
}
}
if (isset($_POST['upload_slider'])) {
    try {
        // Example existing images from hidden input
        $old_images_json = $_POST['old_images'] ?? '[]';

        if (!empty($_FILES['images']['name'][0])) {
            // Handle multiple images
            $slider_images = updateMultipleImages($_FILES['images'], $old_images_json);
        } else {
            // Keep old images if none uploaded
            $slider_images = $old_images_json;
        }

        // Example using NotORM to update table
        $update_id = $_POST['update_id']; // Your property id

        $post = $db->posts()->where("id", $update_id)->fetch();
        $updated = $post->update([
            'slider' => $slider_images
        ]);

        if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Slider images updated successfully!'
            ];
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'No image selected  and failed to update slider images.'
            ];
        }

        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("properties.php?pageview=slider&&id=$update_id");
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' => $e->getMessage()
        ];
        setcookie('alert_data', json_encode($cookie), time() + 5, "/");
        redirectTo("properties.php?pageview=slider&&id=$update_id");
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
                            <a class="nav-link <?php if(empty($_GET['pageview'])) { echo "active"; } ?>" href="properties.php">
                                <i class="bi bi-file-earmark-fill me-1"></i>Properties
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_property') { echo "active"; } ?>" href="properties.php?pageview=add_property">
                                <i class="bi bi-plus me-1"></i>Add property
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_property') { echo "active"; } ?>" href="properties.php?pageview=edit_property">
                            <i class="bi bi-pencil-square me-1"></i>Edit property
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_category') { echo "active"; } ?>" href="properties.php?pageview=add_category">
                            <i class="bi bi-plus me-1"></i>Create category
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_category') { echo "active"; } ?>" href="properties.php?pageview=edit_category">
                            <i class="bi bi-pencil-square me-1"></i>Edit category
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='category_list') { echo "active"; } ?>" href="properties.php?pageview=category_list">
                            <i class="bi bi-tags me-1"></i>Category list
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='slider') { echo "active"; } ?>" href="properties.php?pageview=slider">
                            <i class="bi bi-images me-1"></i>Slider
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
                                    <h5 class="card-header-title">Property Details</h5>
                                </div>
                                <div class="card-body">
                                <table class="datatable display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $properties = $db->posts()->where("type","property")->order("id desc");
                                    $sl=1;
                                    if(count($properties)>0){
                                        foreach($properties as $property){
                                            ?>
                                                 <tr>
                                                    <td><?= $sl++;?></td>
                                                    <td>
                                                    <?php
                                                    if(!empty($property['featured_image'])){?>
                                                    <img src="<?=IMAGE_URL.$property['featured_image'];?>" alt="<?=$property['title'];?>" class="rounded border p-2" style="height: 80px;width: 80px;">
                                                    <?php
                                                    }
                                                    ?>    
                                                    
                                                </td>
                                                    <td><?=$property['title'];?></td>
                                                    <td><?=$property['status'];?></td>
                                                    <td><a href="properties.php?pageview=edit_property&&id=<?=$property['id'];?>" class="btn btn-primary"><i class="fas fa-edit"></i></a></td>
                                                    <td><a href="properties.php?pageview=delete_property&&id=<?=$property['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                                </tr>
                                        <?php
                                        }
                                    }else{?>
                                        <tr colspan="6">
                                            <td>No properties available.</td>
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
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_property'){?>

                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Property Details</h5>
                                </div>
                                <div class="card-body">
                                   <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <input type="hidden" name="type" value="property">

                                        <!-- Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                        </div>

                                        <!-- Title -->
                                        <div class="col-md-6">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title" class="form-control" placeholder="Enter Title">
                                        </div>

                                    <!-- Video URL -->
                                        <div class="col-md-6">
                                            <label class="form-label">Video URL</label>
                                            <input type="text" name="video_url" class="form-control" id="ytLink" placeholder="Enter video URL">
                                        </div>
                                        <div class="col-md-6">
                                            <div id="videoPreview" class="card p-2 border"></div>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-md-6">
                                            <label class="form-label">Category</label>
                                            <select name="category_id" class="form-select">
                                                <option value="" disabled selected>Select Category</option>2054

                                                <!-- Add dynamic categories here -->
                                                 <?php
                                                 $categories = $db->post_category()->where("category_for","property")->order("id DESC");
                                                 if(count($categories)>0){
                                                    foreach($categories as $category){
                                                        ?>
                                                        <option value="<?=$category['id'];?>"><?=$category['category_name'];?></option>
                                                        <?php
                                                    }
                                                 }else{?>
                                                    <option value="">No category available</option>
                                                    <?php
                                                 }
                                                 ?>
                                            </select>
                                        </div>
                                           <!-- Country -->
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
                                        <!-- City -->
                                        <div class="col-md-6">
                                            <label class="form-label">City</label>
                                             <select name="city" id="" class="form-select">
                                                    <?php
                                                    $cities = $db->cities()->order("id desc");
                                                    if(count($cities)>0){
                                                        foreach($cities as $city){?>
                                                           <option value="<?= $city['city'];?>"><?= $city['city'];?></option>
                                                        <?php
                                                        }
                                                    }else{?>
                                                         <option value="" disabled selected>No city found</option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                        </div>
                                        <!-- Address -->
                                        <div class="col-md-6">
                                            <label class="form-label">Address</label>
                                            <input type="text" name="address" class="form-control" placeholder="Enter Address">
                                        </div>
                                        <!-- State -->
                                        <div class="col-md-6">
                                            <label class="form-label">State</label>
                                            <input type="text" name="state" class="form-control" placeholder="Enter State">
                                        </div>
                                        <!-- Price -->
                                        <div class="col-md-6">
                                            <label class="form-label">Price (Please make sure the price includes all applicable taxes and additional charges.)</label>
                                            <input type="text" name="price" class="form-control" placeholder="Enter Price">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Offer percent</label>
                                            <input type="number" name="offer_percent" class="form-control" placeholder="Enter offer percent">
                                        </div>

                                        <!-- Property Type -->
                                        <div class="col-md-6">
                                            <label class="form-label">Property Type</label>
                                            <input type="text" name="property_type" class="form-control" placeholder="Enter Property Type">
                                        </div>

                                        <!-- Bedrooms -->
                                        <div class="col-md-6">
                                            <label class="form-label">Bedrooms</label>
                                            <input type="number" name="bedrooms" class="form-control" placeholder="Enter Bedrooms">
                                        </div>

                                        <!-- Bathrooms -->
                                        <div class="col-md-6">
                                            <label class="form-label">Bathrooms</label>
                                            <input type="number" name="bathrooms" class="form-control" placeholder="Enter Bathrooms">
                                        </div>

                                        <!-- Area -->
                                        <div class="col-md-6">
                                            <label class="form-label">Area (sq ft)</label>
                                            <input type="text" name="area" class="form-control" placeholder="Enter Area">
                                        </div>

                                        <!-- Is Featured -->
                                        <div class="col-md-6">
                                            <label class="form-label">Featured</label>
                                            <select name="is_featured" class="form-select">
                                                <option value="no">No</option>
                                                <option value="yes">Yes</option>
                                            </select>
                                        </div>

                                        <!-- Display on Home -->
                                        <div class="col-md-6">
                                            <label class="form-label">Display on Home</label>
                                            <select name="display_home" class="form-select">
                                                <option value="no">No</option>
                                                <option value="yes">Yes</option>
                                            </select>
                                        </div>

                                        <!-- Subtitle -->
                                        <div class="col-md-6">
                                            <label class="form-label">Subtitle</label>
                                            <input type="text" name="subtitle" class="form-control" placeholder="Enter Subtitle">
                                        </div>

                                        <!-- Slug -->
                                        <div class="col-md-6">
                                            <label class="form-label d-flex align-items-center justify-content-between"> <span>Slug</span> <span class="text-primary cursor-pointer" id="generate-slug">Slug</span> </label>
                                            <input type="text" name="slug" id="slug" class="form-control" placeholder="Enter slug">
                                        </div>

                                        <!-- Featured Image -->
                                        <div class="col-md-6">
                                            <label class="form-label">Featured Image</label>
                                            <input type="file" name="featured_image" class="form-control">
                                        </div>

                                        <!-- Short Description -->
                                        <div class="col-md-12">
                                            <label class="form-label">Short Description</label>
                                            <textarea name="short_description" class="form-control" rows="2" placeholder="Enter Short Description"></textarea>
                                        </div>

                                        <!-- Content -->
                                        <div class="col-md-12">
                                            <label class="form-label">Content</label>
                                            <textarea name="content" id="summernote" class="form-control" rows="4" placeholder="Enter Full Content"></textarea>
                                        </div>

                                        <!-- Meta Title -->
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control" placeholder="Enter Meta Title">
                                        </div>

                                        <!-- Meta Keywords -->
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" class="form-control" placeholder="Enter Meta Keywords">
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="col-md-12">
                                            <label class="form-label">Meta Description</label>
                                            <textarea name="meta_description" class="form-control" rows="2" placeholder="Enter Meta Description"></textarea>
                                        </div>

                                     <!-- Status -->
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="draft">Draft</option>
                                                    <option value="published">Published</option>
                                                    <option value="archived">Archived</option>
                                                </select>
                                            </div>
                                        <!-- Author -->
                                        <div class="col-md-6">
                                            <label class="form-label">Author</label>
                                            <input type="text" name="author" class="form-control" placeholder="Enter Author Name">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Rating</label>
                                            <input type="text" name="rating" class="form-control" placeholder="Enter Rating">
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                        <button type="submit" name="create_property" class="btn btn-primary">Save</button>
                                    </div>
                                </form>

                                </div>
                            </div>
                        <?php
                        }
                    ?>
                   <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_property'){?>
                           <div class="card shadow">
                               <div class="card-header border-bottom">
                                    <form method="get" action="">
                                        <input type="hidden" name="pageview" value="edit_property">
                                        <select name="id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Select property</option>
                                            <?php foreach ($properties as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_property' && isset($_GET['id'])){?>
                                     <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <input type="hidden" name="type" value="property">
                                         <input type="hidden" name="update_id" value="<?=$property['id'];?>">
                                        <input type="hidden" name="old_image" value="<?=$property['featured_image'];?>">

                                        <!-- Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" value="<?=$property['name'];?>" placeholder="Enter Name">
                                        </div>

                                        <!-- Title -->
                                        <div class="col-md-6">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title" value="<?=$property['title'];?>" class="form-control" placeholder="Enter Title">
                                        </div>

                                    <!-- Video URL -->
                                        <div class="col-md-6">
                                            <label class="form-label">Video URL</label>
                                            <input type="text" name="video_url" value="<?=$property['video_url'];?>" class="form-control" id="ytLink" placeholder="Enter video URL">
                                        </div>
                                        <div class="col-md-6">
                                            <div id="videoPreview" class="card p-2 border"></div>
                                        </div>

                                        <!-- Category -->
                                        <div class="col-md-6">
                                            <label class="form-label">Category</label>
                                            <select name="category_id" class="form-select">
                                                <option value="" disabled selected>Select Category</option>2054

                                                <!-- Add dynamic categories here -->
                                                 <?php
                                                 $categories = $db->post_category()->where("category_for","property")->order("id DESC");
                                                 if(count($categories)>0){
                                                    foreach($categories as $category){
                                                        ?>
                                                        <option value="<?=$category['id'];?>" 
                                                        <?php
                                                        if($property['category_id']==$category['id']){
                                                            echo "selected";
                                                        }
                                                        ?>
                                                        ><?=$category['category_name'];?></option>
                                                        <?php
                                                    }
                                                 }else{?>
                                                    <option value="">No category available</option>
                                                    <?php
                                                 }
                                                 ?>
                                            </select>
                                        </div>
                                         <!-- Country -->
                                        <div class="col-md-6">
                                            <label class="form-label">Country</label>
                                            <select name="country" id="" class="form-select">
                                                <?php
                                                $countries = $db->country()->order("id desc");
                                                if(count($countries)>0){
                                                    foreach($countries as $country){?>
                                                        <option value="<?= $country['name'];?>" <?php 
                                                        if($country['name']==$property['country']){
                                                            echo "selected";
                                                        }
                                                        ?>><?= $country['name'];?></option>
                                                    <?php
                                                    }
                                                }else{?>
                                                    <option value="" disabled selected>No country found</option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                            <!-- City -->
                                        <div class="col-md-6">
                                            <label class="form-label">City</label>
                                            <select name="city" id="" class="form-select">
                                                <?php
                                                $cities = $db->cities()->order("id desc");
                                                if(count($cities)>0){
                                                    foreach($cities as $city){?>
                                                        <option value="<?= $city['city'];?>" <?php 
                                                        if($city['city']==$property['city']){
                                                            echo "selected";
                                                        }
                                                        ?>><?= $city['city'];?></option>
                                                    <?php
                                                    }
                                                }else{?>
                                                        <option value="" disabled selected>No country found</option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <!-- Address -->
                                        <div class="col-md-6">
                                            <label class="form-label">Address</label>
                                            <input type="text" name="address" value="<?=$property['address'];?>" class="form-control" placeholder="Enter Address">
                                        </div>

                                    

                                        <!-- State -->
                                        <div class="col-md-6">
                                            <label class="form-label">State</label>
                                            <input type="text" name="state" value="<?=$property['state'];?>" class="form-control" placeholder="Enter State">
                                        </div>

                                       

                                        <!-- Price -->
                                        <div class="col-md-6">
                                            <label class="form-label">Price (Please make sure the price includes all applicable taxes and additional charges.)</label>
                                            <input type="text" name="price" value="<?=$property['price'];?>" class="form-control" placeholder="Enter Price">
                                        </div>
                                         <div class="col-md-6">
                                            <label class="form-label">Offer percent</label>
                                            <input type="number" name="offer_percent" value="<?=$property['offer_percent'];?>" class="form-control" placeholder="Enter offer percent">
                                        </div>
                                        <!-- Property Type -->
                                        <div class="col-md-6">
                                            <label class="form-label">Property Type</label>
                                            <input type="text" name="property_type" value="<?=$property['property_type'];?>" class="form-control" placeholder="Enter Property Type">
                                        </div>

                                        <!-- Bedrooms -->
                                        <div class="col-md-6">
                                            <label class="form-label">Bedrooms</label>
                                            <input type="number" name="bedrooms" value="<?=$property['bedrooms'];?>" class="form-control" placeholder="Enter Bedrooms">
                                        </div>

                                        <!-- Bathrooms -->
                                        <div class="col-md-6">
                                            <label class="form-label">Bathrooms</label>
                                            <input type="number" name="bathrooms" value="<?=$property['bathrooms'];?>" class="form-control" placeholder="Enter Bathrooms">
                                        </div>

                                        <!-- Area -->
                                        <div class="col-md-6">
                                            <label class="form-label">Area (sq ft)</label>
                                            <input type="text" name="area" value="<?=$property['area'];?>" class="form-control" placeholder="Enter Area">
                                        </div>

                                        <!-- Is Featured -->
                                        <div class="col-md-6">
                                            <label class="form-label">Featured</label>
                                            <select name="is_featured" class="form-select">
                                                <option value="no" <?php 
                                                if($property['is_featured']=='no'){
                                                    echo "selected";
                                                }
                                                ?>>No</option>
                                                <option value="yes" <?php 
                                                if($property['is_featured']=='yes'){
                                                    echo "selected";
                                                }
                                                ?>>Yes</option>
                                            </select>
                                        </div>

                                        <!-- Display on Home -->
                                        <div class="col-md-6">
                                            <label class="form-label">Display on Home</label>
                                            <select name="display_home" class="form-select">
                                                <option value="no" <?php 
                                                if($property['display_home']=='no'){
                                                    echo "selected";
                                                }
                                                ?>>No</option>
                                                <option value="yes" <?php 
                                                if($property['display_home']=='yes'){
                                                    echo "selected";
                                                }
                                                ?>>Yes</option>
                                            </select>
                                        </div>

                                        <!-- Subtitle -->
                                        <div class="col-md-6">
                                            <label class="form-label">Subtitle</label>
                                            <input type="text" name="subtitle" value="<?=$property['subtitle'];?>" class="form-control" placeholder="Enter Subtitle">
                                        </div>

                                      
                                        <div class="col-md-6">
                                            <label class="form-label d-flex align-items-center justify-content-between"> <span>Slug</span> <span class="text-primary cursor-pointer" id="generate-slug">Slug</span> </label>
                                            <input type="text" name="slug" id="slug" value="<?=$property['slug'];?>"  class="form-control" placeholder="Enter slug">
                                        </div>

                                        <!-- Featured Image -->
                                        <div class="col-md-6">
                                            <label class="form-label">Featured Image</label>
                                            <input type="file" name="featured_image" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                                 <?php 
                                                if(!empty($property['featured_image'])){?>
                                                <img src="<?=IMAGE_URL.$property['featured_image'];?>" alt="" class="card p-2 border w-25">
                                                <?php
                                                }else{?>
                                                    <div class="card p-2 border w-25">No image</div>
                                                    <?php
                                                }
                                                ?>
                                        </div>

                                        <!-- Short Description -->
                                        <div class="col-md-12">
                                            <label class="form-label">Short Description</label>
                                            <textarea name="short_description" class="form-control" rows="2" placeholder="Enter Short Description"><?=$property['short_description'];?></textarea>
                                        </div>

                                        <!-- Content -->
                                        <div class="col-md-12">
                                            <label class="form-label">Content</label>
                                            <textarea name="content" id="summernote" class="form-control" rows="4" placeholder="Enter Full Content"><?=$property['content'];?></textarea>
                                        </div>

                                        <!-- Meta Title -->
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Title</label>
                                            <input type="text" value="<?=$property['meta_title'];?>" name="meta_title" class="form-control" placeholder="Enter Meta Title">
                                        </div>

                                        <!-- Meta Keywords -->
                                        <div class="col-md-6">
                                            <label class="form-label">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" value="<?=$property['meta_keywords'];?>" class="form-control" placeholder="Enter Meta Keywords">
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="col-md-12">
                                            <label class="form-label">Meta Description</label>
                                            <textarea name="meta_description" class="form-control" rows="2" placeholder="Enter Meta Description"><?=$property['meta_description'];?></textarea>
                                        </div>

                                     <!-- Status -->
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="draft" <?php 
                                                if($property['status']=='draft'){
                                                    echo "selected";
                                                }
                                                ?>>Draft</option>
                                                    <option value="published" <?php 
                                                if($property['status']=='published'){
                                                    echo "selected";
                                                }
                                                ?>>Published</option>
                                                    <option value="archived" <?php 
                                                if($property['status']=='archived'){
                                                    echo "selected";
                                                }
                                                ?>>Archived</option>
                                                </select>
                                            </div>
                                        <!-- Author -->
                                        <div class="col-md-6">
                                            <label class="form-label">Author</label>
                                            <input type="text" value="<?=$property['author'];?>" name="author" class="form-control" placeholder="Enter Author Name">
                                        </div>
                                       <div class="col-md-6">
                                            <label class="form-label">Rating</label>
                                            <input type="text" name="rating" value="<?=$property['rating'];?>" class="form-control" placeholder="Enter Rating">
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                        <button type="submit" name="edit_property" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                                    <?php 
                                    }else{?>
                                        Select a Property.
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                    <?php
                    }
                   ?>
                    <?php
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_category'){?>

                        <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Property Category Details</h5>
                                </div>
                                <div class="card-body">
                                   <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <input type="hidden" name="category_for" value="property">
                                        <!-- Category name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Category name</label>
                                            <input type="text" name="category_name" class="form-control" placeholder="Enter Category Name">
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                        <button type="submit" name="create_category" class="btn btn-primary">Save</button>
                                    </div>
                                </form>

                                </div>
                            </div>

                    <?php } ?>
                     <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_category'){?>
                           <div class="card shadow">
                               <div class="card-header border-bottom">
                                    <form method="get" action="">
                                        <input type="hidden" name="pageview" value="edit_category">
                                        <select name="category_id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Select category</option>
                                            <?php foreach ($categories as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['category_id']) && $_GET['category_id'] == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['category_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_category' && isset($_GET['category_id'])){?>
                                     <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <input type="hidden" name="category_for" value="property">
                                         <input type="hidden" name="update_id" value="<?=$category['id'];?>">
                                       

                                        <!-- Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="category_name" class="form-control" value="<?=$category['category_name'];?>" placeholder="Enter Category Name">
                                        </div>

                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                        <button type="submit" name="edit_category" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                                    <?php 
                                    }else{?>
                                        Select a category.
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                    <?php
                    }
                   ?>
                     <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='category_list'){?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Property Details</h5>
                                </div>
                                <div class="card-body">
                                <table class="datatable display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $categories = $db->post_category()->where("category_for","property")->order("id desc");
                                    $sl=1;
                                    if(count($categories)>0){
                                        foreach($categories as $category){
                                            ?>
                                                 <tr>
                                                    <td><?= $sl++;?></td>
                                                    <td><?=$category['category_name'];?></td>
                                                    <td><a href="properties.php?pageview=edit_category&&category_id=<?=$category['id'];?>" class="btn btn-primary"><i class="fas fa-edit"></i></a></td>
                                                    <td><a href="properties.php?pageview=delete_category&&category_id=<?=$category['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                                </tr>
                                        <?php
                                        }
                                    }else{?>
                                        <tr colspan="6">
                                            <td>No Category available.</td>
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
                       if(isset($_GET['pageview']) && $_GET['pageview']=='slider'){?>
                            <div class="card shadow">
                               <div class="card-header border-bottom">
                                    <form method="get" action="">
                                        <input type="hidden" name="pageview" value="slider">
                                        <select name="id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Select property</option>
                                            <?php foreach ($properties as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    Select an property
                                </div>
                                <?php
                                if(isset($_GET['pageview']) && $_GET['pageview']=='slider' && isset($_GET['id'])){?>
                                <div class="card-body">
                                <?php
                                // Example: fetch post from DB using NotORM
                                $update_id = $_GET['id']; // or from your edit form
                                $post = $db->posts()->where("id", $update_id)->fetch();
                                $slider_images = json_decode($post['slider']);
                                // Get existing slider images (JSON string from DB)
                                $old_images_json = $post['slider'] ?? '[]';
                                ?>
                                
                                    <div class="row">
                                        <div class="col-md-6">
                                        <form action="" method="POST" enctype="multipart/form-data" class="p-4 rounded shadow-sm">
                                            <h5 class="mb-3">Upload Slider Images</h5>
                                            <input type="hidden" name="update_id" value="<?=$property['id'];?>">
                                            <input type="hidden" name="old_images" value='<?=$old_images_json?>'>
                                            <label class="form-label">Select Images</label>
                                            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
                                            <button type="submit" name="upload_slider" class="btn btn-primary w-25 mt-3">Upload</button>
                                            </form>
                                        </div>
                                    
                                        <div class="col-md-6">
                                        <?php if (!empty($slider_images)){ ?>
                                            <!-- Slider START -->
                                            <div class="tiny-slider arrow-round arrow-xs arrow-dark rounded-2 overflow-hidden">
                                                <div class="tiny-slider-inner" data-autoplay="false" data-arrow="true" data-dots="false" data-items="1">
                                                <?php foreach ($slider_images as $img): ?>
                                                    <!-- Image item -->
                                                    <div><img src="<?=IMAGE_URL.$img?>" alt="Card image"></div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <!-- Slider END -->
                                            <?php 
                                            }else{
                                                echo "No images ";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <div class="p-4">
                                <h5 class="mt-4">Image Preview:</h5>
                                <?php if (!empty($slider_images)){ ?>
                                    <div class="mt-5">
                                        <div class="mt-3 d-flex flex-wrap">
                                            <?php foreach ($slider_images as $img): ?>
                                                <img src="<?= IMAGE_URL.$img; ?>" width="100" class="me-2 mb-2 rounded border">
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php }else{
                                    echo "No images !";
                                } ?>
                                </div>
                                </div>
                                <?php
                                }
                                ?>
                            </div>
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

</body>

</html>