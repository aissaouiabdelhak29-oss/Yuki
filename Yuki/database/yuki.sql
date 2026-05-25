-- Yuki Streaming Platform Database Schema
-- Created: 2026-05-25

CREATE DATABASE IF NOT EXISTS yuki CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yuki;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default-avatar.jpg',
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'banned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    name_en VARCHAR(100),
    icon VARCHAR(50) DEFAULT 'fa-film',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Movies/Series Table
CREATE TABLE content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    type ENUM('movie', 'series') NOT NULL,
    category_id INT,
    poster VARCHAR(255),
    backdrop VARCHAR(255),
    video_url VARCHAR(500),
    trailer_url VARCHAR(500),
    quality ENUM('HD', 'FHD', '4K') DEFAULT 'HD',
    rating DECIMAL(2,1) DEFAULT 0,
    duration VARCHAR(20),
    year INT,
    views INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Episodes Table (for series)
CREATE TABLE episodes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    series_id INT NOT NULL,
    season INT DEFAULT 1,
    episode_number INT NOT NULL,
    title VARCHAR(255),
    video_url VARCHAR(500),
    duration VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (series_id) REFERENCES content(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Favorites Table
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (content_id) REFERENCES content(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, content_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Watch History Table
CREATE TABLE watch_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_id INT NOT NULL,
    episode_id INT DEFAULT NULL,
    progress INT DEFAULT 0,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (content_id) REFERENCES content(id) ON DELETE CASCADE,
    FOREIGN KEY (episode_id) REFERENCES episodes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@yuki.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Default password: password

-- Insert Categories
INSERT INTO categories (name, name_en, icon) VALUES
('أكشن', 'Action', 'fa-fire'),
('كوميديا', 'Comedy', 'fa-laugh'),
('رومانسي', 'Romance', 'fa-heart'),
('رعب وإثارة', 'Horror', 'fa-ghost'),
('خيال علمي', 'Sci-Fi', 'fa-rocket'),
('دراما', 'Drama', 'fa-theater-masks'),
('مغامرات', 'Adventure', 'fa-compass'),
('جريمة', 'Crime', 'fa-user-secret');

-- Insert Sample Movies
INSERT INTO content (title, description, type, category_id, poster, quality, rating, duration, year, featured, views) VALUES
('المهمة المستحيلة', 'فيلم أكشن مثير يتبع عميل سري في مهمة خطيرة لإنقاذ العالم', 'movie', 1, 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=400&h=600&fit=crop', '4K', 8.5, '2:30', 2024, TRUE, 15000),
('الظلال المظلمة', 'دراما نفسية مليئة بالغموض والإثارة', 'movie', 6, 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=400&h=600&fit=crop', 'HD', 9.2, '1:45', 2024, FALSE, 8200),
('العاصفة القادمة', 'فيلم خيال علمي عن مستقبل البشرية', 'movie', 5, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400&h=600&fit=crop', '4K', 7.8, '2:15', 2024, TRUE, 12000),
('الساعة الأخيرة', 'إثارة وتشويق في سباق ضد الزمن', 'movie', 4, 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=400&h=600&fit=crop', 'HD', 8.9, '1:55', 2024, FALSE, 9500),
('صراع العروش', 'مسلسل درامي ملحمي عن الصراع على العرش', 'series', 6, 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=400&h=600&fit=crop', 'HD', 9.3, '8 حلقات', 2024, TRUE, 25000),
('العميل السري', 'مسلسل جاسوسي مليء بالتشويق', 'series', 7, 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=600&fit=crop', '4K', 8.8, '12 حلقة', 2024, FALSE, 18000);
