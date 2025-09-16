<?php
// Ensure $lang is already loaded (from header or global include)
// Example: $lang['footer_about'], $lang['footer_quick_links'], etc.
?>

<!-- Ethio News Footer Start -->
<footer class="footer-area">
    <div class="container">
        <div class="footer-top">

            <!-- About Section -->
            <div class="footer-column">
                <h4><?= htmlspecialchars($lang['footer_about']) ?></h4>
                <p><?= htmlspecialchars($lang['footer_about_text']) ?></p>
            </div>

            <!-- Quick Links -->
            <div class="footer-column">
                <h4><?= htmlspecialchars($lang['footer_quick_links']) ?></h4>
                <ul>
                    <li><a href="index.php"><?= htmlspecialchars($lang['home']) ?></a></li>
                    <li><a href="politics.php"><?= htmlspecialchars($lang['politics']) ?></a></li>
                    <li><a href="economy.php"><?= htmlspecialchars($lang['economy']) ?></a></li>
                    <li><a href="culture.php"><?= htmlspecialchars($lang['culture']) ?></a></li>
                    <li><a href="technology.php"><?= htmlspecialchars($lang['technology']) ?></a></li>
                    <li><a href="health.php"><?= htmlspecialchars($lang['health']) ?></a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-column">
                <h4><?= htmlspecialchars($lang['footer_categories']) ?></h4>
                <ul>
                    <li><a href="#"><?= htmlspecialchars($lang['breaking_news']) ?></a></li>
                    <li><a href="#"><?= htmlspecialchars($lang['reports']) ?></a></li>
                    <li><a href="#"><?= htmlspecialchars($lang['interviews']) ?></a></li>
                    <li><a href="#"><?= htmlspecialchars($lang['community_stories']) ?></a></li>
                    <li><a href="#"><?= htmlspecialchars($lang['opinion']) ?></a></li>
                </ul>
            </div>

            <!-- Connect / Social -->
            <div class="footer-column">
                <h4><?= htmlspecialchars($lang['footer_connect']) ?></h4>
                <ul class="social-links">
                    <li><a href="#" target="_blank">Facebook</a></li>
                    <li><a href="#" target="_blank">Twitter</a></li>
                    <li><a href="#" target="_blank">YouTube</a></li>
                    <li><a href="#" target="_blank">Instagram</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?= date($lang['date_format'] ?? "Y") ?> <?= $lang['footer_bottom_text'] ?></p>
        </div>
    </div>
</footer>

<style>
/* --- Reset & Fonts --- */
body { 
    font-family: 'Poppins', sans-serif; 
    margin: 0; 
    padding: 0; 
}
ul { 
    list-style: none; 
    padding: 0; 
    margin: 0; 
}

/* --- Footer Area --- */
.footer-area {
    background-color: #1c1c1c;
    color: #ccc;
    padding: 60px 20px 20px 20px;
}

.footer-top {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    justify-content: space-between;
}

.footer-column {
    flex: 1 1 220px;
    min-width: 220px;
}

.footer-column h4 {
    font-size: 16px;
    color: #fff;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.footer-column p {
    font-size: 14px;
    line-height: 1.6;
    color: #bbb;
}

.footer-column ul li {
    margin-bottom: 8px;
}

.footer-column ul li a {
    text-decoration: none;
    color: #bbb;
    transition: color 0.2s;
}

.footer-column ul li a:hover {
    color: #fff;
}

/* Social Links */
.social-links li a {
    display: inline-block;
    margin-right: 10px;
    font-weight: bold;
}

/* --- Footer Bottom --- */
.footer-bottom {
    text-align: center;
    border-top: 1px solid #444;
    margin-top: 40px;
    padding-top: 15px;
    font-size: 14px;
}

.footer-bottom a {
    color: #fff;
    text-decoration: none;
}

.footer-bottom a:hover {
    text-decoration: underline;
}

/* --- Responsive --- */
@media (max-width: 1024px) {
    .footer-top {
        gap: 30px;
    }

    .footer-column {
        flex: 1 1 100%;
    }
}

@media (max-width: 768px) {
    .footer-top {
        flex-direction: column;
        gap: 30px;
    }

    .footer-column {
        min-width: 100%;
    }

    .footer-column h4 {
        font-size: 18px;
    }

    .footer-column p {
        font-size: 16px;
    }

    .social-links {
        text-align: center;
    }

    .social-links li {
        margin-bottom: 10px;
    }
}

@media (max-width: 480px) {
    .footer-column h4 {
        font-size: 16px;
    }

    .footer-column p {
        font-size: 14px;
    }

    .footer-column ul li a {
        font-size: 14px;
    }

    .footer-bottom p {
        font-size: 12px;
    }
}
</style>
