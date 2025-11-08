<?php
session_start();

try {
    if (!isset($pdo)) {
        require_once __DIR__ . '/db.php';
    }
    $stmt_cats = $pdo->query("SELECT * FROM categories");
    $categories = $stmt_cats->fetchAll();
} catch (Exception $e) {
    $categories = [];
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}

$current_cat_slug = isset($_GET['cat']) ? $_GET['cat'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="index.php" class="logo-link">
                    <i class="fa-solid fa-paw logo-icon"></i>
                    <span class="logo-text">Pet<span class="highlight">Shop</span></span>
                </a>
            </div>

            <div class="header-actions">
                <form action="index.php" method="GET" class="search-bar">
                    <button type="submit" class="search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="text" name="q" placeholder="Search..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                </form>
                <div class="user-icons">
                    <a href="<?php echo isset($_SESSION['user_id']) ? 'account.php' : 'login.php'; ?>" class="icon-link" title="Account">
                        <i class="<?php echo isset($_SESSION['user_id']) ? 'fa-solid' : 'fa-regular'; ?> fa-user"></i>
                    </a>
                    <a href="cart.php" class="icon-link" title="Cart">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <nav class="category-nav">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' && $current_cat_slug == '') ? 'active' : ''; ?>">
                    <a href="index.php"><i class="fa-solid fa-house"></i><span>Home</span></a>
                </li>

                <?php foreach ($categories as $cat): ?>
                    <li class="nav-item <?php echo ($current_cat_slug == $cat['slug']) ? 'active' : ''; ?>">
                        <a href="index.php?cat=<?php echo $cat['slug']; ?>">
                            <i class="<?php echo $cat['icon']; ?>"></i>
                            <span><?php echo $cat['name']; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>