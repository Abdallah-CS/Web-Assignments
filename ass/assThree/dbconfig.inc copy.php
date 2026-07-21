<?php

define('HOST', 'localhost');
define('DBNAME', 'web1231366_souvenirstore1');
define('USERNAME', 'web1231366_dbuser');
define('PASSWORD', 'Abood1254-8');

try {
    
    $connString = "mysql:host=localhost;port=3307;dbname=" . DBNAME . ";charset=utf8mb4";
    $pdo = new PDO($connString, USERNAME, PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("<p>Connection failed: " . $e->getMessage() . "</p>");
}
?>