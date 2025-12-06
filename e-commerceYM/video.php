<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['id'])) {
        $moto_id = (int) $_GET['id'];
        // Requête simple sans les nouvelles colonnes
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $moto_id]);
        $moto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$moto) {
            die("Moto introuvable");
        }
        
        $isFavorite = false;
        if (isset($_SESSION['username'])) {
            $user = $_SESSION['username'];
            $favStmt = $pdo->prepare("SELECT COUNT(*) FROM favoris WHERE user_id = :user_id AND video_id = :video_id");
            $favStmt->execute(['user_id' => $user, 'video_id' => $moto_id]);
            $isFavorite = $favStmt->fetchColumn() > 0;
        }
    } else {
        die("ID de moto non spécifié");
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $product_id = $_POST['product_id'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    header("Location: cart.php");
    exit;
}

// Fonction pour extraire la marque du nom
function getBrandFromName($name) {
    if (stripos($name, 'yamaha') !== false) return 'Yamaha';
    if (stripos($name, 'honda') !== false) return 'Honda';
    if (stripos($name, 'bmw') !== false) return 'BMW';
    if (stripos($name, 'kawasaki') !== false) return 'Kawasaki';
    return 'Moto';
}

$brand = getBrandFromName($moto['name']);
?>
<!DOCTYPE html>
<html lang="fr"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($moto['name']); ?> - MotoShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .moto-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .moto-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 3rem;
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(220, 53, 69, 0.25);
            animation: fadeInUp 0.6s ease;
        }

        .moto-image-section {
            position: relative;
        }

        .moto-image {
            width: 100%;
            height: 500px;
            object-fit: contain;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.05) 0%, rgba(253, 126, 20, 0.05) 100%);
            padding: 2rem;
        }

        .favorite-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: white;
            border: 3px solid #dc3545;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .favorite-btn:hover {
            transform: scale(1.15) rotate(10deg);
        }

        .favorite-btn.active {
            background: #dc3545;
            animation: heartBeat 0.5s ease;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.2); }
            50% { transform: scale(1.1); }
        }

        .moto-details {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .moto-header {
            border-bottom: 3px solid;
            border-image: linear-gradient(90deg, #dc3545 0%, #fd7e14 100%) 1;
            padding-bottom: 1.5rem;
        }

        .moto-brand {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .moto-name {
            font-size: 2.5rem;
            color: #1a1a2e;
            margin: 0.5rem 0;
        }

        .moto-price {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1.5rem 0;
        }

        .moto-description {
            background: rgba(220, 53, 69, 0.05);
            padding: 2rem;
            border-radius: 16px;
            line-height: 1.8;
            color: #666;
        }

        .action-buttons {
            display: flex;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .btn-primary {
            flex: 1;
            padding: 1.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .btn-secondary {
            flex: 1;
            padding: 1.5rem;
            background: white;
            color: #dc3545;
            border: 3px solid #dc3545;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: rgba(220, 53, 69, 0.1);
            transform: translateY(-3px);
        }

        .features-list {
            list-style: none;
            padding: 0;
        }

        .features-list li {
            padding: 1rem;
            border-bottom: 1px solid rgba(220, 53, 69, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .features-list li:last-child {
            border-bottom: none;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .type-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0.5rem 0.25rem;
        }

        @media (max-width: 968px) {
            .moto-grid {
                grid-template-columns: 1fr;
                padding: 2rem;
            }

            .moto-image {
                height: 350px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="moto-container">
        <div class="moto-grid">
            <!-- Section Image -->
            <div class="moto-image-section">
                <?php if (isset($_SESSION['username'])): ?>
                    <div class="favorite-btn <?= $isFavorite ? 'active' : '' ?>" 
                         id="favorite-btn" 
                         data-video-id="<?= $moto_id ?>"
                         title="<?= $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>">
                        <?= $isFavorite ? '❤️' : '🤍' ?>
                    </div>
                <?php endif; ?>
                
                <img src="<?= htmlspecialchars($moto['image']); ?>" 
                     alt="<?= htmlspecialchars($moto['name']); ?>"
                     class="moto-image">
            </div>

            <!-- Section Détails -->
            <div class="moto-details">
                <div class="moto-header">
                    <span class="moto-brand"><?= htmlspecialchars($brand); ?></span>
                    <h1 class="moto-name"><?= htmlspecialchars($moto['name']); ?></h1>
                    
                    <?php if (!empty($moto['type'])): ?>
                    <div>
                        <span class="type-badge">🏍️ <?= htmlspecialchars($moto['type']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="moto-price">
                        <?= number_format($moto['price'], 0, ',', ' '); ?> €
                    </div>
                </div>

                <!-- Description -->
                <?php if (!empty($moto['description'])): ?>
                <div>
                    <h3 style="margin-bottom: 1rem; color: #1a1a2e;">📝 Description</h3>
                    <div class="moto-description">
                        <?= nl2br(htmlspecialchars($moto['description'])); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Points forts -->
                <div>
                    <h3 style="margin-bottom: 1rem; color: #1a1a2e;">✨ Points forts</h3>
                    <ul class="features-list">
                        <li>
                            <span class="feature-icon">✅</span>
                            <span>Garantie constructeur</span>
                        </li>
                        <li>
                            <span class="feature-icon">🔧</span>
                            <span>Révision effectuée</span>
                        </li>
                        <li>
                            <span class="feature-icon">📋</span>
                            <span>Tous les documents fournis</span>
                        </li>
                        <li>
                            <span class="feature-icon">🚚</span>
                            <span>Livraison possible</span>
                        </li>
                    </ul>
                </div>

                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <form method="post" style="flex: 1;">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($moto['id']); ?>">
                        <button type="submit" name="add_to_cart" class="btn-primary">
                            🛒 Ajouter au panier
                        </button>
                    </form>
                    
                    <a href="index.php" class="btn-secondary">
                        ← Retour au catalogue
                    </a>
                </div>

                <!-- Informations complémentaires -->
                <div style="background: rgba(220, 53, 69, 0.05); padding: 1.5rem; border-radius: 12px; margin-top: 1rem;">
                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                        <strong style="color: #dc3545;">ℹ️ Bon à savoir :</strong><br>
                        • Possibilité de financement<br>
                        • Reprise de votre ancienne moto possible<br>
                        • Essai sur rendez-vous<br>
                        • Contact: 📞 01 23 45 67 89
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const favoriteBtn = document.getElementById('favorite-btn');

        if (favoriteBtn) {
            favoriteBtn.addEventListener('click', function() {
                const videoId = favoriteBtn.getAttribute('data-video-id');

                fetch('add_to_favorites.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ video_id: videoId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.action === 'added') {
                            favoriteBtn.classList.add('active');
                            favoriteBtn.textContent = '❤️';
                            favoriteBtn.title = 'Retirer des favoris';
                        } else {
                            favoriteBtn.classList.remove('active');
                            favoriteBtn.textContent = '🤍';
                            favoriteBtn.title = 'Ajouter aux favoris';
                        }
                    } else {
                        alert(data.message || 'Erreur');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur de connexion');
                });
            });
        }
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>