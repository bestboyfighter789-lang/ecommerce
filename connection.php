<?php 
    $conn = new mysqli('localhost', 'root', '', 'ecommerce');

    if($conn->connect_error) {
        die("Connection Error: ". $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
?>