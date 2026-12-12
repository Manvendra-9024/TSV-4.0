
USE the_sixth_vision;

-- Services
CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(180) NOT NULL UNIQUE,
    icon VARCHAR(100) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    status ENUM('draft','published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE service_translations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_id INT UNSIGNED NOT NULL,
    language_code VARCHAR(10) NOT NULL,
    title VARCHAR(180) NOT NULL,
    short_description TEXT,
    description LONGTEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    UNIQUE KEY unique_service_language
        (service_id, language_code),
    FOREIGN KEY (service_id) REFERENCES services(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Portfolio projects
CREATE TABLE portfolio (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(180) NOT NULL UNIQUE,
    featured_image VARCHAR(255) DEFAULT NULL,
    project_url VARCHAR(255) DEFAULT NULL,
    technologies TEXT,
    sort_order INT DEFAULT 0,
    status ENUM('draft','published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE portfolio_translations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    portfolio_id INT UNSIGNED NOT NULL,
    language_code VARCHAR(10) NOT NULL,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(120),
    summary TEXT,
    description LONGTEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    UNIQUE KEY unique_portfolio_language
        (portfolio_id, language_code),
    FOREIGN KEY (portfolio_id) REFERENCES portfolio(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Blog / Insights
CREATE TABLE blog_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(180) NOT NULL UNIQUE,
    featured_image VARCHAR(255) DEFAULT NULL,
    author VARCHAR(120) DEFAULT NULL,
    status ENUM('draft','published') DEFAULT 'draft',
    published_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE blog_translations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    language_code VARCHAR(10) NOT NULL,
    title VARCHAR(255) NOT NULL,
    excerpt TEXT,
    content LONGTEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    UNIQUE KEY unique_post_language
        (post_id, language_code),
    FOREIGN KEY (post_id) REFERENCES blog_posts(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- SEO settings
CREATE TABLE seo_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(100) NOT NULL,
    language_code VARCHAR(10) NOT NULL DEFAULT 'en',
    meta_title VARCHAR(255),
    meta_description TEXT,
    canonical_url VARCHAR(500),
    og_image VARCHAR(255),
    UNIQUE KEY unique_page_language (page_key, language_code)
) ENGINE=InnoDB;
