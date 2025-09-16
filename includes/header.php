<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include DB config
include(__DIR__ . '/config.php');

// ----------------------
// Language Handling
// ----------------------
$langMap = [
    'en' => ['name'=>'En','flag'=>'../images/flags/en.png'],
    'am' => ['name'=>'አማ','flag'=>'../images/flags/am.png'],
    'om' => ['name'=>'om','flag'=>'../images/flags/om.png']
];
$selectedLang = $_COOKIE['site_language'] ?? 'en';
if (!array_key_exists($selectedLang, $langMap)) {
    $selectedLang = 'en';
}
$langFile = __DIR__ . "/../lang/{$selectedLang}.php";
$lang = file_exists($langFile) ? include $langFile : include __DIR__ . "/../lang/en.php";

// ----------------------
// Categories & Subcategories
// ----------------------
$categories = [];
$catQuery = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory WHERE Is_Active=1 ORDER BY CategoryName ASC");
while ($row = mysqli_fetch_assoc($catQuery)) {
    $categories[$row['CategoryName']] = $row;
}

$mainCats = ['Home'=>'home','Sports'=>'sports','Politics'=>'politics'];
$subcategories = [];
foreach ($mainCats as $catName => $catKey) {
    $catId = isset($categories[$catName]) ? intval($categories[$catName]['id']) : 0;
    $subcategories[$catKey] = [];
    if ($catId) {
        $subQuery = mysqli_query($con, "SELECT SubCategoryId, Subcategory FROM tblsubcategory WHERE CategoryId='$catId' ORDER BY Subcategory ASC");
        while ($sub = mysqli_fetch_assoc($subQuery)) {
            $subcategories[$catKey][] = $sub;
        }
    }
}

// Remove main categories from "More"
$moreCategories = array_filter($categories, function($c) use ($mainCats){
    return !in_array($c['CategoryName'], array_keys($mainCats));
});

// ----------------------
// Active page detection
// ----------------------
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($selectedLang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Live News</title>

  <!-- Bootstrap CSS (local/offline) -->
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons CSS (local/offline) -->
  <link href="../vendor/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Your custom styles if any, e.g. -->
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg fixed-top shadow-lg rounded-bottom" style="z-index:1050;">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center text-white" href="index.php">
    <a class="navbar-brand d-flex align-items-center text-white" href="index.php">
  <img src="images/logo.png" alt="Live News Logo" width="40" height="40" class="me-2">
  <span class="fw-bold fs-5 text-white">Live News</span>
</a>
    <!-- Mobile Toggle -->
    <button class="navbar-toggler ms-auto border-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-label="Toggle navigation">
      <span>
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect y="5" width="24" height="2" rx="1" fill="white"/>
          <rect y="11" width="24" height="2" rx="1" fill="white"/>
          <rect y="17" width="24" height="2" rx="1" fill="white"/>
        </svg>
      </span>
    </button>
    <!-- Main Menu -->
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <!-- Home -->
      <li class="nav-item">
  <a class="nav-link px-3 text-white <?= $currentPage==='index.php' ? 'active' : '' ?>" href="index.php">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
      <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <?= htmlspecialchars($lang['home']) ?>
  </a>
</li>

        <!-- Sports -->
        <li class="nav-item dropdown dropdown-hover">
          <a class="nav-link dropdown-toggle px-3 text-white <?= $currentPage==='sports.php'?'active':'' ?>"  data-bs-toggle="dropdown">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
              <path d="M17 3C18.1046 3 19 3.89543 19 5C19 6.10457 18.1046 7 17 7C15.8954 7 15 6.10457 15 5C15 3.89543 15.8954 3 17 3Z" stroke="currentColor" stroke-width="2"/>
              <path d="M7 13C8.10457 13 9 13.8954 9 15C9 16.1046 8.10457 17 7 17C5.89543 17 5 16.1046 5 15C5 13.8954 5.89543 13 7 13Z" stroke="currentColor" stroke-width="2"/>
              <path d="M14 9L10 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M14 15C14 16.1046 13.1046 17 12 17C10.8954 17 10 16.1046 10 15C10 13.8954 10.8954 13 12 13C13.1046 13 14 13.8954 14 15Z" stroke="currentColor" stroke-width="2"/>
            </svg>
            <?= htmlspecialchars($lang['sports']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <?php foreach($subcategories['sports'] as $sub): ?>
              <li><a class="dropdown-item" href="category.php?subcatid=<?= (int)$sub['SubCategoryId'] ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                  <circle cx="12" cy="12" r="3" fill="currentColor"/>
                </svg>
                <?= htmlspecialchars($sub['Subcategory']) ?>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <!-- Politics -->
        <li class="nav-item dropdown dropdown-hover">
          <a class="nav-link dropdown-toggle px-3 text-white <?= $currentPage==='politics.php'?'active':'' ?>"  data-bs-toggle="dropdown">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
              <path d="M12 2V22M12 2C14.7614 2 17 4.23858 17 7C17 9.76142 14.7614 12 12 12C9.23858 12 7 9.76142 7 7C7 4.23858 9.23858 2 12 2ZM12 12C14.7614 12 17 14.2386 17 17C17 19.7614 14.7614 22 12 22C9.23858 22 7 19.7614 7 17C7 14.2386 9.23858 12 12 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <?= htmlspecialchars($lang['politics']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <?php foreach($subcategories['politics'] as $sub): ?>
              <li><a class="dropdown-item" href="category.php?subcatid=<?= (int)$sub['SubCategoryId'] ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                  <circle cx="12" cy="12" r="3" fill="currentColor"/>
                </svg>
                <?= htmlspecialchars($sub['Subcategory']) ?>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </li>

        <!-- More -->
        <li class="nav-item dropdown dropdown-hover">
          <a class="nav-link dropdown-toggle px-3 text-white" href="#" data-bs-toggle="dropdown">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
              <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
              <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
              <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
              <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
            </svg>
            <?= htmlspecialchars($lang['more']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <?php foreach($moreCategories as $cat): ?>
              <li><a class="dropdown-item" href="category.php?catid=<?= (int)$cat['id'] ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                  <path d="M3 6C3 4.89543 3.89543 4 5 4H19C20.1046 4 21 4.89543 21 6V20C21 21.1046 20.1046 22 19 22H5C3.89543 22 3 21.1046 3 20V6Z" stroke="currentColor" stroke-width="2"/>
                  <path d="M3 10H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                  <path d="M10 14H7V17H10V14Z" fill="currentColor"/>
                </svg>
                <?= htmlspecialchars($cat['CategoryName']) ?>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <!-- Info -->
        <li class="nav-item dropdown dropdown-hover">
          <a class="nav-link dropdown-toggle px-3 text-white" href="#" data-bs-toggle="dropdown">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
              <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
              <path d="M12 8H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M11 12H12V16H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Info
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="../faq.php">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                <path d="M9 9C9 5.49997 14.5 5.5 14.5 9C14.5 11.5 11 11 11 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M12 18H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
              FAQ
            </a></li>
            <li><a class="dropdown-item" href="../terms.php">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                <path d="M14 2H6C4.89543 2 4 2.89543 4 4V20C4 21.1046 4 22 6 22H18C19.1046 22 20 21.1046 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              ></svg>
              Terms & Conditions
            </a></li>
            <li><a class="dropdown-item" href="../privacy.php">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                <path d="M12 22C12 22 21 19 21 12V5L12 2L3 5V12C3 19 12 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
              ></svg>
              Privacy Policy
            </a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link px-3 text-white <?= $currentPage==='about-us.php'?'active':'' ?>" href="about-us.php">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
            <path d="M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="currentColor" stroke-width="2"/>
            <path d="M12 14C8.13401 14 5 17.134 5 21H19C19 17.134 15.866 14 12 14Z" stroke="currentColor" stroke-width="2"/>
          ></svg>
          <?= htmlspecialchars($lang['about']) ?>
        </a></li>
        <li class="nav-item"><a class="nav-link px-3 text-white <?= $currentPage==='contact-us.php'?'active':'' ?>" href="contact-us.php">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
            <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2 4 4 4Z" stroke="currentColor" stroke-width="2"/>
            <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          ></svg>
          <?= htmlspecialchars($lang['contact']) ?>
        </a></li>
      </ul>
      <!-- Search + Language -->
      <div class="d-flex align-items-center gap-2 ms-2 flex-wrap">
        <form class="d-flex" action="search.php" method="post">
          <input class="form-control form-control-sm me-2" type="search" name="searchtitle" placeholder="Search..." aria-label="Search">
          <button class="btn btn-outline-light btn-sm d-flex align-items-center justify-content-center" type="submit" style="width: 38px; height: 38px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
              <path d="M21 21L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </button>
        </form>
        <div class="dropdown">
          <button class="btn btn-sm btn-outline-light rounded-pill d-flex align-items-center" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
              <path d="M2 12H6L9 3L15 21L18 12H22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <?= htmlspecialchars($langMap[$selectedLang]['name']) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark" aria-labelledby="languageDropdown">
            <?php foreach($langMap as $code => $info): ?>
              <li>
                <a class="dropdown-item d-flex align-items-center language-option" href="#" data-lang="<?= $code ?>">
                  <img src="<?= htmlspecialchars($info['flag']) ?>" alt="<?= htmlspecialchars($info['name']) ?>" width="20" height="14" class="me-2">
                  <?= htmlspecialchars($info['name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap JS (local/offline) -->
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Language Switch Script -->
<script>
function setLanguage(lang) {
    document.cookie = "site_language=" + lang + "; path=/; max-age=" + (60 * 60 * 24 * 30) + "; SameSite=Lax";
    location.reload();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.language-option').forEach(function(element) {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            var lang = this.getAttribute('data-lang');
            setLanguage(lang);
        });
    });
    
    // Dropdown on hover for desktop
    if (window.matchMedia('(min-width: 992px)').matches) {
        document.querySelectorAll('.dropdown-hover').forEach(function(el) {
            el.addEventListener('mouseenter', function() {
                var toggle = this.querySelector('.dropdown-toggle');
                var dropdown = bootstrap.Dropdown.getInstance(toggle);
                if (!dropdown) {
                    dropdown = new bootstrap.Dropdown(toggle);
                }
                dropdown.show();
            });
            el.addEventListener('mouseleave', function() {
                var toggle = this.querySelector('.dropdown-toggle');
                var dropdown = bootstrap.Dropdown.getInstance(toggle);
                if (dropdown) {
                    dropdown.hide();
                }
            });
        });
    }
});
</script>

<style>
body { padding-top:80px; background:#f5f7fa; }
.navbar {
  background: linear-gradient(135deg, #198754, #20c997, #28a745);
  border-radius:0 0 16px 16px;
  box-shadow:0 2px 12px rgba(0,0,0,0.15);
}
.navbar-nav .nav-link {
  color: #fff !important;
  transition: all 0.3s cubic-bezier(.4,2,.3,1.2);
  font-weight: 500;
  display: flex;
  align-items: center;
}
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {
  color:#ffc107 !important;
  background: rgba(255,255,255,0.15);
  border-radius: 6px;
  box-shadow:0 2px 8px rgba(0,0,0,0.15);
  transform: scale(1.07);
}
.dropdown-menu {
  border-radius: 8px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.15);
  animation: fadeIn 0.3s;
}
.dropdown-menu a.dropdown-item { 
  transition: all 0.3s cubic-bezier(.4,2,.3,1.2);
  display: flex;
  align-items: center;
}
.dropdown-menu a.dropdown-item:hover {
  background-color: #198754;
  color: #fff !important;
  transform: scale(1.05);
}
@keyframes fadeIn { 
  from { opacity:0; transform:translateY(10px);} 
  to { opacity:1; transform:translateY(0);}
}
.navbar .dropdown-toggle::after { margin-left:0.4em; }
@media(max-width:576px){
  body{ padding-top:120px; }
  .navbar-brand span{ font-size:1.1rem; }
  .navbar{ border-radius:0; }
  .navbar-brand span{display:none;}
}
</style>

</body>
</html>
