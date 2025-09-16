<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Handle form submission
$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = mysqli_prepare($con, "INSERT INTO tblcontactus (Name, Email, Message, PostingDate) VALUES (?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        if (mysqli_stmt_execute($stmt)) {
            $successMsg = "Your message has been sent successfully!";
        } else {
            $errorMsg = "Something went wrong. Please try again later.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $errorMsg = "Please fill in all fields with valid information.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Live News Portal | Contact Us</title>

<!-- Bootstrap CSS -->
<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/icons/bootstrap-icons.css" rel="stylesheet">
<link href="css/modern-business.css" rel="stylesheet">
<link rel="stylesheet" href="css/icons.css">

<style>
body { 
    font-family:'Segoe UI',sans-serif; 
    background:#f5f7fa; 
    padding-top:120px; 
}
h1 { font-weight:700; color:#0d6efd; }
.breadcrumb { background:transparent; }
.breadcrumb a { text-decoration:none; }
.breadcrumb a:hover { text-decoration:underline; }
.contact-content { text-align:center; margin-bottom:2rem; }
.contact-content p { font-size:1rem; color:#444; line-height:1.6; }
.card { border-radius:1rem; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
</style>
</head>

<body>

<!-- Header -->
<?php include('includes/header.php'); ?>

<main class="container">

    <?php 
    $pagetype = 'contactus';
    $stmt = mysqli_prepare($con, "SELECT PageTitle, Description FROM tblpages WHERE PageName = ?");
    mysqli_stmt_bind_param($stmt, "s", $pagetype);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) { 
    ?>
    <div class="card p-4 mb-5">
        <div class="contact-content">
            <h1 class="mb-3"><?= htmlentities($row['PageTitle']); ?></h1>

            <ol class="breadcrumb justify-content-center mb-4">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>

            <!-- Page description -->
            <div class="text-start mb-4">
                <?= $row['Description']; ?>
            </div>
        </div>
    </div>
    <?php } ?>
    
    <!-- Contact Form -->
    <div class="card p-4 mb-5">
        <h2 class="mb-4 text-center">Send Us a Message</h2>

        <?php if ($successMsg): ?>
            <div class="alert alert-success"><?= $successMsg; ?></div>
        <?php elseif ($errorMsg): ?>
            <div class="alert alert-danger"><?= $errorMsg; ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required value="<?= htmlentities($_POST['name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?= htmlentities($_POST['email'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required><?= htmlentities($_POST['message'] ?? '') ?></textarea>
            </div>
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary">Send Message</button>
            </div>
        </form>
    </div>

</main>

<!-- Footer -->
<?php include('includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/foot.js"></script>

</body>
</html>
