<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions d'utilisation - MaCoursPlateforme</title>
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

        .legal-section p, .legal-section li {
            line-height: 1.8;
            color: #666;
        }

        .legal-section ul {
            margin: 1rem 0 1rem 2rem;
        }

        .legal-section li {
            margin: 0.5rem 0;
        }

        .highlight-box {
            background: rgba(102, 126, 234, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="legal-container">
        <div class="legal-header">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📜</div>
            <h1>Conditions Générales d'Utilisation</h1>
            <p style="color: #666; margin-top: 1rem;">
                Veuillez lire attentivement ces conditions avant d'utiliser nos services
            </p>
        </div>

        <div class="legal-section">
            <h3>📝 1. Acceptation des conditions</h3>
            <p>
                En accédant et en utilisant MaCoursPlateforme, vous acceptez d'être lié par les présentes conditions générales d'utilisation. Si vous n'acceptez pas ces conditions, veuillez ne pas utiliser notre plateforme.
            </p>
        </div>

        <div class="legal-section">
            <h3>👤 2. Création de compte</h3>
            <p>
                Pour accéder à nos cours, vous devez créer un compte en fournissant des informations exactes et à jour :
            </p>
            <ul>
                <li>Vous devez avoir au moins 16 ans</li>
                <li>Vous êtes responsable de la confidentialité de votre mot de passe</li>
                <li>Vous ne pouvez pas partager votre compte</li>
                <li>Vous devez nous informer de toute utilisation non autorisée</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>🎓 3. Accès aux cours</h3>
            <p>
                Nos cours sont fournis selon les modalités suivantes :
            </p>
            <ul>
                <li><strong>Licence d'utilisation :</strong> Accès personnel et non transférable</li>
                <li><strong>Durée :</strong> Accès illimité aux cours achetés</li>
                <li><strong>Restrictions :</strong> Interdiction de télécharger, copier ou redistribuer</li>
                <li><strong>Mises à jour :</strong> Nous pouvons mettre à jour le contenu sans préavis</li>
            </ul>
            
            <div class="highlight-box">
                <strong>⚠️ Important :</strong> Tout partage non autorisé de contenu peut entraîner la suspension de votre compte.
            </div>
        </div>

        <div class="legal-section">
            <h3>💳 4. Paiements et remboursements</h3>
            <p><strong>Tarifs :</strong></p>
            <ul>
                <li>Les prix sont indiqués en euros (€) TTC</li>
                <li>Nous nous réservons le droit de modifier nos tarifs</li>
                <li>Les promotions sont limitées dans le temps</li>
            </ul>
            
            <p><strong>Remboursements :</strong></p>
            <ul>
                <li>Garantie satisfait ou remboursé 30 jours</li>
                <li>Demande à effectuer via <a href="contact.php" style="color: #667eea; font-weight: 600;">notre formulaire de contact</a></li>
                <li>Remboursement sous 7-14 jours ouvrés</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>🚫 5. Utilisation interdite</h3>
            <p>
                Vous vous engagez à ne pas :
            </p>
            <ul>
                <li>Utiliser la plateforme à des fins illégales</li>
                <li>Partager ou revendre les cours</li>
                <li>Harceler d'autres utilisateurs</li>
                <li>Tenter de pirater ou d'accéder de manière non autorisée</li>
                <li>Utiliser des robots ou scripts automatisés</li>
                <li>Copier ou reproduire le contenu sans autorisation</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>©️ 6. Propriété intellectuelle</h3>
            <p>
                Tout le contenu de MaCoursPlateforme (vidéos, textes, images, logos) est protégé par le droit d'auteur et appartient à MaCoursPlateforme ou à ses concédants de licence.
            </p>
            <div class="highlight-box">
                <strong>©️ Droits d'auteur :</strong> Tous droits réservés © <?php echo date('Y'); ?> MAROUF Younès
            </div>
        </div>

        <div class="legal-section">
            <h3>⚖️ 7. Limitation de responsabilité</h3>
            <p>
                MaCoursPlateforme s'efforce de fournir des informations exactes et à jour, mais :
            </p>
            <ul>
                <li>Nous ne garantissons pas l'exactitude complète du contenu</li>
                <li>Nous ne sommes pas responsables des interruptions de service</li>
                <li>L'utilisation de la plateforme est à vos risques</li>
                <li>Nous ne sommes pas responsables des résultats d'apprentissage</li>
            </ul>
        </div>

        <div class="legal-section">
            <h3>🔄 8. Modifications des conditions</h3>
            <p>
                Nous nous réservons le droit de modifier ces conditions à tout moment. Les modifications prendront effet dès leur publication sur cette page. Votre utilisation continue de la plateforme constitue votre acceptation des nouvelles conditions.
            </p>
        </div>

        <div class="legal-section">
            <h3>⚖️ 9. Droit applicable</h3>
            <p>
                Ces conditions sont régies par le droit français. Tout litige sera soumis aux tribunaux compétents de Paris, France.
            </p>
        </div>

        <div class="legal-section">
            <h3>📞 10. Contact</h3>
            <p>
                Pour toute question concernant ces conditions, contactez-nous :
            </p>
            <ul>
                <li>📧 Email : <a href="mailto:contact@macours.fr" style="color: #667eea; font-weight: 600;">contact@macours.fr</a></li>
                <li>📱 Téléphone : +33 1 23 45 67 89</li>
                <li>🏢 Adresse : 123 Rue de l'Innovation, 75001 Paris, France</li>
            </ul>
        </div>

        <div style="text-align: center; color: #666; font-style: italic; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(0, 0, 0, 0.1);">
            📅 Dernière mise à jour : <?php echo date('d/m/Y'); ?>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="privacy.php" style="display: inline-block; padding: 1rem 2.5rem; background: rgba(102, 126, 234, 0.1); color: #667eea; text-decoration: none; border-radius: 50px; font-weight: 700; margin-right: 1rem;">
                🔒 Confidentialité
            </a>
            <a href="accueil.php" style="display: inline-block; padding: 1rem 2.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">
                🏠 Retour à l'accueil
            </a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>