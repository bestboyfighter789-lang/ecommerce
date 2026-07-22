<?php include('config.php');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$order_map = [
    'Name: A to Z'     => 'title ASC',
    'Name: Z to A'     => 'title DESC',
    'Price: Low to High' => 'price ASC',
    'Price: High to Low' => 'price DESC',
    'Latest'            => 'id DESC',
    'Oldest'            => 'id ASC',
];

$order_sql = '';
$current_order = '';
if(isset($_GET['order']) && isset($order_map[$_GET['order']])) {
    $current_order = $_GET['order'];
    $order_sql = "ORDER BY " . $order_map[$current_order];
}

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

if ($search) {
    $like_param = "%{$search}%";
    $stmt_count = $conn->prepare("SELECT COUNT(*) as c FROM products WHERE title LIKE ?");
    $stmt_count->bind_param("s", $like_param);
    $stmt_count->execute();
    $total = $stmt_count->get_result()->fetch_assoc()['c'];

    $stmt_prod = $conn->prepare("SELECT * FROM products WHERE title LIKE ? $order_sql LIMIT ? OFFSET ?");
    $stmt_prod->bind_param("sii", $like_param, $limit, $offset);
    $stmt_prod->execute();
    $products = $stmt_prod->get_result();
} else {
    $total = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
    $products = $conn->query("SELECT * FROM products $order_sql LIMIT $limit OFFSET $offset");
}

$total_pages = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | ODYX</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include('navbar.php') ?>

    <header class="py-5 bg-white border-bottom mt-5">
        <div class="container pt-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Shop</li>
                </ol>
            </nav>
        </div>
    </header>

    <main class="container py-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
                    <form method="GET">
                        <?php if($search): ?><input type="hidden" name="search" value="<?= h($search) ?>"><?php endif; ?>
                        <select class="form-select border-0 bg-light pe-4" name="order" onchange="this.form.submit()" style="min-width:200px">
                            <option value="">Default sorting</option>
                            <?php foreach($order_map as $label => $clause): ?>
                                <option <?= $current_order === $label ? 'selected' : '' ?>><?= h($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>

                <div class="row g-4">
                    <?php if($products->num_rows === 0): ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-secondary mb-0">No products found<?= $search ? " for \"".h($search)."\"" : "" ?>.</p>
                    </div>
                    <?php endif; ?>
                    <?php while($item = $products->fetch_assoc()): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="card h-100 border-0 shadow-sm product-card">
                            <div class="position-relative overflow-hidden">
                                <span class="badge bg-primary position-absolute m-3 top-0 start-0 z-1">New</span>
                                <img src="uploads/<?= h($item['image']) ?>" class="card-img-top p-2 rounded-4" alt="Product">
                                <div class="product-actions d-flex flex-column gap-2">
                                    <a href="" class="btn btn-white shadow-sm"><i class="bi bi-cart"></i></a>
                                    <a class="btn btn-white shadow-sm"><i class="bi bi-eye"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?= h($item['title']) ?></h6>
                                <p class="text-muted small mb-1">$<?= h(number_format((float)$item['price'], 2)) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php if($total_pages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&order=<?= urlencode($current_order) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1">&copy; 2026 ODYX. All rights reserved.</p>
            <p class="small mb-0 text-secondary"><a href="index.php" class="text-secondary text-decoration-none">Home</a> &middot; <a href="index.php#about" class="text-secondary text-decoration-none">About</a></p>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
