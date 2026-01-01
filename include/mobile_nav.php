
<!-- Navbar mobile START -->
<div class="navbar navbar-mobile">
	<ul class="navbar-nav">
		<!-- Nav item Home -->
		<li class="nav-item">
			<a class="nav-link <?php 
			if($post['slug'] == ""){ 
				echo "active";
			}
			?>" href="<?= SITE_URL; ?>"><i class="bi bi-house-door fa-fw"></i>
				<span class="mb-0 nav-text">Home</span>
			</a>	
		</li>

		<!-- Nav item My Trips -->
		<li class="nav-item"> 
			<?php 
			if (!empty($_SESSION['user'])){?>
			<a class="nav-link <?php 
			if($post['slug'] == "my-booking"){ 
				echo "active";
			}
			?>" href="<?= SITE_URL."my-booking" ?>">
				<i class="bi bi-briefcase fa-fw"></i>
				<span class="mb-0 nav-text">My Bookings</span>
			</a>
			<?php
			}else{?>
			<a class="nav-link" href="avascript:void(0);" data-bs-toggle="modal" data-bs-target="#alertModal">
				<i class="bi bi-briefcase fa-fw"></i>
				<span class="mb-0 nav-text">My Bookings</span>
			</a>
			<?php
			}
			?>
		</li>
		<!-- Nav item Offer -->
		<li class="nav-item"> 
			<a class="nav-link" href="offer-detail.html"><i class="bi bi-percent fa-fw"></i>
				<span class="mb-0 nav-text">Offer</span> 
			</a>
		</li>
		<!-- Nav item Account -->
		<li class="nav-item"> 
			<?php 
			if (!empty($_SESSION['user'])){?>
			<a class="nav-link <?php 
			if($post['slug'] == "profile"){ 
				echo "active";
			}
			?>" href="<?= SITE_URL."profile"; ?>"><i class="bi bi-person-circle fa-fw"></i>
				<span class="mb-0 nav-text">Account</span>
			</a>
			<?php
			}else{?>
			<a class="nav-link <?php 
			if($post['slug'] == "login"){ 
				echo "active";
			}
			?>" href="<?= SITE_URL."login"; ?>"><i class="bi bi-person-circle fa-fw"></i>
				<span class="mb-0 nav-text">Account</span>
			</a>
			<?php
			}
			?>
			
		</li>
	</ul>
</div>
<!-- Navbar mobile END -->
<?php 
if (empty($_SESSION['user'])){?>
 <!-- Modal -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <p>Please <a href="<?= SITE_URL."login" ?>">login</a> or <a href="<?= SITE_URL."register" ?>">register</a></p>
        <div class="text-end">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
    </div>
  </div>
</div>
<?php
}
?>