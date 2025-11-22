<?php
// Database connection
$host = 'beljwalmlyjfgyydnmor-mysql.services.clever-cloud.com';
$db = 'beljwalmlyjfgyydnmor';
$user = 'uyhpmfhdb1k5fhi1';
$pass = '3BkLKblCw7jkCrYBk3ty';
$port = '3306';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>