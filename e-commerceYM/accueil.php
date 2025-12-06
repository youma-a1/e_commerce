<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: connexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - MotoShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 4rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(220, 53, 69, 0.25);
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }

        .hero h1 {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.4rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .stat-card {
            padding: 2rem;
            background: rgba(220, 53, 69, 0.05);
            border-radius: 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(220, 53, 69, 0.2);
            border-color: #dc3545;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2.5rem;
            max-width: 1600px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .brand-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 4px 16px rgba(220, 53, 69, 0.15);
            transition: all 0.4s ease;
            animation: fadeInUp 0.6s ease;
            text-align: center;
        }

        .brand-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 48px rgba(220, 53, 69, 0.25);
        }

        .brand-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
        }

        .brand-card h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #1a1a2e;
        }

        .brand-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0.25rem;
        }

        .cta-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 12px 48px rgba(220, 53, 69, 0.4);
        }

        .cta-section h2 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .cta-button {
            display: inline-block;
            padding: 1.25rem 3rem;
            background: white;
            color: #dc3545;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1400px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(220, 53, 69, 0.15);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(220, 53, 69, 0.25);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            .brands-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="hero">
        <h1>🏍️ Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</h1>
        <p>Découvrez notre sélection exclusive de motos</p>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">100+</div>
                <div>Motos disponibles</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4</div>
                <div>Grandes marques</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div>Service client</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">🔒</div>
                <div>Paiement sécurisé</div>
            </div>
        </div>
    </div>

    <div style="text-align: center; max-width: 1600px; margin: 0 auto; padding: 2rem;">
        <h2 style="font-size: 2.5rem; background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            🏭 Nos Marques
        </h2>
        <p style="color: #666; font-size: 1.1rem; margin-top: 1rem;">
            Explorez les plus grandes marques de motos
        </p>
    </div>

    <div class="brands-grid">
        <?php
        $brands = [
            [
                'icon' => '⚡',
                'name' => 'Yamaha',
                'color' => '#0091DA',
                'description' => 'Innovation japonaise et performance sportive',
                'models' => ['MT-07', 'MT-09', 'Ténéré 700', 'Tracer 9']
            ],
            [
                'icon' => '🔴',
                'name' => 'Honda',
                'color' => '#CC0000',
                'description' => 'Fiabilité légendaire et technologie de pointe',
                'models' => ['Africa Twin', 'CB750 Hornet', 'NT1100']
            ],
            [
                'icon' => '🔵',
                'name' => 'BMW',
                'color' => '#1C69D4',
                'description' => 'Excellence allemande et luxe premium',
                'models' => ['R1250 GS', 'S1000RR', 'F850 GS']
            ],
            [
                'icon' => '🟢',
                'name' => 'Kawasaki',
                'color' => '#00923F',
                'description' => 'Esprit sportif et performances extrêmes',
                'models' => ['Ninja', 'Z900', 'Versys']
            ],
        ];

        foreach ($brands as $brand):
        ?>
            <div class="brand-card">
                <div class="brand-icon"><?= $brand['icon'] ?></div>
                <h3 style="color: <?= $brand['color'] ?>;"><?= htmlspecialchars($brand['name']) ?></h3>
                <p style="color: #666; margin: 1rem 0;"><?= htmlspecialchars($brand['description']) ?></p>
                
                <div style="margin-top: 1.5rem;">
                    <?php foreach ($brand['models'] as $model): ?>
                        <span class="brand-badge"><?= htmlspecialchars($model) ?></span>
                    <?php endforeach; ?>
                </div>
                
                <a href="index.php?filter_<?= strtolower($brand['name']) ?>=1" style="display: inline-block; margin-top: 1.5rem; padding: 1rem 2rem; background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.3s ease;">
                    Voir les motos →
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; max-width: 1600px; margin: 3rem auto; padding: 2rem;">
        <h2 style="font-size: 2.5rem; background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            ✨ Pourquoi nous choisir ?
        </h2>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Paiement 100% sécurisé</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Toutes vos transactions sont protégées par un cryptage SSL
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <h3>Livraison partout en France</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Service de livraison professionnel sur toute la France
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">✅</div>
            <h3>Garantie constructeur</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Toutes nos motos sont garanties par le constructeur
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔧</div>
            <h3>Service après-vente</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Équipe d'experts à votre écoute 24/7
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>Démarches simplifiées</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Nous gérons toute la paperasse administrative
            </p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Financement disponible</h3>
            <p style="color: #666; margin-top: 0.5rem;">
                Solutions de financement adaptées à votre budget
            </p>
        </div>
    </div>

    <div class="cta-section">
        <h2>Prêt à trouver votre moto idéale ? 🏍️</h2>
        <p>Explorez notre catalogue complet et trouvez la moto de vos rêves</p>
        <a href="index.php" class="cta-button">Voir toutes les motos</a>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>