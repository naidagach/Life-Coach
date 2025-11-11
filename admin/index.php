<?php

    if (session_status() === PHP_SESSION_NONE) session_start();

    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        session_unset();
        session_destroy();
        header("Location: login.php");
        die();
    }
    
    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        die();
    }
    
    $email = $_SESSION['email'];
?>