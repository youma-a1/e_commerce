<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, name, image, price FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = $_SESSION['cart'];
$total = 0;

if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: cart.php");
    exit;
}

if (isset($_POST['remove_item'])) {
    $item_id = $_POST['item_id'];
    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]--;
        if ($_SESSION['cart'][$item_id] <= 0) {
            unset($_SESSION['cart'][$item_id]);
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .cart-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
        }

        .empty-icon {
            font-size: 6rem;
            margin-bottom: 1.5rem;
        }

        table {
            background: rgba(255, 255, 255, 0.95);
            margin: 2rem 0;
        }

        .cart-total {
            text-align: right;
            font-size: 2rem;
            font-weight: 800;
            margin: 2rem 0;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
        }

        .cart-total span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cart-actions {
            display: flex;
            gap: 1.5rem;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .cart-actions button {
            min-width: 200px;
        }

        .btn-danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
        }

        .btn-success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        }

        @media (max-width: 768px) {
            .cart-actions {
                flex-direction: column;
            }
            .cart-actions button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="cart-container">
        <div class="cart-header">
            <h1>🛒 Votre Panier</h1>
            <p style="color: #666; font-size: 1.1rem; margin-top: 1rem;">
                <?php echo count($cart_items); ?> article(s) dans votre panier
            </p>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-icon">🛒</div>
                <h2>Votre panier est vide</h2>
                <p style="color: #666; margin: 1.5rem 0;">Découvrez nos cours et commencez votre apprentissage !</p>
                <a href="index.php" style="display: inline-block; margin-top: 1.5rem; padding: 1.25rem 3rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">
                    Voir le catalogue
                </a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item_id => $quantity): ?>
                        <?php
                        $product = array_filter($products, function($p) use ($item_id) {
                            return $p['id'] == $item_id;
                        });
                        $product = array_values($product);

                        if (!empty($product)) {
                            $product = $product[0];
                            $subtotal = $product['price'] * $quantity;
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;"></td>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td><?php echo number_format($product['price'], 2, ',', ' '); ?>€</td>
                            <td><?php echo $quantity; ?></td>
                            <td><strong><?php echo number_format($subtotal, 2, ',', ' '); ?>€</strong></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="add_to_cart" style="padding: 0.5rem 1rem; font-size: 1.2rem;">+</button>
                                </form>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                                    <button type="submit" name="remove_item" style="padding: 0.5rem 1rem; font-size: 1.2rem;">-</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-total">
                Total : <span><?php echo number_format($total, 2, ',', ' '); ?>€</span>
            </div>

            <div class="cart-actions">
                <form method="post">
                    <button type="submit" name="clear_cart" class="btn-danger">
                        🗑️ Vider le panier
                    </button>
                </form>

                <form method="get" action="checkout.php">
                    <button type="submit" class="btn-success">
                        ✅ Finaliser la commande
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>