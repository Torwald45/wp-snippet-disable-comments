# WP Snippet: Disable Comments (Woo Compatible)

Completely removes comments functionality from WP - both frontend and backend. Blocks access to comment management pages and removes all comment-related UI elements. Woo product reviews remain functional.

## Features

- Blocks direct URL access to comments management page (edit-comments.php)
- Removes comments metabox from WP dashboard
- Disables comments and trackbacks support for all post types (except Woo products)
- Closes comments on frontend for all content (except Woo products)
- Hides existing comments from display (except Woo product reviews)
- Removes Comments menu item from admin sidebar
- Removes comments icon from admin bar
- Woo compatible - product reviews and ratings remain fully functional
- Unique prefixes (torwald45_discom_) for all function names to prevent conflicts

## Requirements

- WP 5.0 or higher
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

## Woo Compatibility

This snippet is fully compatible with Woo. Product reviews and ratings will continue to work normally while all other comments functionality is disabled.

If you had this snippet active before version 1.1.0 and product reviews stopped working, you may need to re-enable comments for your products:
```sql
UPDATE wp_posts SET comment_status='open' WHERE post_type='product';
```

## Limitations

- **No automatic cleanup on deactivation**: Code Snippets plugin does not support `register_deactivation_hook()`. This means when you deactivate the snippet, `comment_status` in database remains unchanged. To restore comments, you need to manually update the database or convert this snippet to a full WP plugin.

## Technical Details

### Functions
- `torwald45_discom_block_access()` - Blocks access to edit-comments.php
- `torwald45_discom_remove_dashboard_metabox()` - Removes dashboard widget
- `torwald45_discom_remove_post_type_support()` - Disables comment support (skips products)
- `torwald45_discom_close_frontend()` - Closes comments on frontend (skips products)
- `torwald45_discom_hide_existing()` - Hides existing comments (skips products)
- `torwald45_discom_remove_menu()` - Removes admin menu item
- `torwald45_discom_remove_admin_bar()` - Removes admin bar icon

### Hooks Used
- `admin_init` - Block access and remove support
- `admin_menu` - Remove menu item
- `init` - Remove admin bar icon
- `comments_open` - Filter to close comments
- `pings_open` - Filter to close pings
- `comments_array` - Filter to hide existing comments

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

## License

GPL v2 or later

## Author

[Torwald45](https://github.com/Torwald45)
