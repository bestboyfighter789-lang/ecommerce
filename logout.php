<?php
include("config.php");

if(isset($_POST['logout'])) {
    if($_POST['csrf_token'] !== $_SESSION['csrf_token']) die('Invalid token');
    $_SESSION = [];
    session_destroy();
    header("location: login.php");
    exit();
}
