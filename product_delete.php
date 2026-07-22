<?php
include('config.php');

if(!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();
}

if(isset($_POST['submit'])) {
    if($_POST['csrf_token'] !== $_SESSION['csrf_token']) die('Invalid token');
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $_POST['id']);
    $stmt->execute();
    header("location:product.php");
    exit();
}
