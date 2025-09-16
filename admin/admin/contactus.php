<?php
session_start();
include('includes/config.php');
error_reporting(0);

if(strlen($_SESSION['login'])==0) {
    header('location:index.php');
    exit;
}

$msg = "";
$error = "";

if(isset($_POST['update'])) {
    $pagetype='contactus';
    $pagetitle = $_POST['pagetitle'];
    $pagedetails = $_POST['pagedescription'];

    $stmt = $con->prepare("UPDATE tblpages SET PageTitle = ?, Description = ? WHERE PageName = ?");
    $stmt->bind_param("sss", $pagetitle, $pagedetails, $pagetype);

    if($stmt->execute()) {
        $msg = "Contact Us page updated successfully.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
    $stmt->close();
}

include('includes/topheader.php');
include('includes/leftsidebar.php');
?>

<div class="content-page">
    <div class="content">
        <div class="container">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Edit Contact Us Page</h4>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <?php if($msg): ?>
                <div class="alert alert-success"><?= htmlentities($msg) ?></div>
            <?php elseif($error): ?>
                <div class="alert alert-danger"><?= htmlentities($error) ?></div>
            <?php endif; ?>

            <?php
            $pagetype='contactus';
            $stmt = $con->prepare("SELECT PageTitle, Description FROM tblpages WHERE PageName = ?");
            $stmt->bind_param("s", $pagetype);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            ?>

            <form method="post" class="card p-4 shadow-sm">
                <div class="form-group mb-3">
                    <label>Page Title</label>
                    <input type="text" name="pagetitle" class="form-control" value="<?= htmlentities($row['PageTitle']) ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Page Description</label>
                    <textarea name="pagedescription" class="form-control summernote" rows="10"><?= htmlentities($row['Description']) ?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-primary">Update Page</button>
            </form>

        </div>
    </div>
    <?php include('includes/footer.php'); ?>
</div>

<!-- Summernote -->
<link href="assets/plugins/summernote/summernote.css" rel="stylesheet">
<script src="assets/plugins/summernote/summernote.min.js"></script>
<script>
    $(document).ready(function () {
        $('.summernote').summernote({
            height: 200
        });
    });
</script>
