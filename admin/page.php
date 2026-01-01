<?php
include("conn.php");
include("check-login.php");
include("include/redirect.php");
$disabledPages = [10, 5, 7, 26, 27, 28, 29, 30, 31, 32, 33, 34,35,36,37]; // IDs to disable
// Handle page selection
$selected_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch all pages for dropdown
$pages = $db->posts()->where("type", "page")->order("id DESC");

// Fetch selected page data
$page = null;
if ($selected_id) {
    $page = $db->posts()->where("id", $selected_id)->fetch();
}
if (isset($_POST['create_page'])) {
    try {
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != '') {
            $featured_image = uploadImage($_FILES['featured_image']);
        }
        // Insert into posts table
        $insert = $db->posts()->insert([
            'type' => $_POST['type'],
            'name' => $_POST['name'],
            'title' => $_POST['title'],
            'subtitle' => $_POST['subtitle'],
            'slug' => !empty($_POST['slug'])
                ? slugify($_POST['slug'])
                : slugify($_POST['title']),
            'short_description' => $_POST['short_description'],
            'content' => $_POST['content'],
            'featured_image' => $featured_image,
            'video_url' => $_POST['video_url'],
            'meta_title' => $_POST['meta_title'],
            'meta_keywords' => $_POST['meta_keywords'],
            'meta_description' => $_POST['meta_description'],
            'status' => $_POST['status'],
            'author' => $_POST['author'],
        ]);

        if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Page created successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to create page.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("page.php");
    }
}
if (isset($_POST['edit_page'])) {
    try {
        $update_id = $_POST['update_id'];
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['name'] != '') {
            $featured_image = updateImage($_FILES['featured_image'], $_POST['old_image']);
        } else {
            $featured_image = $_POST['old_image'];
        }

        $post = $db->posts()->where("id", $update_id)->fetch();
        // Insert into posts table
        if (in_array($page['id'], $disabledPages)) {
            $updated = $post->update([
                'type' => $_POST['type'],
                'name' => $_POST['name'],
                'title' => $_POST['title'],
                'subtitle' => $_POST['subtitle'],
                'slug' => $post['slug'],
                'short_description' => $_POST['short_description'],
                'content' => $_POST['content'],
                'featured_image' => $featured_image,
                'video_url' => $_POST['video_url'],
                'meta_title' => $_POST['meta_title'],
                'meta_keywords' => $_POST['meta_keywords'],
                'meta_description' => $_POST['meta_description'],
                'status' => $_POST['status'],
                'author' => $_POST['author'],
            ]);
        } else {
            $updated = $post->update([
                'type' => $_POST['type'],
                'name' => $_POST['name'],
                'title' => $_POST['title'],
                'subtitle' => $_POST['subtitle'],
                'slug' => !empty($_POST['slug'])
                    ? slugify($_POST['slug'])
                    : slugify($_POST['title']),
                'short_description' => $_POST['short_description'],
                'content' => $_POST['content'],
                'featured_image' => $featured_image,
                'video_url' => $_POST['video_url'],
                'meta_title' => $_POST['meta_title'],
                'meta_keywords' => $_POST['meta_keywords'],
                'meta_description' => $_POST['meta_description'],
                'status' => $_POST['status'],
                'author' => $_POST['author'],
            ]);
        }


        if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Page update successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php?pageview=edit_page&&id=$update_id");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to update page.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php?pageview=edit_page&&id=$update_id");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("page.php?pageview=edit_page&&id=$update_id");
    }
}
if (isset($_GET['pageview']) && $_GET['pageview'] == 'delete_page') {
    try {
        $delete_id = $_GET['id'];

        $delete = $db->posts()->where("id", $delete_id)->delete();
        if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Page delete successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete page.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("page.php");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("page.php");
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
                                                <a class="nav-link <?php if (empty($_GET['pageview'])) {
                                                                        echo "active";
                                                                    } ?>" href="page.php">
                                                    <i class="bi bi-file-earmark-fill me-1"></i>Pages
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link <?php if (isset($_GET['pageview']) && $_GET['pageview'] == 'add_page') {
                                                                        echo "active";
                                                                    } ?>" href="page.php?pageview=add_page">
                                                    <i class="bi bi-plus me-1"></i>Add Page
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link <?php if (isset($_GET['pageview']) && $_GET['pageview'] == 'edit_page') {
                                                                        echo "active";
                                                                    } ?>" href="page.php?pageview=edit_page">
                                                    <i class="bi bi-pencil-square me-1"></i>Edit Page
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
                        if (empty($_GET['pageview'])) { ?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Page Details</h5>
                                </div>
                                <div class="card-body">
                                    <table class="datatable display">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Title</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $pages = $db->posts()->where("type", "page")->order("id desc");
                                            $sl = 1;
                                            if (count($pages) > 0) {
                                                foreach ($pages as $page) {
                                            ?>
                                                    <tr>
                                                        <td><?= $sl++; ?></td>
                                                        <td><?= $page['name']; ?></td>
                                                        <td><?= $page['title']; ?></td>
                                                        <td><?= $page['status']; ?></td>
                                                        <td>
                                                            <a href="page.php?pageview=edit_page&&id=<?= $page['id']; ?>" class="btn btn-primary"><i class="fas fa-edit"></i></a>
                                                             <?php
                                                            if (!in_array($page['id'], $disabledPages)) {?>
                                                                <a href="page.php?pageview=delete_page&&id=<?= $page['id']; ?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                                            <?php
                                                            }else{?>
                                                            <div class="badge bg-primary">Undeletable</div>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                            } else { ?>
                                                <tr colspan="6">
                                                    <td>No pages available.</td>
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
                        if (isset($_GET['pageview']) && $_GET['pageview'] == 'add_page') { ?>

                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Page Details</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">
                                        <div class="row g-3">
                                            <input type="hidden" name="type" value="page">
                                            <!-- Title -->
                                            <div class="col-md-6">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter title">
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="col-md-6">
                                                <label class="form-label">Subtitle</label>
                                                <input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle">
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

                                            <div class="col-md-6">
                                                <label class="form-label">Video URL</label>
                                                <input type="text" name="video_url" class="form-control" id="ytLink" placeholder="Enter video URL">
                                            </div>
                                            <div class="col-md-6">
                                                <div id="videoPreview" class="card p-2 border"></div>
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
                                            <button type="submit" name="create_page" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                        <?php
                        if (isset($_GET['pageview']) && $_GET['pageview'] == 'edit_page') { ?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <form method="get" action="">
                                        <input type="hidden" name="pageview" value="edit_page">
                                        <select name="id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Select Page</option>
                                            <?php foreach ($pages as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                                <div class="card-body">
                                    <?php if (isset($_GET['pageview']) && $_GET['pageview'] == 'edit_page' && isset($_GET['id'])) { ?>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <div class="row g-3">
                                                <input type="hidden" name="type" value="page">
                                                <input type="hidden" name="update_id" value="<?= $page['id']; ?>">
                                                <input type="hidden" name="old_image" value="<?= $page['featured_image']; ?>">
                                                <!-- Title -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" name="name" id="name" value="<?= $page['name']; ?>" class="form-control" placeholder="Enter Name">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" name="title" id="title" value="<?= $page['title']; ?>" class="form-control" placeholder="Enter title">
                                                </div>

                                                <!-- Subtitle -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Subtitle</label>
                                                    <input type="text" name="subtitle" value="<?= $page['subtitle']; ?>" class="form-control" placeholder="Enter subtitle">
                                                </div>

                                                <!-- Slug -->
                                                <?php
                                                if (in_array($page['id'], $disabledPages)) { ?>
                                                    <div class="col-md-6">
                                                        <label class="form-label d-flex align-items-center justify-content-between"> <span>Slug</span>(slug can not be change for this page) </label>
                                                        <p><?= $page['slug']; ?></p>
                                                    </div>
                                                <?php
                                                } else { ?>
                                                    <div class="col-md-6">
                                                        <label class="form-label d-flex align-items-center justify-content-between"> <span>Slug</span> <span class="text-primary cursor-pointer" id="generate-slug">Slug</span> </label>
                                                        <input type="text" name="slug" id="slug" value="<?= $page['slug']; ?>" class="form-control" placeholder="Enter slug">
                                                    </div>
                                                <?php
                                                }
                                                ?>


                                                <!-- Featured Image -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Featured Image</label>
                                                    <input type="file" name="featured_image" class="form-control">
                                                </div>
                                                <div class="col-md-6">
                                                    <?php
                                                    if (!empty($page['featured_image'])) { ?>
                                                        <img src="<?= IMAGE_URL . $page['featured_image']; ?>" alt="" class="card p-2 border w-25">
                                                    <?php
                                                    } else { ?>
                                                        <div class="card p-2 border w-25">No image</div>
                                                    <?php
                                                    }
                                                    ?>

                                                </div>

                                                <!-- Video URL -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Video URL</label>
                                                    <input type="text" name="video_url" class="form-control" value="<?= $page['video_url']; ?>" id="ytLink" placeholder="Enter video URL">
                                                </div>
                                                <div class="col-md-6">
                                                    <div id="videoPreview" class="card p-2 border"></div>
                                                </div>

                                                <!-- Short Description -->
                                                <div class="col-md-12">
                                                    <label class="form-label">Short Description</label>
                                                    <textarea name="short_description" class="form-control" rows="2" placeholder="Enter short description"><?= $page['short_description']; ?></textarea>
                                                </div>

                                                <!-- Content -->
                                                <div class="col-md-12">
                                                    <label class="form-label">Content</label>
                                                    <textarea name="content" class="form-control" rows="2" id="summernote" placeholder="Enter full content"><?= $page['content']; ?></textarea>
                                                </div>

                                                <!-- Meta Title -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Meta Title</label>
                                                    <input type="text" name="meta_title" class="form-control" value="<?= $page['meta_title']; ?>" placeholder="Enter meta title">
                                                </div>

                                                <!-- Meta Keywords -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Meta Keywords</label>
                                                    <input type="text" name="meta_keywords" value="<?= $page['meta_keywords']; ?>" class="form-control" placeholder="Enter meta keywords">
                                                </div>

                                                <!-- Meta Description -->
                                                <div class="col-md-12">
                                                    <label class="form-label">Meta Description</label>
                                                    <textarea name="meta_description" class="form-control" rows="2" placeholder="Enter meta description"><?= $page['meta_description']; ?></textarea>
                                                </div>
                                                <!-- Status -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="" selected disabled>Select</option>
                                                        <option value="draft" <?php if ($page['status'] == 'draft') {
                                                                                    echo "selected";
                                                                                } ?>>Draft</option>
                                                        <option value="published" <?php if ($page['status'] == 'published') {
                                                                                        echo "selected";
                                                                                    } ?>>Published</option>
                                                        <option value="archived" <?php if ($page['status'] == 'archived') {
                                                                                        echo "selected";
                                                                                    } ?>>Archived</option>
                                                    </select>
                                                </div>

                                                <!-- Author -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Author</label>
                                                    <input type="text" name="author" value="<?= $page['author']; ?>" class="form-control" placeholder="Enter author name">
                                                </div>
                                            </div>

                                            <!-- Buttons -->
                                            <div class="d-flex justify-content-end mt-4">
                                                <a href="#" class="btn text-secondary border-0 me-2">Reset</a>
                                                <button type="submit" name="edit_page" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    <?php
                                    } else { ?>
                                        Select a page.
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