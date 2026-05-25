<?php
/**
 * Yuki Authentication System
 * Secure login, registration, and session management
 */

require_once __DIR__ . '/db.php';

session_start();

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function getCSRFToken() {
    return $_SESSION['csrf_token'] ?? '';
}

function validateCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit;
    }
}

// Require admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php");
        exit;
    }
}

// Get current user
function getCurrentUser() {
    if (!isLoggedIn()) return null;

    $db = getDB();
    $stmt = $db->prepare("SELECT id, username, email, avatar, role, status, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Register user
function registerUser($username, $email, $password) {
    $db = getDB();

    // Validate inputs
    $username = trim($username);
    $email = trim($email);

    if (strlen($username) < 3 || strlen($username) > 100) {
        return ['success' => false, 'message' => 'اسم المستخدم يجب أن يكون بين 3 و 100 حرف'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'البريد الإلكتروني غير صالح'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'];
    }

    // Check if username or email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل'];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    // Insert user
    $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $email, $hashedPassword]);
        return ['success' => true, 'message' => 'تم إنشاء الحساب بنجاح'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'حدث خطأ أثناء التسجيل'];
    }
}

// Login user
function loginUser($email, $password, $remember = false) {
    $db = getDB();

    $stmt = $db->prepare("SELECT id, username, email, password, role, status, avatar FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $email]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
    }

    if ($user['status'] === 'banned') {
        return ['success' => false, 'message' => 'تم حظر حسابك'];
    }

    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Set session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_avatar'] = $user['avatar'];

    // Remember me functionality
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        setcookie('remember_token', $token, time() + 30 * 24 * 60 * 60, '/', '', false, true);
    }

    return ['success' => true, 'message' => 'تم تسجيل الدخول بنجاح'];
}

// Logout user
function logoutUser() {
    // Clear session
    $_SESSION = [];

    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destroy session
    session_destroy();

    // Clear remember me cookie
    setcookie('remember_token', '', time() - 3600, '/');

    return ['success' => true, 'message' => 'تم تسجيل الخروج بنجاح'];
}

// Update user profile
function updateProfile($userId, $data) {
    $db = getDB();

    $allowedFields = ['username', 'email', 'avatar'];
    $updates = [];
    $values = [];

    foreach ($data as $field => $value) {
        if (in_array($field, $allowedFields)) {
            $updates[] = "$field = ?";
            $values[] = trim($value);
        }
    }

    if (empty($updates)) {
        return ['success' => false, 'message' => 'لا توجد بيانات للتحديث'];
    }

    $values[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";

    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
        return ['success' => true, 'message' => 'تم تحديث الملف الشخصي بنجاح'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'حدث خطأ أثناء التحديث'];
    }
}

// Change password
function changePassword($userId, $currentPassword, $newPassword) {
    $db = getDB();

    if (strlen($newPassword) < 6) {
        return ['success' => false, 'message' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل'];
    }

    // Verify current password
    $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'message' => 'كلمة المرور الحالية غير صحيحة'];
    }

    // Update password
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");

    try {
        $stmt->execute([$hashedPassword, $userId]);
        return ['success' => true, 'message' => 'تم تغيير كلمة المرور بنجاح'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'حدث خطأ أثناء تغيير كلمة المرور'];
    }
}

// Flash messages
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}
