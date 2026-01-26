# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [1.1.0] - 2026-01-26

### Changed
- WooCommerce product reviews now remain functional (products excluded from comment blocking)
- Shortened function prefix from `disable_comments` to `discom` for cleaner code
- Functions `close_frontend` and `hide_existing` now accept `$post_id` parameter for post type checking

### Fixed
- Fixed issue where WooCommerce product reviews/ratings were blocked along with regular comments

## [1.0.0] - 2025-10-30

### Added
- Block direct URL access to comments management page (edit-comments.php)
- Remove comments metabox from WordPress dashboard
- Disable comments and trackbacks support for all post types
- Close comments on frontend for all content
- Hide existing comments from display
- Remove Comments menu item from admin sidebar
- Remove comments icon from admin bar
- Unique prefixes (torwald45_) for all function names to prevent conflicts
