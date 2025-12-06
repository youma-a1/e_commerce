<?php
header('Content-Type: text/html; charset=utf-8');
session_start();

$error_message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $confirmPassword = htmlspecialchars(trim($_POST['confirm-password']));
    
    if ($password !== $confirmPassword) {
        $error_message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 8) {
        $error_message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        include 'bdd.php';
        
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $error_message = "Cet email est déjà utilisé.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashedPassword);

                if ($stmt->execute()) {
                    $success = true;
                } else {
                    $error_message = "Une erreur est survenue.";
                }
            }
        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
        $conn = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem;">
        <div style="width: 100%; max-width: 520px; animation: fadeInUp 0.6s ease;">
            <?php if ($success): ?>
                <div class="signup-container">
                    <div style="text-align: center; padding: 3rem;">
                        <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 1.5rem; animation: scaleIn 0.5s ease;">
                            🎉
                        </div>
                        <h2>Inscription réussie !</h2>
                        <p style="color: #666; margin: 1.5rem 0;">Votre compte a été créé avec succès.</p>
                        <a href="connexion.php" style="display: inline-block; margin-top: 1rem; padding: 1rem 2.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600;">
                            Se connecter maintenant 🚀
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem; box-shadow: 0 8px 24px rgba(245, 87, 108, 0.3);">
                        ✨
                    </div>
                    <h2>Créer un compte</h2>
                    <p style="color: #666; font-size: 1rem;">Rejoignez notre communauté d'apprenants</p>
                </div>

                <div class="signup-container">
                    <?php if ($error_message): ?>
                        <div class="error-box">
                            ❌ <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form action="inscription.php" method="POST" onsubmit="return validateForm()">
                        <label for="username">👤 Nom d'utilisateur</label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               required 
                               minlength="3"
                               placeholder="Votre nom"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">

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
                               minlength="8"
                               placeholder="Min 8 caractères">
                        <div style="height: 4px; background: #e0e0e0; border-radius: 2px; margin-top: 0.5rem; overflow: hidden;">
                            <div id="strength-bar" style="height: 100%; width: 0; transition: all 0.3s ease;"></div>
                        </div>
                        <div id="strength-text" style="font-size: 0.85rem; margin-top: 0.25rem;"></div>

                        <label for="confirm-password">🔑 Confirmer</label>
                        <input type="password" 
                               id="confirm-password" 
                               name="confirm-password" 
                               required
                               placeholder="Retapez le mot de passe">

                        <input type="submit" value="Créer mon compte ✨">
                    </form>

                    <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(0, 0, 0, 0.1);">
                        <p>Déjà un compte ? <a href="connexion.php" style="color: #667eea; font-weight: 600;">Se connecter</a></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirm-password").value;

            if (password !== confirmPassword) {
                alert("❌ Les mots de passe ne correspondent pas.");
                return false;
            }
            
            if (password.length < 8) {
                alert("❌ Le mot de passe doit contenir au moins 8 caractères.");
                return false;
            }
            
            return true;
        }
        
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            if (password.length === 0) {
                strengthText.textContent = '';
                strengthBar.style.width = '0';
            } else if (strength <= 1) {
                strengthText.textContent = '⚠️ Faible';
                strengthText.style.color = '#dc3545';
                strengthBar.style.width = '33%';
                strengthBar.style.background = '#dc3545';
            } else if (strength === 2 || strength === 3) {
                strengthText.textContent = '✓ Moyen';
                strengthText.style.color = '#ffc107';
                strengthBar.style.width = '66%';
                strengthBar.style.background = '#ffc107';
            } else {
                strengthText.textContent = '✓ Fort';
                strengthText.style.color = '#28a745';
                strengthBar.style.width = '100%';
                strengthBar.style.background = '#28a745';
            }
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>