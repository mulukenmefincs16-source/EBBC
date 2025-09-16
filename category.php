<?php
session_start();
error_reporting(0);
include('includes/config.php'); // DB connection

// --- Get category or subcategory from URL/session ---
$catid = $subcatid = 0;
if (!empty($_GET['catid'])) {
    $catid = intval($_GET['catid']);
    $_SESSION['catid'] = $catid;
    unset($_SESSION['subcatid']);
} elseif (!empty($_GET['subcatid'])) {
    $subcatid = intval($_GET['subcatid']);
    $_SESSION['subcatid'] = $subcatid;
    unset($_SESSION['catid']);
} else {
    $catid = $_SESSION['catid'] ?? 0;
    $subcatid = $_SESSION['subcatid'] ?? 0;
}

// --- Pagination ---
$pageno = isset($_GET['pageno']) ? max(1, (int)$_GET['pageno']) : 1;
$limit = 6;
$offset = ($pageno - 1) * $limit;

// --- Helper for images ---
function getImagePath($filename) {
    $default = 'admin/postimages/default.jpg'; // fallback
    if (empty($filename)) return $default;
    $path = 'admin/postimages/' . $filename;
    return file_exists($path) ? $path : $default;
}

// --- WHERE clause ---
$whereSQL = "p.Is_Active = 1";
$params = [];
$types  = "";

if ($subcatid > 0) {
    $whereSQL .= " AND p.SubCategoryId=?";
    $params[] = $subcatid;
    $types   .= "i";
} elseif ($catid > 0) {
    $whereSQL .= " AND p.CategoryId=?";
    $params[] = $catid;
    $types   .= "i";
} else {
    $whereSQL .= " AND 0"; // no posts if nothing selected
}

// --- Featured Post ---
$sqlFeatured = "
  SELECT p.id, p.PostTitle, p.PostImage, p.PostingDate, c.CategoryName, s.Subcategory, p.PostDetails
  FROM tblposts p
  LEFT JOIN tblcategory c ON p.CategoryId=c.id
  LEFT JOIN tblsubcategory s ON p.SubCategoryId=s.SubCategoryId
  WHERE $whereSQL
  ORDER BY p.PostingDate DESC LIMIT 1
";
$stmt = mysqli_prepare($con, $sqlFeatured);
if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$featuredResult = mysqli_stmt_get_result($stmt);

// --- Grid Posts ---
$sqlGrid = "
  SELECT p.id, p.PostTitle, p.PostImage, p.PostingDate, c.CategoryName, s.Subcategory, p.PostDetails
  FROM tblposts p
  LEFT JOIN tblcategory c ON p.CategoryId=c.id
  LEFT JOIN tblsubcategory s ON p.SubCategoryId=s.SubCategoryId
  WHERE $whereSQL
  ORDER BY p.PostingDate DESC LIMIT ?, ?
";
$stmt = mysqli_prepare($con, $sqlGrid);
if ($types) {
    $bind_types = $types . "ii";
    $bind_params = array_merge($params, [$offset, $limit]);
    mysqli_stmt_bind_param($stmt, $bind_types, ...$bind_params);
} else {
    mysqli_stmt_bind_param($stmt, "ii", $offset, $limit);
}
mysqli_stmt_execute($stmt);
$gridResult = mysqli_stmt_get_result($stmt);

// --- Count total for pagination ---
$sqlCount = "SELECT COUNT(*) FROM tblposts p WHERE $whereSQL";
$stmt = mysqli_prepare($con, $sqlCount);
if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $totalPosts);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
$total_pages = $limit > 0 ? ceil($totalPosts / $limit) : 0;

// --- Sidebar queries ---
$categoriesQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1 ORDER BY CategoryName ASC");
$latestPosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostImage, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10");
$morePosts   = mysqli_query($con, "SELECT id AS pid, PostTitle, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10,10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Category | Live News Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {background:#f5f7fa;font-family:'Segoe UI',sans-serif;padding-top:120px;}
    .featured-card{background:#fff;border-radius:1rem;box-shadow:0 6px 20px rgba(13,110,253,0.15);margin-bottom:2rem;overflow:hidden;}
    .featured-card img{width:100%;max-height:400px;object-fit:cover;}
    .featured-content{padding:1.5rem;}
    .news-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;}
    .news-card{background:#fff;border-radius:1rem;overflow:hidden;box-shadow:0 3px 10px rgba(0,0,0,0.1);display:flex;flex-direction:column;}
    .news-card img{height:180px;object-fit:cover;}
    .news-card-body{padding:1rem;flex-grow:1;display:flex;flex-direction:column;}
    .badge-category{background:#0d6efd;color:#fff;padding:0.25em 0.6em;border-radius:0.5rem;font-size:0.8rem;}
    .badge-subcategory{background:#ffc107;color:#212529;padding:0.25em 0.6em;border-radius:0.5rem;font-size:0.8rem;}
    .read-more-btn{margin-top:auto;color:#0d6efd;font-weight:600;font-size:0.9rem;text-decoration:none;}
    .read-more-btn:hover{color:#0056b3;}
    .sidebar{background:#fff;border-radius:1rem;padding:1rem;box-shadow:0 4px 12px rgba(0,0,0,0.08);position:sticky;top:1rem;}
    .sidebar a.category-link{display:flex;justify-content:space-between;padding:0.5rem 0.75rem;border-radius:0.5rem;color:#333;text-decoration:none;}
    .sidebar a.category-link:hover,.sidebar a.active{background:#e9f0ff;color:#0d6efd;font-weight:600;}
    .latest-news-item{display:flex;align-items:center;margin-bottom:0.75rem;}
    .latest-news-item img{width:60px;height:60px;object-fit:cover;border-radius:0.5rem;margin-right:0.5rem;}
    .text-truncate-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
  </style>
</head>
<body>
<?php include('includes/header.php'); ?>

<div class="container my-5">
  <div class="row g-4">
    <main class="col-lg-9">
      <!-- Featured -->
      <?php if ($featured = mysqli_fetch_assoc($featuredResult)): ?>
        <div class="featured-card">
          <a href="news-details.php?nid=<?= $featured['id'] ?>" class="text-dark text-decoration-none">
            <img src="<?= htmlspecialchars(getImagePath($featured['PostImage'])) ?>" alt="">
            <div class="featured-content">
              <div class="mb-2">
                <span class="badge-category"><?= htmlspecialchars($featured['CategoryName']) ?></span>
                <?php if ($featured['Subcategory']): ?><span class="badge-subcategory"><?= htmlspecialchars($featured['Subcategory']) ?></span><?php endif; ?>
              </div>
              <h2 class="fw-bold"><?= htmlspecialchars($featured['PostTitle']) ?></h2>
              <small class="text-muted"><?= date('M j, Y', strtotime($featured['PostingDate'])) ?></small>
              <p><?= htmlspecialchars(mb_strimwidth(strip_tags($featured['PostDetails']), 0, 200, '...')) ?></p>
            </div>
          </a>
        </div>
      <?php else: ?>
        <p class="text-muted text-center">No posts found.</p>
      <?php endif; ?>

      <!-- Grid -->
      <section class="news-grid">
        <?php while ($post = mysqli_fetch_assoc($gridResult)): ?>
          <div class="news-card">
            <a href="news-details.php?nid=<?= $post['id'] ?>" class="text-dark text-decoration-none">
              <img src="<?= htmlspecialchars(getImagePath($post['PostImage'])) ?>" alt="">
              <div class="news-card-body">
                <div class="mb-2">
                  <span class="badge-category"><?= htmlspecialchars($post['CategoryName']) ?></span>
                  <?php if ($post['Subcategory']): ?><span class="badge-subcategory"><?= htmlspecialchars($post['Subcategory']) ?></span><?php endif; ?>
                </div>
                <h5 class="fw-bold text-truncate-2"><?= htmlspecialchars($post['PostTitle']) ?></h5>
                <small class="text-muted"><?= date('M j, Y', strtotime($post['PostingDate'])) ?></small>
                <p class="text-truncate-2"><?= htmlspecialchars(mb_strimwidth(strip_tags($post['PostDetails']), 0, 120, '...')) ?></p>
                <span class="read-more-btn">Read More →</span>
              </div>
            </a>
          </div>
        <?php endwhile; ?>
      </section>

      <!-- Pagination -->
      <nav aria-label="Pagination">
        <ul class="pagination justify-content-center mt-4">
          <li class="page-item <?= ($pageno<=1?'disabled':'') ?>">
            <a class="page-link" href="?<?= http_build_query(['catid'=>$catid,'subcatid'=>$subcatid,'pageno'=>1]) ?>">First</a>
          </li>
          <li class="page-item <?= ($pageno<=1?'disabled':'') ?>">
            <a class="page-link" href="?<?= http_build_query(['catid'=>$catid,'subcatid'=>$subcatid,'pageno'=>$pageno-1]) ?>">Prev</a>
          </li>
          <li class="page-item active"><span class="page-link"><?= $pageno ?></span></li>
          <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>">
            <a class="page-link" href="?<?= http_build_query(['catid'=>$catid,'subcatid'=>$subcatid,'pageno'=>$pageno+1]) ?>">Next</a>
          </li>
          <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>">
            <a class="page-link" href="?<?= http_build_query(['catid'=>$catid,'subcatid'=>$subcatid,'pageno'=>$total_pages]) ?>">Last</a>
          </li>
        </ul>
      </nav>
    </main>

    <!-- Sidebar -->
    <aside class="col-lg-3">
      <div class="sidebar">
        <h5><i class="bi bi-list"></i> Categories</h5>
        <?php while($cat = mysqli_fetch_assoc($categoriesQuery)):
          $cid = (int)$cat['id'];
          $cname = htmlspecialchars($cat['CategoryName']);
          $count = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM tblposts WHERE CategoryId=$cid AND Is_Active=1"))[0];
          $active = ($catid==$cid)?'active':'';
        ?>
          <a href="category.php?catid=<?= $cid ?>" class="category-link <?= $active ?>">
            <span><i class="bi bi-folder"></i> <?= $cname ?></span>
            <span class="badge bg-light text-primary"><?= $count ?></span>
          </a>
        <?php endwhile; ?>

        <div class="card mt-4">
          <div class="card-header bg-white fw-bold">Latest News</div>
          <ul class="list-unstyled p-3">
            <?php while($row=mysqli_fetch_assoc($latestPosts)): ?>
              <li class="latest-news-item">
                <img src="<?= getImagePath($row['PostImage']) ?>" alt="">
                <div>
                  <a href="news-details.php?nid=<?= $row['pid'] ?>" class="fw-semibold text-dark d-block text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></a>
                  <small class="text-muted"><?= date('M j, Y', strtotime($row['PostingDate'])) ?></small>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>

        <div class="card mt-3">
          <div class="card-header bg-white fw-bold">More News</div>
          <ul class="list-unstyled p-3 small">
            <?php while($row=mysqli_fetch_assoc($morePosts)): ?>
              <li class="mb-2"><a href="news-details.php?nid=<?= $row['pid'] ?>" class="d-block text-decoration-none text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></a></li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
    </aside>
  </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
