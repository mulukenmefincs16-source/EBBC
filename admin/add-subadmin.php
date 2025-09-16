<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['login'])==0){ 
  header('location:index.php');
} else {
if(isset($_POST['submit'])){
  $username = $_POST['username'];
  $email = $_POST['emailid'];
  $password = md5($_POST['password']); // encrypted
  $query = mysqli_query($con,"INSERT INTO tbladmin(AdminUserName,AdminEmailId,AdminPassword,userType) 
  VALUES('$username','$email','$password',0)");
  if($query){
    echo "<script>alert('Sub-admin added successfully');</script>";
    echo "<script>window.location.href='manage-subadmins.php'</script>";
  } else {
    echo "<script>alert('Something went wrong.');</script>";
  }
}
?>
<?php include('includes/topheader.php');?>
<?php include('includes/leftsidebar.php');?>

<div class="content-page">
  <div class="content">
    <div class="container">
      <h4 class="m-t-0 header-title">Add Sub Admin</h4>
      <form method="post">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Email ID</label>
          <input type="email" name="emailid" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Add Sub Admin</button>
      </form>
    </div>
  </div>
</div>
<?php include('includes/footer.php'); ?>
<?php } ?>
