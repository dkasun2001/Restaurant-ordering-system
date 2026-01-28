<?php
require_once 'db.php';

$sql = "SELECT c.id as cart_id, c.quantity, f.name, f.price, f.image_url 
        FROM cart c 
        JOIN food_items f ON c.food_item_id = f.id";
$stmt = $pdo->query($sql);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_bill = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Haven | Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Gourmet Haven</div>
            <nav>
                <a href="index.php">Menu</a>
                <a href="cart.php" class="active">Cart</a>
            </nav>
        </header>

        <main>
            <h1 style="font-size: 2.5rem; margin-bottom: 2rem; font-weight: 300;">Your <span style="font-weight: 700; color: var(--primary-color);">Order</span></h1>

            <div class="cart-container">
                <?php if (empty($cart_items)): ?>
                    <div class="empty-cart">
                        <h2>Your cart is empty.</h2>
                        <a href="index.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Browse Menu</a>
                    </div>
                <?php else: ?>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): 
                                $item_total = $item['price'] * $item['quantity'];
                                $total_bill += $item_total;
                            ?>
                            <tr>
                                <td>
                                    <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <form action="actions.php" method="POST" class="cart-actions">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input" style="width: 50px;">
                                        <button type="submit" class="btn btn-update btn-sm" title="Update Quantity">Update</button>
                                    </form>
                                </td>
                                <td>$<?php echo number_format($item_total, 2); ?></td>
                                <td>
                                    <form action="actions.php" method="POST">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="cart-total">
                        Total Amount: <span style="color: var(--primary-color);">$<?php echo number_format($total_bill, 2); ?></span>
                    </div>

                    <div class="cart-actions-footer">
                        <form action="actions.php" method="POST">
                            <input type="hidden" name="action" value="checkout">
                            <button type="submit" class="btn btn-primary btn-checkout">Proceed to Checkout</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
