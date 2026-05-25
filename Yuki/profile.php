<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

requireLogin();

$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        if (isset($_POST['update_profile'])) {
            $data = [
                'username' => $_POST['username'] ?? $user['username'],
                'email' => $_POST['email'] ?? $user['email']
            ];
            $result = updateProfile($user['id'], $data);
            if ($result['success']) {
                $_SESSION['username'] = $data['username'];
                $_SESSION['user_email'] = $data['email'];
                $success = $result['message'];
                $user = getCurrentUser(); // Refresh user data
            } else {
                $error = $result['message'];
            }
        }

        if (isset($_POST['change_password'])) {
            $result = changePassword(
                $user['id'],
                $_POST['current_password'] ?? '',
                $_POST['new_password'] ?? ''
            );
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get user stats
$db = getDB();
$favCount = $db->prepare("SELECT COUNT(*) as count FROM favorites WHERE user_id = ?");
$favCount->execute([$user['id']]);
$favCount = $favCount->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي - Yuki</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="profile-header">
        <div class="section-container">
            <div class="profile-info">
                <div class="profile-avatar">
                    <img src="<?php echo $user['avatar'] ?? 'assets/images/default-avatar.jpg'; ?>" alt="<?php echo $user['username']; ?>">
                </div>
                <div class="profile-details">
                    <h1><?php echo $user['username']; ?></h1>
                    <p><i class="fas fa-envelope"></i> <?php echo $user['email']; ?></p>
                    <p><i class="fas fa-calendar"></i> عضو منذ <?php echo date('Y/m/d', strtotime($user['created_at'])); ?></p>
                    <span class="role-badge <?php echo $user['role']; ?>"><?php echo $user['role'] === 'admin' ? 'مدير' : 'عضو'; ?></span>
                </div>
            </div>
            <div class="profile-stats">
                <div class="stat-box">
                    <i class="fas fa-heart"></i>
                    <span class="stat-value"><?php echo $favCount; ?></span>
                    <span class="stat-label">المفضلة</span>
                </div>
            </div>
        </div>
    </div>

    <section class="profile-section">
        <div class="section-container">
            <div class="profile-grid">
                <div class="profile-sidebar">
                    <div class="sidebar-menu">
                        <a href="#profile" class="active"><i class="fas fa-user"></i> الملف الشخصي</a>
                        <a href="#password"><i class="fas fa-lock"></i> تغيير كلمة المرور</a>
                        <a href="favorites.php"><i class="fas fa-heart"></i> المفضلة</a>
                        <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php"><i class="fas fa-cog"></i> لوحة التحكم</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="profile-content">
                    <?php if ($error): ?>
                        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
                    <?php endif; ?>

                    <div class="content-box" id="profile">
                        <h2><i class="fas fa-user-edit"></i> تعديل الملف الشخصي</h2>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">

                            <div class="form-group">
                                <label>اسم المستخدم</label>
                                <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
                            </div>

                            <div class="form-group">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
                            </div>

                            <button type="submit" name="update_profile" class="btn-primary">
                                <i class="fas fa-save"></i> حفظ التغييرات
                            </button>
                        </form>
                    </div>

                    <div class="content-box" id="password">
                        <h2><i class="fas fa-lock"></i> تغيير كلمة المرور</h2>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo getCSRFToken(); ?>">

                            <div class="form-group">
                                <label>كلمة المرور الحالية</label>
                                <input type="password" name="current_password" required>
                            </div>

                            <div class="form-group">
                                <label>كلمة المرور الجديدة</label>
                                <input type="password" name="new_password" required minlength="6">
                            </div>

                            <button type="submit" name="change_password" class="btn-primary">
                                <i class="fas fa-key"></i> تغيير كلمة المرور
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
