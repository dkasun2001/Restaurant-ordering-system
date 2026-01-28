<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM food_items");
$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart_count = 0;
try {
    $cart_stmt = $pdo->query("SELECT SUM(quantity) as count FROM cart");
    $result = $cart_stmt->fetch(PDO::FETCH_ASSOC);
    $cart_count = $result['count'] ? $result['count'] : 0;
} catch (Exception $e) {
    $cart_count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Haven | Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Gourmet Haven</div>
            <nav>
                <a href="index.php" class="active">Menu</a>
                <a href="cart.php">Cart <span class="badge"><?php echo $cart_count; ?></span></a>
            </nav>
        </header>

        <main>
            <?php if (isset($_GET['checkout']) && $_GET['checkout'] === 'success'): ?>
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); color: #d1fae5; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: center;">
                Order placed successfully! Thank you for dining with us.
            </div>
            <?php endif; ?>

            <h1 style="font-size: 2.5rem; margin-bottom: 2rem; font-weight: 300;">Our <span style="font-weight: 700; color: var(--primary-color);">Exquisite Menu</span></h1>
            
            <div class="menu-grid">
                <?php foreach ($foods as $food): ?>
                <div class="food-card">
                    <img src="<?php echo htmlspecialchars($food['image_url'] ?: 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($food['name']); ?>" class="food-img">
                    <div class="food-details">
                        <div class="food-header">
                            <span class="food-name"><?php echo htmlspecialchars($food['name']); ?></span>
                            <span class="food-price">$<?php echo number_format($food['price'], 2); ?></span>
                        </div>
                        <p class="food-desc"><?php echo htmlspecialchars($food['description']); ?></p>
                        
                        <form action="actions.php" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                            <input type="number" name="quantity" value="1" min="1" max="10" class="qty-input">
                            <button type="submit" class="btn btn-primary">Add to Order</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>
