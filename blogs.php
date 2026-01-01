<?php 
// Pagination
$limit = 6; // posts per page
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Total posts
$totalPosts = $db->posts()
    ->where("type = ?", "blog")
    ->count("*");

$totalPages = ceil($totalPosts / $limit);

// Fetch posts
$posts = $db->posts()
    ->where("type = ?", "blog")
    ->order("id DESC")
    ->limit($limit, $start);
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
<?=render_breadcrumb($post['featured_image'],$post['title'],$post['name'])?>
<section class="pt-0">
   <div class="container">
      <div class="row g-4">
         <!-- Card item START -->
         <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-xl-4">
               <div class="card shadow p-2 pb-0 h-100">

                     <!-- Image -->
                     <div>
                        <img src="<?= IMAGE_URL.$post['featured_image'] ?>" 
                              class="card-img rounded-2"
                              style="height:216px;width:100%;object-fit:cover;">
                     </div>

                     <!-- Card body -->
                     <div class="card-body px-3 pb-0">

                        <!-- Title -->
                        <h5 class="card-title">
                           <a href="<?= SITE_URL.$post['slug'] ?>">
                                 <?= htmlspecialchars(substr($post['title'], 0, 55)) ?>...
                           </a>
                        </h5>

                        <div class="d-flex justify-content-between mb-1">
                           <small class="pt-2">Author : <br> <?= empty($post['author']) ? 'Eco Vacations' : $post['author']; ?></small>
                           <small class="pt-2">Posted : <br>
                                 <?= date("d M Y", strtotime($post['created_at'])) ?>
                           </small>
                        </div>

                        <p class="pt-2">
                           <?= htmlspecialchars(substr($post['short_description'], 0, 120)) ?>...
                        </p>
                     </div>

                     <!-- Footer -->
                     <div class="card-footer pt-0">
                        <div class="d-flex justify-content-end">
                           <div class="mt-3 mt-sm-0">
                                 <a href="<?= SITE_URL.$post['slug'] ?>" class="btn btn-sm btn-dark mb-0 w-100">
                                    Read more
                                 </a>
                           </div>
                        </div>
                     </div>

               </div>
            </div>
         <?php endforeach; ?>

         <!-- Card item END -->
      </div>
      <!-- Row END -->
      <!-- Pagination -->
      <div class="row">
         <nav class="d-flex justify-content-center" aria-label="navigation">
            <ul class="pagination pagination-primary-soft d-inline-block d-md-flex rounded mb-0">

                  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                     <li class="page-item mb-0 <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                     </li>
                  <?php endfor; ?>

            </ul>
         </nav>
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