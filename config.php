<?php
$host = "localhost";
$user = "appuser";
$password = "StrongPassword123!";        
$database = "student_security_db";

$conn = mysqli_connect("127.0.0.1:3307", "root", "", "student_security_db");
if (!$conn) {
    die("Database connection failed.");
}
?>