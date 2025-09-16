<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . '/includes/config.php');
include(__DIR__ . '/lang/en.php');

// CSRF token
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Process comment submission
if (isset($_POST['submit'])) {
    if (!empty($_POST['csrftoken']) && hash_equals($_SESSION['token'], $_POST['csrftoken'])) {
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $comment = htmlspecialchars(trim($_POST['comment']));
        $postid = intval($_GET['nid'] ?? 0);
        $status = 0; // pending

        $stmt = mysqli_prepare($con, "INSERT INTO tblcomments(postId, name, email, comment, status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isssi", $postid, $name, $email, $comment, $status);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($success) {
            echo "<script>alert('Comment submitted. It will appear after admin approval.');</script>";
            unset($_SESSION['token']);
        } else {
            echo "<script>alert('Error! Please try again.');</script>";
        }
    }
}

// Post details and view counter
$postid = intval($_GET['nid'] ?? 0);
if ($postid > 0) {
    $upd = mysqli_prepare($con, "UPDATE tblposts SET viewCounter = viewCounter + 1 WHERE id = ?");
    mysqli_stmt_bind_param($upd, "i", $postid);
    mysqli_stmt_execute($upd);
    mysqli_stmt_close($upd);
} else {
    // invalid, redirect
    header("Location: index.php");
    exit;
}

// Sidebar data
$categoriesQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1 ORDER BY CategoryName ASC");
$latestPosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostImage, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10");
$morePosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10,10");

// Helper for images
function getImagePath($filename) {
    $default = 'admin/postimages/default.jpg';
    if (!empty($filename) && file_exists(__DIR__ . '/admin/postimages/' . $filename)) {
        return 'admin/postimages/' . $filename;
    }
    return $default;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>News Details | Live News Portal</title>

  <!-- Local CSS files -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/icons/bootstrap-icons.css" rel="stylesheet" />
  <link href="assets/fontawesome/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      background: #f5f7fa;
      font-family: 'Poppins', sans-serif;
      padding-top: 80px;
    }
    a { text-decoration: none; }
    .hero-image {
      width: 100%;
      max-height: 450px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 2rem;
    }
    .post-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .post-meta {
      font-size: 0.9rem;
      color: #6c757d;
      margin-bottom: 1.5rem;
    }
    .post-meta b { color: #444; }
    .post-content {
      font-size: 1.1rem;
      line-height: 1.6;
      margin-bottom: 3rem;
    }
    .sidebar {
      background: #fff;
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      position: sticky;
      top: 1rem;
    }
    .sidebar h5 {
      font-weight: 700;
      color: #0d6efd;
      margin-bottom: 1rem;
    }
    .comment-list .media {
      border-bottom: 1px solid #eee;
      padding-bottom: 1rem;
      margin-bottom: 1rem;
      display: flex;
    }
    .comment-list .media img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
      margin-right: 1rem;
    }
    .comment-form .card {
      border-radius: 12px;
      box-shadow: 0 4px 25px rgba(0,0,0,0.1);
    }
    .comment-form .card-header {
      background: #0d6efd;
      color: #fff;
      font-weight: 700;
      font-size: 1.25rem;
      border-radius: 12px 12px 0 0;
    }
    .comment-form button {
      border-radius: 0.5rem;
      padding: 0.5rem 1.5rem;
      font-weight: 600;
    }
    .news-card {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 3px 12px rgba(0,0,0,0.08);
      margin-bottom: 1.5rem;
      transition: transform 0.2s;
    }
    .news-card:hover {
      transform: translateY(-3px);
    }
    .news-card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
    }
    .latest-news-item {
      display: flex;
      margin-bottom: 1rem;
    }
    .latest-news-item img {
      flex-shrink: 0;
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: .5rem;
      margin-right: .75rem;
    }
    @media (max-width: 767.98px) {
      .post-title {
        font-size: 1.75rem;
      }
      .post-content {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<?php include(__DIR__ . '/includes/header.php'); ?>

<div class="container my-5">
  <div class="row gx-4 gy-4">
    <div class="col-lg-8">

      <?php
      $stmt = mysqli_prepare($con, "
        SELECT p.PostTitle, p.PostImage, c.CategoryName AS category, c.id AS cid,
               s.Subcategory AS subcategory,
               p.PostDetails AS postdetails,
               p.PostingDate AS postingdate,
               p.postedBy, p.lastUpdatedBy, p.UpdationDate, p.viewCounter
        FROM tblposts p
        LEFT JOIN tblcategory c ON c.id = p.CategoryId
        LEFT JOIN tblsubcategory s ON s.SubCategoryId = p.SubCategoryId
        WHERE p.id = ?
        AND p.Is_Active = 1
      ");
      mysqli_stmt_bind_param($stmt, "i", $postid);
      mysqli_stmt_execute($stmt);
      $post_query = mysqli_stmt_get_result($stmt);

      if (!$post_query || mysqli_num_rows($post_query) == 0) {
        echo "<div class='alert alert-warning'>Post not found.</div>";
      } else {
        $post = mysqli_fetch_assoc($post_query);
      ?>
        <img src="<?= htmlspecialchars(getImagePath($post['PostImage'])) ?>" alt="<?= htmlspecialchars($post['PostTitle']) ?>" class="hero-image">

        <h1 class="post-title"><?= htmlspecialchars($post['PostTitle']) ?></h1>
        <div class="post-meta">
          <a href="category.php?catid=<?= (int)$post['cid'] ?>" class="badge bg-primary"><?= htmlspecialchars($post['category']) ?></a>
          <?php if (!empty($post['subcategory'])): ?>
            <span class="badge bg-warning text-dark"><?= htmlspecialchars($post['subcategory']) ?></span>
          <?php endif; ?>
          <div class="mt-2">
            <small><b>By:</b> <?= htmlspecialchars($post['postedBy']) ?> |
            <b>Posted:</b> <?= date('F j, Y', strtotime($post['postingdate'])) ?> |
            <b>Views:</b> <?= intval($post['viewCounter']) ?></small>
          </div>
          <?php if (!empty($post['lastUpdatedBy'])): ?>
            <div>
              <small><b>Updated by:</b> <?= htmlspecialchars($post['lastUpdatedBy']) ?> on <?= date('F j, Y', strtotime($post['UpdationDate'])) ?></small>
            </div>
          <?php endif; ?>
        </div>

        <div class="post-content">
          <?= $post['postdetails'] ?>
        </div>

        <!-- Comments -->
        <section class="comment-list mb-5">
          <h4 class="mb-4">Comments</h4>
          <?php
            $cstmt = mysqli_prepare($con, "SELECT name, comment, postingDate FROM tblcomments WHERE postId = ? AND status = 1 ORDER BY postingDate DESC");
            mysqli_stmt_bind_param($cstmt, "i", $postid);
            mysqli_stmt_execute($cstmt);
            $comments_query = mysqli_stmt_get_result($cstmt);

            if (!$comments_query || mysqli_num_rows($comments_query) == 0) {
              echo "<p class='text-muted'>No comments yet.</p>";
            } else {
              while ($comment = mysqli_fetch_assoc($comments_query)) {
                ?>
                <div class="media">
                  <img src="images/usericon.png" alt="User Avatar" />
                  <div class="media-body">
                    <h6><?= htmlspecialchars($comment['name']) ?> <small class="text-muted">- <?= date('F j, Y, g:i a', strtotime($comment['postingDate'])) ?></small></h6>
                    <p><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                  </div>
                </div>
                <?php
              }
            }
          ?>
        </section>

        <!-- Comment Form -->
        <section class="comment-form mb-5">
          <div class="card">
            <div class="card-header">Leave a Comment</div>
            <div class="card-body">
              <form method="post" id="commentForm" novalidate>
                <input type="hidden" name="csrftoken" value="<?= htmlspecialchars($_SESSION['token']) ?>" />
                <div class="mb-3">
                  <label for="name">Full Name*</label>
                  <input type="text" id="name" class="form-control" name="name" required />
                </div>
                <div class="mb-3">
                  <label for="email">Email*</label>
                  <input type="email" id="email" class="form-control" name="email" required />
                </div>
                <div class="mb-3">
                  <label for="comment">Comment*</label>
                  <textarea id="comment" class="form-control" name="comment" rows="4" required></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Submit Comment</button>
              </form>
            </div>
          </div>
        </section>

      <?php } // end post exists ?>

    </div> <!-- col-lg-8 -->

    <div class="col-lg-4">
      <div class="sidebar">
        <h5><i class="fas fa-list"></i> Categories</h5>
        <?php
        mysqli_data_seek($categoriesQuery, 0);
        while ($cat = mysqli_fetch_assoc($categoriesQuery)) {
          $cat_id = (int)$cat['id'];
          $cat_name = htmlspecialchars($cat['CategoryName']);
          // count
          $row = mysqli_query($con, "SELECT COUNT(*) FROM tblposts WHERE CategoryId = $cat_id AND Is_Active=1");
          $count = $row ? intval(mysqli_fetch_row($row)[0]) : 0;
        ?>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <a href="category.php?catid=<?= $cat_id ?>"><?= $cat_name ?></a>
            <span class="badge bg-primary"><?= $count ?></span>
          </div>
        <?php } ?>

           <div class="card mt-4">
            <div class="card-header bg-white fw-bold">🕒 <?= $lang['latest_news'] ?? 'Latest News' ?></div>
            <ul class="list-unstyled m-0 p-3">
              <?php while($row = mysqli_fetch_assoc($latestPosts)): ?>
                <li class="latest-news-item">
                  <img src="<?= getImagePath($row['PostImage']) ?>" alt="<?= htmlspecialchars($row['PostTitle']) ?>">
                  <div class="flex-grow-1 ms-2">
                    <a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-dark fw-semibold d-block text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></a>
                    <small class="text-muted"><?= date('M j, Y', strtotime($row['PostingDate'])) ?></small>
                  </div>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>

        <div class="card mt-3">
          <div class="card-header">📋 More News</div>
          <ul class="list-unstyled m-0 p-3 small">
            <?php
            mysqli_data_seek($morePosts, 0);
            while ($row = mysqli_fetch_assoc($morePosts)) {
            ?>
              <li class="mb-2">
                <a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-decoration-none text-dark"><?= htmlspecialchars($row['PostTitle']) ?></a>
              </li>
            <?php } ?>
          </ul>
        </div>

      </div>
    </div> <!-- col-lg-4 -->

  </div> <!-- row -->
</div> <!-- container -->

<?php include(__DIR__ . '/includes/footer.php'); ?>

<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
