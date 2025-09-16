<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['login'])==0){ 
  header('location:index.php');
} else {
?>
<?php include('includes/topheader.php');?>
<?php include('includes/leftsidebar.php');?>

<div class="content-page">
  <div class="content">
    <div class="container">
      <h4 class="m-t-0 header-title">Manage Sub Admins</h4>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Creation Date</th>
            <th>Last Update</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
<?php
$query=mysqli_query($con,"SELECT * FROM tbladmin WHERE userType=0");
$cnt=1;
while($row=mysqli_fetch_array($query)){
?>
<tr>
  <td><?php echo $cnt;?></td>
  <td><?php echo htmlentities($row['AdminUserName']);?></td>
  <td><?php echo htmlentities($row['AdminEmailId']);?></td>
  <td><?php echo htmlentities($row['CreationDate']);?></td>
  <td><?php echo htmlentities($row['UpdationDate']);?></td>
  <td>
    <a href="edit-subadmin.php?said=<?php echo $row['id'];?>">Edit</a> |
    <a href="delete-subadmin.php?said=<?php echo $row['id'];?>" onclick="return confirm('Are you sure to delete?')">Delete</a>
  </td>
</tr>
<?php $cnt++; } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include('includes/footer.php'); ?>
<?php } ?>
