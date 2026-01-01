<section class="pb-3 pb-sm-4 pb-md-4 pb-xl-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="row justify-content-center">
            <div class="col-lg-6">
			<h4 class="text-center mb-3">Subscribe to our Newsletter</h4>
			<p class="text-muted text-center">Subscribe for updates on eco-friendly Dubai stays and investment tips.</p>
			
			<?php render_dynamic_form($db, "newslatter"); ?>
			</div>
        </div>
    </div>
  </div>
</div>
</section>
<!-- =======================
Footer START -->
<footer class="pt-4 footer bg-footer">
	<div class="container">
		<div class="row">
			<!-- About -->
			<div class="col-lg-4 col-md-6">
				<h5>
					<img class="navbar-brand-item" style="width: 62%;" src="
					<?php 
					if(!empty($footer_logo)){
						echo IMAGE_URL.$footer_logo;
					}
					?>" alt="logo">
				</h5>
				<p>
					<?php 
					if(!empty($footer_text)){
						echo $footer_text;
					}
					?>
				</p>
				<div class="social-icons">
					<a href="https://www.tiktok.com/@ecovacations1"><i class="fa-brands fa-tiktok"></i></a>
					<a href="https://www.youtube.com/@ecovacations"><i class="fa-brands fa-youtube"></i></a>
					<a href="https://www.instagram.com/ecovacation12"><i class="fa-brands fa-instagram"></i></a>
					<a href="https://www.facebook.com/profile.php?id=61578392077459"><i class="fa-brands fa-facebook-f"></i></a>

				</div>
			</div>

			<!-- Company -->
			<div class="col-lg-2 col-md-6">
				<h5 class="text-light">Company</h5>
				<ul>
					<?php 
					$menus = $db->menus()->where('menu_group','footer1')->order("sort_order asc");
					foreach($menus as $menu){?>
						<li><a href="<?= SITE_URL.$menu['url']; ?>"><i class="fa fa-angle-right"></i><?= $menu['name']; ?></a></li>
					<?php
					}
					?>
				</ul>
			</div>

			<!-- Support -->
			<div class="col-lg-3 col-md-6">
				<h5 class="text-light">Support</h5>
				<ul>
					<?php 
					$menus = $db->menus()->where('menu_group','footer1')->order("sort_order asc");
					foreach($menus as $menu){?>
						<li><a href="<?= SITE_URL.$menu['url']; ?>"><i class="fa fa-angle-right"></i><?=$menu['name']; ?></a></li>
					<?php
					}
					?>
				</ul>
			</div>

			<!-- Contact -->
			<div class="col-lg-3 col-md-6">
				<h5 class="text-light">Contact Now</h5>
				<p><i class="fa fa-map-marker-alt"></i><?= $address ?? '' ?></p>
				<p><i class="fa fa-phone"></i><?= $contact_phone ?? '' ?></p>
				<p><i class="fa fa-envelope"></i> <?= $contact_email ?? '' ?></p>

			</div>

		</div>
	</div>
	<!-- Divider -->
	<hr class="mt-4 mb-0">

	<!-- Bottom footer -->
	<div class="row">
		<div class="container">
			<div class="d-lg-flex justify-content-center align-items-center py-3 text-center text-lg-start">
				<!-- copyright text -->
				<div class="text-body-secondary text-primary-hover"> <?=$copyright_text ?? ''?>. Build by <a href="https://streamlinesolutions.ltd/" class="text-body-secondary">streamlinesolutions.ltd</a>. </div>
			</div>
		</div>
	</div>

</footer>
<!-- =======================
Footer END -->
<!-- Back to top -->
<div class="back-top"></div>
<a href="https://wa.me/+971524692966" class="whatsapp-float" target="_blank">
<i class="fab fa-whatsapp"></i>
</a>