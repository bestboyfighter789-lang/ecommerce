<?php include 'config.php';

if(!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();
}

$media = "uploads/";
if(!is_dir($media)) mkdir($media);

$item = null;
if(isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
}

if(!$item) {
    header("location:product.php");
    exit();
}

if(isset($_POST['submit'])) {
    if($_POST['csrf_token'] !== $_SESSION['csrf_token']) die('Invalid token');
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = $_POST['old_image'];

    if(isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(!in_array($ext, $allowed)) {
            $error = "Only JPG, PNG, and WebP files are allowed.";
        } elseif($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = "File size must be under 5MB.";
        } else {
            $image = time()."_".basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $media.$image);
        }
    }

    if(!isset($error)) {
        $stmt = $conn->prepare("UPDATE products SET title=?, price=?, quantity=?, image=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $price, $quantity, $image, $id);
        $stmt->execute();
        header("location:product.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | ODYX</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include "navbar.php"; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-12 d-flex align-items-center justify-content-center bg-white">
                <div class="auth-card w-100 p-4 p-md-5" style="max-width: 850px;">
                    <div class="mb-5">
                        <h2 class="fw-bold">Product Update</h2>
                    </div>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Product Name</label>
                                <input type="text" class="form-control rounded-3" value="<?= h($item['title']) ?>" name="title">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Price ($)</label>
                                <input type="number" class="form-control rounded-3" value="<?= h($item['price']) ?>" name="price">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Stock Quantity</label>
                                <input type="number" class="form-control rounded-3" placeholder="0" value="<?= h($item['quantity']) ?>" name="quantity">
                            </div>
                            <input type="hidden" name="id" value="<?= h($item['id']) ?>">
                            <input type="hidden" name="old_image" value="<?= h($item['image']) ?>">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Product Image</label>
                                <input type="file" name="image" class="form-control rounded-3">
                            </div>
                            <div class="col-12 mt-4">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3" name="submit">Save Product</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
