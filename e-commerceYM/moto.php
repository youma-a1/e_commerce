<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $priceQuery = $pdo->query("SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products");
    $priceResult = $priceQuery->fetch(PDO::FETCH_ASSOC);
    $minPrice = $priceResult['min_price'] ?? 0;
    $maxPrice = $priceResult['max_price'] ?? 100;

    $sql = "SELECT id, name, image, price, type FROM products WHERE 1=1";
    
    if (isset($_GET['price_min']) && isset($_GET['price_max'])) {
        $min_price = (float)$_GET['price_min'];
        $max_price = (float)$_GET['price_max'];
        $sql .= " AND price BETWEEN :min_price AND :max_price";
    }

    $stmt = $pdo->prepare($sql);
    
    if (isset($_GET['price_min']) && isset($_GET['price_max'])) {
        $stmt->bindParam(':min_price', $min_price, PDO::PARAM_STR);
        $stmt->bindParam(':max_price', $max_price, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les favoris de l'utilisateur
    $userFavorites = [];
    if (isset($_SESSION['username'])) {
        try {
            $favStmt = $pdo->prepare("SELECT video_id FROM favoris WHERE user_id = :user_id");
            $favStmt->execute(['user_id' => $_SESSION['username']]);
            $userFavorites = $favStmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            // Table favoris n'existe pas encore, on continue sans favoris
            $userFavorites = [];
        }
    }

} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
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

function getBrandFromName($name) {
    if (stripos($name, 'yamaha') !== false) return 'Yamaha';
    if (stripos($name, 'honda') !== false) return 'Honda';
    if (stripos($name, 'bmw') !== false) return 'BMW';
    if (stripos($name, 'kawasaki') !== false) return 'Kawasaki';
    return 'Autre';
}

if (isset($_GET['filter_yamaha']) || isset($_GET['filter_honda']) || isset($_GET['filter_bmw']) || isset($_GET['filter_kawasaki'])) {
    $products = array_filter($products, function($product) {
        $brand = getBrandFromName($product['name']);
        
        if (isset($_GET['filter_yamaha']) && $brand === 'Yamaha') return true;
        if (isset($_GET['filter_honda']) && $brand === 'Honda') return true;
        if (isset($_GET['filter_bmw']) && $brand === 'BMW') return true;
        if (isset($_GET['filter_kawasaki']) && $brand === 'Kawasaki') return true;
        
        return false;
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue Motos - MotoShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin-top: 80px;
            background: #f5f5f5;
        }
        
        .catalog-hero {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            text-align: center;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .catalog-hero h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .results-badge {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 1rem;
        }

        .filter-box {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .filter-group {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
        }

        .filter-group strong {
            display: block;
            margin-bottom: 1rem;
            color: #dc3545;
            font-size: 1.1rem;
        }

        .filter-option {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .filter-option input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #dc3545;
        }

        .filter-option label {
            cursor: pointer;
            flex: 1;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            max-width: 1600px;
            margin: 3rem auto;
            padding: 0 2rem 4rem;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(220, 53, 69, 0.2);
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: contain;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 20px 20px 0 0;
        }

        .favorite-btn-card {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            z-index: 10;
        }

        .favorite-btn-card:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.3);
        }

        .favorite-btn-card.active {
            animation: heartBeat 0.3s ease;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.2); }
            50% { transform: scale(1.1); }
            75% { transform: scale(1.15); }
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-brand {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .product-card h2 {
            font-size: 1.3rem;
            margin: 0.5rem 0 1rem;
            color: #1a1a2e;
        }

        .product-card h2 a {
            color: #1a1a2e;
            text-decoration: none;
        }

        .product-card h2 a:hover {
            color: #dc3545;
        }

        .product-price {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1rem 0;
        }

        .product-card button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .product-card button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            grid-column: 1 / -1;
        }

        .price-slider-container {
            margin: 1rem 0;
        }

        input[type="range"] {
            width: 100%;
            height: 6px;
            background: #ddd;
            border-radius: 5px;
            outline: none;
            -webkit-appearance: none;
            margin: 0.5rem 0;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            background: #dc3545;
            border-radius: 50%;
            cursor: pointer;
        }

        .price-display {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            color: #dc3545;
            margin-top: 0.5rem;
        }

        @media (max-width: 768px) {
            .catalog-hero h1 { font-size: 2rem; }
            .product-list { grid-template-columns: 1fr; }
            .filter-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="catalog-hero">
        <h1>🏍️ Catalogue de Motos</h1>
        <p style="color: #666; font-size: 1.2rem; margin-top: 1rem;">Trouvez la moto de vos rêves</p>
        <div class="results-badge">
            <?php echo count($products); ?> moto(s) disponible(s)
        </div>
    </div>

    <div class="filter-box">
        <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">🎯 Filtres</h3>
        
        <form method="get" id="filterForm">
            <div class="filter-grid">
                <div class="filter-group">
                    <strong>🏭 Marques</strong>
                    
                    <div class="filter-option">
                        <input type="checkbox" name="filter_yamaha" id="yamaha" <?php echo isset($_GET['filter_yamaha']) ? 'checked' : ''; ?>>
                        <label for="yamaha">⚡ Yamaha</label>
                    </div>

                    <div class="filter-option">
                        <input type="checkbox" name="filter_honda" id="honda" <?php echo isset($_GET['filter_honda']) ? 'checked' : ''; ?>>
                        <label for="honda">🔴 Honda</label>
                    </div>

                    <div class="filter-option">
                        <input type="checkbox" name="filter_bmw" id="bmw" <?php echo isset($_GET['filter_bmw']) ? 'checked' : ''; ?>>
                        <label for="bmw">🔵 BMW</label>
                    </div>

                    <div class="filter-option">
                        <input type="checkbox" name="filter_kawasaki" id="kawasaki" <?php echo isset($_GET['filter_kawasaki']) ? 'checked' : ''; ?>>
                        <label for="kawasaki">🟢 Kawasaki</label>
                    </div>
                </div>

                <div class="filter-group">
                    <strong>💰 Prix</strong>
                    <div class="price-slider-container">
                        <input type="range" name="price_min" min="<?php echo $minPrice; ?>" max="<?php echo $maxPrice; ?>" value="<?php echo isset($_GET['price_min']) ? $_GET['price_min'] : $minPrice; ?>" id="minPrice">
                        <input type="range" name="price_max" min="<?php echo $minPrice; ?>" max="<?php echo $maxPrice; ?>" value="<?php echo isset($_GET['price_max']) ? $_GET['price_max'] : $maxPrice; ?>" id="maxPrice">
                    </div>
                    <div class="price-display">
                        <span><span id="price-min"><?php echo number_format(isset($_GET['price_min']) ? $_GET['price_min'] : $minPrice, 0, ',', ' '); ?></span>€</span>
                        <span><span id="price-max"><?php echo number_format(isset($_GET['price_max']) ? $_GET['price_max'] : $maxPrice, 0, ',', ' '); ?></span>€</span>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="index.php" style="display: inline-block; padding: 1rem 2rem; background: #f8f9fa; color: #dc3545; text-decoration: none; border-radius: 50px; font-weight: 600;">
                    🔄 Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <div class="product-list">
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div style="font-size: 5rem;">🔍</div>
                <h2>Aucune moto trouvée</h2>
                <p style="color: #666;">Modifiez vos filtres</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): 
                $brand = getBrandFromName($product['name']);
                $isFavorite = in_array($product['id'], $userFavorites);
            ?>
                <div class="product-card">
                    <?php 
                    // DEBUG: Afficher le statut de connexion
                    // SUPPRIMEZ ces 3 lignes une fois que ça fonctionne
                    if (!isset($_SESSION['username'])) {
                        echo '<div style="position: absolute; top: 0; left: 0; background: red; color: white; padding: 0.5rem; font-size: 0.7rem; z-index: 999;">PAS CONNECTÉ</div>';
                    }
                    ?>
                    <?php if (isset($_SESSION['username'])): ?>
                        <div class="favorite-btn-card <?= $isFavorite ? 'active' : '' ?>" 
                             data-video-id="<?= $product['id'] ?>"
                             title="<?= $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>">
                            <?= $isFavorite ? '❤️' : '🤍' ?>
                        </div>
                    <?php endif; ?>
                    
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    
                    <div class="product-info">
                        <span class="product-brand"><?php echo htmlspecialchars($brand); ?></span>
                        
                        <h2>
                            <a href="video.php?id=<?php echo htmlspecialchars($product['id']); ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                        </h2>
                        
                        <div class="product-price">
                            <?php echo number_format($product['price'], 0, ',', ' '); ?> €
                        </div>
                        
                        <form method="post" action="">
                            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                            <button type="submit" name="add_to_cart">🛒 Ajouter au panier</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        const minSlider = document.getElementById('minPrice');
        const maxSlider = document.getElementById('maxPrice');
        const minPriceLabel = document.getElementById('price-min');
        const maxPriceLabel = document.getElementById('price-max');
        const filterForm = document.getElementById('filterForm');

        function formatNumber(num) {
            return new Intl.NumberFormat('fr-FR').format(num);
        }

        minSlider.addEventListener('input', function() {
            if (parseInt(minSlider.value) > parseInt(maxSlider.value)) {
                maxSlider.value = minSlider.value;
            }
            minPriceLabel.textContent = formatNumber(minSlider.value);
        });

        minSlider.addEventListener('change', function() {
            filterForm.submit();
        });

        maxSlider.addEventListener('input', function() {
            if (parseInt(maxSlider.value) < parseInt(minSlider.value)) {
                minSlider.value = maxSlider.value;
            }
            maxPriceLabel.textContent = formatNumber(maxSlider.value);
        });

        maxSlider.addEventListener('change', function() {
            filterForm.submit();
        });

        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', () => filterForm.submit());
        });

        // Gestion des favoris
        document.querySelectorAll('.favorite-btn-card').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const videoId = this.getAttribute('data-video-id');
                const isActive = this.classList.contains('active');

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
                            this.classList.add('active');
                            this.textContent = '❤️';
                            this.title = 'Retirer des favoris';
                        } else {
                            this.classList.remove('active');
                            this.textContent = '🤍';
                            this.title = 'Ajouter aux favoris';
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
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>