<?php
// Database connection using environment variables

// Note: In a real production environment, use a library like vlucas/phpdotenv
// For this boilerplate, we use getenv() assuming variables are set in the environment or server config.

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'igcms_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
