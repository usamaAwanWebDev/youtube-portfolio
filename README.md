```text
youtube-portfolio/
│
├── index.php
├── README.md
├── .gitignore
│
├── assets/
│   ├── bootstrap-5.3.8-dist/
│   │   ├── css/
│   │   │   ├── bootstrap.min.css
│   │   │   └── bootstrap.min.css.map
│   │   └── js/
│   │       ├── bootstrap.bundle.min.js
│   │       └── bootstrap.bundle.min.js.map
│   │
│   ├── Css/
│   │   └── sites.css
│   │
│   └── Images/
│       ├── youtube-icon.png        (red YouTube play button)
│       ├── shorts.png              (Shorts logo)
│       ├── bell.png                (notification bell - if used as img)
│       └── user.png                (optional profile icon)
│
└── Pages/
    ├── navbar.php
    ├── sidebar.php
    ├── pages.css
    ├── courses.php
    ├── create.php
    ├── download.php
    ├── gaming.php
    ├── history.php
    ├── likedVideos.php
    ├── Login.php
    ├── news.php
    ├── playlists.php
```
# YouTube Portfolio

A front-end clone of YouTube built with **PHP**, **Bootstrap 5.3.8**, and **Font Awesome 7**.

## ✨ Features

- Home feed with video cards
- Sidebar navigation (Home, Shorts, Subscriptions, History, Playlists, Watch Later, Liked Videos, Downloads, Courses, Gaming, News)
- Search bar with microphone button
- User login & account creation pages
- Watch history, liked videos, downloads, courses, gaming, news pages
- Responsive layout via Bootstrap grid

## 🛠️ Tech Stack

- PHP (server-side includes for navbar/sidebar)
- Bootstrap 5.3.8 (local files)
- Font Awesome 7.0.1 (CDN)
- Plain CSS (`sites.css` + `pages.css`)

## 🚀 Run Locally

You need a PHP server. Options:

### Using XAMPP / WAMP
1. Copy the folder into `htdocs/` (XAMPP) or `www/` (WAMP)
2. Start Apache
3. Visit: `http://localhost/youtube-portfolio/`

### Using PHP built-in server
```bash
cd youtube-portfolio
php -S localhost:8000
    ├── shorts.php
    ├── subscription.php
    └── Watchlater.php
