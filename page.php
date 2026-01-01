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
<?=render_breadcrumb($post['featured_image'],$post['title'],$post['name'],$post['subtitle'])?>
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
						<!-- Card body -->
						<div class="card-body px-0">
						    <?=$post['content']?>
							<?php //render_dynamic_form($db, "review"); ?>
						</div>
					</div>
					<!-- Card item END -->


				</div>
			</div>
		</div>
		<!-- Content END -->

	</div>
</section>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<?php include("include/footer.php"); ?>

<?php include("include/mobile_nav.php"); ?>

<?php include("include/script.php"); ?>

</body>
</html>