<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
include 'bdd.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['username'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Vous devez être connecté pour ajouter aux favoris'
    ]);
    exit;
}

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['video_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'ID de moto manquant'
    ]);
    exit;
}

$user_id = $_SESSION['username'];
$video_id = (int)$data['video_id'];

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $dbusername, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si le favori existe déjà
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM favoris WHERE user_id = :user_id AND video_id = :video_id");
    $checkStmt->execute([
        'user_id' => $user_id,
        'video_id' => $video_id
    ]);
    
    $exists = $checkStmt->fetchColumn() > 0;

    if ($exists) {
        // Supprimer le favori
        $deleteStmt = $pdo->prepare("DELETE FROM favoris WHERE user_id = :user_id AND video_id = :video_id");
        $deleteStmt->execute([
            'user_id' => $user_id,
            'video_id' => $video_id
        ]);

        echo json_encode([
            'success' => true,
            'action' => 'removed',
            'message' => 'Retiré des favoris'
        ]);
    } else {
        // Ajouter le favori
        $insertStmt = $pdo->prepare("INSERT INTO favoris (user_id, video_id) VALUES (:user_id, :video_id)");
        $insertStmt->execute([
            'user_id' => $user_id,
            'video_id' => $video_id
        ]);

        echo json_encode([
            'success' => true,
            'action' => 'added',
            'message' => 'Ajouté aux favoris'
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
    ]);
}
?>