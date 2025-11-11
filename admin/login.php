<?php
require_once "../config/db.php";
    function auth($conn, $email, $pass) {
        $sql = "SELECT * FROM `users` WHERE `email`='$email' AND `pass`='".md5($pass)."'";
        $result = mysqli_query($conn, $sql);
        return mysqli_num_rows($result) ? mysqli_fetch_array($result)['name'] : false;
    }
    if (count($_POST)) { 
        $email = $_POST['email']; 
        $pass = $_POST['pass']; 
        if (!$email || !$pass) $message = 'Please fill user and pass fields'; 
        elseif ($name = auth($conn, $email, $pass)){ 
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['email'] = $email; 
            $_SESSION['user'] = $name; 
            header("Location: admin.php"); 
            die(); 
            } else $message = 'Please type correct email and password'; 
        } else $message = '';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<header class="bg-white shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <div class="ms-auto d-flex align-items-center">
            </div>
        </div>
    </nav>
</header>

<main class="d-flex justify-content-center align-items-center mt-5">
    <div class="card shadow-sm p-4" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-4">
            <h1 class="fw-bold mb-2"></h1>
            <h2 class="mb-0">Login Admin Panel</h2>
        </div>

        <form method="post">
            <div class="mb-3">
                <label for="email" class="form-label small mb-1"></label>
                <input type="email" name="email" id="email" placeholder="email@mail.com" class="form-control">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label small mb-1"></label>
                <input type="password" name="pass" id="password" placeholder="*****" class="form-control">
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary fw-semibold">
                    Sign In
                </button>
            </div>
        </form>
    </div>
</main>

<h1 class="text-center fw-bold fs-5 mt-4"><?= $message ?></h1>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
