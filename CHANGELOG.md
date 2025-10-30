# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [1.0.0] - 2025-10-30

### Added
- Remove Comments menu item from WordPress admin sidebar
- Block direct URL access to comment management page (edit-comments.php)
- Return 403 Access Denied error for unauthorized access attempts
- Disable comment and trackback support for all post types
- Close comments and pingbacks on the frontend
- Hide all existing comments from display
- Remove comments metabox from dashboard
- Remove comments link from admin bar
- Unique prefixes (torwald45_disable_comments_) for all function names and hooks to prevent conflicts
- Comprehensive documentation with installation methods and use cases
