<?php
session_start();
include('includes/config.php');
error_reporting(0);

// Delete post logic (soft delete by setting Is_Active=0)
if(isset($_GET['action']) && $_GET['action'] == 'del') {
    $postid = intval($_GET['pid']);
    $query = mysqli_query($con, "UPDATE tblposts SET Is_Active=0 WHERE id='$postid'");
    if($query) {
        $msg = "Post deleted successfully.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}

// Get filter values safely from GET parameters
$filterCategory = isset($_GET['category']) ? intval($_GET['category']) : 0;
$filterSubcategory = isset($_GET['subcategory']) ? intval($_GET['subcategory']) : 0;
$filterDateFrom = isset($_GET['datefrom']) ? $_GET['datefrom'] : '';
$filterDateTo = isset($_GET['dateto']) ? $_GET['dateto'] : '';

// Build WHERE clause for filtering
$where = " WHERE tblposts.Is_Active=1 ";

if ($filterCategory > 0) {
    $where .= " AND tblposts.CategoryId = $filterCategory ";
}

if ($filterSubcategory > 0) {
    $where .= " AND tblposts.SubCategoryId = $filterSubcategory ";
}

if (!empty($filterDateFrom) && !empty($filterDateTo)) {
    $dateFrom = mysqli_real_escape_string($con, $filterDateFrom);
    $dateTo = mysqli_real_escape_string($con, $filterDateTo);
    $where .= " AND DATE(tblposts.PostingDate) BETWEEN '$dateFrom' AND '$dateTo' ";
} elseif (!empty($filterDateFrom)) {
    $dateFrom = mysqli_real_escape_string($con, $filterDateFrom);
    $where .= " AND DATE(tblposts.PostingDate) >= '$dateFrom' ";
} elseif (!empty($filterDateTo)) {
    $dateTo = mysqli_real_escape_string($con, $filterDateTo);
    $where .= " AND DATE(tblposts.PostingDate) <= '$dateTo' ";
}

// Fetch all categories for dropdown
$categoriesQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory ORDER BY CategoryName ASC");

// Fetch subcategories for the selected category only
$subcategoriesQuery = [];
if ($filterCategory > 0) {
    $subcategoriesQuery = mysqli_query($con, "SELECT SubCategoryId, Subcategory FROM tblsubcategory WHERE CategoryId=$filterCategory ORDER BY Subcategory ASC");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Posts with Filters</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <script src="assets/js/jquery.min.js"></script>
</head>
<body>

<?php include('includes/topheader.php'); ?>
<?php include('includes/leftsidebar.php'); ?>

<div class="content-page">
    <div class="content">
        <div class="container">

            <!-- Page header -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Manage Posts</h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li><a href="#">Admin</a></li>
                            <li><a href="#">Posts</a></li>
                            <li class="active">Manage Post</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <?php if(isset($msg)){ ?>
                <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
            <?php } ?>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
            <?php } ?>

            <!-- Filter form -->
            <form method="get" action="manage-posts.php" class="form-inline" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="category">Category:&nbsp;</label>
                    <select name="category" id="category" class="form-control">
                        <option value="0">All Categories</option>
                        <?php while($cat = mysqli_fetch_array($categoriesQuery)): ?>
                            <option value="<?php echo htmlentities($cat['id']); ?>" <?php echo ($filterCategory == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlentities($cat['CategoryName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                &nbsp;&nbsp;

                <div class="form-group">
                    <label for="subcategory">Subcategory:&nbsp;</label>
                    <select name="subcategory" id="subcategory" class="form-control">
                        <option value="0">All Subcategories</option>
                        <?php 
                        if ($filterCategory > 0 && $subcategoriesQuery):
                            while($subcat = mysqli_fetch_array($subcategoriesQuery)): ?>
                                <option value="<?php echo htmlentities($subcat['SubCategoryId']); ?>" <?php echo ($filterSubcategory == $subcat['SubCategoryId']) ? 'selected' : ''; ?>>
                                    <?php echo htmlentities($subcat['Subcategory']); ?>
                                </option>
                            <?php endwhile; 
                        endif;
                        ?>
                    </select>
                </div>

                &nbsp;&nbsp;

                <div class="form-group">
                    <label for="datefrom">From Date:&nbsp;</label>
                    <input type="date" id="datefrom" name="datefrom" class="form-control" value="<?php echo htmlentities($filterDateFrom); ?>" />
                </div>

                &nbsp;&nbsp;

                <div class="form-group">
                    <label for="dateto">To Date:&nbsp;</label>
                    <input type="date" id="dateto" name="dateto" class="form-control" value="<?php echo htmlentities($filterDateTo); ?>" />
                </div>

                &nbsp;&nbsp;

                <button type="submit" class="btn btn-primary">Filter</button>
                &nbsp;
                <a href="manage-posts.php" class="btn btn-default">Reset</a>
            </form>

            <!-- Posts Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-box">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="example">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                        <th>Posting Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Query posts with filters applied
                                    $sql = "SELECT 
                                                tblposts.id AS postid, 
                                                tblposts.PostTitle AS title,
                                                tblcategory.CategoryName AS category,
                                                tblsubcategory.Subcategory AS subcategory,
                                                tblposts.PostingDate
                                            FROM tblposts
                                            LEFT JOIN tblcategory ON tblcategory.id = tblposts.CategoryId
                                            LEFT JOIN tblsubcategory ON tblsubcategory.SubCategoryId = tblposts.SubCategoryId
                                            $where
                                            ORDER BY tblposts.PostingDate DESC";

                                    $query = mysqli_query($con, $sql);
                                    $rowcount = mysqli_num_rows($query);

                                    if($rowcount == 0) {
                                        echo '<tr><td colspan="5" class="text-center text-danger"><strong>No record found</strong></td></tr>';
                                    } else {
                                        while($row = mysqli_fetch_array($query)) {
                                            ?>
                                            <tr>
                                                <td><?php echo htmlentities($row['title']); ?></td>
                                                <td><?php echo htmlentities($row['category']); ?></td>
                                                <td><?php echo htmlentities($row['subcategory']); ?></td>
                                                <td><?php echo htmlentities(date('Y-m-d', strtotime($row['PostingDate']))); ?></td>
                                                <td>
                                                    <a class="btn btn-primary btn-sm" href="edit-post.php?pid=<?php echo htmlentities($row['postid']); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    &nbsp;
                                                    <a class="btn btn-danger btn-sm" href="manage-posts.php?pid=<?php echo htmlentities($row['postid']); ?>&action=del" onclick="return confirm('Do you really want to delete?')">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div> <!-- /.table-responsive -->
                    </div> <!-- /.card-box -->
                </div> <!-- /.col-sm-12 -->
            </div> <!-- /.row -->

        </div> <!-- /.container -->
    </div> <!-- /.content -->

    <?php include('includes/footer.php'); ?>

</div> <!-- /.content-page -->

<script>
    // Reload page with category filter when category changes (to update subcategory dropdown)
    $(document).ready(function(){
        $('#category').change(function(){
            var catId = $(this).val();
            // Reset subcategory and date filters on category change
            window.location.href = 'manage-posts.php?category=' + catId;
        });
    });
</script>

<script src="assets/js/bootstrap.min.js"></script>

</body>
</html>
