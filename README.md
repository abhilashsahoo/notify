# Notify – Notification Bar

[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-21759B?style=flat-square&logo=wordpress)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPL%20v2-blue?style=flat-square)](LICENSE)

A customizable notification bar plugin for WordPress. Display dismissible notification bars at the top or bottom of your site with custom message, background, and text colors.

## Features

- **Multiple notifications** – Create and manage several notification bars
- **Top or bottom** – Choose display position (top / bottom)
- **Custom colors** – Background and text color picker in the admin
- **Enable / disable** – Turn notifications on or off without deleting them
- **Dismissible** – Visitors can dismiss a bar; choice is remembered via cookie (per notification, 30 days)
- **Translation-ready** – Uses WordPress text domain `notify-notification-bar`

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Installation

1. Download or clone this repository into your WordPress `wp-content/plugins/` directory:
   ```bash
   cd wp-content/plugins
   git clone https://github.com/YOUR_USERNAME/notify.git
   ```
2. In **WordPress Admin → Plugins**, find **Notify - Notification Bar** and click **Activate**.

## Usage

1. Go to **Notify Settings** in the WordPress admin menu.
2. Click **New Notification** and fill in:
   - **Notification Message** – Text shown in the bar
   - **Display Position** – Top or Bottom
   - **Background Color** – Bar background (color picker)
   - **Text Color** – Bar text (color picker)
3. Click **Add Notification**.
4. Use **Enable** / **Disable** or **Delete** in the list to manage existing notifications.

Only **enabled** notifications are shown on the front end. Each bar can be dismissed by the visitor; that state is stored in a cookie for 30 days.

## Project structure

```
notify/
├── notify.php              # Main plugin file
├── README.md
├── includes/
│   └── admin-settings.php
└── assets/
    ├── css/
    │   ├── notify-admin.css
    │   └── notify-style.css
    └── js/
        ├── notify-admin.js   # Admin color picker & UI
        └── notify-cookie.js  # Frontend dismiss & cookie logic
```

## License

GPL v2 or later. See [LICENSE](LICENSE) for details. This license is compatible with WordPress.

## Author

**Abhilash Sahoo**

---

If you use this plugin and want to contribute, feel free to open issues or pull requests on GitHub.
