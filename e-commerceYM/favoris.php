<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

if (!isset($_SESSION['username'])) {
    die("L'utilisateur n'est pas connecté.");
}

$user_id = $_SESSION['username'];

include 'bdd.php';

try {
    if (!isset($pdo)) {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    
    $stmt = $pdo->prepare("
        SELECT p.id, p.name, p.image, p.video, p.price, p.type
        FROM favoris f
        JOIN products p ON f.video_id = p.id
        WHERE f.user_id = :user_id
    ");
    $stmt->execute(['user_id' => $user_id]);
    $favoris = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Favoris - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .favoris-header {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
        }

        .favoris-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: pulse 2s ease-in-out infinite;
        }

        .empty-favoris {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
            margin: 2rem auto;
            max-width: 800px;
        }

        .favorite-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 50px;
            height: 50px;
            background: #f5576c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .favorite-badge:hover {
            transform: scale(1.2) rotate(10deg);
        }

        .product-item {
            position: relative;
        }

        .removing {
            animation: fadeOut 0.5s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(0.8);
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="favoris-header">
        <div class="favoris-icon">❤️</div>
        <h1>Mes Favoris</h1>
        <p style="color: #666; font-size: 1.1rem; margin-top: 1rem;">
            Retrouvez ici tous vos cours préférés
        </p>
    </div>

    <div class="product-list">
        <?php if (empty($favoris)): ?>
            <div class="empty-favoris" style="grid-column: 1 / -1;">
                <div style="font-size: 6rem; margin-bottom: 1.5rem;">💔</div>
                <h2>Aucun favori pour le moment</h2>
                <p style="color: #666; margin: 1.5rem 0;">
                    Parcourez notre catalogue et ajoutez vos cours préférés !
                </p>
                <a href="index.php" style="display: inline-block; margin-top: 1.5rem; padding: 1.25rem 3rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">
                    📚 Explorer le catalogue
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($favoris as $favori): ?>
                <div class="product-item" data-product-id="<?php echo htmlspecialchars($favori['id']); ?>">
                    <div class="favorite-badge" data-video-id="<?php echo htmlspecialchars($favori['id']); ?>" title="Retirer des favoris">
                        ❤️
                    </div>
                    
                    <img src="<?php echo htmlspecialchars($favori['image']); ?>" alt="<?php echo htmlspecialchars($favori['name']); ?>">
                    
                    <h2>
                        <a href="video.php?id=<?php echo htmlspecialchars($favori['id']); ?>">
                            <?php echo htmlspecialchars($favori['name']); ?>
                        </a>
                    </h2>
                    
                    <p style="font-size: 1.3rem; font-weight: 700; color: #667eea; margin: 1rem 0;">
                        💰 <?php echo htmlspecialchars($favori['price']); ?>€
                    </p>
                    
                    <a href="video.php?id=<?php echo htmlspecialchars($favori['id']); ?>" style="display: inline-block; width: 100%; padding: 1rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; text-align: center; transition: all 0.3s ease;">
                        👁️ Voir le cours
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        document.querySelectorAll('.favorite-badge').forEach(badge => {
            badge.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const videoId = badge.getAttribute('data-video-id');
                const productItem = badge.closest('.product-item');

                if (confirm('Voulez-vous retirer ce cours de vos favoris ?')) {
                    fetch('add_to_favorites.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ video_id: videoId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.action === 'removed') {
                            productItem.classList.add('removing');
                            
                            setTimeout(() => {
                                productItem.remove();
                                
                                const remainingItems = document.querySelectorAll('.product-item').length;
                                if (remainingItems === 0) {
                                    location.reload();
                                }
                            }, 500);
                        } else {
                            alert(data.message || 'Erreur');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert('Erreur de connexion');
                    });
                }
            });
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>