<?php

session_start();

require_once "config/database.php";

if (!isset($_GET["id"])) {

    header("Location: biens.php");
    exit;
}

$id = $_GET["id"];

/* RECUPERATION DU BIEN */

$sql = "SELECT * FROM biens WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "id" => $id
]);

$bien = $stmt->fetch();

if (!$bien) {

    header("Location: biens.php");
    exit;
}

/* MODIFICATION */

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];
    $ville = $_POST["ville"];
    $surface = $_POST["surface"];
    $image = $_POST["image"];

    $update = "UPDATE biens SET

        titre = :titre,
        description = :description,
        prix = :prix,
        ville = :ville,
        surface = :surface,
        image = :image

        WHERE id = :id
    ";

    $stmt = $pdo->prepare($update);

    $stmt->execute([

        "titre" => $titre,
        "description" => $description,
        "prix" => $prix,
        "ville" => $ville,
        "surface" => $surface,
        "image" => $image,
        "id" => $id

    ]);

    $success = "Bien modifié avec succès";

    /* REFRESH DATA */

    $stmt = $pdo->prepare(
        "SELECT * FROM biens WHERE id = :id"
    );

    $stmt->execute([
        "id" => $id
    ]);

    $bien = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un bien</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="login-container">

    <form method="POST" class="login-form">

        <h2>Modifier le bien</h2>

        <?php if($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>

        <input
            type="text"
            name="titre"
            value="<?= htmlspecialchars($bien['titre']) ?>"
            required
        >

        <textarea
            name="description"
            required
        ><?= htmlspecialchars($bien['description']) ?></textarea>

        <input
            type="number"
            name="prix"
            value="<?= $bien['prix'] ?>"
            required
        >

        <input
            type="text"
            name="ville"
            value="<?= htmlspecialchars($bien['ville']) ?>"
            required
        >

        <input
            type="number"
            name="surface"
            value="<?= $bien['surface'] ?>"
            required
        >

        <input
            type="text"
            name="image"
            value="<?= htmlspecialchars($bien['image']) ?>"
            required
        >

        <button type="submit">
            Modifier le bien
        </button>

    </form>

</div>

</body>
</html>