<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

date_default_timezone_set('Europe/Paris');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE expires_at < NOW()");
        $stmt->execute();

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            $conn->prepare("INSERT INTO password_resets (email, token, expires_at, created_at) VALUES (:email, :token, :expires_at, NOW())")
                ->execute(['email' => $email, 'token' => $token, 'expires_at' => $expiry]);

            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/reset_password.php?token=$token";
            
            $message = "Un lien de réinitialisation a été envoyé (lien de test : $resetLink)";
            $message_type = 'success';
        } else {
            $message = "Aucun compte trouvé pour cet email.";
            $message_type = 'error';
        }
    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div style="width: 100%; max-width: 520px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem;">
                    🔑
                </div>
                <h2>Mot de passe oublié</h2>
                <p style="color: #666;">Réinitialisez votre mot de passe</p>
            </div>

            <div class="signup-container">
                <?php if ($message): ?>
                    <div class="<?php echo $message_type === 'success' ? 'success-box' : 'error-box'; ?>">
                        <?php echo $message_type === 'success' ? '✅' : '❌'; ?> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="info-box" style="margin-bottom: 2rem;">
                    <strong>ℹ️ Comment ça marche ?</strong>
                    <ul style="margin: 1rem 0; padding-left: 1.5rem;">
                        <li>Entrez votre adresse email</li>
                        <li>Recevez un lien de réinitialisation</li>
                        <li>Le lien expire après 15 minutes</li>
                    </ul>
                </div>
                
                <form action="reset_password_request.php" method="POST">
                    <label for="email">📧 Votre adresse email</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com">
                    <button type="submit">📨 Envoyer le lien</button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(0, 0, 0, 0.1);">
                    <a href="connexion.php" style="color: #667eea; font-weight: 600;">← Retour à la connexion</a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>