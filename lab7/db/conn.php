<?php
// Turn on errors so we can see connection problems
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'client';   // your database name in phpMyAdmin

// Create connection (procedural style)
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
