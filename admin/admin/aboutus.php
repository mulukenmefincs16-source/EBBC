<?php 
session_start();
include('includes/config.php');
error_reporting(0);

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    $msg = "";
    $error = "";

    if (isset($_POST['update'])) {
        $pagetype = 'aboutus';
        $pagetitle = $_POST['pagetitle'];
        $pagedetails = $_POST['pagedescription'];

        $stmt = $con->prepare("UPDATE tblpages SET PageTitle = ?, Description = ? WHERE PageName = ?");
        $stmt->bind_param("sss", $pagetitle, $pagedetails, $pagetype);

        if ($stmt->execute()) {
            $msg = "About Us page successfully updated.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
?>
<?php include('includes/topheader.php'); ?>
<?php include('includes/leftsidebar.php'); ?>

<div class="content-page">
    <div class="content">
        <div class="container">

            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">About Page</h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li><a href="#">Pages</a></li>
                            <li class="active">About Us</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Success / Error Message -->
            <div class="row">
                <div class="col-sm-12">
                    <?php if ($msg): ?>
                        <div class="alert alert-success" role="alert">
                            <strong>Success!</strong> <?php echo htmlentities($msg); ?>
                        </div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong>Error!</strong> <?php echo htmlentities($error); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Page Form -->
            <?php
            $pagetype = 'aboutus';
            $stmt = $con->prepare("SELECT PageTitle, Description FROM tblpages WHERE PageName = ?");
            $stmt->bind_param("s", $pagetype);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()):
            ?>
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="p-6">
                        <form method="post">
                            <div class="form-group">
                                <label for="pagetitle">Page Title</label>
                                <input type="text" class="form-control" id="pagetitle" name="pagetitle"
                                       value="<?php echo htmlentities($row['PageTitle']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="pagedescription">Page Details</label>
                                <textarea class="form-control summernote" name="pagedescription" rows="10" required>
                                    <?php echo htmlentities($row['Description']); ?>
                                </textarea>
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">Update and Save</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php
            endif;
            $stmt->close();
            ?>

        </div> <!-- container -->
    </div> <!-- content -->
    <?php include('includes/footer.php'); ?>
</div>
<?php } ?>
