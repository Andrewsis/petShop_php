<?php
require_once __DIR__ . '/db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    include 'header.php';
    echo '<main class="container" style="padding: 80px 0; text-align: center;"><h1>Product not found 😔</h1><a href="index.php" class="btn-link">Back to Home</a></main>';
    include 'footer.php';
    exit;
}

include 'header.php';
?>

<main class="product-details-page">
    <div class="container">
        <div class="breadcrumbs">
            <a href="index.php">Home</a> <i class="fa-solid fa-chevron-right"></i>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <div class="product-details-wrapper">
            
            <div class="product-full-image">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="product-full-info">
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-price-box">
                    <?php if ($product['old_price']): ?>
                        <span class="product-old-price"><?php echo $product['old_price']; ?> €</span>
                    <?php endif; ?>
                    <span class="product-current-price"><?php echo $product['price']; ?> €</span>
                </div>

                <form action="cart_action.php" method="POST" class="product-actions">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn-add-to-cart">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </form>

                <div class="product-description">
                    <h3>Description</h3>
                    <p>
                        <?php echo !empty($product['description']) ? nl2br(htmlspecialchars($product['description'])) : 'No detailed description available for this product yet.'; ?>
                    </p>
                    <ul class="product-features">
                        <li><i class="fa-solid fa-check"></i> In Stock</li>
                        <li><i class="fa-solid fa-truck-fast"></i> Fast Delivery (1-2 days)</li>
                        <li><i class="fa-solid fa-shield-halved"></i> 2 Year Warranty</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include 'footer.php'; ?>