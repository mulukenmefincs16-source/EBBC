<?php
session_start();
require_once("includes/config.php");

// Redirect if not logged in
if(strlen($_SESSION['login']) == 0) { 
    header('location:index.php');
    exit();
}

// Handle About Us page update
if(isset($_POST['update_about'])) {
    $pagetype = 'aboutus';
    $pagetitle = $_POST['pagetitle'];
    $pagedetails = $_POST['pagedescription'];

    $query = mysqli_query($con, "UPDATE tblpages SET PageTitle='$pagetitle', Description='$pagedetails' WHERE PageName='$pagetype'");
    if($query) {
        $msg = "About Us page successfully updated.";
    } else {
        $error = "Something went wrong. Please try again.";    
    }
}

// Handle username availability (AJAX)
if(!empty($_POST["username"])) {
    $uname = $_POST["username"];
    $query = mysqli_query($con, "SELECT AdminuserName FROM tbladmin WHERE AdminuserName='$uname'");   
    $row = mysqli_num_rows($query);
    if($row > 0){
        echo "<span style='color:red'>Username already exists. Try another username</span>";
        echo "<script>$('#submit').prop('disabled', true);</script>";
    } else {
        echo "<span style='color:green'>Username is available for registration.</span>";
        echo "<script>$('#submit').prop('disabled', false);</script>";
    }
    exit();
}
?>

<?php include('includes/topheader.php'); ?>
<?php include('includes/leftsidebar.php'); ?>

<div class="content-page">
    <div class="content">
        <div class="container">

            <!-- Page Title -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Admin Panel</h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li><a href="#">Pages</a></li>
                            <li class="active">Source Code</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if(isset($msg)){ ?>
                <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
            <?php } ?>

            <!-- About Us Form -->
            <?php 
            $pagetype = 'aboutus';
            $query = mysqli_query($con, "SELECT PageTitle, Description FROM tblpages WHERE PageName='$pagetype'");
            $row = mysqli_fetch_array($query);
            ?>
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="p-6">
                        <form name="aboutus" method="post">
                            <div class="form-group">
                                <label for="pagetitle">Page Title</label>
                                <input type="text" class="form-control" id="pagetitle" name="pagetitle" value="<?php echo htmlentities($row['PageTitle']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="pagedescription">Page Details</label>
                                <textarea class="summernote" name="pagedescription" required><?php echo htmlentities($row['Description']) ?></textarea>
                            </div>

                            <button type="submit" name="update_about" class="btn btn-custom">Update About Us</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Admin Registration Form with Username Check -->
            <div class="row" style="margin-top:50px;">
                <div class="col-md-6 col-md-offset-3">
                    <div class="p-6">
                        <form id="registrationForm" method="POST" action="register.php">
                            <h4>Register Admin User</h4>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                                <span id="username-status"></span>
                            </div>
                            <button type="submit" id="submit" class="btn btn-primary">Register</button>
                        </form>
                    </div>
                </div>
            </div>

        </div> <!-- container -->
    </div> <!-- content -->
</div>

<?php include('includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#username').on('keyup', function(){
        var username = $(this).val();
        if(username.length > 2){
            $.post('', {username: username}, function(data){
                $('#username-status').html(data);
            });
        } else {
            $('#username-status').html('');
            $('#submit').prop('disabled', false);
        }
    });
});
</script>
