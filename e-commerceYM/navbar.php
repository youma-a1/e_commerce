<?php
include 'bdd.php';

$favoris_exist = false;

if (isset($_SESSION['username'])) {
    try {
        if (!isset($pdo)) {
            $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM favoris WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $_SESSION['username']]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $favoris_exist = true;
        }
    } catch (PDOException $e) {
        error_log("Erreur : " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 15px 30px;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        body {
            margin-top: 80px;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-left a {
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .navbar-left a:hover {
            color: #dc3545;
            transform: scale(1.05);
        }

        .logo-icon {
            font-size: 2rem;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(10deg); }
        }

        .navbar-right {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .navbar-right a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-family: Arial, sans-serif;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .navbar-right a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .navbar-right a:hover::before {
            left: 100%;
        }

        .navbar-right a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50px;
            padding: 5px 15px;
            backdrop-filter: blur(10px);
        }

        .search-bar form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .search-bar input[type="text"] {
            padding: 10px 15px;
            border: none;
            background: transparent;
            color: white;
            border-radius: 50px;
            width: 250px;
            font-size: 1rem;
            outline: none;
        }

        .search-bar input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .search-bar button {
            background: none;
            border: none;
            padding: 0;
            margin-left: 5px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .search-bar button:hover {
            transform: scale(1.2) rotate(10deg);
        }

        .search-icon {
            font-size: 1.5rem;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Menu hamburger */
        .navbar-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .navbar-toggle span {
            width: 30px;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .navbar-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(8px, 8px);
        }

        .navbar-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .navbar-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        @media (max-width: 968px) {
            .navbar-toggle {
                display: flex;
            }

            .navbar-right {
                position: fixed;
                top: 70px;
                right: -100%;
                flex-direction: column;
                background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
                width: 280px;
                padding: 2rem;
                gap: 1rem;
                transition: right 0.3s ease;
                box-shadow: -4px 0 20px rgba(0, 0, 0, 0.3);
                border-radius: 0 0 0 20px;
                max-height: calc(100vh - 70px);
                overflow-y: auto;
            }

            .navbar-right.active {
                right: 0;
            }

            .navbar-right a {
                width: 100%;
                text-align: center;
            }

            .search-bar {
                width: 100%;
                justify-content: center;
            }

            .search-bar input[type="text"] {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 10px 15px;
            }

            .navbar-left a {
                font-size: 1.2rem;
            }

            .logo-icon {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar" id="mainNavbar">
        <div class="navbar-left">
            <a href="moto.php">
                <span class="logo-icon">🏍️</span>
                <span>MotoShop</span>
            </a>
        </div>

        <div class="search-bar">
            <form action="search.php" method="get">
                <input type="text" 
                       name="query" 
                       placeholder="🔍 Rechercher une moto..." 
                       required>
                <button type="submit">
                    <span class="search-icon">🔎</span>
                </button>
            </form>
        </div>

        <!-- Bouton hamburger -->
        <div class="navbar-toggle" id="navbarToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="navbar-right" id="navbarMenu">
            <?php if (!isset($_SESSION['username']) || empty($_SESSION['username'])): ?>
                <a href="connexion.php" style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);">
                    🔐 Connexion
                </a>
                <a href="inscription.php" style="background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);">
                    ✨ Inscription
                </a>
            <?php else: ?>
                <a href="accueil.php">🏠 Accueil</a>
                <a href="moto.php">🏍️ Motos</a>
                <a href="favoris.php" style="position: relative;">
                    ❤️ Favoris
                    <?php if ($favoris_exist): ?>
                        <span class="notification-badge">!</span>
                    <?php endif; ?>
                </a>
                <a href="compte.php">👤 Compte</a>
                <a href="cart.php" style="position: relative;">
                    🛒 Panier
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="notification-badge"><?php echo array_sum($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                <a href="deconnexion.php" 
                   onclick="return confirm('Voulez-vous vraiment vous déconnecter ?');"
                   style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);">
                    🚪 Déconnexion
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <script>
        // Menu hamburger toggle
        const navbarToggle = document.getElementById('navbarToggle');
        const navbarMenu = document.getElementById('navbarMenu');
        const navbar = document.getElementById('mainNavbar');

        if (navbarToggle && navbarMenu) {
            navbarToggle.addEventListener('click', function() {
                navbarToggle.classList.toggle('active');
                navbarMenu.classList.toggle('active');
            });

            // Fermer le menu au clic sur un lien
            const navLinks = navbarMenu.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    navbarToggle.classList.remove('active');
                    navbarMenu.classList.remove('active');
                });
            });

            // Fermer le menu au clic en dehors
            document.addEventListener('click', function(event) {
                const isClickInsideNav = navbar.contains(event.target);
                
                if (!isClickInsideNav && navbarMenu.classList.contains('active')) {
                    navbarToggle.classList.remove('active');
                    navbarMenu.classList.remove('active');
                }
            });
        }

        // Effet au scroll
        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > lastScroll && currentScroll > 200) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }

            lastScroll = currentScroll;
        });
    </script>
</body>
</html>