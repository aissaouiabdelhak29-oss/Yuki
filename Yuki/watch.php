<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$contentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$content = getContentById($contentId);

if (!$content) {
    redirect('index.php');
}

// Increment views
incrementViews($contentId);

// Get episodes if series
$episodes = [];
if ($content['type'] === 'series') {
    $episodes = getEpisodes($contentId);
}

// Get related content
$related = getRelated($contentId, $content['category_id'], 4);

// Check if favorite
$isFav = isLoggedIn() ? isFavorite($_SESSION['user_id'], $contentId) : false;

// Handle favorite toggle
if (isLoggedIn() && isset($_POST['toggle_favorite'])) {
    if ($isFav) {
        removeFromFavorites($_SESSION['user_id'], $contentId);
        $isFav = false;
    } else {
        addToFavorites($_SESSION['user_id'], $contentId);
        $isFav = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $content['title']; ?> - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/watch.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Video Player Section -->
    <section class="watch-section">
        <div class="video-container">
            <div class="video-wrapper">
                <video id="videoPlayer" controls poster="<?php echo $content['poster']; ?>">
                    <source src="<?php echo $content['video_url']; ?>" type="video/mp4">
                    متصفحك لا يدعم تشغيل الفيديو
                </video>
            </div>
        </div>
    </section>

    <!-- Content Info -->
    <section class="content-info">
        <div class="section-container">
            <div class="info-grid">
                <div class="info-main">
                    <h1><?php echo $content['title']; ?></h1>
                    <div class="info-meta">
                        <span class="quality-badge"><?php echo $content['quality']; ?></span>
                        <span class="rating"><i class="fas fa-star"></i> <?php echo $content['rating']; ?></span>
                        <span class="year"><i class="fas fa-calendar"></i> <?php echo $content['year']; ?></span>
                        <span class="views"><i class="fas fa-eye"></i> <?php echo formatViews($content['views']); ?> مشاهدة</span>
                        <span class="category"><i class="fas fa-tag"></i> <?php echo $content['category_name']; ?></span>
                    </div>
                    <p class="description"><?php echo $content['description']; ?></p>

                    <div class="action-buttons">
                        <?php if (isLoggedIn()): ?>
                            <form method="POST" style="display: inline;">
                                <button type="submit" name="toggle_favorite" class="btn-favorite <?php echo $isFav ? 'active' : ''; ?>">
                                    <i class="fas fa-heart"></i> <?php echo $isFav ? 'في المفضلة' : 'أضف للمفضلة'; ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="btn-favorite">
                                <i class="fas fa-heart"></i> أضف للمفضلة
                            </a>
                        <?php endif; ?>

                        <?php if ($content['trailer_url']): ?>
                            <button class="btn-trailer" onclick="playTrailer()">
                                <i class="fas fa-film"></i> مشاهدة الإعلان
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Episodes Section (for series) -->
    <?php if ($content['type'] === 'series' && !empty($episodes)): ?>
    <section class="episodes-section">
        <div class="section-container">
            <h2 class="section-title">الحلقات</h2>
            <div class="episodes-list">
                <?php foreach ($episodes as $ep): ?>
                    <div class="episode-card" onclick="playEpisode('<?php echo $ep['video_url']; ?>')">
                        <div class="episode-number"><?php echo $ep['episode_number']; ?></div>
                        <div class="episode-info">
                            <h4><?php echo $ep['title'] ?: 'الحلقة ' . $ep['episode_number']; ?></h4>
                            <span><i class="fas fa-clock"></i> <?php echo $ep['duration']; ?></span>
                        </div>
                        <div class="episode-play"><i class="fas fa-play"></i></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Related Content -->
    <section class="movies-section">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">محتوى مشابه</h2>
            </div>
            <div class="movies-grid">
                <?php foreach ($related as $item): ?>
                    <div class="movie-card">
                        <a href="watch.php?id=<?php echo $item['id']; ?>">
                            <div class="movie-poster">
                                <img src="<?php echo $item['poster']; ?>" alt="<?php echo $item['title']; ?>">
                                <div class="movie-quality"><?php echo $item['quality']; ?></div>
                                <div class="movie-rating"><i class="fas fa-star"></i> <?php echo $item['rating']; ?></div>
                                <div class="movie-overlay">
                                    <div class="play-btn"><i class="fas fa-play"></i></div>
                                </div>
                            </div>
                            <div class="movie-info">
                                <h3 class="movie-title"><?php echo $item['title']; ?></h3>
                                <div class="movie-meta">
                                    <span class="movie-year"><i class="fas fa-calendar"></i> <?php echo $item['year']; ?></span>
                                    <span class="movie-duration"><i class="fas fa-clock"></i> <?php echo $item['duration']; ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        function playEpisode(url) {
            const video = document.getElementById('videoPlayer');
            video.src = url;
            video.play();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function playTrailer() {
            alert('سيتم تشغيل الإعلان');
        }
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>
