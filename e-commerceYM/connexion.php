<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    include 'bdd.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_id'] = $user['id'];
                header("Location: accueil.php");
                exit();
            } else {
                $error_message = "Mot de passe incorrect.";
            }
        } else {
            $error_message = "Email non trouvé.";
        }
    } catch (PDOException $e) {
        $error_message = "Erreur de connexion.";
    }
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div style="width: 100%; max-width: 480px; animation: fadeInUp 0.6s ease;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem; box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);">
                    🔐
                </div>
                <h2>Connexion</h2>
                <p style="color: #666; font-size: 1rem;">Accédez à votre espace d'apprentissage</p>
            </div>

            <div class="signup-container">
                <?php if ($error_message): ?>
                    <div class="error-box">
                        ❌ <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form action="connexion.php" method="POST">
                    <label for="email">📧 Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           placeholder="votre@email.com"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

                    <label for="password">🔒 Mot de passe</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••">
                    
                    <div style="text-align: right; margin-top: 0.5rem;">
                        <a href="reset_password_request.php" style="font-size: 0.9rem; color: #667eea; font-weight: 500;">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <input type="submit" value="Se connecter 🚀">
                </form>

                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(0, 0, 0, 0.1);">
                    <p>Pas encore de compte ? <a href="inscription.php" style="color: #667eea; font-weight: 600;">Créer un compte</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>