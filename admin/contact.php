<?php 
include("conn.php");
include("check-login.php"); 
include("include/redirect.php"); 
if (isset($_GET['pageview']) && $_GET['pageview']=='delete_contact') {
 try{
    $delete_id = $_GET['id'];
    
    $delete = $db->contact_quote()->where("id", $delete_id)->delete();
    if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'Contact quote delete successfully!'
            ];

        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("contact.php");
    } else {
          $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete quote.'
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
       redirectTo("contact.php");
    }
}catch(Exception $e){
     $cookie = [
                'color' => 'info',
                'msg' =>  $e->getMessage()
            ];
           // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("contact.php");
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
                <div class="col-lg-12">
                   <?php
                   include("include/alert.php");
                   ?>
                        <?php
                            if(empty($_GET['pageview'])){?>
                            <div class="card shadow">
                                <div class="card-header border-bottom">
                                    <h5 class="card-header-title">Contact Quotes</h5>
                                </div>
                                <div class="card-body">
                                <table class="datatable display">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Message</th>
                                        <th>Message At</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $contacts = $db->contact_quote()->order("id desc");
                                    $sl=1;
                                    if(count($contacts)>0){
                                        foreach($contacts as $contact){
                                            ?>
                                                 <tr>
                                                    <td><?= $sl++;?></td>
                                                    <td><?=$contact['name'];?></td>
                                                    <td><span class="d-block" style="width: 200px;overflow: auto;"><?=$contact['email'];?></span></td>
                                                    <td><?=$contact['phone'];?></td>
                                                    <td><span class="d-block" style="width: 200px;overflow: auto;"><?=$contact['message'];?></span></td>
                                                    <td><?=$contact['created_at'];?></td>
                                                    <td><a href="contact.php?pageview=delete_contact&&id=<?=$contact['id'];?>" onclick="return confirm('Are you sure to delete ?')" class="btn btn-danger"><i class="fas fa-trash"></i></a></td>
                                                </tr>
                                        <?php
                                        }
                                    }else{?>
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