<?php
/**
 * Yuki Helper Functions
 * Common utilities for the application
 */

require_once __DIR__ . '/db.php';

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit;
}

// Format duration
function formatDuration($duration) {
    return $duration;
}

// Format views
function formatViews($views) {
    if ($views >= 1000000) {
        return round($views / 1000000, 1) . 'M';
    } elseif ($views >= 1000) {
        return round($views / 1000, 1) . 'K';
    }
    return $views;
}

// Get all categories
function getCategories() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// Get category by ID
function getCategory($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get movies with filters
function getMovies($limit = 8, $offset = 0, $category = null, $search = null) {
    $db = getDB();

    $sql = "SELECT c.*, cat.name as category_name FROM content c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            WHERE c.type = 'movie' AND c.status = 'active'";
    $params = [];

    if ($category) {
        $sql .= " AND c.category_id = ?";
        $params[] = $category;
    }

    if ($search) {
        $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get series
function getSeries($limit = 8, $offset = 0, $category = null) {
    $db = getDB();

    $sql = "SELECT c.*, cat.name as category_name FROM content c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            WHERE c.type = 'series' AND c.status = 'active'";
    $params = [];

    if ($category) {
        $sql .= " AND c.category_id = ?";
        $params[] = $category;
    }

    $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get content by ID
function getContentById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name, cat.name_en as category_name_en 
                          FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          WHERE c.id = ? AND c.status = 'active'");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get episodes for series
function getEpisodes($seriesId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM episodes WHERE series_id = ? ORDER BY season, episode_number");
    $stmt->execute([$seriesId]);
    return $stmt->fetchAll();
}

// Get trending content
function getTrending($limit = 5) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          WHERE c.status = 'active' 
                          ORDER BY c.views DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get featured content
function getFeatured($limit = 3) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          WHERE c.featured = 1 AND c.status = 'active' 
                          ORDER BY c.created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get related content
function getRelated($contentId, $categoryId, $limit = 4) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          WHERE c.id != ? AND c.category_id = ? AND c.status = 'active' 
                          ORDER BY RAND() LIMIT ?");
    $stmt->execute([$contentId, $categoryId, $limit]);
    return $stmt->fetchAll();
}

// Add to favorites
function addToFavorites($userId, $contentId) {
    $db = getDB();
    try {
        $stmt = $db->prepare("INSERT INTO favorites (user_id, content_id) VALUES (?, ?)");
        $stmt->execute([$userId, $contentId]);
        return ['success' => true, 'message' => 'تمت الإضافة إلى المفضلة'];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return ['success' => false, 'message' => 'الفيلم موجود بالفعل في المفضلة'];
        }
        return ['success' => false, 'message' => 'حدث خطأ'];
    }
}

// Remove from favorites
function removeFromFavorites($userId, $contentId) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND content_id = ?");
    $stmt->execute([$userId, $contentId]);
    return ['success' => true, 'message' => 'تمت الإزالة من المفضلة'];
}

// Get user favorites
function getUserFavorites($userId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, f.created_at as added_at FROM favorites f 
                          JOIN content c ON f.content_id = c.id 
                          WHERE f.user_id = ? ORDER BY f.created_at DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Check if content is in favorites
function isFavorite($userId, $contentId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND content_id = ?");
    $stmt->execute([$userId, $contentId]);
    return $stmt->fetch() !== false;
}

// Increment views
function incrementViews($contentId) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE content SET views = views + 1 WHERE id = ?");
    $stmt->execute([$contentId]);
}

// Search content
function searchContent($query, $limit = 20) {
    $db = getDB();
    $search = "%$query%";
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          WHERE c.status = 'active' AND (c.title LIKE ? OR c.description LIKE ?) 
                          ORDER BY c.views DESC LIMIT ?");
    $stmt->execute([$search, $search, $limit]);
    return $stmt->fetchAll();
}

// Get content count by category
function getContentCount($categoryId = null) {
    $db = getDB();
    if ($categoryId) {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM content WHERE category_id = ? AND status = 'active'");
        $stmt->execute([$categoryId]);
    } else {
        $stmt = $db->query("SELECT COUNT(*) as count FROM content WHERE status = 'active'");
    }
    return $stmt->fetch()['count'];
}

// Pagination helper
function pagination($total, $perPage, $currentPage, $url) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));

    $html = '<div class="pagination">';

    if ($currentPage > 1) {
        $html .= '<a href="' . $url . '?page=' . ($currentPage - 1) . '" class="page-link"><i class="fas fa-chevron-right"></i></a>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $currentPage) {
            $html .= '<span class="page-link active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $url . '?page=' . $i . '" class="page-link">' . $i . '</a>';
        }
    }

    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $url . '?page=' . ($currentPage + 1) . '" class="page-link"><i class="fas fa-chevron-left"></i></a>';
    }

    $html .= '</div>';
    return $html;
}

// Admin functions
function getAllUsers($limit = 50, $offset = 0) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, username, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$limit, $offset]);
    return $stmt->fetchAll();
}

function getAllContent($limit = 50, $offset = 0) {
    $db = getDB();
    $stmt = $db->prepare("SELECT c.*, cat.name as category_name FROM content c 
                          LEFT JOIN categories cat ON c.category_id = cat.id 
                          ORDER BY c.created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$limit, $offset]);
    return $stmt->fetchAll();
}

function updateUserStatus($userId, $status) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE users SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $userId]);
}

function deleteContent($contentId) {
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM content WHERE id = ?");
    return $stmt->execute([$contentId]);
}

function addContent($data) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO content (title, description, type, category_id, poster, video_url, trailer_url, quality, rating, duration, year, featured) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['title'], $data['description'], $data['type'], $data['category_id'],
        $data['poster'], $data['video_url'], $data['trailer_url'], $data['quality'],
        $data['rating'], $data['duration'], $data['year'], $data['featured'] ?? false
    ]);
}

function updateContent($contentId, $data) {
    $db = getDB();
    $fields = [];
    $values = [];

    foreach ($data as $key => $value) {
        $fields[] = "$key = ?";
        $values[] = $value;
    }

    $values[] = $contentId;
    $sql = "UPDATE content SET " . implode(', ', $fields) . " WHERE id = ?";
    $stmt = $db->prepare($sql);
    return $stmt->execute($values);
}
