<?php
require_once __DIR__ . '/../src/calcul.php';

$nombre = (float) ($_POST['nombre'] ?? 0);
$resultat = pourcentage10($nombre)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <p id="affichage-resultat"><?= htmlspecialchars($resultat, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>
