<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Live News Portal | About Us</title>

<!-- Bootstrap CSS -->
<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/icons/bootstrap-icons.css" rel="stylesheet">
<link href="css/modern-business.css" rel="stylesheet">
<link rel="stylesheet" href="css/icons.css">

<style>
body { font-family:'Segoe UI',sans-serif; background:#f5f7fa; padding-top:120px; }
h1 { font-weight:700; color:#0d6efd; }
.breadcrumb { background:transparent; }
.breadcrumb a { text-decoration:none; }
.breadcrumb a:hover { text-decoration:underline; }
.page-content { margin-bottom:2rem; }
.ad-image { margin-top:2rem; display:flex; justify-content:center; }
@media(max-width:576px){ body{padding-top:180px;} }
</style>
</head>
<body>

<!-- Header like index/category -->
<?php include('includes/header.php'); ?>

<div class="container-fluid mt-4">
    <div class="row">

        <!-- Main Content -->
        <div class="col-lg-9">

            <?php 
            $pagetype='aboutus';
            $query=mysqli_query($con,"SELECT PageTitle,Description FROM tblpages WHERE PageName='$pagetype'");
            while($row=mysqli_fetch_array($query)) {
            ?>
            <div class="page-content">
                <h1 class="mb-3 text-center"><?= htmlentities($row['PageTitle']); ?></h1>

                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">About</li>
                </ol>

                <div class="row">
                    <div class="col-lg-12">
                        <p><?= $row['Description']; ?></p>
                    </div>
                </div>
            </div>
            <?php } ?>

          

        </div>

       

    </div>
</div>

<!-- Footer -->
<?php include('includes/footer.php'); ?>

<!-- Scripts -->
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
