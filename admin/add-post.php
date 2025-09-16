<?php
session_start();
include(__DIR__ . '/includes/config.php');
error_reporting(0);

// Redirect if not logged in
if (empty($_SESSION['login'])) {
    header('location:index.php');
    exit;
}

$msg = $error = "";
$postTitle = $categoryId = $subCategoryId = $postDetails = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $postTitle     = trim($_POST['posttitle']);
    $categoryId    = intval($_POST['category']);
    $subCategoryId = intval($_POST['subcategory']);
    $postDetails   = trim($_POST['postdescription']);
    $postedBy      = $_SESSION['login'];

    // Generate URL slug
    $url = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $postTitle));

    if (empty($postTitle) || empty($categoryId) || empty($subCategoryId) || empty($postDetails)) {
        $error = "⚠️ Please fill in all required fields.";
    } else {
        $uploadDir = __DIR__ . "/postimages/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $maxFileSize = 5 * 1024 * 1024; // 5MB
        $imageFileName = "default.jpg"; // fallback image

        // Handle optional image upload
        if (isset($_FILES['postimage']) && $_FILES['postimage']['error'] === UPLOAD_ERR_OK) {
            $imgFile = $_FILES['postimage']['name'];
            $imgTmp  = $_FILES['postimage']['tmp_name'];
            $imgSize = $_FILES['postimage']['size'];
            $ext     = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                $error = "⚠️ Invalid image format. Allowed: " . implode(", ", $allowedExtensions);
            } elseif ($imgSize > $maxFileSize) {
                $error = "⚠️ Image must be less than 5MB.";
            } else {
                $imageFileName = md5(uniqid(rand(), true)) . '.' . $ext;
                $uploadPath    = $uploadDir . $imageFileName;

                if (!move_uploaded_file($imgTmp, $uploadPath)) {
                    $error = "⚠️ Failed to upload image.";
                    $imageFileName = "default.jpg"; // fallback if upload fails
                }
            }
        }

        // Save to database if no errors
        if (empty($error)) {
            $status = 1;
            $stmt = $con->prepare("INSERT INTO tblposts 
                (PostTitle, CategoryId, SubCategoryId, PostDetails, PostUrl, Is_Active, PostImage, postedBy)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param("siisssis",
                $postTitle,
                $categoryId,
                $subCategoryId,
                $postDetails,
                $url,
                $status,
                $imageFileName,
                $postedBy
            );

            if ($stmt->execute()) {
                $msg = "✅ Post successfully added!";
                // Clear form values on success
                $postTitle = $categoryId = $subCategoryId = $postDetails = "";
            } else {
                $error = "⚠️ Database error: Could not add post.";
            }

            $stmt->close();
        }
    }
}

// Load active categories
$categories = $con->query("SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1 ORDER BY CategoryName ASC");
?>

<?php include(__DIR__ . '/includes/topheader.php'); ?>
<?php include(__DIR__ . '/includes/leftsidebar.php'); ?>

<!-- Content Page -->
<div class="content-page">
    <div class="content">
        <div class="container">

            <h4 class="page-title">Add Post</h4>

            <?php if ($msg): ?>
                <div class="alert alert-success"><?= htmlentities($msg) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlentities($error) ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="row">

                <div class="form-group col-md-6">
                    <label>Post Title</label>
                    <input type="text" name="posttitle" class="form-control"
                        value="<?= htmlentities($postTitle) ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label>Category</label>
                    <select name="category" class="form-control" id="category" onchange="getSubCat(this.value)" required>
                        <option value="">Select Category</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($categoryId == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlentities($cat['CategoryName']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label>Sub Category</label>
                    <select name="subcategory" class="form-control" id="subcategory" required>
                        <option value="">Select Sub Category</option>
                        <?php if ($subCategoryId): ?>
                            <option value="<?= $subCategoryId ?>" selected>Selected Subcategory</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group col-md-12">
                    <label>Post Details</label>
                    <textarea name="postdescription" class="form-control summernote" rows="10" required><?= htmlentities($postDetails) ?></textarea>
                </div>

                <div class="form-group col-md-12">
                    <label>Feature Image <small>(Optional)</small></label>
                    <input type="file" name="postimage" class="form-control" accept="image/*">
                </div>

                <div class="col-md-12 mt-3">
                    <button type="submit" name="submit" class="btn btn-primary">Save and Post</button>
                    <button type="reset" class="btn btn-danger">Discard</button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- JS and Summernote -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/summernote/summernote-bs4.min.js"></script>
<link href="vendor/summernote/summernote-bs4.min.css" rel="stylesheet">

<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 300
    });
});

// Load subcategories dynamically
function getSubCat(categoryId){
    $.post('get_subcategory.php', { catid: categoryId }, function(data){
        $('#subcategory').html(data);
    });
}
</script>

<?php include(__DIR__ . '/includes/footer.php'); ?>
