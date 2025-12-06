<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'entretien</title>
</head>
<body>
    <h1>Formulaire d'entretien</h1>
    <form action="traitement.php" method="POST">
        <label for="username">Prénom :</label>
        <input type="type" id="username" name="username" required><br><br>

        <label for="name">Nom :</label>
        <input type="type" id="name" name="name" required><br><br>

        <label for="position">Poste :</label>
        <input type="type" id="position" name="position" required><br><br>

        <label for="expérience">Expérience :</label>
        <input type="type" id="expérience" name="expérience" required><br><br>

        <label for="feedback">Retour :</label>
        <input type="type" id="feedback" name="feedback" required><br><br>

        <label for="strenghts">Quels sont vos points fort :</label>
        <input type="type" id="strenghts" name="strenghts" required><br><br>

        <label for="weaknesses">Quels sont vos points faibles ? :</label>
        <input type="type" id="motivation" name="motivation" required><br><br>

        <label for="motivation">Qu' est-ce qui vous motive dans ce poste ? :</label>
        <input type="type" id="weaknesses" name="weaknesses" required><br><br>

        <label for="challenges">Parlez-moi d'une situation difficiles que vous avez surmontée au travail. :</label>
        <input type="type" id="challenges" name="challenges" required><br><br>

        <label for="future">Ou vous voyey-vous dans 5 ans ?  :</label>
        <input type="type" id="future" name="future" required><br><br>

        <label for="format">Choisissez le format :</label>
        <select id="format" name="action">
            <option value="pdf">PDF</option>
            <option value="csv">CSV</option>
            <option value="json">JSON</option>
        </select><br><br>

        <button type="submit">Générer</button>
    </form>
</body>
</html>