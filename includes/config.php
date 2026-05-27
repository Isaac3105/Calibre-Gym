<?php
// absolute filesystem path to the root of the project
define('BASE_DIR', realpath(__DIR__ . '/..'));

// base URL of the project for generating links and image tags
define('BASE_URL', '/'); 

// filesystem paths for storing uploaded files
define('UPLOAD_DIR', BASE_DIR . '/images/');
define('USER_PHOTOS_DIR', UPLOAD_DIR . 'users/');
define('EQUIPMENT_PHOTOS_DIR', UPLOAD_DIR . 'equipment/');

// web paths for retrieving images
define('USER_PHOTOS_WEB_DIR', BASE_URL . 'images/users/');
define('EQUIPMENT_PHOTOS_WEB_DIR', BASE_URL . 'images/equipment/');
define('GROUP_LESSONS_PHOTOS_WEB_DIR', BASE_URL . 'images/group_lessons/');

?>
