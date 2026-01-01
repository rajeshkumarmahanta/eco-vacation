<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
// Handle blog selection
$selected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch all blogs for dropdown
$blogs = $db->posts()->where("type", "blog")->order("id DESC");

// Fetch selected blog data
$blog = null;
if ($selected_id) {
    $blog = $db->posts()->where("id", $selected_id)->fetch();
}
if (isset($_POST['create_blog'])) {
try{
 if (isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != '') {
    $featured_image = uploadImage($_FILES['featured_image']);
}
    // Insert into posts table
    $insert = $db->posts()->insert([
        'type' => $_POST['type'],
        'name' => $_POST['name'],
        'title' => $_POST['title'],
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
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Blog created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create blog.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("blogs.php");
}
}
if (isset($_POST['edit_blog'])) {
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
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Blog update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php?pageview=edit_blog&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update blog.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php?pageview=edit_blog&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("blogs.php?pageview=edit_blog&&id=$update_id");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_blog') {
    try{
    $delete_id = $_GET['id'];
    
    $delete = $db->posts()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Blog delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete blog.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("blogs.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("blogs.php");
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
                            <a class="nav-link <?php if(empty($_GET['pageview'])) { echo "active"; } ?>" href="blogs.php">
                                <i class="bi bi-file-earmark-fill me-1"></i>Blogs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_blog') { echo "active"; } ?>" href="blogs.php?pageview=add_blog">
                                <i class="bi bi-plus me-1"></i>Add blog
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_blog') { echo "active"; } ?>" href="blogs.php?pageview=edit_blog">
                            <i class="bi bi-pencil-square me-1"></i>Edit blog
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
                                    <h5 class="card-header-title">Blog Details</h5>
                                </div>
                                <div class="card-body">
                                <table class="datatable display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $blogs = $db->posts()->where("type","blog")->order("id desc");
                                    $sl=1;
                                    if(count($blogs)>0){
                                        foreach($blogs as $blog){
                                            ?>
                                                 <tr>
                                                    <td><?= $sl++;?></td>
                                                    <td>
                                                    <?php
                                                    if(!empty($blog['featured_image'])){?>
                                                    <img src="<?=IMAGE_URL.$blog['featured_image'];?>" alt="<?=$blog['title'];?>" class="rounded border p-2" style="height: 80px;width: 80px;">
                                                    <?php
                                                    }
                                                    ?>    
                                                    
                                                </td>
                                                    <td><?=$blog['title'];?></td>
                                                    <td><?=$blog['status'];?></td>
                                                    <td><a href="blogs.php?pageview=edit_blog&&id=<?=$blog['id'];?>" class="btn btn-primary"><i class="fas fa-edit"></i></a></td>
                                                    <td><a href="blogs.php?pageview=delete_blog&&id=<?=$blog['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                                </tr>
                                        <?php
                                        }
                                    }else{?>
                                        <tr colspan="6">
                                            <td>No blogs available.</td>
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
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_blog'){?>

                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Blog Details</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <input type="hidden" name="type" value="blog">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control" placeholder="Enter title">
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="col-md-6">
                                                <label class="form-label">Subtitle</label>
                                                <input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle">
                                            </div>

                                            <!-- Slug -->
                                            <div class="col-md-6">
                                                <label class="form-label">Slug</label>
                                                <input type="text" name="slug" class="form-control" placeholder="Enter slug">
                                            </div>
                                             <!-- Featured Image -->
                                            <div class="col-md-6">
                                                <label class="form-label">Featured Image</label>
                                                <input type="file" name="featured_image" class="form-control">
                                            </div>

                                            <!-- Short Description -->
                                            <div class="col-md-12">
                                                <label class="form-label">Short Description</label>
                                                <textarea name="short_description" class="form-control" rows="2" placeholder="Enter short description"></textarea>
                                            </div>

                                            <!-- Content -->
                                            <div class="col-md-12">
                                                <label class="form-label">Content</label>
                                                <textarea name="content" class="form-control" rows="2" id="summernote" placeholder="Enter full content"></textarea>
                                            </div>

                                            <!-- Meta Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Meta Title</label>
                                                <input type="text" name="meta_title" class="form-control" placeholder="Enter meta title">
                                            </div>

                                            <!-- Meta Keywords -->
                                            <div class="col-md-6">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" name="meta_keywords" class="form-control" placeholder="Enter meta keywords">
                                            </div>

                                            <!-- Meta Description -->
                                            <div class="col-md-12">
                                                <label class="form-label">Meta Description</label>
                                                <textarea name="meta_description" class="form-control" rows="2" placeholder="Enter meta description"></textarea>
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
                                                <input type="text" name="author" class="form-control" placeholder="Enter author name">
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="create_blog" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                    ?>
                   <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_blog'){?>
                           <div class="card shadow">
                               <div class="card-header border-bottom">
                                    <form method="get" action="">
                                        <input type="hidden" name="pageview" value="edit_blog">
                                        <select name="id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Select blog</option>
                                            <?php foreach ($blogs as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_blog' && isset($_GET['id'])){?>
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <input type="hidden" name="type" value="blog">
                                            <input type="hidden" name="update_id" value="<?=$blog['id'];?>">
                                            <input type="hidden" name="old_image" value="<?=$blog['featured_image'];?>">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" value="<?=$blog['name'];?>" class="form-control" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" value="<?=$blog['title'];?>" class="form-control" placeholder="Enter title">
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="col-md-6">
                                                <label class="form-label">Subtitle</label>
                                                <input type="text" name="subtitle" value="<?=$blog['subtitle'];?>" class="form-control" placeholder="Enter subtitle">
                                            </div>

                                            <!-- Slug -->
                                            <div class="col-md-6">
                                                <label class="form-label">Slug</label>
                                                <input type="text" name="slug" value="<?=$blog['slug'];?>" class="form-control" placeholder="Enter slug">
                                            </div>
                                             <!-- Featured Image -->
                                            <div class="col-md-6">
                                                <label class="form-label">Featured Image</label>
                                                <input type="file" name="featured_image" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <?php 
                                                if(!empty($blog['featured_image'])){?>
                                                <img src="<?=IMAGE_URL.$blog['featured_image'];?>" alt="" class="card p-2 border w-25">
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
                                                <textarea name="short_description" class="form-control" rows="2" placeholder="Enter short description"><?=$blog['short_description'];?></textarea>
                                            </div>

                                            <!-- Content -->
                                            <div class="col-md-12">
                                                <label class="form-label">Content</label>
                                                <textarea name="content" class="form-control" rows="2" id="summernote" placeholder="Enter full content"><?=$blog['content'];?></textarea>
                                            </div>

                                            <!-- Meta Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Meta Title</label>
                                                <input type="text" name="meta_title" class="form-control" value="<?=$blog['meta_title'];?>" placeholder="Enter meta title">
                                            </div>

                                            <!-- Meta Keywords -->
                                            <div class="col-md-6">
                                                <label class="form-label">Meta Keywords</label>
                                                <input type="text" name="meta_keywords" value="<?=$blog['meta_keywords'];?>" class="form-control" placeholder="Enter meta keywords">
                                            </div>

                                            <!-- Meta Description -->
                                            <div class="col-md-12">
                                                <label class="form-label">Meta Description</label>
                                                <textarea name="meta_description" class="form-control" rows="2" placeholder="Enter meta description"><?=$blog['meta_description'];?></textarea>
                                            </div>
                                            <!-- Status -->
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="draft" <?php if($blog['status']=='draft'){
                                                        echo "selected";
                                                    } ?>>Draft</option>
                                                    <option value="published" <?php if($blog['status']=='published'){
                                                        echo "selected";
                                                    } ?>>Published</option>
                                                    <option value="archived" <?php if($blog['status']=='archived'){
                                                        echo "selected";
                                                    } ?>>Archived</option>
                                                </select>
                                            </div>

                                            <!-- Author -->
                                            <div class="col-md-6">
                                                <label class="form-label">Author</label>
                                                <input type="text" name="author" value="<?=$blog['author'];?>" class="form-control" placeholder="Enter author name">
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                            <button type="submit" name="edit_blog" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                    <?php 
                                    }else{?>
                                        Select a blog.
                                    <?php
                                    }
                                    ?>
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