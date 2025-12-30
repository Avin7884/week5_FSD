<?php
// config.php
session_start();

// Define base URL
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));
define('ROOT_PATH', dirname(__FILE__));

// File paths
define('STUDENTS_FILE', ROOT_PATH . '/students.txt');
define('UPLOAD_DIR', ROOT_PATH . '/uploads/');

// Create uploads directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Create students.txt if it doesn't exist
if (!file_exists(STUDENTS_FILE)) {
    file_put_contents(STUDENTS_FILE, '');
}
?>