<?php

$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("MySQL Error: " . $conn->connect_error);
}

echo "MySQL connection is working!";
?>