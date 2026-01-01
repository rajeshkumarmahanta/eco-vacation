<nav class="navbar sidebar navbar-expand-xl navbar-light">
		<!-- Navbar brand for xl START -->
		<div class="d-flex align-items-center">
			<a class="navbar-brand" href="<?=ADMIN_URL;?>">
				<img class="light-mode-item navbar-brand-item" src="<?php
				if(!empty($header_logo)){
					echo IMAGE_URL.$header_logo;
				}
				?>" alt="logo">
			</a>
		</div>
		<!-- Navbar brand for xl END -->
		
		<div class="offcanvas offcanvas-start flex-row custom-scrollbar h-100" data-bs-backdrop="true" tabindex="-1" id="offcanvasSidebar">
			<div class="offcanvas-body sidebar-content d-flex flex-column pt-4">
	
				<!-- Sidebar menu START -->
				<ul class="navbar-nav flex-column" id="navbar-sidebar">
					<!-- Menu item -->
					<li class="nav-item"><a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Dashboard</a></li>
					<li class="nav-item"><a href="menu.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : ''; ?>">Menu</a></li>
					<li class="nav-item"><a href="page.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'page.php' ? 'active' : ''; ?>">Manage Pages</a></li>
					<li class="nav-item"><a href="blogs.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'active' : ''; ?>">Manage Blogs</a></li>
					<li class="nav-item"><a href="properties.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'properties.php' ? 'active' : ''; ?>">Manage Properties</a></li>
					<li class="nav-item"><a href="image-manager.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'image-manager.php' ? 'active' : ''; ?>">Image Manager</a></li>
					<li class="nav-item"><a href="owners.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'owners.php' ? 'active' : ''; ?>">Owners</a></li>
					<li class="nav-item"><a href="create_form.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'create_form.php' ? 'active' : ''; ?>">Forms</a></li>
					<li class="nav-item"><a href="users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">Users</a></li>
					<li class="nav-item"><a href="location.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'location.php' ? 'active' : ''; ?>">Manage location</a></li>
					<li class="nav-item"><a href="contact.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Quote</a></li>
				</ul>
				<!-- Sidebar menu end -->
	
				<!-- Sidebar footer START -->
				<div class="d-flex align-items-center justify-content-between text-primary-hover mt-auto p-3">
					<a class="h6 fw-light mb-0 text-body" href="logout.php" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Sign out">
						<i class="fa-solid fa-arrow-right-from-bracket"></i> Log out
					</a>
					<a class="h6 mb-0 text-body" href="setting.php" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Settings">
						<i class="bi bi-gear-fill"></i>
					</a>
				</div>
				<!-- Sidebar footer END -->
				
			</div>
		</div>
	</nav>