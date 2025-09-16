<?php
session_start();
include('includes/config.php');
error_reporting(0);

if (empty($_SESSION['login'])) {
    header('location:index.php');
    exit;
}

$msg = $error = "";

if (isset($_POST['submit'])) {
    // Sanitize and validate input
    $postTitle = trim($_POST['posttitle']);
    $categoryId = intval($_POST['category']);
    $subCategoryId = intval($_POST['subcategory']);
    $postDetails = trim($_POST['postdescription']);
    $postedBy = $_SESSION['login'];
    
    // Generate URL slug safely
    $url = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $postTitle));

    // Validate inputs
    if (empty($postTitle) || empty($categoryId) || empty($subCategoryId) || empty($postDetails)) {
        $error = "Please fill in all required fields.";
    } elseif (!isset($_FILES['postimage']) || $_FILES['postimage']['error'] != UPLOAD_ERR_OK) {
        $error = "Please upload a valid image file.";
    } else {
        // Image upload handling
        $imgFile = $_FILES['postimage']['name'];
        $imgTmp = $_FILES['postimage']['tmp_name'];
        $imgSize = $_FILES['postimage']['size'];

        // Get image extension in lowercase
        $extension = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION));

        // Allowed extensions array
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];

        // Validate extension
        if (!in_array($extension, $allowedExtensions)) {
            $error = "Invalid image format. Allowed formats: " . implode(", ", $allowedExtensions);
        } elseif ($imgSize > 5 * 1024 * 1024) { // 5MB limit
            $error = "Image size should be less than 5MB.";
        } else {
            // Generate a unique filename to avoid conflicts
            $newFileName = md5(uniqid(rand(), true)) . '.' . $extension;
            $uploadPath = "postimages/" . $newFileName;

            if (move_uploaded_file($imgTmp, $uploadPath)) {
                // Insert post into DB using prepared statements to avoid SQL injection
                $status = 1;
                $stmt = $con->prepare("INSERT INTO tblposts 
                    (PostTitle, CategoryId, SubCategoryId, PostDetails, PostUrl, Is_Active, PostImage, postedBy) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("siisssis", $postTitle, $categoryId, $subCategoryId, $postDetails, $url, $status, $newFileName, $postedBy);

                if ($stmt->execute()) {
                    $msg = "Post successfully added!";
                } else {
                    $error = "Database error: Could not add post.";
                }
                $stmt->close();
            } else {
                $error = "Failed to upload image.";
            }
        }
    }
}
?>

<!-- HTML & Form Part -->

<?php include('includes/topheader.php'); ?>

<script>
function getSubCat(val) {
    $.ajax({
        type: "POST",
        url: "get_subcategory.php",
        data: { catid: val },
        success: function(data) {
            $("#subcategory").html(data);
        }
    });
}
</script>

<?php include('includes/leftsidebar.php'); ?>

<div class="content-page">
    <div class="content">
        <div class="container">
            <!-- Page Title -->
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Add Post</h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li><a href="#">Post</a></li>
                            <li><a href="#">Add Post</a></li>
                            <li class="active">Add Post</li>
                        </ol>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>

            <!-- Feedback Messages -->
            <div class="row">
                <div class="col-sm-6">
                    <?php if ($msg): ?>
                        <div class="alert alert-success" role="alert">
                            <strong>Success!</strong> <?= htmlentities($msg) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong>Error!</strong> <?= htmlentities($error) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Add Post Form -->
            <form name="addpost" method="post" enctype="multipart/form-data" class="row" novalidate>
                <div class="form-group col-md-6">
                    <label for="posttitle">Post Title</label>
                    <input type="text" class="form-control" id="posttitle" name="posttitle" placeholder="Enter title" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="category">Category</label>
                    <select class="form-control" name="category" id="category" onchange="getSubCat(this.value);" required>
                        <option value="">Select Category</option>
                        <?php
                        $categories = $con->query("SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1");
                        while ($cat = $categories->fetch_assoc()) {
                            echo '<option value="' . htmlentities($cat['id']) . '">' . htmlentities($cat['CategoryName']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label for="subcategory">Sub Category</label>
                    <select class="form-control" name="subcategory" id="subcategory" required>
                        <option value="">Select Sub Category</option>
                        <!-- Subcategory options populated by AJAX -->
                    </select>
                </div>

                <div class="col-sm-12">
                    <div class="card-box">
                        <h4 class="header-title"><b>Post Details</b></h4>
                        <textarea class="summernote" name="postdescription" required></textarea>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="card-box">
                        <h4 class="header-title"><b>Feature Image</b></h4>
                        <input type="file" class="form-control" id="postimage" name="postimage" accept="image/*" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="submit" class="btn btn-custom waves-effect waves-light btn-md">Save and Post</button>
                    <button type="reset" class="btn btn-danger waves-effect waves-light">Discard</button>
                </div>
            </form>

        </div>
    </div>

    <?php include('includes/footer.php'); ?>
</div>
