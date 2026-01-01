<!-- Header START -->
<header class="navbar-light header-sticky header-eco">
	<!-- Logo Nav START -->
	<nav class="navbar navbar-expand-xl">
		<div class="container">
			<!-- Logo START -->
			<a class="navbar-brand" href="<?= SITE_URL; ?>">
				<?php
				if (!empty($header_logo)) { ?>
					<img class="light-mode-item navbar-brand-item" src="<?= IMAGE_URL . $header_logo; ?>" alt="logo">
				<?php
				}
				?>
			</a>
			<!-- Logo END -->
			<div class="d-flex align-items-center">
			<!-- Responsive category toggler -->
			<button class="navbar-toggler ms-sm-auto mx-3 me-md-0 p-0 p-sm-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCategoryCollapse" aria-controls="navbarCategoryCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-animation">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</button>

		

			<!-- Nav category menu START -->
			<div class="navbar-collapse collapse" id="navbarCategoryCollapse">

				<ul class="navbar-nav navbar-nav-scroll me-auto">

					<?php
					$menus = $db->menus()->where('menu_group','header')->order("sort_order asc");
					if (!empty($menus)) {
						foreach ($menus as $menu) { ?>
							<li class="nav-item">
								<a class="nav-link" href="<?= SITE_URL . $menu['url']; ?>"><?= $menu['name']; ?></a>
							</li>
					<?php
						}
					}
					?>

				</ul>
			</div>
			<!-- Nav category menu END -->

			<!-- Profile and Notification START -->
			<?php
			if (!empty($_SESSION['user'])) { ?>
				<ul class="nav flex-row align-items-center list-unstyled ms-xl-auto">
					<!-- Profile dropdown START -->
					<li class="nav-item ms-3 dropdown">
						<!-- Avatar -->
						<a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
							<?php
							if (!empty($user['image'])) { ?>
							<div class="avatar me-3">
								<img class="avatar-img rounded-circle shadow" src="<?= IMAGE_URL . $user['image']; ?>" alt="<?= $user['name']; ?>">
							</div>
							<?php
							} else { ?>
							<div class="avatar me-3">
								<div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
									<span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
										<?= getInitials($user['name']); ?>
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
										if (!empty($user['image'])) { ?>
										<div class="avatar me-3">
											<img class="avatar-img rounded-circle shadow" src="<?= IMAGE_URL . $user['image']; ?>" alt="<?= $user['name']; ?>">
										</div>
										<?php
										} else { ?>
										<div class="avatar me-3">
											<div class="avatar-img rounded-circle bg-<?= getRandomBootstrapColor(); ?> bg-opacity-10">
												<span class="text-<?= getRandomBootstrapColor(); ?>  position-absolute top-50 start-50 translate-middle fw-bold text-uppercase">
													<?= getInitials($user['name']); ?>
												</span>
											</div>
											</div>
										<?php
										}
										?>
									
									<div>
										<a class="h6 mt-2 mt-sm-0" href="javascript:void(0)"><?= $user['name'] ?? ''; ?></a>
										<p class="small m-0"><?= $user['username'] ?? ''; ?></p>
									</div>
								</div>
							</li>

							<!-- Links -->
							<li>
								<hr class="dropdown-divider">
							</li>
							<li><a class="dropdown-item" href="<?= SITE_URL."my-booking" ?>"><i class="bi bi-bookmark-check fa-fw me-2"></i>My Bookings</a></li>
							<li><a class="dropdown-item" href="<?= SITE_URL."profile" ?>"><i class="bi bi-gear fa-fw me-2"></i>Settings</a></li>
							<li><a class="dropdown-item bg-danger-soft-hover" href="<?=SITE_URL."logout.php";?>"><i class="bi bi-power fa-fw me-2"></i>Log out</a></li>
						</ul>
					</li>
					<!-- Profile dropdown END -->
				</ul>
			<?php
			} else { ?>
			<div class="dropdown">
				<span class="text-primary dropdown-toggle fs-5" type="button" data-bs-toggle="dropdown">
					<i class="bi bi-person-fill"></i>
				</span>

				<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3">
					<li><a class="dropdown-item" href="<?= SITE_URL . "login" ?>">Login</a></li>
					<li><a class="dropdown-item" href="<?= SITE_URL . "register" ?>">Register</a></li>
				</ul>
				</div>
			<?php
			}
			?>

			</div>
		</div>
	</nav>
	<!-- Logo Nav END -->
</header>
<!-- Header END -->