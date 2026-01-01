<div class="card bg-light w-100">

    <!-- Edit profile button -->
    <div class="position-absolute top-0 end-0 p-3">
        <a href="<?= SITE_URL."profile" ?>" class="text-primary-hover" data-bs-toggle="tooltip" data-bs-title="Edit profile">
            <i class="bi bi-pencil-square"></i>
        </a>
    </div>

    <!-- Card body START -->
    <div class="card-body p-3">
        <!-- Avatar and content -->
        <div class="text-center mb-3">
            <!-- Avatar -->
             <div class="avatar avatar-xl flex-shrink-0 mb-3">
                <?php
                if (!empty($user['image'])) { ?>
                    <img class="avatar-img rounded-circle" src="<?= IMAGE_URL . $user['image']; ?>" alt="avatar">
                <?php
                } else { ?>
                    <div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
                        <span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
                            <?= getInitials($user['name']); ?>
                        </span>
                    </div>
                <?php
                }
                ?>
            </div>
            <h6 class="mb-0"><?= $user['name'] ?? ''; ?></h6>
            <a href="mailto:<?= $user['email'] ?? ''; ?>" class="text-reset text-primary-hover small"><?= $user['email'] ?? ''; ?></a>
            <hr>
        </div>

        <!-- Sidebar menu item START -->
        <ul class="nav nav-pills-primary-soft flex-column">
            <li class="nav-item">
                <a class="nav-link <?= $post['slug']=='profile' ? 'active' : '' ?>" href="<?= SITE_URL."profile" ?>"><i class="bi bi-person fa-fw me-2"></i>My Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $post['slug']=='my-booking' ? 'active' : '' ?>" href="<?= SITE_URL."my-booking" ?>"><i class="bi bi-ticket-perforated fa-fw me-2"></i>My Bookings</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger bg-danger-soft-hover" href="<?= SITE_URL."logout.php" ?>"><i class="fas fa-sign-out-alt fa-fw me-2"></i>Sign Out</a>
            </li>
        </ul>
        <!-- Sidebar menu item END -->
    </div>
    <!-- Card body END -->
</div>


