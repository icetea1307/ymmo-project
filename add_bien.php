<?php

session_start();

require_once "config/database.php";

if (!isset($_SESSION["user"])) {

    header("Location: login.php");
    exit;
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $prix = $_POST["prix"];
    $ville = $_POST["ville"];
    $surface = $_POST["surface"];
    $image = $_POST["image"];

    $sql = "INSERT INTO biens
    (titre, description, prix, ville, surface, image)

    VALUES
    (:titre, :description, :prix, :ville, :surface, :image)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        "titre" => $titre,
        "description" => $description,
        "prix" => $prix,
        "ville" => $ville,
        "surface" => $surface,
        "image" => $image

    ]);

    $success = "Bien ajouté avec succès";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un bien</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="login-container">

    <form method="POST" class="login-form">

        <h2>Ajouter un bien</h2>

        <?php if($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>

        <input
            type="text"
            name="titre"
            placeholder="Titre"
            required
        >

        <textarea
            name="description"
            placeholder="Description"
            required
        ></textarea>

        <input
            type="number"
            name="prix"
            placeholder="Prix"
            required
        >

        <input
            type="text"
            name="ville"
            placeholder="Ville"
            required
        >

        <input
            type="number"
            name="surface"
            placeholder="Surface"
            required
        >

        <input
            type="text"
            name="image"
            placeholder="URL image"
            required
        >

        <button type="submit">
            Ajouter le bien
        </button>

    </form>

</div>

</body>
</html>