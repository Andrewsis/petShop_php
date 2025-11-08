<?php
require_once __DIR__ . '/db.php';
include 'header.php';

$cart_items = $_SESSION['cart'] ?? [];
$products_in_cart = [];
$total_price = 0;

if (!empty($cart_items)) {
    $ids_array = array_keys($cart_items);
    $placeholders = rtrim(str_repeat('?,', count($ids_array)), ',');
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids_array);
    $products_in_cart = $stmt->fetchAll();
}
?>

<main class="container cart-page">
    <h1 class="cart-title">Shopping Cart</h1>

    <?php if (empty($products_in_cart)): ?>
        <div class="cart-empty">
            <p>Your cart is currently empty.</p>
            <a href="index.php" class="btn-link">Continue Shopping</a>
        </div>
    <?php else: ?>

        <div class="cart-content">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th class="th-product">Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th class="th-remove"></th> 
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products_in_cart as $product): ?>
                        <?php 
                            $qty = $cart_items[$product['id']];
                            $line_total = $product['price'] * $qty;
                            $total_price += $line_total;
                        ?>
                        <tr>
                            <td>
                                <div class="cart-product-info">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="cart-product-link">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </div>
                            </td>
                            <td><?php echo $product['price']; ?> €</td>
                            <td>
                                <span class="cart-qty"><?php echo $qty; ?></span>
                            </td>
                            <td class="cart-line-total"><?php echo number_format($line_total, 2); ?> €</td>
                            <td class="td-remove">
                                <a href="cart_remove.php?id=<?php echo $product['id']; ?>" class="cart-remove-btn" title="Remove item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="cart-total">
                Total: <span><?php echo number_format($total_price, 2); ?> €</span>
            </div>
            
            <div class="cart-actions">
                 <a href="cart_clear.php" class="btn-clear-cart">
                    <i class="fa-solid fa-trash-can"></i> Clear Cart
                </a>
                 <button class="btn-checkout">
                    Checkout <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>