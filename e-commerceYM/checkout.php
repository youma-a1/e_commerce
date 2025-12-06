<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, name, price FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total = 0;
    foreach ($cart_items as $item_id => $quantity) {
        $product = array_filter($products, function($p) use ($item_id) {
            return $p['id'] == $item_id;
        });
        $product = array_values($product);
        if (!empty($product)) {
            $total += $product[0]['price'] * $quantity;
        }
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalisation - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .checkout-section {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .summary-item:last-child {
            border-bottom: none;
            font-size: 1.5rem;
            font-weight: 800;
            color: #667eea;
            margin-top: 1rem;
            padding-top: 1.5rem;
            border-top: 2px solid #667eea;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 12px;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .payment-method:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea;
        }

        .payment-method input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="checkout-container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1>✅ Finalisation de la commande</h1>
            <p style="color: #666; font-size: 1.1rem; margin-top: 1rem;">
                Plus qu'une étape avant de commencer votre apprentissage !
            </p>
        </div>

        <div class="checkout-grid">
            <div class="checkout-section">
                <h3 style="margin-bottom: 1.5rem; color: #1a1a2e;">📋 Informations de livraison</h3>
                
                <form method="post" action="process_order.php">
                    <label for="fullname">👤 Nom complet</label>
                    <input type="text" id="fullname" name="fullname" required placeholder="Votre nom complet">

                    <label for="email">📧 Email</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com" value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>">

                    <label for="phone">📱 Téléphone</label>
                    <input type="tel" id="phone" name="phone" placeholder="+33 6 12 34 56 78">

                    <label for="address">🏠 Adresse</label>
                    <input type="text" id="address" name="address" required placeholder="123 Rue Example, 75001 Paris">

                    <h3 style="margin: 2rem 0 1rem; color: #1a1a2e;">💳 Méthode de paiement</h3>

                    <label class="payment-method">
                        <input type="radio" name="payment_method" value="credit_card" required>
                        <span style="font-size: 1.5rem;">💳</span>
                        <span style="flex: 1;">Carte bancaire</span>
                    </label>

                    <label class="payment-method">
                        <input type="radio" name="payment_method" value="paypal">
                        <span style="font-size: 1.5rem;">🅿️</span>
                        <span style="flex: 1;">PayPal</span>
                    </label>

                    <label class="payment-method">
                        <input type="radio" name="payment_method" value="bank_transfer">
                        <span style="font-size: 1.5rem;">🏦</span>
                        <span style="flex: 1;">Virement bancaire</span>
                    </label>

                    <button type="submit" style="width: 100%; margin-top: 2rem; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        💰 Payer maintenant
                    </button>
                </form>
            </div>

            <div class="checkout-section">
                <h3 style="margin-bottom: 1.5rem; color: #1a1a2e;">📦 Récapitulatif</h3>
                
                <?php foreach ($cart_items as $item_id => $quantity): ?>
                    <?php
                    $product = array_filter($products, function($p) use ($item_id) {
                        return $p['id'] == $item_id;
                    });
                    $product = array_values($product);
                    
                    if (!empty($product)):
                        $product = $product[0];
                        $subtotal = $product['price'] * $quantity;
                    ?>
                    <div class="summary-item">
                        <div>
                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                            <br>
                            <small style="color: #666;">Quantité: <?= $quantity ?></small>
                        </div>
                        <div style="font-weight: 700;">
                            <?= number_format($subtotal, 2, ',', ' ') ?>€
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="summary-item">
                    <span>Total</span>
                    <span><?= number_format($total, 2, ',', ' ') ?>€</span>
                </div>

                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(102, 126, 234, 0.05); border-radius: 12px;">
                    <p style="font-size: 0.9rem; color: #666; margin: 0;">
                        🔒 Paiement 100% sécurisé<br>
                        ✅ Accès immédiat après paiement<br>
                        💯 Garantie satisfait ou remboursé 30 jours
                    </p>
                </div>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="cart.php" style="color: #667eea; font-weight: 600;">
                        ← Retour au panier
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>