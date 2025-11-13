<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Connect to the database
require_once __DIR__ . '/db/conn.php';   // uses the $conn from conn.php

// 2. Get form data
$email      = $_POST['email']      ?? '';
$address    = $_POST['address']    ?? '';
$city       = $_POST['city']       ?? '';
$province   = $_POST['province']   ?? '';
$postalcode = $_POST['postalcode'] ?? '';

// 3. Validate
if ($email === '' || $address === '' || $city === '' || $province === '' || $postalcode === '') {
    echo "Error: All fields are required.<br><br>";
    echo '<a href="index.php">Go Back</a>';
    exit;
}

// 4. Escape data
$email      = mysqli_real_escape_string($conn, $email);
$address    = mysqli_real_escape_string($conn, $address);
$city       = mysqli_real_escape_string($conn, $city);
$province   = mysqli_real_escape_string($conn, $province);
$postalcode = mysqli_real_escape_string($conn, $postalcode);

// 5. Insert into the database
$sql = "INSERT INTO client_info (email, address, city, province, postalcode)
        VALUES ('$email', '$address', '$city', '$province', '$postalcode')";

if (mysqli_query($conn, $sql)) {
    echo "<h2>Record inserted successfully!</h2>";
    echo '<a href="index.php">Insert Another</a> | ';
    echo '<a href="view.php">View Records</a>';
} else {
    echo "<h3>Database error: " . mysqli_error($conn) . "</h3>";
}

mysqli_close($conn);
