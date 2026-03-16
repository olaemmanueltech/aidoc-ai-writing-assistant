<?php
// Error reporting
error_reporting(E_ALL);

// DB Params
define('DB_HOST', 'YOUR_DATABASE_HOST');
define('DB_USER', 'YOUR_DATABASE_USER');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
define('DB_NAME', 'YOUR_DATABASE_NAME');

// System Root
define('SYSTEMROOT', dirname(dirname(dirname(__FILE__))));
// App Root
define('APPROOT', dirname(dirname(__FILE__)));
// URL Root
define('URLROOT', 'YOUR_URLROOT');

// Defined folders
//Default images public folder
    define('DEFAULT_IMAGES_FOLDER', '/public/template/assets/images/');
//Uploads folder
    define('UPLOADS_FOLDER', '/uploads/');
// Company folder
    define('COMPANY_FOLDER', '/uploads/company/');
// Database folder
    define('DATABASE_FOLDER', '/uploads/database/');
// Profiles folder
    define('PROFILES_FOLDER', '/uploads/profiles/');
// Logs folder
    define('LOGS_FOLDER', '/uploads/logs/');
// Media folder
	define('MEDIA_FOLDER', '/uploads/media/');
// Blog folder
	define('BLOG_FOLDER', '/uploads/blog/');
// Images folder
	define('IMAGES_FOLDER', '/uploads/images/');
// Updates folder
    define('UPDATES_FOLDER', '/uploads/updates/');