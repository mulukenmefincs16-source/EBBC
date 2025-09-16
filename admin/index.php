<?php
session_start();
include('includes/config.php');

if(isset($_POST['login'])) {
    $uname = $_POST['username'];
    $password = md5($_POST['password']);
    
    $sql = mysqli_query($con, "SELECT AdminUserName, AdminEmailId, AdminPassword, userType FROM tbladmin WHERE AdminUserName='$uname' AND AdminPassword='$password'");
    $num = mysqli_fetch_array($sql);

    if($num) {
        $_SESSION['login'] = $_POST['username'];
        $_SESSION['utype'] = $num['userType'];
        echo "<script>document.location = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Live News Portal | Admin Panel</title>

    <!-- Local Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />

    <script src="assets/js/modernizr.min.js"></script>

    <style>
        /* Additional custom styles for responsiveness */
        body.bg-transparent {
            background: linear-gradient(135deg, #6bc1ff 0%, #ffffff 100%);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }
        .wrapper-page {
            max-width: 400px;
            margin: auto;
            padding: 40px 20px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .account-logo-box img {
            max-width: 100%;
            height: auto;
        }
        .form-control {
            font-size: 1.1rem;
            padding: 10px 15px;
        }
        .btn-custom {
            background-color: #28a745;
            color: white;
            font-weight: 600;
            border: none;
        }
        .btn-custom:hover {
            background-color: #218838;
        }
        .text-right a {
            font-size: 0.9rem;
        }
        @media (max-width: 767px) {
            .container.m-t-50 {
                padding: 20px;
            }
            .row.align-items-center {
                flex-direction: column;
            }
            .col-md-8 {
                margin-bottom: 30px;
            }
        }
    </style>
</head>

<body class="bg-transparent">

    <section>
        <div class="container m-t-50">
            <div class="row align-items-center m-t-50">
                <div class="col-md-8 text-center">
                    <img src="assets/images/blog-reading.png" alt="News Illustration" style="max-width:100%; height:auto;">
                </div>
                <div class="col-md-4">

                    <div class="wrapper-page">
                        <div class="m-t-40 account-pages text-center">
                            <div class="account-logo-box mb-3">
                                <a href="index.php" class="text-success d-inline-block">
                                    <img src="assets/images/logo.png" alt="Logo" />
                                </a>
                            </div>
                            <p>Please sign-in to your account and start the adventure</p>
                        </div>

                        <div class="account-content">
                            <form method="post" class="form-horizontal">

                                <div class="form-group mb-3">
                                    <input class="form-control" type="text" required name="username" placeholder="Username or email" autocomplete="off" />
                                </div>

                                <div class="text-right mb-3">
                                    <a href="forgot-password.php"><i class="mdi mdi-lock"></i> Forgot your password?</a>
                                </div>

                                <div class="form-group mb-3">
                                    <input class="form-control" type="password" name="password" required placeholder="Password" autocomplete="off" />
                                </div>

                                <div class="form-group account-btn text-center">
                                    <button class="btn btn-custom btn-md w-100" type="submit" name="login">Log In</button>
                                </div>

                            </form>

                            <div class="text-center mt-3">
                                <a href="../index.php"><i class="mdi mdi-home"></i> Back Home</a>
                            </div>
                        </div>
                    </div>
                    <!-- end wrapper -->

                </div>
            </div>
        </div>
    </section>

    <!-- jQuery locally -->
    <script src="assets/js/jquery.min.js"></script>
    <!-- Bootstrap JS locally -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Optional scripts you referenced -->
    <script src="assets/js/detect.js"></script>
    <script src="assets/js/fastclick.js"></script>
    <script src="assets/js/jquery.blockUI.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/jquery.scrollTo.min.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>

</body>

</html>
