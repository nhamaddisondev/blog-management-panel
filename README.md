# NhaCMS - Blog Content Management System

A modern, lightweight CMS admin panel built with PHP, MySQL, Tailwind CSS, and Flowbite. Clean dark-themed interface for managing blog content efficiently.

![NhaCMS Dashboard](https://via.placeholder.com/800x400/1e293b/ffffff?text=NhaCMS+Admin+Panel)

## ✨ Features

### Admin Panel
- 🎨 **Dashboard** - Overview statistics (posts, categories, comments, users)
- 📝 **Post Management** - Create, edit, delete posts with image uploads
- 🏷️ **Category Management** - Organize content with categories
- 👥 **User Management** - View and manage CMS users
- 🖼️ **Image Upload** - Upload and manage post featured images
- 🔐 **Secure Login** - Session-based authentication system
- 🎯 **Live Slug Preview** - Auto-generate SEO-friendly URLs
- ⚡ **Auto-dismiss Notifications** - Success/error messages fade after 2 seconds

## 🛠️ Tech Stack

- **Backend**: PHP 8.x
- **Database**: MySQL 8.x / MariaDB
- **Frontend**: 
  - [Tailwind CSS 4](https://tailwindcss.com/) - Utility-first CSS
  - [Flowbite 4](https://flowbite.com/) - UI components
  - [jQuery 3.7.1](https://jquery.com/) - DOM manipulation
- **Server**: Apache (XAMPP)

## 📋 Requirements

- PHP >= 7.4
- MySQL >= 5.7 or MariaDB >= 10.2
- Apache web server
- Modern web browser

## 🚀 Installation

### 1. Download/Clone Project

Extract to `c:\xampp\htdocs\Blog-CMS`

### 2. Database Setup

Open phpMyAdmin: `http://localhost/phpmyadmin`

```sql
CREATE DATABASE cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cms;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Posts table
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    category_id INT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Comments table
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- Default admin (password: admin123)
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample categories
INSERT INTO categories (name, slug) VALUES 
('Technology', 'technology'),
('Lifestyle', 'lifestyle'),
('Travel', 'travel'),
('Food', 'food');
```

### 3. Configure Database

Edit `includes/connection.php`:

```php
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'cms';
```

### 4. Create Upload Folder

Create folder: `assets/uploads/`

### 5. Login to Admin Panel

**URL**: `http://localhost/Blog-CMS/users/login.php`

**Credentials:**
- Username: `admin`
- Password: `admin123`

## 📁 Project Structure

```
Blog-CMS/
├── admin/
│   ├── categories/
│   │   ├── add.php        # Add new category
│   │   ├── edit.php       # Edit category
│   │   ├── delete.php     # Delete category
│   │   └── list.php       # List all categories
│   ├── posts/
│   │   ├── add.php        # Create new post
│   │   ├── edit.php       # Edit post
│   │   ├── delete.php     # Delete post
│   │   └── list.php       # List all posts
│   ├── users/
│   │   └── list.php       # View all users
│   ├── dashboard.php      # Main dashboard
│   └── index.php          # Redirect handler
├── assets/
│   └── uploads/           # Post images
├── includes/
│   └── connection.php     # Database config
├── users/
│   ├── checkuser.php      # Login verification
│   ├── login.php          # Login page
│   ├── logout.php         # Logout handler
│   └── signup.php         # User registration
└── README.md
```

## 🎯 Quick Start Guide

### Creating a Post

1. Login → **Dashboard**
2. Click **"+ Add New Post"**
3. Fill form:
   - Title (slug auto-generates)
   - Select Category
   - Write Content
   - Upload Image (optional)
4. Click **"Add Post"**

### Managing Categories

1. **Dashboard** → **"Categories"**
2. Click **"+ Add Category"**
3. Enter name (slug auto-generates)
4. Click **"Add Category"**

### Viewing Users

**Dashboard** → **"Manage users"** → View list of all users

## 🔒 Security

- ✅ Password hashing (`password_hash`)
- ✅ SQL injection prevention (prepared statements)
- ✅ Session authentication
- ✅ XSS protection (`htmlspecialchars`)
- ✅ File upload validation

## 🐛 Troubleshooting

### Can't Login
- Check `checkuser.php` sets `$_SESSION['userid']`
- Verify password hash in database
- Clear browser cache/cookies

### Images Not Uploading
- Check `assets/uploads/` exists
- Verify `image` column in `posts` table exists

### 404 Errors
- Ensure files exist in correct folders
- Check XAMPP Apache is running

## 📝 Admin Panel Features

| Page | Features |
|------|----------|
| **Dashboard** | Stats cards, quick links, navigation |
| **Posts List** | Paginated table, edit/delete buttons, image thumbnails |
| **Add Post** | Form with title, slug preview, category dropdown, image upload |
| **Edit Post** | Pre-filled form, update image, change category |
| **Categories** | CRUD operations, slug auto-generation, delete protection |
| **Users** | View all users, role badges (admin/editor) |

## 🎨 UI Features

- 🌑 Dark gradient theme (slate-900 → slate-800)
- 🔔 Auto-dismiss notifications (2 seconds)
- 📱 Fully responsive
- 🎯 Hover effects on cards/buttons
- ✨ Smooth transitions
- 🖼️ Image thumbnails in tables
- 🏷️ Color-coded role badges

## 📝 To-Do

- [ ] Add WYSIWYG editor (TinyMCE)
- [ ] User edit/delete functionality
- [ ] Post search/filter in admin
- [ ] Bulk actions (delete multiple posts)
- [ ] Activity logs
- [ ] Password reset via email

## 👨‍💻 Author

**NhaNha**
- GitHub: [@NhaNha](https://github.com/NhaNha)

## 🙏 Credits

- [Tailwind CSS](https://tailwindcss.com/)
- [Flowbite](https://flowbite.com/)
- [jQuery](https://jquery.com/)
- [XAMPP](https://www.apachefriends.org/)

---

**Built with ❤️ by NhaNha**