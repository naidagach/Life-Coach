<?php
    require_once "config/db.php";

    $page = isset($_GET['page']) ? $_GET['page'] : '1';

    $theme = isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark']) ? $_GET['theme'] :
                (isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light');
    
    setcookie('theme', $theme, time() + (86400 * 30), "/");


    include "components/header.php";

    if ($page == '1' || $page == null) {
        include "components/main.php";
    } elseif ($page == 'blog-single') {
        include "pages/blog-single.php";
    } else {
        $page = (int)$page;
        $sql = "SELECT `name` FROM `menu` WHERE `id` = $page AND `status`=2";
        $result = mysqli_query($conn, $sql);

        if ($menu = mysqli_fetch_assoc($result)) {
            $pageFile = 'pages/' . strtolower($menu['name']) . '.php';
            if (file_exists($pageFile)) {
                include $pageFile;
            } else include "components/error.php";
        } else include "components/error.php";
    }

    include "components/footer.php";
?>