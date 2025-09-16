<?php
session_start();
error_reporting(0);
include(__DIR__ . '/includes/config.php');

/* -------------------------
   Language Handling
------------------------- */
$langMap = [
    'en' => 'English',
    'am' => 'Amharic (አማርኛ)',
    'om' => 'Oromo (Afaan Oromoo)'
];

$selectedLang = $_COOKIE['site_language'] ?? 'en';
$langFile     = __DIR__ . "/lang/{$selectedLang}.php";
$lang         = file_exists($langFile) ? include $langFile : include __DIR__ . "/lang/en.php";

/* -------------------------
   Category selection
------------------------- */
if (!empty($_GET['catid'])) {
    $_SESSION['catid'] = intval($_GET['catid']);
}

/* -------------------------
   Pagination setup
------------------------- */
$pageno = isset($_GET['pageno']) ? (int)$_GET['pageno'] : 1;
$limit  = 12; 
$offset = ($pageno - 1) * $limit;

$total       = (int)mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tblposts WHERE Is_Active = 1"))[0];
$total_pages = ceil($total / $limit);

/* -------------------------
   Queries
------------------------- */
$featuredQuery = mysqli_query($con, "
    SELECT p.id, p.PostTitle, p.PostImage, p.PostingDate, c.CategoryName, s.Subcategory, p.PostDetails
    FROM tblposts p
    LEFT JOIN tblcategory c ON p.CategoryId = c.id
    LEFT JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId
    WHERE p.Is_Active = 1
    ORDER BY p.PostingDate DESC
    LIMIT 1
");

$gridQuery = mysqli_query($con, "
    SELECT p.id, p.PostTitle, p.PostImage, p.PostingDate, c.CategoryName, s.Subcategory, p.PostDetails
    FROM tblposts p
    LEFT JOIN tblcategory c ON p.CategoryId = c.id
    LEFT JOIN tblsubcategory s ON p.SubCategoryId = s.SubCategoryId
    WHERE p.Is_Active = 1
    ORDER BY p.PostingDate DESC
    LIMIT $offset, $limit
");

$categoriesQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory WHERE Is_Active = 1 ORDER BY CategoryName ASC");

$latestPosts = mysqli_query($con, "SELECT id AS pid, PostTitle, PostImage, PostingDate FROM tblposts WHERE Is_Active = 1 ORDER BY PostingDate DESC LIMIT 5");
$morePosts   = mysqli_query($con, "SELECT id AS pid, PostTitle, PostingDate FROM tblposts WHERE Is_Active = 1 ORDER BY PostingDate DESC LIMIT 5,10");

$socials = mysqli_query($con, "SELECT title, url, platform FROM tblsocialposts WHERE is_active = 1 ORDER BY posted_date DESC LIMIT 5");

/* -------------------------
   Helper: Safe Image Path
------------------------- */
function getImagePath($filename) {
    $default = 'admin/postimages/default.jpg';
    if (empty($filename)) {
        return $default;
    }
    $path = 'admin/postimages/' . $filename;
    return file_exists($path) ? $path : $default;
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($selectedLang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $lang['home'] ?> - Live News Portal</title>
<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; padding-top: 70px; }
a { text-decoration: none; }

/* Featured Post */
.featured-card { background: #fff; border-radius: 1rem; overflow: hidden; box-shadow: 0 6px 20px rgba(13,110,253,0.15); margin-bottom: 2.5rem; }
.featured-card img { width: 100%; height: 350px; object-fit: cover; }
.featured-content { padding: 1.5rem; }
.featured-content h2 { font-weight: 700; font-size: 1.8rem; margin-bottom: 0.75rem; }
.text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

/* News Grid */
.news-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 1.5rem; }
.news-card { background: #fff; border-radius: 1rem; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.08); transition: transform 0.2s, box-shadow 0.2s; }
.news-card:hover { transform: translateY(-6px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }
.news-card img { width: 100%; height: 180px; object-fit: cover; }
.news-card-body { padding: 1rem; }

/* Buttons */
.read-more-btn { display:inline-block; margin-top:.5rem; padding:.4rem 1.2rem; font-size:.9rem; border-radius:50px; background:#0d6efd; color:#fff; transition:.3s; }
.read-more-btn:hover { background:#084298; }

/* Sidebar */
.sidebar { background:#fff; border-radius:1rem; padding:1.25rem; box-shadow:0 4px 12px rgba(0,0,0,0.08); position:sticky; top:80px; }
.sidebar h5 { font-weight:700; color:#0d6efd; margin-bottom:1rem; }
.sidebar a.category-link { display:flex; justify-content:space-between; align-items:center; padding:.5rem .75rem; border-radius:.5rem; color:#333; transition:.2s; }
.sidebar a.category-link:hover, .sidebar a.category-link.active { background:#e9f0ff; color:#0d6efd; font-weight:600; }

/* Latest News */
.latest-news-item { display:flex; align-items:center; margin-bottom:.75rem; }
.latest-news-item img { width:60px; height:60px; object-fit:cover; border-radius:.5rem; margin-right:.5rem; }
.card-header { background:#fff; font-weight:700; font-size:1.05rem; }

/* Pagination */
.pagination { margin-top:2rem; }
.page-link { color:#0d6efd; border-radius:50px; margin:0 3px; }
.page-item.active .page-link { background:#0d6efd; border-color:#0d6efd; color:#fff; }

@media(max-width:991px){ .sidebar{position:relative;margin-top:2rem;} }
@media(max-width:576px){ body{padding-top:100px;} .latest-news-item{flex-direction:column;align-items:flex-start;} .latest-news-item img{margin-bottom:.5rem;} .news-card img{height:200px;} .featured-card img{height:250px;} .featured-content{padding:1rem;} .featured-content h2{font-size:1.4rem;} .news-grid{grid-template-columns:1fr;} }
</style>
</head>
<body>

<?php include(__DIR__ . '/includes/header.php'); ?>

<div class="container my-4">
<div class="row g-4">

<!-- Main -->
<main class="col-lg-9">

<!-- Featured -->
<?php if ($featured = mysqli_fetch_assoc($featuredQuery)): ?>
<div class="featured-card">
    <img src="<?= getImagePath($featured['PostImage']) ?>" alt="<?= htmlspecialchars($featured['PostTitle']) ?>">
    <div class="featured-content">
        <span class="badge bg-primary me-2"><?= htmlspecialchars($featured['CategoryName']) ?></span>
        <span class="badge bg-warning text-dark"><?= htmlspecialchars($featured['Subcategory']) ?></span>
        <h2 class="text-truncate-2"><?= htmlspecialchars($featured['PostTitle']) ?></h2>
        <small class="text-muted"><?= date('M j, Y', strtotime($featured['PostingDate'])) ?></small>
        <p class="text-truncate-2 mt-2"><?= htmlspecialchars(mb_strimwidth(strip_tags($featured['PostDetails']), 0, 200, '...')) ?></p>
        <a href="news-details.php?nid=<?= $featured['id'] ?>" class="read-more-btn"><?= $lang['read_more'] ?? 'Read More' ?></a>
    </div>
</div>
<?php endif; ?>

<!-- News Grid -->
<section class="news-grid">
<?php while ($post = mysqli_fetch_assoc($gridQuery)): ?>
<div class="news-card">
    <img src="<?= getImagePath($post['PostImage']) ?>" alt="<?= htmlspecialchars($post['PostTitle']) ?>">
    <div class="news-card-body">
        <span class="badge bg-primary me-2"><?= htmlspecialchars($post['CategoryName']) ?></span>
        <span class="badge bg-warning text-dark"><?= htmlspecialchars($post['Subcategory']) ?></span>
        <h5 class="text-truncate-2 mt-2"><?= htmlspecialchars($post['PostTitle']) ?></h5>
        <small class="text-muted d-block mb-1"><?= date('M j, Y', strtotime($post['PostingDate'])) ?></small>
        <p class="text-truncate-2"><?= htmlspecialchars(mb_strimwidth(strip_tags($post['PostDetails']), 0, 120, '...')) ?></p>
        <a href="news-details.php?nid=<?= $post['id'] ?>" class="read-more-btn"><?= $lang['read_more'] ?? 'Read More' ?></a>
    </div>
</div>
<?php endwhile; ?>
</section>

<!-- Pagination -->
<nav>
<ul class="pagination justify-content-center flex-wrap">
    <li class="page-item <?= ($pageno<=1?'disabled':'') ?>"><a class="page-link" href="?pageno=1"><?= $lang['first'] ?? 'First' ?></a></li>
    <li class="page-item <?= ($pageno<=1?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= max(1,$pageno-1) ?>">&laquo;</a></li>
    <li class="page-item active"><span class="page-link"><?= $pageno ?></span></li>
    <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= min($total_pages,$pageno+1) ?>">&raquo;</a></li>
    <li class="page-item <?= ($pageno>=$total_pages?'disabled':'') ?>"><a class="page-link" href="?pageno=<?= $total_pages ?>"><?= $lang['last'] ?? 'Last' ?></a></li>
</ul>
</nav>

</main>

<!-- Sidebar -->
<aside class="col-lg-3">
<div class="sidebar">

<!-- Categories -->
<h5><i class="bi bi-list"></i> <?= $lang['categories'] ?></h5>
<?php mysqli_data_seek($categoriesQuery, 0);
while ($cat = mysqli_fetch_assoc($categoriesQuery)):
    $cat_id = (int)$cat['id'];
    $cat_name = htmlspecialchars($cat['CategoryName']);
    $count = (int)mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM tblposts WHERE CategoryId=$cat_id AND Is_Active=1"))[0];
    $activeClass = (isset($_SESSION['catid']) && $_SESSION['catid']==$cat_id) ? 'active' : ''; ?>
<a href="category.php?catid=<?= $cat_id ?>" class="category-link <?= $activeClass ?>">
    <span><i class="bi bi-folder me-2"></i><?= $cat_name ?></span>
    <span class="badge bg-light text-primary"><?= $count ?></span>
</a>
<?php endwhile; ?>

<!-- Latest -->
<div class="card mt-3">
    <div class="card-header bg-white fw-bold">🕒 <?= $lang['latest_news'] ?></div>
    <ul class="list-unstyled m-0 p-3">
    <?php while ($row = mysqli_fetch_assoc($latestPosts)): ?>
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

<!-- More -->
<div class="card mt-3">
    <div class="card-header bg-white fw-bold">📋 <?= $lang['more_news'] ?></div>
    <ul class="list-unstyled m-0 p-3 small">
    <?php while ($row = mysqli_fetch_assoc($morePosts)): ?>
        <li class="mb-2"><a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-decoration-none d-block text-truncate-2"><?= htmlspecialchars($row['PostTitle']) ?></a></li>
    <?php endwhile; ?>
    </ul>
</div>

<!-- Social -->
<div class="card mt-3">
    <div class="card-header bg-white fw-bold">🎥 <?= $lang['social_videos'] ?></div>
    <div class="card-body p-2">
    <?php while ($row = mysqli_fetch_assoc($socials)):
        $url = $row['url']; $title = htmlspecialchars($row['title']); $platform = strtolower($row['platform']); $embedUrl = '';
        if (strpos($platform,'youtube')!==false || strpos($url,'youtube.com')!==false) {
            preg_match('/v=([^&]+)/',$url,$matches); $videoId=$matches[1]??''; $embedUrl=$videoId?"https://www.youtube.com/embed/$videoId":''; 
        } elseif (strpos($platform,'facebook')!==false || strpos($url,'facebook.com')!==false) {
            $embedUrl=$url;
        }
        if ($embedUrl): ?>
        <div class="mb-3 ratio ratio-16x9"><iframe src="<?= $embedUrl ?>" title="<?= $title ?>" allowfullscreen></iframe></div>
    <?php endif; endwhile; ?>
    </div>
</div>

</div>
</aside>

</div>
</div>

<?php include(__DIR__ . '/includes/footer.php'); ?>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
