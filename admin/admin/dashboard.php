<?php
session_start();
include('includes/config.php');
error_reporting(0);

if(strlen($_SESSION['login']) == 0) { 
    header('location:index.php');
} else {
?>
<?php include('includes/topheader.php');?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<?php include('includes/leftsidebar.php');?>

<div class="content-page">
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Dashboard</h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li><a href="#">Ethio News</a></li>
                            <li><a href="#">Admin</a></li>
                            <li class="active">Dashboard</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="row">
                <!-- Welcome Card -->
                <div class="col-md-4">
                    <div class="card-box h-100">
                        <div class="card-header">
                            <h2 class="card-title mb-2">Welcome to Ethio News</h2>
                            <span class="d-block mb-4 text-nowrap">Your reliable news platform</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="text-primary mb-2 pt-4 pb-1">Delivering News with Integrity</h4>
                                    <small class="d-block mb-3">Covering: Politics, Economy, Culture, and More</small>
                                    <a href="https://yourwebsite.com" target="_blank" class="btn btn-sm btn-primary">Visit Website</a>
                                </div>
                                <div class="col-md-6">
                                    <img src="assets/images/prize-light.png" width="140" height="150" class="rounded-start">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Radial Chart -->
                <div class="col-md-4">
                    <div class="card-box h-100">
                        <div class="card-body">
                            <div class="card-header">
                                <h4 class="card-title m-0">Site Visits (2023)</h4>
                            </div>
                            <div id="chart"></div>
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <a href="manage-categories.php">
                    <div class="col-lg-2 col-md-2 col-sm-6">
                        <div class="card-box widget-box-one text-center">
                            <i class="mdi mdi-chart-areaspline widget-one-icon"></i>
                            <div class="wigdet-one-content">
                                <p class="m-0 text-secondary">Categories</p>
                                <?php
                                    $query = mysqli_query($con, "SELECT * FROM tblcategory WHERE Is_Active=1");
                                    $countcat = mysqli_num_rows($query);
                                ?>
                                <h2><?php echo htmlentities($countcat);?></h2>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Live News -->
                <a href="manage-posts.php">
                    <div class="col-lg-2 col-md-2 col-sm-6">
                        <div class="card-box widget-box-one text-center">
                            <i class="mdi mdi-layers widget-one-icon"></i>
                            <div class="wigdet-one-content">
                                <p class="m-0 text-secondary">Live News</p>
                                <?php
                                    $query = mysqli_query($con, "SELECT * FROM tblposts WHERE Is_Active=1");
                                    $countposts = mysqli_num_rows($query);
                                ?>
                                <h2><?php echo htmlentities($countposts);?></h2>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Subcategories -->
                <a href="manage-subcategories.php">
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="card-box widget-box-one text-center">
                            <i class="mdi mdi-layers widget-one-icon"></i>
                            <div class="wigdet-one-content">
                                <p class="m-0 text-secondary">Subcategories</p>
                                <?php
                                    $query = mysqli_query($con, "SELECT * FROM tblsubcategory WHERE Is_Active=1");
                                    $countsubcat = mysqli_num_rows($query);
                                ?>
                                <h2><?php echo htmlentities($countsubcat);?></h2>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Recent Posts Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-box">
                        <h2>Recent News Posts</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="example">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $query = mysqli_query($con, "
                                            SELECT 
                                                tblposts.id AS postid,
                                                tblposts.PostTitle AS title,
                                                tblcategory.CategoryName AS category,
                                                tblsubcategory.Subcategory AS subcategory 
                                            FROM tblposts 
                                            LEFT JOIN tblcategory ON tblcategory.id=tblposts.CategoryId 
                                            LEFT JOIN tblsubcategory ON tblsubcategory.SubCategoryId=tblposts.SubCategoryId 
                                            WHERE tblposts.Is_Active=1
                                        ");
                                        $rowcount = mysqli_num_rows($query);
                                        if ($rowcount == 0) {
                                            echo '<tr><td colspan="3" align="center"><h4 style="color:red">No records found</h4></td></tr>';
                                        } else {
                                            while($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlentities($row['title']); ?></td>
                                        <td><?php echo htmlentities($row['category']); ?></td>
                                        <td><?php echo htmlentities($row['subcategory']); ?></td>
                                    </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container -->
    </div> <!-- content -->

    <?php include('includes/footer.php'); ?>
</div>

<!-- Chart Script -->
<script>
var options = {
    series: [44, 55, 67],
    chart: {
        height: 265,
        type: 'radialBar',
    },
    plotOptions: {
        radialBar: {
            dataLabels: {
                name: { fontSize: '22px' },
                value: { fontSize: '16px' },
                total: {
                    show: true,
                    label: 'Total Visits',
                    formatter: function () {
                        return 249;
                    }
                }
            }
        }
    },
    labels: ['Direct', 'Referral', 'Organic'],
};
var chart = new ApexCharts(document.querySelector("#chart"), options);
chart.render();
</script>
<?php } ?>
