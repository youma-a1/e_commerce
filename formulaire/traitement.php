<?php
require('fpdf/fpdf.php');

class PDF extends PDF {
    // Pied de page
    function Footer() {
        // Position à 1,5 cm du bas
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 10); // La Police
        // Texte pied de page
        $this->Cell(0, 10, 'Charles CPX', 0, 0, 'C');
    }
}

// Suppréssion des sorties prématurées
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données avec vérification
    function getPostData($key) {
        return isset($_POST[$key]) ? mb_convert_encoding($_POST[$key], 'UFT-8'): '';
    }

    $name = getPostData('name');
    $username = getPostData('username');
    $position = getPostData('position');
    $experience = getPostData('experience');
    $feedback = getPostData('feedback');
    $strenghts = getPostData('strenghts');
    $weaknesses = getPostData('weaknesses');
    $motivation = getPostData('motivation');
    $challenges = getPostData('challenges');
    $future = getPostData('future');
    $dateDuJour = date('d/m/Y');

    if (isset($_POST['action']) && $_POST['action'] == 'pdf') {
        // Création d'un objet PDF personnalisé
        $pdf = new PDF();
        $pdf->AddPage();

        // Vérification et ajout de l'image
        if(file_exists('image.jpg')) {
            $pdf->image('image.jpg', 160, 10, 30); // X=160, Y=10, largeur=30.
        }

        // Définition de la police
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(200, 10, "Récapitulatif de l'netretien", 0, 1, 'C');
        $pdf->Ln(10);

        // Ajout des informations
        $pdf->Cell(40, 10, "Prénom : ");
        $pdf->Cell(0, 10, $username, 0, 1);

        $pdf->Cell(40, 10, "name : ");
        $pdf->Cell(0, 10, $name, 0, 1);

        $pdf->Cell(40, 10, "Poste : ");
        $pdf->Cell(0, 10, $position, 0, 1);

        $pdf->Cell(40, 10, "Expérience : ");
        $pdf->MultiCell(0, 10, $experience);

        $pdf->Cell(40, 10, "Retour : ");
        $pdf->MultiCell(0, 10, $feedback);

        $pdf->Cell(40, 10, "Points forts : ");
        $pdf->MultiCell(0, 10, $strenghts);

        $pdf->Cell(40, 10, "Points faibles : ");
        $pdf->MultiCell(0, 10, $weaknesses);

        $pdf->Cell(40, 10, "Motivation : ");
        $pdf->MultiCell(0, 10, $motivation);
        
        $pdf->Cell(70, 10, "Situation difficile surmontée : ");
        $pdf->MultiCell(0, 10, $challenges);

        $pdf->Cell(70, 10, "Ou vous voyez-vous dans 5 ans ? : ");
        $pdf->MultiCell(0, 10, $future);

        // Accord de confidentialité
        $pdf->Ln(10);
        $pdf->Cell(200, 10, "Accord de confidentialité", 0, 1, "C");
        $pdf->Ln(5);
        $pdf->MultiCell(0, 10, "Je, soussigné(e) {$name} {$username}, déclare avoir pris connaissance des informations fournies lors de l'entretien. "
             . "Je m'engage à ne pas divulguer les informations confidentielles échangées durant cet entretien. "
             . "Je comprends que ces informations sont strictement destinées à des fins professionnelles et doivent être traitées avec la plus grande confidentialité."
             . "\n\nSignature : __________________\nDate : {$dateDuJour}");

        // Génération du PDF
        $pdf->Output('D', 'entretien_recapitulatif.pdf');
} elseif (isset($_POST['action']) && $_POST['action'] == 'csv') {
    // Nom du fichier CSV
    $fileName = "entretien_recapitulatif.csv";

    // Ouvrir le fichier CSV pour écriture
    $file = fopen($fileName, 'w');

    // Ajouter les en-tetes
    fputcsv($file, ['Prénom', 'Nom', 'Poste', 'Expérience', 'Retour', 'Points forts', 'Points faibles', 'Motivation', 'Situation difficile', 'Ou vous voyez-vous dans 5 ans' ]);

    // Ajouter les réponses
    fputcsv($file, [$username, $name, $position, $experience, $feedback, $strenghts, $weaknesses, $motivation, $challenges, $future]);

    // Fermer le fichier
    fclose($file);

    // Téléchargement du fichier CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename"' . $fileName . '"');
    readfile($fileName);
    unlink($fileName);
} elseif (isset($_POST['action']) && $_POST['action'] == 'json') {
    // Création d'un tableau associatif pour les données
    $data = [
        "prénom" => $username,
        "nom" => $name,
        "poste" => $position,
        "expérience" => $experience,
        "retour" => $feedback,
        "points_forts" => $strenghts,
        "points_faibles" => $weaknesses,
        "motivation" => $motivation,
        "situation_difficile_surmontée" => $challenges,
        "ou_vous_voyez_vous_dans__5_ans" => $future,
        "date" => $dateDuJour
    ];

    // Convertir le tableau en JSON
    $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // Nom du fichier JSON
    $fileName = "entretien_recapitulatif.json";

    // Envoi des en-tetes pour télécharger le fichier JSON
    header('Content-Type: application/json');
    header('Content-Disposition: attachment, filename="' . $fileName . '"');
    
    // Affichage des données JSON
    echo $jsonData;
    }
}
?>