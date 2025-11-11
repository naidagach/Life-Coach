<?php

require_once "../config/db.php";



// ===== CRUD for MENU =====



if (isset($_POST['add_menu'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $status = (int) $_POST['status'];
  $order = (int) $_POST['order'];
  mysqli_query($conn, "INSERT INTO menu (`name`,`status`,`order`) VALUES('$name',$status,$order)");
}

if (isset($_POST['update_menu'])) {
  $id = (int) $_POST['id'];
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $status = (int) $_POST['status'];
  $order = (int) $_POST['order'];
  mysqli_query($conn, "UPDATE menu SET `name`='$name',`status`=$status,`order`=$order WHERE id=$id");
}

if (isset($_GET['delete_menu'])) {
  $id = (int) $_GET['delete_menu'];
  mysqli_query($conn, "DELETE FROM menu WHERE id=$id");
}

$menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY `order` ASC");

if (isset($_POST['add_situations'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, $_POST['title']) : '';
    $image = mysqli_real_escape_string($conn, $_POST['icon']);
}




// ===== CRUD for SITUATIONS =====




if (isset($_POST['add_situations'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon']);
    mysqli_query($conn, "INSERT INTO situations (`name`, `text`, `icon`) VALUES ('$name', '$text', '$icon')");
}

if (isset($_POST['update_situations'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon']);
    mysqli_query($conn, "UPDATE situations SET `name`='$name', `text`='$text', `icon`='$icon' WHERE id=$id");
}

if (isset($_GET['delete_situations'])) {
    $id = (int) $_GET['delete_situations'];
    mysqli_query($conn, "DELETE FROM situations WHERE id=$id");
}

$situations = mysqli_query($conn, "SELECT * FROM situations ORDER BY id ASC");




// ===== CRUD for COUNTER =====




if (isset($_POST['add_counter'])) {
    $count = isset($_POST['count']) ? (int) $_POST['count'] : 0;
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, $_POST['title']) : '';
    mysqli_query($conn, "INSERT INTO counter (`count`, `title`) VALUES ($count, '$title')");
  }
  
  if (isset($_POST['update_counter'])) {
    $id = (int) $_POST['id'];
    $count = isset($_POST['count']) ? (int) $_POST['count'] : 0;
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, $_POST['title']) : '';
    mysqli_query($conn, "UPDATE counter SET `count`=$count, `title`='$title' WHERE id=$id");
  }
  
  if (isset($_GET['delete_counter'])) {
    $id = (int) $_GET['delete_counter'];
    mysqli_query($conn, "DELETE FROM counter WHERE id=$id");
  }
  
  $result = mysqli_query($conn, "SELECT * FROM counter ORDER BY id ASC");




// ===== CRUD for SLİDER =====




if (isset($_POST['add_slider'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $image_id = 'NULL';

    if (!empty($_FILES['image_file']['name'])) {
        $fileName = time() . "_" . $_FILES['image_file']['name'];
        $target = "../images/" . $fileName;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
            mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
            $image_id = mysqli_insert_id($conn);
        }
    }

    mysqli_query($conn, "INSERT INTO slider (`name`, `title`, `image`) VALUES ('$name', '$title', $image_id)");
}

  
  if (isset($_POST['update_slider'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $image = (int) $_POST['image'];
    mysqli_query($conn, "UPDATE slider SET `name`='$name', `title`='$title', `image`=$image WHERE id=$id");
  }
  
  if (isset($_GET['delete_slider'])) {
    $id = (int) $_GET['delete_slider'];
    mysqli_query($conn, "DELETE FROM slider WHERE id=$id");
  }

  $sliders = mysqli_query($conn, "SELECT s.*, i.path, i.descr FROM slider s LEFT JOIN images i ON s.image = i.id ORDER BY s.id ASC");
  $images = mysqli_query($conn, "SELECT * FROM images ORDER BY id ASC");




  // ===== CRUD для NEWS =====




  if (isset($_POST['add_news'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $image_id = 'NULL';
    $date = date('Y-m-d H:i:s');

    if (!empty($_FILES['image_file']['name'])) {
        $fileName = time() . "_" . $_FILES['image_file']['name'];
        $target = "../images/" . $fileName;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
            mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
            $image_id = mysqli_insert_id($conn);
        }
    } else {
        die("Ошибка: выберите изображение");
    }

    mysqli_query($conn, "INSERT INTO news (`title`, `author`, `image`, `date`) VALUES ('$title', '$author', $image_id, '$date')");
}

if (isset($_POST['update_news'])) {
    $id = (int) $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $image = (int) $_POST['image'];

    mysqli_query($conn, "UPDATE news SET `title`='$title', `author`='$author', `image`=$image WHERE id=$id");
}


if (isset($_GET['delete_news'])) {
    $id = (int) $_GET['delete_news'];
    mysqli_query($conn, "DELETE FROM news WHERE id=$id");
}


$news = mysqli_query($conn, "SELECT n.*, i.path, i.descr FROM news n LEFT JOIN images i ON n.image=i.id ORDER BY n.id DESC");
$images = mysqli_query($conn, "SELECT * FROM images ORDER BY id DESC");





  // ===== CRUD для BLOG =====





if (isset($_POST['add'])) {
    $title_1 = mysqli_real_escape_string($conn, $_POST['title_1']);
    $title_2 = mysqli_real_escape_string($conn, $_POST['title_2']);
    $text_1  = mysqli_real_escape_string($conn, $_POST['text_1']);
    $text_2  = mysqli_real_escape_string($conn, $_POST['text_2']);

    $img1_id = null;
    if (!empty($_FILES['image_1']['name'])) {
        $fileName = time() . "_" . $_FILES['image_1']['name'];
        move_uploaded_file($_FILES['image_1']['tmp_name'], "../images/" . $fileName);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img1_id = mysqli_insert_id($conn);
    }

    $img2_id = null;
    if (!empty($_FILES['image_2']['name'])) {
        $fileName = time() . "_" . $_FILES['image_2']['name'];
        move_uploaded_file($_FILES['image_2']['tmp_name'], "../images/" . $fileName);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img2_id = mysqli_insert_id($conn);
    }

    $img1_val = $img1_id ? $img1_id : 'NULL';
    $img2_val = $img2_id ? $img2_id : 'NULL';

    mysqli_query($conn, "INSERT INTO blog_single (title_1, title_2, text_1, text_2, image_1, image_2) 
                         VALUES ('$title_1','$title_2','$text_1','$text_2',$img1_val,$img2_val)");
}


if (isset($_POST['update_blog'])) {
    $id = (int) $_POST['id'];
    $title_1 = mysqli_real_escape_string($conn, $_POST['title_1']);
    $title_2 = mysqli_real_escape_string($conn, $_POST['title_2']);
    $text_1  = mysqli_real_escape_string($conn, $_POST['text_1']);
    $text_2  = mysqli_real_escape_string($conn, $_POST['text_2']);

    $blog = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM blog_single WHERE id=$id"));

    $img1_id = $blog['image_1'];
    if (!empty($_FILES['image_1']['name'])) {
        $fileName = time() . "_" . $_FILES['image_1']['name'];
        move_uploaded_file($_FILES['image_1']['tmp_name'], "../images/" . $fileName);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img1_id = mysqli_insert_id($conn);
    }

    $img2_id = $blog['image_2'];
    if (!empty($_FILES['image_2']['name'])) {
        $fileName = time() . "_" . $_FILES['image_2']['name'];
        move_uploaded_file($_FILES['image_2']['tmp_name'], "../images/" . $fileName);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img2_id = mysqli_insert_id($conn);
    }

    mysqli_query($conn, "UPDATE blog_single SET 
                        title_1='$title_1', title_2='$title_2', 
                        text_1='$text_1', text_2='$text_2', 
                        image_1=$img1_id, image_2=$img2_id
                        WHERE id=$id");
}




//  ==== CRUD for STORIES ====




$stories = mysqli_query($conn, "SELECT s.*, i.path FROM stories s LEFT JOIN images i ON s.image=i.id ORDER BY s.id ASC");


if (isset($_POST['add_story'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $img_id = null;

    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . $_FILES['image']['name'];
        $target = "../images/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img_id = mysqli_insert_id($conn);
    }

    $img_val = $img_id ? $img_id : 'NULL';
    mysqli_query($conn, "INSERT INTO stories (name, title, image) VALUES ('$name','$title',$img_val)");
}

if (isset($_POST['update_story'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $img_id = null;

    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . $_FILES['image']['name'];
        $target = "../images/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName', '')");
        $img_id = mysqli_insert_id($conn);
        mysqli_query($conn, "UPDATE stories SET image=$img_id WHERE id=$id");
    }

    mysqli_query($conn, "UPDATE stories SET name='$name', title='$title' WHERE id=$id");
}

if (isset($_GET['delete_story'])) {
    $id = (int) $_GET['delete_story'];
    mysqli_query($conn, "DELETE FROM stories WHERE id=$id");
}




// ==== CRUD for TEAM ====




$team = mysqli_query($conn, "SELECT s.*, i.path FROM staff s LEFT JOIN images i ON s.image=i.id ORDER BY s.id ASC");

if (isset($_POST['add_team'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $img_id = null;

    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . $_FILES['image']['name'];
        $target = "../images/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName','')");
        $img_id = mysqli_insert_id($conn);
    }

    $img_val = $img_id ? $img_id : 'NULL';
    mysqli_query($conn, "INSERT INTO staff (name, position, title, image) VALUES ('$name','$position','$title',$img_val)");
}

if (isset($_POST['update_team'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $img_id = null;

    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . $_FILES['image']['name'];
        $target = "../images/" . $fileName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        mysqli_query($conn, "INSERT INTO images (path, descr) VALUES ('$fileName','')");
        $img_id = mysqli_insert_id($conn);
        mysqli_query($conn, "UPDATE staff SET image=$img_id WHERE id=$id");
    }

    mysqli_query($conn, "UPDATE staff SET name='$name', position='$position', title='$title' WHERE id=$id");
}

if (isset($_GET['delete_team'])) {
    $id = (int) $_GET['delete_team'];
    mysqli_query($conn, "DELETE FROM staff WHERE id=$id");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel — LifeCoach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        display: flex;
        height: 100vh;
        overflow: hidden;
        font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
        width: 250px;
        background: #212529;
        color: #fff;
        display: flex;
        flex-direction: column;
        padding-top: 20px;
        }
        .sidebar h2 {
        text-align: center;
        margin-bottom: 1rem;
        }
        .sidebar a {
        color: #adb5bd;
        text-decoration: none;
        padding: 12px 20px;
        display: block;
        transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
        background: #0d6efd;
        color: white;
        }
        .content {
        flex: 1;
        overflow-y: auto;
        background: #f8f9fa;
        padding: 30px;
        }
        .table th {
        background: #0d6efd;
        color: white;
        }
    </style>
</head>
<body>


    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#" class="active" onclick="showSection('menu')">Menu</a>
        <a href="#" onclick="showSection('slider')">Slider</a>
        <a href="#" onclick="showSection('situations')">Situations</a>      
        <a href="#" onclick="showSection('counter')">Counter</a>
        <a href="#" onclick="showSection('news')">News</a>
        <a href="#" onclick="showSection('team')">Team</a>
        <a href="#" onclick="showSection('stories')">Stories</a>
        <a href="#" onclick="showSection('blog')">Blog_Single</a>
    </div>

    <div class="content">

        <div id="section-menu" class="section">
            <h3>Menu</h3>
            <form method="post" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="status" class="form-control" placeholder="Status(2-active; 1-unactive)" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="order" class="form-control" placeholder="Order" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_menu" class="btn btn-success w-100">Add</button>
                </div>
            </form>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($menu)): ?>
                        <tr>
                        <form method="post">
                            <td><?= $row['id'] ?></td>
                            <td><input type="text" name="name" value="<?= $row['name'] ?>" class="form-control"></td>
                            <td><input type="number" name="status" value="<?= $row['status'] ?>" class="form-control"></td>
                            <td><input type="number" name="order" value="<?= $row['order'] ?>" class="form-control"></td>
                            <td>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button name="update_menu" class="btn btn-primary btn-sm">Save</button>
                            <a href="?delete_menu=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </form>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div id="section-slider" class="section" style="display:none;">
            <h3>Slider</h3>
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="name" placeholder="Name" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="title" placeholder="Title" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <input type="file" name="image_file" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_slider" class="btn btn-success w-100">Add</button>
                </div>
            </form>
            <table class="table table-bordered table-striped align-middle my-4">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($sliders)): ?>
                <tr>
                    <form method="POST">
                        <td><?= $row['id'] ?></td>
                        <td><input type="text" name="name" value="<?= $row['name'] ?>" class="form-control"></td>
                        <td><input type="text" name="title" value="<?=$row['title'] ?>" class="form-control"></td>
                        <td class="w-25">
                            <?php if ($row['path']): ?>
                                <img src="../images/<?= $row['path'] ?>" class="preview mt-1 w-50" alt="">
                            <?php endif; ?>
                        </td>
                        <td>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="update_slider" class="btn btn-success btn-sm">Save</button>
                            <a href="?delete_slider=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div id="section-situations" class="section" style="display:none;">
            <h3>Situations</h3>

            <form method="post" class="row g-3 mb-4">
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-4">
                    <textarea name="text" lass="form-control" placeholder="Text"></textarea>    
                </div>
                <div class="col-md-3">
                    <input type="text" name="icon" class="form-control" placeholder="Icon (например: flaticon-goal)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_situations" class="btn btn-success w-100">Add</button>
                </div>
            </form>

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Text</th>
                        <th>Icon</th>
                        <th style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($situations)): ?>
                    <tr>
                        <form method="post">
                            <td><?= $row['id'] ?></td>
                            <td><input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required></td>
                            <td>
                                <textarea name="text" class="form-control"><?= $row['text'] ?></textarea>
                            </td>
                            <td><input type="text" name="icon" value="<?=$row['icon'] ?>" class="form-control" required></td>
                            <td class="text-center">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="update_situations" class="btn btn-sm btn-primary">Save</button>
                                <a href="?delete_situations=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>


        <div id="section-counter" class="section" style="display:none;">
            <h3>Counter</h3>
            <div class="card p-4 mb-4 shadow-sm">
                <h5 class="mb-3">Add New Counter</h5>
                <form method="post" class="row g-3">
                    <div class="col-md-4">
                        <input type="number" name="count" class="form-control" placeholder="Count (e.g. 8500)" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="title" class="form-control" placeholder="Title (e.g. Years of Experienced)" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add_counter" class="btn btn-success w-100">Add</button>
                    </div>
                </form>
            </div>

            <div class="card p-4 shadow-sm">
                <h5 class="mb-3">Counters</h5>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                        <th>ID</th>
                        <th>Count</th>
                        <th>Title</th>
                        <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                        <form method="post">
                            <td class="text-center"><?= $row['id'] ?></td>
                            <td><input type="number" name="count" value='<?= $row['count'] ?>' class="form-control text-center" required></td>
                            <td><input type="text" name="title" value='<?=$row['title'] ?>' class="form-control" required></td>
                            <td class="text-center">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="update_counter" class="btn btn-sm btn-primary">Save</button>
                            <a href="?delete_counter=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="section-news" class="section" style="display:none;">
            <h3>News</h3>
            <form method="POST" enctype="multipart/form-data" class="row g-2 mb-4">
                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Title" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="author" class="form-control" placeholder="Author" required>
                </div>
                <div class="col-md-3">
                    <input type="file" name="image_file" class="form-control">
                </div>
                <div class="col-md-3">
                    <button name="add_news" class="btn btn-success w-100">Add News</button>
                </div>
            </form>
            <table class="table table-bordered align-middle bg-white">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Image</th>
                        <th style="width:150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($n = mysqli_fetch_assoc($news)) { ?>
                        <tr>
                            <form method="POST" class="d-inline">
                            <td><?= $n['id'] ?></td>
                            <td><input type="text" name="title" value="<?=$n['title']?>" class="form-control mb-1"></td>
                            <td><input type="text" name="author" value="<?=$n['author'] ?>" class="form-control mb-1"></td>
                            <td><img src="../images/<?= $n['path'] ?>" alt="" width="80" height="60"></td>
                            <td>
                                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                    <button name="update_news" class="btn btn-primary btn-sm w-100">Save</button>
                                </form>
                                <a href="?delete_news=<?= $n['id'] ?>" onclick="return confirm('Delete this news?')" class="btn btn-danger btn-sm w-100 mt-1">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div id="section-blog" class="section" style="display:none;">
            <h3>Blog</h3>
            <form method="post" enctype="multipart/form-data" class="row g-3 mb-5">
                <div class="col-md-6">
                    <input type="text" name="title_1" class="form-control" placeholder="Title 1" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="title_2" class="form-control" placeholder="Title 2">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image 1</label>
                    <input type="file" name="image_1" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image 2</label>
                    <input type="file" name="image_2" class="form-control">
                </div>
                <div class="col-12">
                    <textarea name="text_1" class="form-control" rows="4" placeholder="Text 1"></textarea>
                </div>
                <div class="col-12">
                    <textarea name="text_2" class="form-control" rows="4" placeholder="Text 2"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="add" class="btn btn-primary">Добавить</button>
                </div>
            </form>
            <table class="table table-bordered table-striped align-middle bg-white">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Title 1</th>
                        <th>Title 2</th>
                        <th>Text 1</th>
                        <th>Text 2</th>
                        <th>Image 1</th>
                        <th>Image 2</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($result, 0); // Обнуляем курсор перед циклом
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <form method="post" enctype="multipart/form-data">
                                <td><?= $row['id'] ?></td>
                                <td><input type="text" name="title_1" value='<?= $row['title_1'] ?? ''?>' class="form-control"></td>
                                <td><input type="text" name="title_2" value='<?= $row['title_2'] ?? ''?>' class="form-control"></td>
                                <td>
                                    <textarea name="text_1" class="form-control w-25"><?= htmlspecialchars($row['text_1'] ?? '') ?></textarea>
                                </td>
                                <td>
                                    <textarea name="text_2" class="form-control w-25"><?= htmlspecialchars($row['text_2'] ?? '') ?></textarea>
                                </td>
                                <td>
                                <?php if (!empty($row['img_1'])): ?>
                                    <img src="../images/<?= $row['img_1'] ?>" width="80">
                                <?php endif; ?>
                                    <input type="file" name="image_1" class="form-control mt-1">
                                </td>
                                <td>
                                <?php if (!empty($row['img_2'])): ?>
                                    <img src="../images/<?= $row['img_2'] ?>" width="80">
                                <?php endif; ?>
                                    <input type="file" name="image_2" class="form-control mt-1">
                                </td>
                                <td>
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="update_blog" class="btn btn-sm btn-primary mb-1 w-100">Save</button>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger w-100" onclick="return confirm('Удалить запись?')">Delete</a>
                                </td>
                            </form>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div id="section-stories" class="section" style="display:none;">
            <h3>Stories</h3>
            <form method="post" enctype="multipart/form-data" class="row g-3 mb-4">
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Title" required>
                </div>
                <div class="col-md-3">
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="col-md-3">
                    <button type="submit" name="add_story" class="btn btn-success w-100">Add</button>
                </div>
            </form>

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($stories,0); while ($row = mysqli_fetch_assoc($stories)) { ?>
                    <tr>
                        <form method="post" enctype="multipart/form-data">
                            <td><?= $row['id'] ?></td>
                            <td><input type="text" name="name" value="<?= $row['name'] ?? '' ?>" class="form-control"></td>
                            <td><input type="text" name="title" value="<?= $row['title'] ?? '' ?>" class="form-control"></td>
                            <td>
                                <?php if (!empty($row['path'])): ?>
                                    <img src="../images/<?= $row['path'] ?>" width="80">
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control mt-1">
                            </td>
                            <td>
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="update_story" class="btn btn-sm btn-primary w-100 mb-1">Save</button>
                                <a href="?delete_story=<?= $row['id'] ?>" onclick="return confirm('Удалить?')" class="btn btn-sm btn-danger w-100">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div id="section-team" class="section" style="display:none;">
            <h3>Team</h3>
            <form method="post" enctype="multipart/form-data" class="row g-3 mb-4">
                <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                <div class="col-md-3"><input type="text" name="position" class="form-control" placeholder="Position" required></div>
                <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
                <div class="col-md-3"><input type="file" name="image" class="form-control"></div>
                <div class="col-md-12 mt-2">
                    <button type="submit" name="add_team" class="btn btn-success w-100">Add</button>
                </div>
            </form>

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($team,0); while ($row = mysqli_fetch_assoc($team)) { ?>
                    <tr>
                        <form method="post" enctype="multipart/form-data">
                            <td><?= $row['id'] ?></td>
                            <td><input type="text" name="name" value="<?= $row['name'] ?? '' ?>" class="form-control"></td>
                            <td><input type="text" name="position" value="<?= $row['position'] ?? '' ?>" class="form-control"></td>
                            <td><input type="text" name="title" value="<?= $row['title'] ?? '' ?>" class="form-control"></td>
                            <td>
                                <?php if (!empty($row['path'])): ?>
                                    <img src="../images/<?= $row['path'] ?>" width="80">
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control mt-1">
                            </td>
                            <td>
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" name="update_team" class="btn btn-sm btn-primary w-100 mb-1">Save</button>
                                <a href="?delete_team=<?= $row['id'] ?>" onclick="return confirm('Удалить?')" class="btn btn-sm btn-danger w-100">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>



    </div>

    <script>
        function showSection(section) {
        document.querySelectorAll('.section').forEach(s => s.style.display = 'none');
        document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
        document.getElementById('section-' + section).style.display = 'block';
        event.target.classList.add('active');
        }

    </script>
    <script src="https://cdn.tiny.cloud/1/drwovk52wnl31ib3yqipahuyl1yjjbjtpx5s2ntisvs55w6c/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
    tinymce.init({
        selector: 'textarea',
        // plugins: [
        // 'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
        // 'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
        // ],
        // toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    });
    </script>
</body>
</html>
