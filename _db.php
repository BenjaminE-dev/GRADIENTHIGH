<?php

@session_start();

$localhost = array('127.0.0.1', '::1');

if (in_array($_SERVER['REMOTE_ADDR'], $localhost)) {
    $conn = new mysqli("localhost", "root", "", "school-db");
} else {
    $conn = new mysqli("host", "user", "password", "database"); // Update with real credentials for production
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

    function clean($value) {
        global $conn;
        $value = trim($value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        $value = strip_tags($value);
        $value = $conn->real_escape_string($value);
        return $value;
    
}
