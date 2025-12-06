<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

$results = [];
$search = '';

if (isset($_GET['query'])) {
    $search = htmlspecialchars(trim($_GET['query']));

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :query OR description LIKE :query");
        $stmt->execute(['query' => '%' . $search . '%']);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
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
    <title>Recherche - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .search-header {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
        }

        .search-query {
            color: #667eea;
            font-weight: 700;
        }

        .results-count {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 1rem;
        }

        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
            max-width: 800px;
            margin: 2rem auto;
        }

        .suggestions {
            margin-top: 2rem;
            padding: 1.5rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 12px;
        }

        .suggestions ul {
            list-style: none;
            padding: 0;
            margin: 1rem 0;
        }

        .suggestions li {
            padding: 0.5rem 0;
            color: #666;
        }

        .suggestions li::before {
            content: '✓ ';
            color: #667eea;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="search-header">
        <h1>🔍 Résultats de recherche</h1>
        <p style="color: #666; font-size: 1.2rem; margin-top: 1rem;">
            Recherche pour : <span class="search-query">"<?= htmlspecialchars($search) ?>"</span>
        </p>
        <div class="results-count">
            <?php echo count($results); ?> résultat(s) trouvé(s)
        </div>
    </div>

    <div class="product-list">
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $product): ?>
                <div class="product-item">
                    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    
                    <h2>
                        <a href="video.php?id=<?= htmlspecialchars($product['id']) ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </h2>
                    
                    <?php if (!empty($product['description'])): ?>
                        <p style="color: #666; font-size: 0.9rem;">
                            <?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...
                        </p>
                    <?php endif; ?>
                    
                    <p style="font-size: 1.3rem; font-weight: 700; color: #667eea; margin: 1rem 0;">
                        💰 <?= htmlspecialchars($product['price']) ?>€
                    </p>
                    
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                        <button type="submit" name="add_to_cart">🛒 Ajouter au panier</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results" style="grid-column: 1 / -1;">
                <div style="font-size: 6rem; margin-bottom: 1.5rem;">🔍</div>
                <h2>Aucun résultat trouvé</h2>
                <p style="color: #666; margin: 1.5rem 0;">
                    Nous n'avons pas trouvé de cours correspondant à <strong>"<?= htmlspecialchars($search) ?>"</strong>
                </p>
                
                <div class="suggestions">
                    <p><strong>💡 Suggestions :</strong></p>
                    <ul>
                        <li>Vérifiez l'orthographe</li>
                        <li>Essayez des mots-clés plus généraux</li>
                        <li>Utilisez des synonymes</li>
                        <li>Parcourez le catalogue complet</li>
                    </ul>
                </div>
                
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="index.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600;">
                        📚 Voir le catalogue
                    </a>
                    <a href="accueil.php" style="display: inline-block; padding: 1rem 2rem; background: rgba(102, 126, 234, 0.1); color: #667eea; text-decoration: none; border-radius: 50px; font-weight: 600;">
                        🏠 Retour à l'accueil
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>