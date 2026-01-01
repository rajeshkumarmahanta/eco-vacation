<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
// Handle page selection
$selected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch all pages for dropdown
$menus = $db->menus()->order("menu_group,sort_order ASC");
// Fetch selected page data
$menu = null;
if ($selected_id) {
    $menu = $db->menus()->where("id", $selected_id)->fetch();
}
if (isset($_POST['create_menu'])) {
    try{
    // Insert into posts table
    $insert = $db->menus()->insert([
        'name' => $_POST['name'],
        'slug' => $_POST['slug'],
        'sort_order' => $_POST['sort_order'],
        'status' => $_POST['status'],
        'menu_group' => $_POST['menu_group'],
        'url' => $_POST['url'],
    ]);
   
    if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Menu created successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to menu.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("menu.php");
}
}
if (isset($_POST['edit_menu'])) {
    try{
    $update_id = $_POST['update_id'];
    $menu = $db->menus()->where("id", $update_id)->fetch();
    // Insert into posts table
    $updated = $menu->update([
         'name' => $_POST['name'],
        'slug' => $_POST['slug'],
        'sort_order' => $_POST['sort_order'],
        'status' => $_POST['status'],
        'menu_group' => $_POST['menu_group'],
        'url' => $_POST['url'],
    ]);
    
    if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Menu update successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php?pageview=edit_menu&&id=$update_id");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update menu.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php?pageview=edit_menu&&id=$update_id");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("menu.php?pageview=edit_menu&&id=$update_id");
}
}
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_menu') {
    try{
    $delete_id = $_GET['id'];
    
    $delete = $db->menus()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Menu delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete menu.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("menu.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("menu.php");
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
                            <a class="nav-link <?php if(empty($_GET['pageview'])) { echo "active"; } ?>" href="menu.php">
                                <i class="bi bi-file-earmark-fill me-1"></i>Menus
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='add_menu') { echo "active"; } ?>" href="menu.php?pageview=add_menu">
                                <i class="bi bi-plus me-1"></i>Add menu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if(isset($_GET['pageview']) && $_GET['pageview']=='edit_menu') { echo "active"; } ?>" href="menu.php?pageview=edit_menu">
                            <i class="bi bi-pencil-square me-1"></i>Edit menu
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
                        <h5 class="card-header-title">Menu Details</h5>
                    </div>
                    <div class="card-body">
                         <table class="datatable display table">
                            <thead>
                                <tr>
                                    <th>Group</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>URL</th>
                                    <th>Sort</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php 
                            
                            foreach ($menus as $row) { ?>
                                <tr>
                                    <td><?php echo $row['menu_group']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['slug']; ?></td>
                                    <td><?php echo $row['url']; ?></td>
                                    <td><?php echo $row['sort_order']; ?></td>
                                    <td><?php echo $row['status'] ? 'Active' : 'Inactive'; ?></td>
                                    <td>
                                        <a href="menu.php?pageview=edit_menu&id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="menu.php?pageview=delete_menu&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you suer to delete ?')" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                 </div>
                <?php
                }
                ?>
                    <?php
                       if(isset($_GET['pageview']) && $_GET['pageview']=='add_menu'){?>

                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Menu Details</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" class="row">
                                        <div class="mb-3 col-md-6">
                                            <label>Menu Group</label>
                                            <select name="menu_group" class="form-control">
                                                <option value="header">Header Menu</option>
                                                <option value="footer1">Footer Menu 1</option>
                                                <option value="footer2">Footer Menu 2</option>
                                                <option value="sidebar">Sidebar</option>
                                            </select>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Name</label>
                                            <input type="text" name="name" class="form-control" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Slug</label>
                                            <input type="text" name="slug" class="form-control">
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>URL</label>
                                            <input type="text" name="url" class="form-control">
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Sort Order</label>
                                            <input type="number" name="sort_order" class="form-control" value="0">
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                         <button class="btn btn-primary" name="create_menu">Save</button>
                                        </div>

                                    
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                    ?>
                   <?php
                    if(isset($_GET['pageview']) && $_GET['pageview']=='edit_menu'){?>
                    <div class="card shadow">
                        <div class="card-header border-bottom">
                            <form method="get" action="">
                                <input type="hidden" name="pageview" value="edit_menu">

                                <select name="id" class="form-select" onchange="this.form.submit()">
                                    <option value="">Select Menu</option>
                                    <?php foreach ($menus as $m): ?>
                                        <option value="<?= $m['id'] ?>" <?= ($selected_id == $m['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['menu_group']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>

                        <div class="card-body">
                            <?php if ($menu): ?>

                                <form action="" method="post">
                                    <input type="hidden" name="update_id" value="<?= $menu['id']; ?>">

                                    <div class="row g-3">

                                        <!-- Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Menu Name</label>
                                            <input type="text" name="name" value="<?= htmlspecialchars($menu['name']); ?>" class="form-control">
                                        </div>

                                        <!-- Slug -->
                                        <div class="col-md-6">
                                            <label class="form-label">Slug</label>
                                            <input type="text" name="slug" value="<?= htmlspecialchars($menu['slug']); ?>" class="form-control">
                                        </div>

                                        <!-- URL -->
                                        <div class="col-md-6">
                                            <label class="form-label">URL</label>
                                            <input type="text" name="url" value="<?= htmlspecialchars($menu['url']); ?>" class="form-control">
                                        </div>

                                        <!-- Sort Order -->
                                        <div class="col-md-6">
                                            <label class="form-label">Sort Order</label>
                                            <input type="number" name="sort_order" value="<?= $menu['sort_order']; ?>" class="form-control">
                                        </div>

                                        <!-- Menu Group -->
                                        <div class="col-md-6">
                                            <label class="form-label">Menu Group</label>
                                            <select name="menu_group" class="form-select">
                                                <option value="header" <?= $menu['menu_group'] == 'header' ? 'selected' : '' ?>>Header Menu</option>
                                                <option value="footer1" <?= $menu['menu_group'] == 'footer1' ? 'selected' : '' ?>>Footer Menu 1</option>
                                                <option value="footer2" <?= $menu['menu_group'] == 'footer2' ? 'selected' : '' ?>>Footer Menu 2</option>
                                                <option value="sidebar" <?= $menu['menu_group'] == 'sidebar' ? 'selected' : '' ?>>Sidebar</option>
                                            </select>
                                        </div>

                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <a href="?pageview=edit_menu" class="btn text-secondary border-0 me-2">Reset</a>
                                        <button type="submit" name="edit_menu" class="btn btn-primary">Update</button>
                                    </div>
                                </form>

                            <?php else: ?>
                                <div class="text-muted">Select a menu to edit.</div>
                            <?php endif; ?>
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