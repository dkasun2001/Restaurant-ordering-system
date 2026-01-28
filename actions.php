<?php
require_once 'db.php';

$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'add') {
            $food_id = $_POST['food_id'];
            $quantity = (int)$_POST['quantity'];

            $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE food_item_id = ?");
            $stmt->execute([$food_id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                $new_qty = $existing['quantity'] + $quantity;
                $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $update->execute([$new_qty, $existing['id']]);
            } else {
                $insert = $pdo->prepare("INSERT INTO cart (food_item_id, quantity) VALUES (?, ?)");
                $insert->execute([$food_id, $quantity]);
            }
            
            header("Location: index.php");
            exit;
        } 
        elseif ($action === 'update') {
            $cart_id = $_POST['cart_id'];
            $quantity = (int)$_POST['quantity'];

            if ($quantity > 0) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $stmt->execute([$quantity, $cart_id]);
            } else {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
                $stmt->execute([$cart_id]);
            }
            header("Location: cart.php");
            exit;
        }
        elseif ($action === 'delete') {
            $cart_id = $_POST['cart_id'];
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
            $stmt->execute([$cart_id]);
            header("Location: cart.php");
            exit;
        }
        elseif ($action === 'checkout') {
            $pdo->exec("TRUNCATE TABLE cart"); 
            header("Location: index.php?checkout=success");
            exit;
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}


header("Location: index.php");
?>
