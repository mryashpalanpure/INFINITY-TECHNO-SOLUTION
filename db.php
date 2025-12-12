<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$servername = "localhost";
$username = "ndjdjd";
$password = "12345"; 
$dbname = "inquiry_db"; 

$db_connection_error = null;
$conn = null;

try {
    // MySQLi connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        $db_connection_error = "Connection failed: " . $conn->connect_error;
    }
} catch (Exception $e) {
    $db_connection_error = "Connection Exception: " . $e->getMessage();
}

?>