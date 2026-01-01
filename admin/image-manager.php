<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 

if (isset($_POST['upload_image'])) {
    try{
    $imagePath = uploadImageManager($_FILES['imageFile']);
    if ($imagePath) {
        $db->image_manager()->insert([
            'image' => $imagePath,
            'created_at' => date('Y-m-d H:i:s')
        ]);

          $cookie = [
                'color' => 'success',
                'msg' => 'Successfully uploaded image.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("image-manager.php?success=1");
    }
}catch (Exception $e) {
       // Handle exception if needed
              $cookie = [
                'color' => 'info',
                'msg' => $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
         redirectTo("image-manager.php?success=1");
    }
}


// ==========================
//  Handle Name Update or Replace
// ==========================
if (isset($_POST['update_image'])) {
    $id = $_POST['id'];
    try{
    $image = $db->image_manager()->where("id",$id)->fetch();
    if ($image) {
        $newImage = updateImageManager($_FILES['featured_image'] ?? null, $image['image']);
        $image->update(['image' => $newImage]);
    }
       $cookie = [
                'color' => 'success',
                'msg' => 'Successfully updated image.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("image-manager.php?updated=1");
        } catch (Exception $e) {
            // Handle exception if needed
              $cookie = [
                'color' => 'info',
                'msg' => $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
         redirectTo("image-manager.php?updated=1");
        }
}


// ==========================
//  Handle Delete
// ==========================
if (isset($_GET['pageview']) && $_GET['pageview'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
    $image = $db->image_manager()->where("id",$id)->fetch();
    if ($image) {
        if (file_exists($image['image'])) {
            unlink($image['image']);
        }
        $image->delete();
    }
    $cookie = [
                'color' => 'success',
                'msg' => 'Successfullly image deleted.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("image-manager.php?deleted=1");
        } catch (Exception $e) {
           // Handle exception if needed
              $cookie = [
                'color' => 'info',
                'msg' => $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("image-manager.php?deleted=1");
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
                                    <a class="nav-link <?php if(empty($_GET['pageview'])) { echo "active"; } ?>" href="image-manager.php">
                                      <i class="bi bi-images me-1"></i>Images
                                    </a>
                                </li>
                                <li class="nav-item">
                                   <a href="#" class="nav-link " data-bs-toggle="modal" data-bs-target="#imageUploadModal">
                                    <i class="bi bi-card-image me-1"></i>Upload image</a> 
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
            
                 <div class="card shadow">
                    <div class="card-header border-bottom">
                        <h5 class="card-header-title">Images</h5>
                        <p>image path folder is <?=IMAGE_URL;?></p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                                <?php
                            $images = $db->image_manager()->order("id DESC");
                            if(count($images) > 0){
                       
                            foreach ($images as $img) {
                            ?>
                            <div class="col-md-3 mb-4">
                                <div class="card border position-relative">
                                <img src="<?= IMAGE_URL.$img['image'];?>" class="card-img-top object-fit-cover" style="height:200px;" alt="Image">
                             
                                <p id="copyText" class="d-none"><?= IMAGE_URL.$img['image'];?></p>
                                <button title="copy text" class="position-absolute p-1 m-2 btn btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('copyText').innerText)"><i class="bi bi-copy"></i></button>
                                <form class="card-body" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                    <input type="text" class="form-control mb-2" name="name" value="<?= basename($img['image']) ?>" readonly>
                                    <input type="file" class="form-control mb-2" name="featured_image" accept="image/*">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <button name="update_image" type="submit" class="btn btn-primary btn-sm">Update</button>
                                        <a class="btn btn-danger btn-sm" href="image-manager.php?pageview=delete&id=<?= $img['id'] ?>" onclick="return confirm('Are you sure to delete ?')"><i class="bi bi-trash"></i></a>
                                    </div>
                                </form>
                                </div>
                            </div>
                            <?php 
                            }
                            }else{
                                    echo "<p>No images found. Please upload some images.</p>";
                                } ?>
                        </div>
                        
                    </div>
                 </div>
               
                </div>
	        </div>
		</div>
        <!-- Modal -->
        <div class="modal fade" id="imageUploadModal" tabindex="-1" aria-labelledby="imageUploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
           <form class="modal-content" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="imageUploadModalLabel">Upload Image</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="imageFile" class="form-label">Choose Image</label>
                        <input class="form-control" type="file" id="imageFile" name="imageFile" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="upload_image" class="btn btn-primary">Save</button>
                </div>
                </form>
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