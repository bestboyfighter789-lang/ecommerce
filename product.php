<?php include('config.php');

if(!isset($_SESSION['user'])) {
    header("location:login.php");
    exit();
}

$media = "uploads/";
if(!is_dir($media)) mkdir($media);

if(isset($_POST['submit'])) {
    if($_POST['csrf_token'] !== $_SESSION['csrf_token']) die('Invalid token');
    $title = $_POST['title'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = null;

    if(!empty($_FILES['image']['name'])) {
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
        $stmt = $conn->prepare("INSERT INTO products(title, price, quantity, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $title, $price, $quantity, $image);
        $stmt->execute();
        header("location:product.php");
        exit();
    }
}

$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Admin</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include('navbar.php') ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>
    <div class="container py-5 mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 pt-4">
            <div>
                <h2 class="fw-bold mb-1">Product Inventory</h2>
                <p class="text-secondary">Manage your store's products, stock, and pricing.</p>
            </div>
            <button class="btn btn-primary-custom px-4 py-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-2"></i> Add New Product
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-white">
                        <tr>
                            <th class="ps-4 py-3 text-secondary">Product</th>
                            <th class="py-3 text-secondary">Quantity</th>
                            <th class="py-3 text-secondary">Price</th>
                            <th class="py-3 text-secondary text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $products->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?= h($item['image']) ?>" class="rounded-3 me-3" width="50" height="50" style="object-fit: cover;">
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= h($item['title']) ?></h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <h6 class="mb-0 fw-bold"><?= h($item['quantity']) ?></h6>
                            </td>
                            <td class="fw-bold text-primary">$<?= h(number_format((float)$item['price'], 2)) ?></td>
                            <td class="text-end pe-4">
                                <a href="product_update.php?id=<?= h($item['id']) ?>" class="btn btn-light btn-sm rounded-3 me-1"><i class="bi bi-pencil text-primary"></i></a>
                                <form method="post" action="product_delete.php" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <input type="hidden" name="id" value="<?= h($item['id']) ?>">
                                    <button type="submit" name="submit" class="btn btn-light btn-sm rounded-3"><i class="bi bi-trash text-danger"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <form method="post" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Product Name</label>
                                <input type="text" class="form-control rounded-3" placeholder="e.g. Wireless Headphones" required name="title">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Price ($)</label>
                                <input type="number" class="form-control rounded-3" placeholder="0.00" step="0.01" required name="price">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Stock Quantity</label>
                                <input type="number" class="form-control rounded-3" placeholder="0" name="quantity">
                            </div>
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
