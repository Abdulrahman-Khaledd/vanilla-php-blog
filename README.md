# PHP Blog

A simple, lightweight blog application built with vanilla PHP and Bootstrap.

## Overview

This is a basic blog platform featuring a public-facing blog with articles and comments, plus an admin dashboard for content management. It's designed as an educational project or starting point for learning PHP web development.

## Features

### Public Site
- **Homepage** - Displays published blog posts with excerpts and featured images
- **Post View** - Full article display with view counter
- **Comments** - Visitors can submit comments (moderated by admin)

### Admin Panel
- **Dashboard** - Overview page (basic layout)
- **Posts Management** - Create, edit, and delete blog posts
- **Categories** - Organize posts by category
- **Comments Moderation** - Approve or reject visitor comments

## Project Structure

```
├── index.php                 # Public homepage
├── post.php                  # Individual post display
├── config/
│   ├── database.php         # Database connection configuration
│   └── schema.sql           # Database schema
├── admin/
│   ├── index.php            # Dashboard
│   ├── addpost.php          # Add new post form
│   ├── editpost.php         # Edit existing post
│   ├── posts.php            # Posts list/management
│   ├── categories.php       # Category management
│   ├── comments.php         # Comment moderation
│   └── includes/
│       ├── header.php       # Admin header
│       ├── sidebar.php      # Admin sidebar navigation
│       └── footer.php       # Admin footer
└── uploads/                 # User-uploaded images
```

## Database

The application uses MySQL with three main tables:

- **posts** - Blog articles with title, content, status (draft/published), views count
- **categories** - Post categories for organization
- **comments** - User comments (with pending/approved/rejected status)

## Requirements

- PHP 7.0+
- MySQL 5.7+
- Bootstrap 5.3 (CDN)

## Installation

1. **Clone/Download** the project files

2. **Create Database**
   ```bash
   mysql -u root < config/schema.sql
   ```

3. **Configure Database Connection**
   - Edit `config/database.php`
   - Set your MySQL credentials:
     ```php
     $host = "127.0.0.1";
     $db_name = "phpblog";
     $username = "root";
     $password = "";
     ```

4. **Create Uploads Directory**
   ```bash
   mkdir uploads
   chmod 755 uploads
   ```

5. **Run Development Server**
   ```bash
   php -S localhost:8000
   ```
   Then visit `http://localhost:8000`

## Admin Access
Admin panel does not require authentication in this version.
Accessible at:

`http://localhost:8000/admin/`

## Known Limitations

⚠️ **This is a learning project. Production use is not recommended without proper security hardening.**

## Getting Started for Developers

1. Familiarize yourself with the database schema in `config/schema.sql`
2. Add some test posts and categories through the admin panel
3. View posts on the public homepage
4. Moderate comments in the admin panel
5. Extend functionality as needed

## License

No license specified. Check with project owner for usage rights.

## Author

@Abdulrahman-Khaledd - PHP Blog

---

**Note**: This is a basic, learning-focused implementation. For a production blog platform, consider using established solutions like WordPress or other modern frameworks.
