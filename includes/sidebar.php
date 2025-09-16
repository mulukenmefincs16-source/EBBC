<!-- Sidebar Start -->
<div class="col-12 col-md-3">

    <!-- Search Input -->
    <div class="card mb-4 shadow-sm border-0 bg-white">
        <div class="card-body p-3">
            <form action="search.php" method="post" class="d-flex">
                <input type="text" name="searchtitle" class="form-control me-2" placeholder="Search..." required>
                <button class="btn btn-outline-secondary" type="submit" aria-label="Search">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <?php
    // Latest 10 posts with images
    $latestPosts = mysqli_query($con, "
        SELECT id AS pid, PostTitle, PostImage, PostingDate
        FROM tblposts
        WHERE Is_Active = 1
        ORDER BY PostingDate DESC
        LIMIT 10
    ");

    // Next 10 posts, titles only
    $morePosts = mysqli_query($con, "
        SELECT id AS pid, PostTitle, PostingDate
        FROM tblposts
        WHERE Is_Active = 1
        ORDER BY PostingDate DESC
        LIMIT 10, 10
    ");

    // Social media video posts
    $socials = mysqli_query($con, "
        SELECT title, url, platform
        FROM tblsocialposts
        WHERE is_active = 1
        ORDER BY posted_date DESC
        LIMIT 5
    ");
    ?>

    <!-- Latest News -->
    <div class="card mb-4 shadow-sm border-0 bg-white">
        <div class="card-header bg-white fw-bold">🕒 Latest News</div>
        <ul class="list-unstyled m-0 p-3">
        <?php while($row = mysqli_fetch_assoc($latestPosts)): ?>
            <li class="d-flex mb-3 align-items-start latest-news-item">
                <img src="admin/postimages/<?= htmlentities($row['PostImage']) ?>" alt="<?= htmlentities($row['PostTitle']) ?>" class="me-2" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                <div class="flex-grow-1">
                    <a href="news-details.php?nid=<?= $row['pid'] ?>" class="text-dark fw-semibold d-block text-truncate" title="<?= htmlentities($row['PostTitle']) ?>"><?= htmlentities($row['PostTitle']) ?></a>
                    <small class="text-muted"><?= date('M j, Y', strtotime($row['PostingDate'])) ?></small>
                </div>
            </li>
        <?php endwhile; ?>
        </ul>
    </div>

    <!-- More News Titles Only -->
    <div class="card mb-4 shadow-sm border-0 bg-white">
        <div class="card-header bg-white fw-bold fs-6">📚 More News</div>
        <ul class="list-unstyled m-0 p-3">
            <?php while ($row = mysqli_fetch_assoc($morePosts)): ?>
                <li class="mb-2">
                    <a href="news-details.php?nid=<?php echo $row['pid']; ?>" 
                       class="text-dark d-block text-truncate fw-medium" 
                       title="<?php echo htmlentities($row['PostTitle']); ?>">
                       <?php echo htmlentities($row['PostTitle']); ?>
                    </a>
                    <small class="text-muted"><?php echo date('M j, Y', strtotime($row['PostingDate'])); ?></small>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>

    <!-- Social Media Video Embeds -->
    <?php while ($s = mysqli_fetch_assoc($socials)):
        $embed_html = '';
        $url = $s['url'];
        $platform = strtolower($s['platform']);
        $title = htmlentities($s['title']);

        if ($platform === 'youtube') {
            parse_str(parse_url($url, PHP_URL_QUERY), $query_vars);
            $video_id = $query_vars['v'] ?? null;
            if ($video_id) {
                $embed_html = '<div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/' . htmlspecialchars($video_id) . '" allowfullscreen></iframe></div>';
            }
        } elseif ($platform === 'tiktok') {
            preg_match('/video\/(\d+)/', $url, $matches);
            $video_id = $matches[1] ?? '';
            if ($video_id) {
                $embed_html = '<blockquote class="tiktok-embed" cite="' . htmlspecialchars($url) . '" data-video-id="' . $video_id . '" style="max-width: 100%; min-width: 300px;"><section></section></blockquote>';
            }
        }
    ?>
        <?php if ($embed_html): ?>
            <div class="card mb-3 shadow-sm border-0 bg-white">
                <div class="card-header bg-white fw-bold small"><?php echo $title; ?></div>
                <div class="card-body p-1">
                    <?php echo $embed_html; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>

</div>
<!-- Sidebar End -->

<!-- TikTok Embed Script -->
<script async src="https://www.tiktok.com/embed.js"></script>
