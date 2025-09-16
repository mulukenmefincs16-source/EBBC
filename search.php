<?php
session_start();
error_reporting(0);
include('includes/config.php');

// --- Handle search term ---
if (!empty($_POST['searchtitle'])) {
    $_SESSION['searchtitle'] = trim($_POST['searchtitle']);
}
$st = $_SESSION['searchtitle'] ?? '';

// --- Pagination setup ---
$pageno = isset($_GET['pageno']) ? max(1, intval($_GET['pageno'])) : 1;
$limit = 8;
$offset = ($pageno - 1) * $limit;

// --- Escape search term ---
$searchTerm = mysqli_real_escape_string($con, $st);

// --- Count total posts matching search ---
$totalQuery = mysqli_query(
    $con,
    "SELECT COUNT(*) 
     FROM tblposts 
     WHERE PostTitle LIKE '%$searchTerm%' AND Is_Active=1"
);
$total_rows = mysqli_fetch_row($totalQuery)[0];
$total_pages = ($limit > 0) ? ceil($total_rows / $limit) : 0;

// --- Fetch posts ---
$query = mysqli_query(
    $con,
    "SELECT p.id AS pid, p.PostTitle, p.PostDetails, p.PostingDate, 
            p.PostImage, c.CategoryName, s.Subcategory
     FROM tblposts p
     LEFT JOIN tblcategory c ON c.id=p.CategoryId
     LEFT JOIN tblsubcategory s ON s.SubCategoryId=p.SubCategoryId
     WHERE p.PostTitle LIKE '%$searchTerm%' AND p.Is_Active=1
     ORDER BY p.PostingDate DESC
     LIMIT $offset, $limit"
);

// --- Fetch sidebar content ---
$categoriesQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1 ORDER BY CategoryName ASC");
$latestPosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostImage, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10");
$morePosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostingDate FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 10,10");

// --- Helper for images ---
function getImagePath($filename) {
    $default = 'images/default/default.jpg';
    if (empty($filename)) return $default;
    $path = 'admin/postimages/' . $filename;
    return file_exists($path) ? $path : $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Live News Portal | Search Results</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      padding-top: 260px; /* extra top space to avoid overlap with header */
    }

    h4.search-title {
      margin-bottom: 4rem;
      font-weight: 700;
      font-size: 1.9rem;
    }

    .news-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 3.5rem;
    }

    .news-card {
      background: #fff;
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.12);
      display: flex;
      flex-direction: column;
      transition: transform 0.3s;
    }

    .news-card:hover { transform: translateY(-6px); }

    .news-card img {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }

    .news-card-body {
      padding: 2rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    .badge-category {
      background: #0d6efd;
      color: #fff;
      padding: 0.35em 0.7em;
      border-radius: 0.5rem;
      font-size: 0.85rem;
      margin-right: 0.4rem;
    }

    .badge-subcategory {
      background: #ffc107;
      color: #212529;
      padding: 0.35em 0.7em;
      border-radius: 0.5rem;
      font-size: 0.85rem;
    }

    .read-more-btn {
      margin-top: 1.5rem;
      color: #0d6efd;
      font-weight: 600;
      font-size: 0.95rem;
      text-decoration: none;
    }

    .read-more-btn:hover { color: #0056b3; }

    .text-truncate-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .sidebar h5 {
      font-weight: 700;
      color: #0d6efd;
      margin-bottom: 1.5rem;
      font-size: 1.25rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .category-link {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.65rem 0.85rem;
      border-radius: 0.5rem;
      color: #333;
      text-decoration: none;
      font-weight: 500;
      margin-bottom: 0.5rem;
    }

    .category-link:hover,
    .category-link.active {
      background: #e9f0ff;
      color: #0d6efd;
      font-weight: 600;
      text-decoration: none;
    }

    .latest-news-item {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
    }

    .latest-news-item img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 0.5rem;
      margin-right: 0.5rem;
      flex-shrink: 0;
    }

    .card-header {
      background: #fff;
      font-weight: 700;
      font-size: 1.15rem;
      border-bottom: none;
    }

    @media(max-width:768px){
      body { padding-top: 200px; }
      .news-card img { height: 220px; }
      .latest-news-item img { width: 60px; height: 60px; }
    }
  </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container py-5">
  <div class="row g-4">
    <!-- Main Content -->
    <main class="col-lg-8">
      <h4 class="search-title">Search Results for: <span class="text-primary">"<?= htmlspecialchars($st) ?>"</span></h4>

      <?php if ($total_rows == 0): ?>
        <p class="text-muted">No records found for your search.</p>
      <?php else: ?>
        <section class="news-grid mb-5">
          <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <div class="news-card">
              <a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-dark text-decoration-none">
                <img src="<?= htmlspecialchars(getImagePath($row['PostImage'])) ?>" alt="">
                <div class="news-card-body">
                  <div class="mb-2">
                    <span class="badge-category"><?= htmlspecialchars($row['CategoryName']) ?></span>
                    <?php if ($row['Subcategory']): ?><span class="badge-subcategory"><?= htmlspecialchars($row['Subcategory']) ?></span><?php endif; ?>
                  </div>
                  <h5 class="fw-bold text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></h5>
                  <small class="text-muted d-block mb-2"><?= date('M j, Y', strtotime($row['PostingDate'])) ?></small>
                  <p class="text-truncate-2 mb-3"><?= htmlspecialchars(mb_strimwidth(strip_tags($row['PostDetails']), 0, 140, '...')) ?></p>
                  <span class="read-more-btn">Read More →</span>
                </div>
              </a>
            </div>
          <?php endwhile; ?>
        </section>

        <!-- Pagination -->
        <nav aria-label="Pagination">
          <ul class="pagination justify-content-center mt-4">
            <li class="page-item <?= ($pageno<=1?'disabled':'') ?>"><a class="page-link" href="?pageno=1">First</a></li>
            <li class="page-item <?= ($pageno<=1?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= max(1,$pageno-1) ?>">Prev</a></li>
            <li class="page-item active"><span class="page-link"><?= $pageno ?></span></li>
            <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= min($total_pages,$pageno+1) ?>">Next</a></li>
            <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= $total_pages ?>">Last</a></li>
          </ul>
        </nav>
      <?php endif; ?>
    </main>

    <!-- Sidebar -->
    <aside class="col-lg-4">
      <div class="sidebar">
        <!-- Categories -->
        <h5><i class="bi bi-list"></i> Categories</h5>
        <?php mysqli_data_seek($categoriesQuery, 0); while($cat=mysqli_fetch_assoc($categoriesQuery)):
          $cat_id=(int)$cat['id']; $cat_name=htmlspecialchars($cat['CategoryName']);
          $count=(int)mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM tblposts WHERE CategoryId=$cat_id AND Is_Active=1"))[0];
          $activeClass = (isset($_SESSION['catid']) && $_SESSION['catid']==$cat_id)?'active':''; ?>
        <a href="category.php?catid=<?= $cat_id ?>" class="category-link <?= $activeClass ?>">
          <span><i class="bi bi-folder me-2"></i><?= $cat_name ?></span>
          <span class="badge bg-light text-primary"><?= $count ?></span>
        </a>
        <?php endwhile; ?>

        <!-- Latest News -->
        <div class="card mt-4">
          <div class="card-header bg-white fw-bold">🕒 Latest News</div>
          <ul class="list-unstyled m-0 p-3">
            <?php while($row=mysqli_fetch_assoc($latestPosts)): ?>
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

        <!-- More News -->
        <div class="card mt-3">
          <div class="card-header bg-white fw-bold">📋 More News</div>
          <ul class="list-unstyled m-0 p-3 small">
            <?php while($row=mysqli_fetch_assoc($morePosts)): ?>
              <li class="mb-2"><a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-decoration-none d-block text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></a></li>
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
