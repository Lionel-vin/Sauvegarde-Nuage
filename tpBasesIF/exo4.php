<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calculatrice Simple</title>
</head>
<body>
    <h1>Calculatrice Simple</h1>
    <!-- Traitement des opérations  -->
    <?php
    $resultat = '';
    $operation = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Récupération des données du formulaire
        $nombre1 = $_POST['nombre1'];
        $nombre2 = $_POST['nombre2'];
        $choix = $_POST['operation'];

        // Traitement avec switch
        switch ($choix) {
            case '1':
                $resultat=$nombre1+$nombre2;
                $operation="$nombre1 + $nombre2";
                break;
            case '2':
                $resultat=$nombre1-$nombre2;
                $operation="$nombre1 - $nombre2";
                break;
            case '3':
                $resultat=$nombre1*$nombre2;
                $operation="$nombre1 x $nombre2";
                break;
            case '4':
                $resultat=$nombre1/$nombre2;
                $operation="$nombre1 / $nombre2";
                break;
            default:
                $resultat = "Erreur: Choix invalide.";
                $operation = null;
                break;
        }
    }
    ?>


    <!-- Formulaire HTML de saisie  -->
    <form action="" method="post">
        <label for="nombre1">Entrez le premier nombre:</label><br>
        <input type="number" id="nombre1" name="nombre1" required><br><br>
        <label for="nombre1">Entrez le deuxième nombre:</label><br>
        <input type="number" id="nombre2" name="nombre2" required><br><br>
        <!-- créer ici la saisie du second nombre que vous appelerez nombre2 -->

        <label for="operation">Choisissez l'opération à effectuer:</label><br>
        <select id="operation" name="operation" required>
            <option value="1">Addition</option>
            <option value="2">Soustraction</option>
            <option value="3">Multiplication</option>
            <option value="4">Division</option>
        </select><br><br>

        <input type="submit" value="Calculer">
    </form>



    <!-- Affichage du résultat -->
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <h2>Résultat</h2>
        <?php if (isset($operation)): ?>
            <p>Résultat de l'opération <?php echo $operation; ?> = <?php echo $resultat; ?></p>
        <?php else: ?>
            <p><?php echo $resultat; ?></p>
        <?php endif; ?>
    <?php endif; ?>



</body>
</html>