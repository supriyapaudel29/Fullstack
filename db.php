<?php
$servername = "localhost";
$username = "root";      // XAMPP default
$password = "";          // XAMPP default
$database = "school_db"; // ✅ confirmed

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
