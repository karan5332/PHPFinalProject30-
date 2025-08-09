<?php
// Database connection configuration
$host = '172.31.22.43';
$db = 'Karandeep200626250';
$user = 'Karandeep200626250';
$pass = 'KkSDqWCzNj';

try {
    // Create a new PDO instance and connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    // Set PDO to throw exceptions when an error occurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Connection successful (uncomment for debugging)
    // echo "Database connection established successfully";
} catch (PDOException $e) {
    // Stop script execution and display error if connection fails
    die("Database connection failed: " . $e->getMessage());
}
?>
