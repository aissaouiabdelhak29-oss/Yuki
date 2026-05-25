<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$contentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$content = getContentById($contentId);

if (!$content) {
    redirect('dashboard.php');
}

$categories = getCategories();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $data = [
            'title' => $_POST['title'] ?? $content['title'],
            'description' => $_POST['description'] ?? $content['description'],
            'type' => $_POST['type'] ?? $content['type'],
            'category_id' => $_POST['category_id'] ?? $content['category_id'],
            'poster' => $_POST['poster'] ?? $content['poster'],
            'video_url' => $_POST['video_url'] ?? $content['video_url'],
            'trailer_url' => $_POST['trailer_url'] ?? $content['trailer_url'],
            'quality' => $_POST['quality'] ?? $content['quality'],
            'rating' => $_POST['rating'] ?? $content['rating'],
            'duration' => $_POST['duration'] ?? $content['duration'],
            'year' => $_POST['year'] ?? $content['year'],
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'status' => $_POST['status'] ?? $content['status']
        ];

        if (updateContent($contentId, $data)) {
            $success = 'تم تحديث المحتوى بنجاح';
            $content = getContentById($contentId); // Refresh
        } else {
            $error = 'حدث خطأ أثناء التحديث';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل محتوى - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <a href="../index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-play"></i></div>
                <span class="logo-text">Yuki</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> لوحة التحكم</a>
            <a href="add-movie.php"><i class="fas fa-plus"></i> إضافة محتوى</a>
            <a href="users.php"><i class="fas fa-users"></i> المستخدمين</a>
            <a href="../index.php"><i class="fas fa-home"></i> الموقع</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <h1>تعديل المحتوى</h1>
            <div class="admin-user">
                <span><?php echo $_SESSION['username']; ?></span>
                <img src="<?php echo $_SESSION['user_avatar'] ?? '../assets/images/default-avatar.jpg'; ?>" alt="">
            </div>
        </header>

        <div class="admin-content">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <div class="content-preview">
                    <img src="<?php echo $content['poster']; ?>" alt="<?php echo $content['title']; ?>" style="max-width: 200px; border-radius: 12px; margin-bottom: 20px;">
                </div>

                <form method="POST" class="admin-form">
                    <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label>العنوان</label>
                            <input type="text" name="title" value="<?php echo $content['title']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>النوع</label>
                            <select name="type" required>
                                <option value="movie" <?php echo $content['type'] === 'movie' ? 'selected' : ''; ?>>فيلم</option>
                                <option value="series" <?php echo $content['type'] === 'series' ? 'selected' : ''; ?>>مسلسل</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>الوصف</label>
                        <textarea name="description" rows="4"><?php echo $content['description']; ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>التصنيف</label>
                            <select name="category_id">
                                <option value="">اختر التصنيف</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $content['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>الجودة</label>
                            <select name="quality">
                                <option value="HD" <?php echo $content['quality'] === 'HD' ? 'selected' : ''; ?>>HD</option>
                                <option value="FHD" <?php echo $content['quality'] === 'FHD' ? 'selected' : ''; ?>>FHD</option>
                                <option value="4K" <?php echo $content['quality'] === '4K' ? 'selected' : ''; ?>>4K</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>رابط البوستر</label>
                            <input type="url" name="poster" value="<?php echo $content['poster']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>رابط الفيديو</label>
                            <input type="url" name="video_url" value="<?php echo $content['video_url']; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>رابط الإعلان</label>
                            <input type="url" name="trailer_url" value="<?php echo $content['trailer_url']; ?>">
                        </div>

                        <div class="form-group">
                            <label>التقييم</label>
                            <input type="number" name="rating" value="<?php echo $content['rating']; ?>" min="0" max="10" step="0.1">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>المدة</label>
                            <input type="text" name="duration" value="<?php echo $content['duration']; ?>">
                        </div>

                        <div class="form-group">
                            <label>سنة الإصدار</label>
                            <input type="number" name="year" value="<?php echo $content['year']; ?>" min="1900" max="2099">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>الحالة</label>
                            <select name="status">
                                <option value="active" <?php echo $content['status'] === 'active' ? 'selected' : ''; ?>>نشط</option>
                                <option value="inactive" <?php echo $content['status'] === 'inactive' ? 'selected' : ''; ?>>غير نشط</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox">
                            <input type="checkbox" name="featured" <?php echo $content['featured'] ? 'checked' : ''; ?>>
                            <span>محتوى مميز</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> حفظ التغييرات
                        </button>
                        <a href="dashboard.php" class="btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
