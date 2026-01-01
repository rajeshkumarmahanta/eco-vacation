<?php
include("conn.php");
include("check-login.php");
include("include/redirect.php");
if (isset($_POST['update_user'])) {
    try {
        $update_id = $_POST['update_id'];
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $image = updateImage($_FILES['image'], $_POST['old_image']);
        } else {
            $image = $_POST['old_image'];
        }

        $post = $db->users()->where("id", $update_id)->fetch();
        // Insert into posts table
        $updated = $post->update([
            'email' => $_POST['email'],
            'name' => $_POST['name'],
            'phone' => $_POST['phone'],
            'image' => $image,
            'nationality' => $_POST['nationality'],
            'address' => $_POST['address'],
            'password' => $_POST['password'],
            'gender' => $_POST['gender'],
            'birthday' => $_POST['birthday'],
        ]);

        if ($updated) {
            $cookie = [
                'color' => 'success',
                'msg' => 'User update successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("users.php?pageview=edit_user&&id=$update_id");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Nothind change & failed to update User.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("users.php?pageview=edit_user&&id=$update_id");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("users.php?pageview=edit_user&&id=$update_id");
    }
}
if (isset($_GET['pageview']) && $_GET['pageview'] == 'delete_user') {
    try {
        $delete_id = $_GET['id'];
        $delete = $db->users()->where("id", $delete_id)->delete();
        if ($delete) {
            $cookie = [
                'color' => 'success',
                'msg' => 'User delete successfully!'
            ];

            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("users.php");
        } else {
            $cookie = [
                'color' => 'danger',
                'msg' => 'Failed to delete user.'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo("users.php");
        }
    } catch (Exception $e) {
        $cookie = [
            'color' => 'info',
            'msg' =>  $e->getMessage()
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo("users.php");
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
            <div class="page-content-wrapper p-xxl-4 user-admin">
                <?php
                include("include/alert.php");
                ?>
                <div class="card card-shadow">
                    <div class="card-header border-bottom">
                        <a href="javascript:window.history.back();" class="btn btn-primary">Back</a>
                    </div>
                    <div class="card-body">
                        <?php
                        if (empty($_GET['pageview'])) { ?>
                            <table class="table" id="userTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Username</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $users = $db->users()->order("id desc");
                                    if (count($users) > 0) {
                                        $sl = 1;
                                        foreach ($users as $user) {
                                    ?>
                                            <tr>
                                                <td>
                                                    <?= $sl++; ?>
                                                </td>
                                                <td>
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
                                                </td>
                                                <td>
                                                    <?= $user['name']; ?>
                                                </td>
                                                <td>
                                                    <?= $user['phone']; ?>
                                                </td>
                                                <td>
                                                    <?= $user['email']; ?>
                                                </td>
                                                <td>
                                                    <?= $user['username']; ?>
                                                </td>
                                                <td>
                                                    <a href="users.php?pageview=edit_user&&id=<?= $user['id']; ?>" class="btn btn-primary me-2"><i class="bi bi-pencil-square"></i></a>
                                                    <a href="users.php?pageview=delete_user&&id=<?= $user['id']; ?>" onclick="return confirm('Are you sure to delete ?');" class="btn btn-danger me-2"><i class="bi bi-trash3"></i></a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "No user found !";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        <?php
                        }
                        ?>
                        <?php
                        if (isset($_GET['pageview']) && $_GET['pageview'] == 'edit_user') {
                            $id = intval($_GET['id']);
                            $user = $db->users()->where("id", $id)->fetch();
                        ?>

                            <!-- Personal info START -->
                            <div class="card border">
                                <!-- Card header -->
                                <div class="card-header border-bottom">
                                    <h4 class="card-header-title">Users Information</h4>
                                </div>

                                <!-- Card body START -->
                                <div class="card-body">
                                    <!-- Form START -->
                                    <form class="row g-3" action="" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="update_id" value="<?= $user['id']; ?>">
                                        <!-- Profile photo -->
                                        <div class="col-6">
                                            <label class="form-label">Upload your profile photo<span class="text-danger">*</span></label>
                                            <div class="d-flex align-items-center">
                                                <label class="position-relative me-4" for="uploadfile-1" title="Replace this pic">
                                                    <!-- Avatar place holder -->
                                                    <?php
                                                    if (!empty($user['image'])) { ?>
                                                        <span class="avatar avatar-xl">
                                                            <img id="uploadfile-1-preview" class="avatar-img rounded-circle border border-white border-3 shadow" src="<?= IMAGE_URL . $user['image']; ?>" alt="">
                                                        </span>
                                                    <?php
                                                    } else {
                                                        echo "No image";
                                                    }
                                                    ?>
                                                </label>
                                                <!-- Upload button -->
                                                <label class="btn btn-sm btn-primary-soft mb-0" for="uploadfile-1">Change</label>
                                                <input id="uploadfile-1" name="image" class="form-control d-none" type="file">
                                                <input type="hidden" class="form-control" name="old_image" value="<?= $user['image']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3 position-relative">
                                                <label class="form-label">Password</label>
                                                <div class="input-group">
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="psw-input"
                                                        name="password"
                                                        value="<?= $user['password']; ?>"
                                                        placeholder="Enter your password">
                                                    <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                                        <i class="bi bi-eye"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Name -->
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" value="<?= $user['name']; ?>" placeholder="Enter your full name">
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label class="form-label">Email address<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" value="<?= $user['email']; ?>" name="email" placeholder="Enter your email id">
                                        </div>

                                        <!-- Mobile -->
                                        <div class="col-md-6">
                                            <label class="form-label">Phone number<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" value="<?= $user['phone']; ?>" name="phone" placeholder="Enter your mobile number">
                                        </div>

                                        <!-- Nationality -->
                                        <div class="col-md-6">
                                            <label class="form-label">Nationality<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" value="<?= $user['nationality']; ?>" name="nationality">
                                        </div>

                                        <!-- Date of birth -->
                                        <div class="col-md-6">
                                            <label class="form-label">Date of Birth<span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="birthday" value="<?= $user['birthday']; ?>">
                                        </div>

                                        <!-- Gender -->
                                        <div class="col-md-6">
                                            <label class="form-label">Select Gender<span class="text-danger">*</span></label>
                                            <div class="d-flex gap-4">
                                                <div class="form-check radio-bg-light">
                                                    <input class="form-check-input" type="radio" <?= ($user['gender'] == 'Male') ? 'checked' : ''; ?> name="gender" value="Male" id="flexRadioDefault1" checked="">
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Male
                                                    </label>
                                                </div>
                                                <div class="form-check radio-bg-light">
                                                    <input class="form-check-input" <?= ($user['gender'] == 'Female') ? 'checked' : ''; ?> value="Female" type="radio" name="gender" id="flexRadioDefault2">
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Female
                                                    </label>
                                                </div>
                                                <div class="form-check radio-bg-light">
                                                    <input class="form-check-input" <?= ($user['gender'] == 'Other') ? 'checked' : ''; ?> value="Other" type="radio" name="gender" id="flexRadioDefault3">
                                                    <label class="form-check-label" for="flexRadioDefault3">
                                                        Others
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        

                                        <!-- Address -->
                                        <div class="col-12">
                                            <label class="form-label">Address</label>
                                            <textarea class="form-control" name="address" rows="3" spellcheck="false"><?= $user['address']; ?></textarea>
                                        </div>
                                        <!-- Button -->
                                        <div class="col-12 text-end">
                                            <button type="submit" name="update_user" class="btn btn-primary mb-0">Save Changes</button>
                                        </div>
                                    </form>
                                    <!-- Form END -->
                                </div>
                                <!-- Card body END -->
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
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const passwordInput = document.querySelector("#psw-input");
        const icon = togglePassword.querySelector("i");

        togglePassword.addEventListener("click", () => {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);

            // Toggle icon between eye and eye-slash
            icon.classList.toggle("bi-eye");
            icon.classList.toggle("bi-eye-slash");
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
                pageLength: 10,
                lengthChange: true,
                searching: true,
                ordering: true,
                info: true,
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search users..."
                }
            });
        });
    </script>
</body>

</html>