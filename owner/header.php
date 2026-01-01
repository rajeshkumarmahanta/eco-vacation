<header class="navbar-light header-sticky">
	<!-- Logo Nav START -->
	<nav class="navbar navbar-expand-xl">
		<div class="container">
			<!-- Logo START -->
            <a class="navbar-brand" href="<?= SITE_URL."owner-profile"; ?>">
				<?php
				if (!empty($header_logo)) { ?>
					<img class="light-mode-item navbar-brand-item" src="<?= IMAGE_URL . $header_logo; ?>" alt="logo">
				<?php
				}
				?>
			</a>
			<!-- Logo END -->
             <?php
			if (!empty($_SESSION['owner'])) { ?>
				<ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">
					<!-- Profile dropdown START -->
					<li class="nav-item ms-3 dropdown">
						<!-- Avatar -->
						<a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
							<?php
							if (!empty($owner['image'])) { ?>
							<div class="avatar me-3">
								<img class="avatar-img rounded-circle shadow" src="<?= IMAGE_URL . $owner['image']; ?>" alt="<?= $owner['name']; ?>">
							</div>
							<?php
							} else { ?>
							<div class="avatar me-3">
								<div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
									<span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
										<?= getInitials($owner['name']); ?>
									</span>
								</div>
								</div>
							<?php
							}
							?>
						</a>

						<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
							<!-- Profile info -->
							<li class="px-3 mb-3">
								<div class="d-flex align-items-center">
									<!-- Avatar -->
										<?php
										if (!empty($owner['image'])) { ?>
										<div class="avatar me-3">
											<img class="avatar-img rounded-circle shadow" src="<?= IMAGE_URL . $owner['image']; ?>" alt="<?= $user['name']; ?>">
										</div>
										<?php
										} else { ?>
										<div class="avatar me-3">
											<div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
												<span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
													<?= getInitials($owner['name']); ?>
												</span>
											</div>
                                        </div>
										<?php
										}
										?>
									
									<div>
										<a class="h6 mt-2 mt-sm-0" href="javascript:void(0)"><?= $owner['name'] ?? ''; ?></a>
										<!-- <p class="small m-0"></?= $user['username'] ?? ''; ?></p> -->
									</div>
								</div>
							</li>

							<!-- Links -->
							<li>
								<hr class="dropdown-divider">
							</li>
							<li><a class="dropdown-item" href="<?= SITE_URL."property-bookings" ?>"><i class="bi bi-bookmark-check fa-fw me-2"></i>Bookings</a></li>
							<li><a class="dropdown-item" href="<?= SITE_URL."owner-profile" ?>"><i class="bi bi-gear fa-fw me-2"></i>Profile</a></li>
							<li><a class="dropdown-item bg-danger-soft-hover" href="<?=SITE_URL."logout.php";?>"><i class="bi bi-power fa-fw me-2"></i>Log out</a></li>
						</ul>
					</li>
					<!-- Profile dropdown END -->
				</ul>
			<?php
			}
			?>

			</div>
		</div>
		</div>
	</nav>
	<!-- Logo Nav END -->
</header>



<!-- =======================
Menu item START -->
<section class="pt-4">
	<div class="container">
		<div class="card rounded-3 border p-3 pb-2">
			<!-- Avatar and info START -->
			<div class="d-sm-flex align-items-center">
                <?php
                if (!empty($owner['image'])) { ?>
                <div class="avatar avatar-xl mb-2 mb-sm-0">
					<img class="avatar-img rounded-circle" src="<?= IMAGE_URL . $owner['image']; ?>" alt="">
				</div>
                <?php
                } else { ?>
                   <div class="avatar avatar-xl mb-2 mb-sm-0">
					 <div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
                        <span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
                            <?= getInitials($owner['name']); ?>
                        </span>
                    </div>
				</div>
                <?php
                }
                ?>
				
				<h4 class="mb-2 mb-sm-0 ms-sm-3"><span class="fw-light">Hi</span> <?= $owner['name'] ?></h4>
				<a href="<?= SITE_URL.'property-bookings' ?>" class="btn btn-sm btn-primary-soft mb-0 ms-auto flex-shrink-0">View Bookings</a>
			</div>
			<!-- Avatar and info START -->
			
			<!-- Responsive navbar toggler -->
			<button class="btn btn-primary w-100 d-block d-xl-none mt-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#dashboardMenu" aria-controls="dashboardMenu">
				<i class="bi bi-list"></i> Dashboard Menu
			</button>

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
						<ul class="navbar-nav navbar-offcanvas-menu">

							<li class="nav-item"> <a class="nav-link <?= ($post['slug'] === 'owner-profile') ? 'active' : ''; ?>" href="<?= SITE_URL.'owner-profile' ?>"><i class="bi bi-house-door fa-fw me-1"></i>Dashboard</a>	</li>

							<li class="nav-item"> <a class="nav-link <?= ($post['slug'] === 'my-properties') ? 'active' : ''; ?>" href="<?= SITE_URL.'my-properties' ?>"><i class="bi bi-journals fa-fw me-1"></i>My Properties</a> </li>

							<li class="nav-item"> <a class="nav-link <?= ($post['slug'] === 'property-bookings' || $post['slug'] === 'booking-details') ? 'active' : ''; ?>" href="<?= SITE_URL.'property-bookings' ?>"><i class="bi bi-bookmark-heart fa-fw me-1"></i>My Property Bookings</a> </li>	
						</ul>
					</div>
				</div>
			</div>
			<!-- Nav links END -->
		</div>
	</div>
</section>
<!-- =======================
Menu item END -->