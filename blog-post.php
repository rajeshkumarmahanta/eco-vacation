<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['blog_comment'])) {
    try {
        // Insert into posts table
        $insert = $db->comment()->insert([
            'user_id' => $_POST['user_id'],
            'post_id' => $_POST['post_id'],
            'comment' => $_POST['comment'],
        ]);
        $post = $db->posts()->where('id', $insert['post_id'])->fetch();
        
        if ($insert) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Comment posted successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to post comment.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_comment'])) {
    try {
       $delete = $db->comment()->where("id", $_POST['comment_id'])->delete();
        $post = $db->posts()->where('id', $_POST['post_id'])->fetch();
        if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Comment deleted successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete comment.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo(SITE_URL . $post['slug'] . '#commentsSection');
    }
}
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
        <?= render_breadcrumb($post['featured_image'], "", $post['title']) ?>
        <section class="p-0">
            <div class="container">
                <!-- Title -->
                <!-- Content START -->
                <div class="row">
                    <div class="col-md-10 mx-auto">
                        <div class="vstack gap-3">
                            <!-- Card item START -->
                            <div class="card p-0 bg-transparent">
                                <!-- Card header -->
                                <div class="card-header border-bottom bg-transparent px-0">
                                    <h4 class="card-title mb-0"><?= $post['title']; ?></h4>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <div><small class="pt-2">Post by : <?= empty($post['author']) ? 'Eco Vacations' : $post['author']; ?></small></div>
                                    <div><small class="pt-2"><i class="fa-solid fa-calendar-days me-2"></i>
                                            <?= date("d M Y h:i A", strtotime($post['created_at'])) ?>
                                        </small></div>
                                </div>
                                <!-- Card body -->
                                <div class="card-body px-0">
                                    <?= $post['content'] ?? ''; ?>
                                </div>
                                <!-- Card item END -->
                            </div>
                        </div>
                    </div>
                    <!-- Content END -->

                </div>
                <div class="container my-5" id="comment">
                    <div class="card shadow p-4 mb-3">
                        <?php
                        if (!empty($_SESSION['user'])) { ?>
                            <h3 class="mb-4">Leave a Comment</h3>
                            <!-- Comment Form -->
                            <form id="commentForm" action="" method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Name</label>
                                    <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control" id="username" required="">
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Your Comment</label>
                                    <textarea class="form-control" name="comment" id="comment" rows="3" required=""></textarea>
                                </div>
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" name="blog_comment" class="btn btn-primary">Post Comment</button>
                            </form>
                        <?php
                        }
                        ?>
                        <?php
                            if (isset($_COOKIE['alert_data'])) {
                                $alert = json_decode($_COOKIE['alert_data'], true);
                                $color = $alert['color'];
                                $msg = $alert['msg'];

                                echo "<div class='alert alert-$color alert-dismissible fade show' role='alert'>
                                        $msg
                                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                    </div>";
                            }
                            ?>
                        <hr>
                        <div id="commentsSection">
                            <h5 class="mb-3">Comments:</h5>
                            <ul class="list-group" id="commentList">
                                <?php
                                $comments = $db->comment()->where('post_id', $post['id'])->order("id desc");
                                if (count($comments) > 0) {
                                    foreach ($comments as $comment) {
                                        $cmtuser = $db->users()->where('id', $comment['user_id'])->fetch();
                                ?>
                                        <li class="d-md-flex p-4 rounded">
                                            <!-- Avatar -->
                                            <div class="">
                                                <?php
                                                if (!empty($cmtuser['image'])) { ?>
                                                    <div class="avatar avatar-lg me-3 flex-shrink-0">
                                                        <img class="avatar-img rounded-circle" src="<?= IMAGE_URL . $cmtuser['image'] ?>" alt="<?= $user['name']; ?>" width="60" height="60">
                                                    </div>
                                                <?php
                                                } else { ?>
                                                    <div class="avatar me-3">
                                                        <div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
                                                            <span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
                                                                <?= getInitials($cmtuser['name']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>

                                            <!-- Text Content -->
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between mt-1 mt-md-0">
                                                    <!-- Name and Info -->
                                                    <div>
                                                        <h6 class="me-3 mb-0"><?= $cmtuser['name']; ?></h6>
                                                        <!-- Info -->
                                                        <ul class="nav nav-divider small text-muted mb-2">
                                                            <li class="nav-item">Comment at <?= date("d M Y", strtotime($comment['created_at'])) ?></li>
                                                        </ul>
                                                    </div>
                                                    <?php
                                                    if (!empty($_SESSION['user'])) { ?>
                                                    <?php
                                                    if($user['id']==$comment['user_id']){?>
                                                    <div>
                                                        <form action="" method="POST" onsubmit="return confirm('Are you sure to delete your your comment ?')">
                                                            <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                                                            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                                            <button type="submit" name="delete_comment" class="btn btn-danger fs-6"><i class="fa-solid fa-trash"></i></button>
                                                        </form>
                                                    </div>
                                                    <?php
                                                    }
                                                    }
                                                    ?>
                                                   
                                                </div>
                                                <!-- Review Text -->
                                                <p class="mb-0 text-secondary">
                                                    <?= $comment['comment']; ?>
                                                </p>
                                            </div>
                                        </li>
                                <?php
                                    }
                                } else {
                                    echo "No comments yet!";
                                }
                                ?>
                            </ul>
                            <div class="text-center mt-3">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= SITE_URL . $post['slug']; ?>" target="_blank" class="btn btn-outline-primary btn-sm mx-1"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://twitter.com/intent/tweet?url=<?= SITE_URL . $post['slug']; ?>" target="_blank" class="btn btn-outline-info btn-sm mx-1"><i class="fab fa-twitter"></i></a>
                                <a href="mailto:?subject=<?= SITE_URL . $post['slug']; ?>" target="_blank" class="btn btn-outline-secondary btn-sm mx-1"> <i class="fas fa-envelope"></i></a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= SITE_URL . $post['slug']; ?>" target="_blank" class="btn btn-outline-secondary btn-sm mx-1"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <hr>
                    </div>
                </div>
        </section>
    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <?php include("include/footer.php"); ?>

    <?php include("include/mobile_nav.php"); ?>

    <?php include("include/script.php"); ?>

</body>

</html>