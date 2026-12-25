<?php

require_once 'config/database.php';


$sql = "SELECT * FROM formations";

$stmt = $pdo->query($sql);

$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SkillHub</title>
</head>
<body>

    <h1>Liste des formations</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Intitulé</th>
                <th>Description</th>
                <th>Catégorie</th>
                <th>Formateur</th>
                <th>Niveau</th>
                <th>Prix</th>
                <th>Statut</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($formations as $formation): ?>

                <tr>
                    <td><?= (int) $formation['id'] ?></td>

                    <td><?= htmlspecialchars($formation['intitule'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($formation['description'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($formation['categorie'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($formation['formateur'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($formation['niveau'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars((string) $formation['prix'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($formation['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</body>
</html>
