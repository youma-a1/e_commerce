<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message_content = htmlspecialchars(trim($_POST['message']));
    
    // Ici vous pourriez envoyer un email ou enregistrer dans la BDD
    // Pour la démo, on simule l'envoi
    
    $message = "Votre message a été envoyé avec succès ! Nous vous répondrons dans les 24-48h.";
    $message_type = 'success';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 2rem;
        }

        .contact-info {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
        }

        .contact-form {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
        }

        .info-card {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            padding: 1.5rem;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 16px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateX(10px);
        }

        .info-icon {
            font-size: 2.5rem;
            min-width: 60px;
        }

        .info-content h4 {
            color: #1a1a2e;
            margin-bottom: 0.5rem;
        }

        .info-content p {
            color: #666;
            margin: 0;
        }

        .info-content a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }

        .social-link {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: translateY(-5px) rotate(10deg);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .contact-info,
            .contact-form {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="contact-container">
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="font-size: 5rem; margin-bottom: 1rem;">📧</div>
            <h1>Contactez-nous</h1>
            <p style="color: #666; font-size: 1.2rem; margin-top: 1rem;">
                Notre équipe est là pour vous aider
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-info">
                <h2 style="margin-bottom: 2rem; color: #1a1a2e;">💬 Informations de contact</h2>
                
                <div class="info-card">
                    <div class="info-icon">📧</div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p><a href="mailto:contact@macours.fr">contact@macours.fr</a></p>
                        <small style="color: #999;">Réponse sous 24-48h</small>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">📱</div>
                    <div class="info-content">
                        <h4>Téléphone</h4>
                        <p><a href="tel:+33123456789">+33 1 23 45 67 89</a></p>
                        <small style="color: #999;">Lun-Ven 9h-18h</small>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">🏢</div>
                    <div class="info-content">
                        <h4>Adresse</h4>
                        <p>123 Rue de l'Innovation<br>75001 Paris, France</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">⏰</div>
                    <div class="info-content">
                        <h4>Horaires</h4>
                        <p>Lundi - Vendredi : 9h - 18h<br>
                        Week-end : Fermé</p>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(102, 126, 234, 0.05); border-radius: 16px; text-align: center;">
                    <h4 style="margin-bottom: 1rem;">Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#" class="social-link" title="Facebook">📘</a>
                        <a href="#" class="social-link" title="Twitter">🐦</a>
                        <a href="#" class="social-link" title="Instagram">📷</a>
                        <a href="#" class="social-link" title="LinkedIn">💼</a>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h2 style="margin-bottom: 2rem; color: #1a1a2e;">📝 Envoyez-nous un message</h2>

                <?php if ($message): ?>
                    <div class="<?php echo $message_type === 'success' ? 'success-box' : 'error-box'; ?>">
                        <?php echo $message_type === 'success' ? '✅' : '❌'; ?> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php">
                    <label for="name">👤 Nom complet</label>
                    <input type="text" id="name" name="name" required placeholder="Votre nom">

                    <label for="email">📧 Email</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com" value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>">

                    <label for="subject">📌 Sujet</label>
                    <select id="subject" name="subject" required>
                        <option value="">Choisir un sujet</option>
                        <option value="question">❓ Question générale</option>
                        <option value="support">🛠️ Support technique</option>
                        <option value="billing">💳 Facturation</option>
                        <option value="course">🎓 Contenu des cours</option>
                        <option value="partnership">🤝 Partenariat</option>
                        <option value="other">📋 Autre</option>
                    </select>

                    <label for="message">💬 Message</label>
                    <textarea id="message" name="message" required rows="6" placeholder="Décrivez votre demande en détail..." style="resize: vertical; font-family: 'Poppins', sans-serif;"></textarea>

                    <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; margin-top: 1rem;">
                        📨 Envoyer le message
                    </button>
                </form>

                <div style="margin-top: 2rem; padding: 1rem; background: rgba(102, 126, 234, 0.05); border-radius: 12px; text-align: center;">
                    <small style="color: #666;">
                        🔒 Vos informations sont sécurisées et ne seront jamais partagées
                    </small>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="faq.php" style="display: inline-block; padding: 1rem 2rem; background: rgba(102, 126, 234, 0.1); color: #667eea; text-decoration: none; border-radius: 50px; font-weight: 600; margin-right: 1rem;">
                ❓ Consultez la FAQ
            </a>
            <a href="accueil.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600;">
                🏠 Retour à l'accueil
            </a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>