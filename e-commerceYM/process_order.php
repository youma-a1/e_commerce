<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

$fullname = htmlspecialchars(trim($_POST['fullname']));
$email = htmlspecialchars(trim($_POST['email']));
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
$address = htmlspecialchars(trim($_POST['address']));
$payment_method = htmlspecialchars($_POST['payment_method']);

$cart_items = $_SESSION['cart'] ?? [];

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Simulation du traitement de la commande
$order_id = 'CMD-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

// Vider le panier après la commande
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande confirmée - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            max-width: 800px;
            margin: 4rem auto;
            padding: 4rem 2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
            animation: fadeInUp 0.8s ease;
        }

        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            margin: 0 auto 2rem;
            animation: scaleIn 0.6s ease;
        }

        .order-details {
            background: rgba(102, 126, 234, 0.05);
            padding: 2rem;
            border-radius: 20px;
            margin: 2rem 0;
            text-align: left;
        }

        .order-detail-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .order-detail-row:last-child {
            border-bottom: none;
        }

        .order-id {
            font-size: 1.5rem;
            font-weight: 800;
            color: #667eea;
            margin: 1rem 0;
        }

        .next-steps {
            margin-top: 3rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .step-card {
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.15);
        }

        .step-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="success-container">
        <div class="success-icon">✅</div>
        
        <h1 style="margin-bottom: 1rem;">Commande confirmée !</h1>
        <p style="color: #666; font-size: 1.2rem; margin-bottom: 2rem;">
            Votre commande a été traitée avec succès
        </p>

        <div class="order-id">
            Numéro de commande : <?= $order_id ?>
        </div>

        <div class="order-details">
            <h3 style="margin-bottom: 1.5rem; color: #1a1a2e;">📋 Détails de la commande</h3>
            
            <div class="order-detail-row">
                <span style="color: #666;">👤 Nom :</span>
                <strong><?= $fullname ?></strong>
            </div>
            
            <div class="order-detail-row">
                <span style="color: #666;">📧 Email :</span>
                <strong><?= $email ?></strong>
            </div>
            
            <?php if ($phone): ?>
            <div class="order-detail-row">
                <span style="color: #666;">📱 Téléphone :</span>
                <strong><?= $phone ?></strong>
            </div>
            <?php endif; ?>
            
            <div class="order-detail-row">
                <span style="color: #666;">🏠 Adresse :</span>
                <strong><?= $address ?></strong>
            </div>
            
            <div class="order-detail-row">
                <span style="color: #666;">💳 Paiement :</span>
                <strong>
                    <?php
                    switch($payment_method) {
                        case 'credit_card': echo '💳 Carte bancaire'; break;
                        case 'paypal': echo '🅿️ PayPal'; break;
                        case 'bank_transfer': echo '🏦 Virement'; break;
                        default: echo $payment_method;
                    }
                    ?>
                </strong>
            </div>
        </div>

        <div class="success-box" style="margin: 2rem 0;">
            📧 Un email de confirmation a été envoyé à <strong><?= $email ?></strong>
        </div>

        <div class="next-steps">
            <div class="step-card">
                <div class="step-icon">🎓</div>
                <h4>Accédez à vos cours</h4>
                <p style="color: #666; margin-top: 0.5rem;">Disponibles immédiatement</p>
            </div>
            
            <div class="step-card">
                <div class="step-icon">📧</div>
                <h4>Confirmation</h4>
                <p style="color: #666; margin-top: 0.5rem;">Vérifiez votre email</p>
            </div>
            
            <div class="step-card">
                <div class="step-icon">💬</div>
                <h4>Support 24/7</h4>
                <p style="color: #666; margin-top: 0.5rem;">Nous sommes là pour vous</p>
            </div>
        </div>

        <div style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="accueil.php" style="display: inline-block; padding: 1.25rem 3rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">
                🏠 Retour à l'accueil
            </a>
            <a href="index.php" style="display: inline-block; padding: 1.25rem 3rem; background: rgba(102, 126, 234, 0.1); color: #667eea; text-decoration: none; border-radius: 50px; font-weight: 700;">
                📚 Continuer à explorer
            </a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>