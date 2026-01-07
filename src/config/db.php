<?php
/**
 * Database Connection Configuration
 */

$host = 'localhost';
$db   = 'gestion_logistique';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Check if PDO extension is loaded
if (!class_exists('\\PDO')) {
    die("Error: The PDO extension is not enabled in your PHP configuration. Please enable 'extension=pdo_mysql' in your php.ini and restart Apache.");
}

// Using numeric values for constants if the constants are somehow not resolved
$options = [
    3  => 2, // \PDO::ATTR_ERR_MODE => \PDO::ERR_MODE_EXCEPTION
    19 => 2, // \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
    20 => false, // \PDO::ATTR_EMULATE_PREPARES => false
];

try {
     $pdo = new \PDO($dsn, $user, $pass, $options);
} catch (\Exception $e) {
     $pdo = null;
     // The error might be because the database doesn't exist yet
}
?>
