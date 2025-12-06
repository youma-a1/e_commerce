<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de confidentialité - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .legal-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
            animation: fadeInUp 0.6s ease;
        }

        .legal-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 3px solid;
            border-image: linear-gradient(90deg, #667eea 0%, #764ba2 100%) 1;
        }

        .legal-section {
            margin: 2.5rem 0;
        }

        .legal-section h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .legal-section p {
            line-height: 1.8;
            color: #666;
            margin: 1rem 0;
        }

        .legal-section ul {
            margin: 1rem 0 1rem 2rem;
            line-height: 1.8;
        }

        .legal-section li {
            margin: 0.5rem 0;
            color: #666;
        }

        .highlight-box {
            background: rgba(102, 126, 234, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            margin: 1.5rem 0;
        }

        .last-updated {
            text-align: center;
            color: #666;
            font-style: italic;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="legal-container">
        <div class="legal-header">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🔒</div>
            <h1>Politique de confidentialité</h1>
            <p style="color: #666; margin-top: 1rem;">
                MaCoursPlateforme s'engage à protéger vos données personnelles
            </p>
        </div>

        <div class="legal-section">
            <h3>📋 1. Collecte des données</h3>
            <p>
                Nous collectons les informations suivantes lors de votre inscription et utilisation de notre plateforme :
            </p>
            <ul>
                <li>Nom d'utilisateur et adresse email</li>
                <li>Mot de passe (crypté)</li>
                <li>Adresse de livraison (pour les commandes)</li>
                <li>Historique d'achat et préférences de cours</li>
                <li>Données de navigation (cookies)</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>🛡️ 2. Utilisation des données</h3>
            <p>
                Vos données personnelles sont utilisées pour :
            </p>
            <ul>
                <li>Gérer votre compte et vos accès aux cours</li>
                <li>Traiter vos commandes et paiements</li>
                <li>Améliorer nos services et personnaliser votre expérience</li>
                <li>Vous envoyer des communications importantes</li>
                <li>Assurer la sécurité de notre plateforme</li>
            </ul>
            
            <div class="highlight-box">
                <strong>🔐 Engagement :</strong> Nous ne vendons ni ne partageons vos données personnelles avec des tiers à des fins commerciales.
            </div>
        </div>

        <div class="legal-section">
            <h3>🔐 3. Sécurité des données</h3>
            <p>
                Nous mettons en œuvre des mesures de sécurité pour protéger vos informations :
            </p>
            <ul>
                <li>Cryptage SSL/TLS pour toutes les transmissions</li>
                <li>Mots de passe hashés avec bcrypt</li>
                <li>Serveurs sécurisés et surveillance 24/7</li>
                <li>Sauvegardes régulières</li>
                <li>Accès restreint aux données personnelles</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>🍪 4. Cookies</h3>
            <p>
                Nous utilisons des cookies pour améliorer votre expérience :
            </p>
            <ul>
                <li><strong>Cookies essentiels :</strong> Nécessaires au fonctionnement du site</li>
                <li><strong>Cookies de performance :</strong> Pour analyser l'utilisation</li>
                <li><strong>Cookies de préférence :</strong> Pour mémoriser vos choix</li>
            </ul>
            <p>
                Vous pouvez gérer vos préférences cookies dans les paramètres de votre navigateur.
            </p>
        </div>

        <div class="legal-section">
            <h3>👤 5. Vos droits (RGPD)</h3>
            <p>
                Conformément au RGPD, vous disposez des droits suivants :
            </p>
            <ul>
                <li><strong>Droit d'accès :</strong> Consulter vos données personnelles</li>
                <li><strong>Droit de rectification :</strong> Modifier vos informations</li>
                <li><strong>Droit à l'effacement :</strong> Supprimer votre compte</li>
                <li><strong>Droit à la portabilité :</strong> Récupérer vos données</li>
                <li><strong>Droit d'opposition :</strong> Refuser certains traitements</li>
            </ul>
            
            <div class="highlight-box">
                <strong>📧 Contact :</strong> Pour exercer vos droits, contactez-nous à <a href="mailto:privacy@macours.fr" style="color: #667eea; font-weight: 600;">privacy@macours.fr</a>
            </div>
        </div>

        <div class="legal-section">
            <h3>🌍 6. Transferts internationaux</h3>
            <p>
                Vos données sont hébergées en France et dans l'Union Européenne. Nous ne transférons pas vos données hors de l'UE sans garanties appropriées.
            </p>
        </div>

        <div class="legal-section">
            <h3>👶 7. Mineurs</h3>
            <p>
                Notre service est destiné aux personnes de 16 ans et plus. Si vous avez moins de 16 ans, vous devez obtenir le consentement de vos parents ou tuteurs légaux.
            </p>
        </div>

        <div class="legal-section">
            <h3>📝 8. Modifications</h3>
            <p>
                Nous nous réservons le droit de modifier cette politique de confidentialité. Les modifications seront publiées sur cette page avec une nouvelle date de mise à jour.
            </p>
        </div>

        <div class="last-updated">
            📅 Dernière mise à jour : <?php echo date('d/m/Y'); ?>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="contact.php" style="display: inline-block; padding: 1rem 2.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700; margin-right: 1rem;">
                📧 Nous contacter
            </a>
            <a href="accueil.php" style="display: inline-block; padding: 1rem 2.5rem; background: rgba(102, 126, 234, 0.1); color: #667eea; text-decoration: none; border-radius: 50px; font-weight: 700;">
                🏠 Retour à l'accueil
            </a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>