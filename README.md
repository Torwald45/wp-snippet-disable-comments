# WP Snippet: Disable Comments

Completely removes comments functionality from WordPress - both frontend and backend. Blocks access to comment management pages and removes all comment-related UI elements.

## Features

- Removes "Comments" menu item from WordPress admin sidebar
- Blocks direct URL access to edit-comments.php
- Returns 403 Access Denied error for unauthorized access attempts
- Disables comment support for all post types (posts, pages, custom post types)
- Closes comments and pingbacks on the frontend
- Hides all existing comments from display
- Removes comments metabox from dashboard
- Removes comments link from admin bar
- Lightweight - 7 hooked functions with unique prefixes
- Unique prefixes (torwald45_disable_comments_) for all function names to prevent conflicts

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Installation

### Method 1: functions.php

1. Open your theme's `functions.php` file
2. Copy the entire content from `disable-comments.php`
3. Paste at the end of your `functions.php`
4. Save the file

### Method 2: Code Snippets Plugin

1. Install and activate the [Code Snippets](https://wordpress.org/plugins/code-snippets/) plugin
2. Go to Snippets → Add New
3. Copy content from `disable-comments.php` **WITHOUT the opening `<?php` tag**
4. Paste into the Code field
5. Activate the snippet

## Usage

Once installed and activated:

1. The "Comments" menu item will be removed from WordPress admin sidebar
2. Direct access attempts to comment management URLs will be blocked with 403 error
3. All comments will be hidden on the frontend
4. Comment forms will not appear on any posts or pages
5. Comments metabox will be removed from dashboard
6. Comments link will be removed from admin bar

## Use Cases

WordPress enables all features by default, which clutters the admin interface unnecessarily. This snippet helps clean up the backend when you don't need the Comments feature:

- **Landing pages** - Single page sites don't need comments
- **Portfolio sites** - Showcase work without comment discussions
- **Business websites** - Professional sites without blog comments
- **Client projects** - Cleaner admin interface, less confusion
- **E-commerce sites** - Product reviews handled by WooCommerce, not WordPress comments
- **Documentation sites** - Static content without user feedback
- **Brochure websites** - Information-only sites

**Philosophy:** Disable everything you don't use. Enable only what you need. If you decide to add comments later, simply deactivate this snippet.

## Technical Details

### Hooks Used
- `admin_init` - blocks URL access, removes metabox, disables post type support
- `admin_menu` (priority 999) - removes Comments menu item
- `init` - removes admin bar comments link
- `comments_open` (priority 20) - closes comments on frontend
- `pings_open` (priority 20) - closes pingbacks on frontend
- `comments_array` - hides existing comments

### Blocked Pages
- `edit-comments.php` (comments management)

### Security
- Returns HTTP 403 status code for blocked access
- All functions use unique `torwald45_disable_comments_` prefix
- Does not delete existing comments from database (only hides them)

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

## License

GPL v2 or later

## Author

[Torwald45](https://github.com/Torwald45)
