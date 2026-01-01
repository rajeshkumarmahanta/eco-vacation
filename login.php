<?php
if(!empty($_SESSION['user'])){
    $cookie = [
        'color' => 'danger',
        'msg' => "Please login or register !"
    ];
    // Set cookie for 5 seconds
    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
    redirectTo(SITE_URL . "profile");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    try {
        $role = $_POST['role'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($role) || empty($email) || empty($password)) {
            $cookie = [
                'color' => 'danger',
                'msg' => 'All fields are required!'
            ];
            // Set cookie for 5 seconds
            setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
            redirectTo(SITE_URL . "login");
        }

        // Choose table and email column based on role
        if ($role === 'owner') {
            $owner = $db->owners()->where("mail", $email)->fetch();
            if ($owner) {
                // Verify password (assuming hashed passwords)
                if ($password == $owner['password']) {
                    // Set session associative array
                    $_SESSION['owner'] = [
                        'id'    => $owner['id'],
                        'name'  => $owner['name'],
                        'email' => $owner['mail'],
                        'role'  => $role
                    ];
                    $cookie = [
                        'color' => 'success',
                        'msg' => 'Login successful!'
                    ];
                    // Set cookie for 5 seconds
                    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                    redirectTo(SITE_URL . "owner-profile");
                } else {
                    $cookie = [
                        'color' => 'danger',
                        'msg' => 'Invalid password!'
                    ];
                    // Set cookie for 5 seconds
                    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                    redirectTo(SITE_URL . "login");
                }
            } else {
                $cookie = [
                    'color' => 'danger',
                    'msg' => 'No account found with that email!'
                ];
                // Set cookie for 5 seconds
                setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                redirectTo(SITE_URL . "login");
            }
        } else {
            $user = $db->users()->where("email", $email)->fetch();
            if ($user) {
                // Verify password (assuming hashed passwords)
                if ($password == $user['password']) {
                    // Set session associative array
                    $_SESSION['user'] = [
                        'id'    => $user['id'],
                        'name'  => $user['name'],
                        'email' => $user['email'],
                        'role'  => $role
                    ];
                    $cookie = [
                        'color' => 'success',
                        'msg' => 'Login successful!'
                    ];
                    // Set cookie for 5 seconds
                    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                    redirectTo(SITE_URL . "profile");
                } else {
                    $cookie = [
                        'color' => 'danger',
                        'msg' => 'Invalid password!'
                    ];
                    // Set cookie for 5 seconds
                    setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                    redirectTo(SITE_URL . "login");
                }
            } else {
                $cookie = [
                    'color' => 'danger',
                    'msg' => 'No account found with that email!'
                ];
                // Set cookie for 5 seconds
                setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
                redirectTo(SITE_URL . "login");
            }
        }
    } catch (PDOException $e) {
        $cookie = [
            'color' => 'danger',
            'msg' => $e->getMessage() 
        ];
        // Set cookie for 5 seconds
        setcookie('alert_data', json_encode($cookie), time() + 5, "/"); // "/" means available site-wide
        redirectTo(SITE_URL . "login");
    }
}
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

        <section class="p-0">
            <div class="container my-4">
                <div class="row justify-content-center align-items-center m-auto">
                    <div class="col-12">
                        <div class="bg-mode shadow rounded-3 overflow-hidden">
                            <div class="row g-0">
                                <!-- Information -->
                                <div class="col-lg-6 order-1">
                                    <div class="p-4 p-sm-6">
                                        <!-- Logo -->
                                        <?php
                                        $favicon = $db->website_settings()->where("id", 1)->fetch();
                                        ?>
                                        <a href="<?= SITE_URL; ?>">
                                            <img class="h-50px mb-4" src="<?= IMAGE_URL . $favicon['favicon'] ?>" alt="logo">
                                        </a>
                                        <!-- Title -->
                                        <h1 class="mb-2 h3">Welcome back</h1>
                                        <p class="mb-0">New here?<a href="<?= SITE_URL . "register" ?>"> Create an account</a></p>
                                        <?php
                                        include("include/alert.php");
                                        ?>
                                        <!-- Form START -->
                                        <form class="mt-4 text-start" action="" method="POST">
                                            <!-- Email -->
                                            <div class="mb-3">
                                                <label id="role" class="form-label">Enter email id</label>
                                                <select name="role" class="form-select" id="role">
                                                    <option value="user" selected>User</option>
                                                    <option value="owner">Owner</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Enter email id</label>
                                                <input type="email" name="email" class="form-control">
                                            </div>
                                            <!-- Password -->
                                            <div class="mb-3 position-relative">
                                                <label class="form-label">Enter password</label>
                                                <input class="form-control fakepassword" name="password" type="password" id="psw-input">
                                                <span class="position-absolute top-50 end-0 translate-middle-y p-0 mt-3">
                                                    <i class="fakepasswordicon fas fa-eye-slash cursor-pointer p-2"></i>
                                                </span>
                                            </div>
                                            <!-- Remember me -->
                                            <div class="mb-3 d-sm-flex justify-content-between">

                                                <a href="#">Forgot password?</a>
                                            </div>
                                            <!-- Button -->
                                            <div><button type="submit" name="login" class="btn btn-primary w-100 mb-0">Login</button></div>
                                            <!-- Copyright -->
                                            <div class="text-primary-hover text-body mt-3 text-center"> Copyrights ©2025 Eco Vacations. Build by <a href="#" class="text-body">streamlinesolutions.ltd.</a>. </div>
                                        </form>
                                        <!-- Form END -->
                                    </div>
                                </div>
                                <!-- Vector Image -->
                                <div class="col-lg-6 d-md-flex align-items-center order-2 order-lg-1">
                                    <div class="p-3 p-lg-5">
                                        <img src="assets/images/element/signin.svg" alt="">
                                    </div>
                                    <!-- Divider -->
                                    <div class="vr opacity-1 d-none d-lg-block"></div>
                                </div>
                            </div>
                        </div>
                    </div>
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