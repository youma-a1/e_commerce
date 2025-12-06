<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
include 'bdd.php';

if (!isset($_SESSION['username'])) {
    header("Location: connexion.php");
    exit();
}

$username = $_SESSION['username'];
$message = '';
$message_type = '';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "Utilisateur introuvable.";
        exit();
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $newUsername = htmlspecialchars(trim($_POST['username']));
        $newEmail = htmlspecialchars(trim($_POST['email']));
        $newPassword = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

        try {
            $sql = "UPDATE users SET username = :username, email = :email" . ($newPassword ? ", password = :password" : "") . " WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':username', $newUsername);
            $stmt->bindParam(':email', $newEmail);
            if ($newPassword) {
                $stmt->bindParam(':password', $newPassword);
            }
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();

            $_SESSION['username'] = $newUsername;
            $_SESSION['email'] = $newEmail;

            $message = "Informations mises à jour avec succès !";
            $message_type = 'success';
            
            $user['username'] = $newUsername;
            $user['email'] = $newEmail;
        } catch(PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
            $message_type = 'error';
        }
    }
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit();
}
$conn = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - MaCoursPlateforme</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-header {
            max-width: 800px;
            margin: 2rem auto;
            padding: 3rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 12px 48px rgba(102, 126, 234, 0.25);
            text-align: center;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
        }

        .profile-info {
            background: rgba(102, 126, 234, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: left;
        }

        .profile-info p {
            margin: 0.75rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-label {
            font-weight: 600;
            color: #667eea;
            min-width: 120px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="profile-header">
        <div class="profile-avatar">👤</div>
        <h2>Mon Profil</h2>
        <p style="color: #666;">Gérez vos informations personnelles</p>
    </div>

    <div class="profile-container">
        <?php if ($message): ?>
            <div class="<?php echo $message_type === 'success' ? 'success-box' : 'error-box'; ?>">
                <?php echo $message_type === 'success' ? '✅' : '❌'; ?> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="profile-info">
            <p>
                <span class="info-label">👤 Utilisateur :</span>
                <span><?= htmlspecialchars($user['username']); ?></span>
            </p>
            <p>
                <span class="info-label">📧 Email :</span>
                <span><?= htmlspecialchars($user['email']); ?></span>
            </p>
            <p>
                <span class="info-label">🆔 ID :</span>
                <span>#<?= htmlspecialchars($user['id']); ?></span>
            </p>
        </div>

        <h3 style="margin-bottom: 1.5rem; color: #1a1a2e;">✏️ Modifier mes informations</h3>

        <form action="compte.php" method="POST">
            <label for="username">👤 Nouveau nom d'utilisateur</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>

            <label for="email">📧 Nouvel email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>

            <label for="password">🔒 Nouveau mot de passe (optionnel)</label>
            <input type="password" id="password" name="password" placeholder="Laissez vide pour ne pas changer">
            <small style="color: #666; display: block; margin-top: 0.25rem;">Minimum 8 caractères</small>

            <input type="submit" value="💾 Mettre à jour">
        </form>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="accueil.php" style="color: #667eea; font-weight: 600;">← Retour à l'accueil</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>