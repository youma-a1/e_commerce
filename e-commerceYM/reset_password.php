<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

$error_message = '';
$token = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'bdd.php';

    $token = htmlspecialchars(trim($_POST['token'])); 
    $new_password = trim($_POST['new_password']); 
    $confirm_password = trim($_POST['confirm_password']); 

    if ($new_password !== $confirm_password) {
        $error_message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($new_password) < 8) {
        $error_message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = :token AND expires_at > NOW()");
            $stmt->bindParam(':token', $token);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $email = $stmt->fetchColumn();
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                $updateStmt = $conn->prepare("UPDATE users SET password = :password WHERE email = :email");
                $updateStmt->execute(['password' => $hashed_password, 'email' => $email]);

                $deleteStmt = $conn->prepare("DELETE FROM password_resets WHERE token = :token");
                $deleteStmt->execute(['token' => $token]);

                $_SESSION['success_message'] = "Votre mot de passe a été réinitialisé !";
                header('Location: connexion.php');
                exit;
            } else {
                $error_message = "Le lien est invalide ou a expiré.";
            }
        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
    }
} elseif (isset($_GET['token'])) {
    $token = htmlspecialchars($_GET['token']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div style="width: 100%; max-width: 520px;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem;">
                    🔐
                </div>
                <h2>Nouveau mot de passe</h2>
                <p style="color: #666;">Choisissez un mot de passe sécurisé</p>
            </div>

            <div class="signup-container">
                <?php if ($error_message): ?>
                    <div class="error-box">
                        ❌ <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <div class="info-box" style="margin-bottom: 2rem;">
                    <strong>🔒 Critères du mot de passe :</strong>
                    <ul style="margin: 0.5rem 0; padding-left: 1.5rem;">
                        <li>Minimum 8 caractères</li>
                        <li>Majuscules et minuscules recommandées</li>
                        <li>Chiffres recommandés</li>
                    </ul>
                </div>
                
                <form action="reset_password.php" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token); ?>">
                    
                    <label for="new_password">🔑 Nouveau mot de passe</label>
                    <input type="password" id="new_password" name="new_password" required minlength="8" placeholder="Minimum 8 caractères">
                    
                    <label for="confirm_password">✅ Confirmer</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Retapez le mot de passe">
                    
                    <button type="submit">🔓 Réinitialiser</button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="connexion.php" style="color: #667eea; font-weight: 600;">← Retour à la connexion</a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>