<?php

require_once "config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $mot_de_passe = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);

    $check = $pdo->prepare(
        "SELECT * FROM users WHERE email = :email"
    );

    $check->execute([
        "email" => $email
    ]);

    if ($check->fetch()) {

        $error = "Email déjà utilisé";

    } else {

        $sql = "INSERT INTO users
        (nom, email, mot_de_passe)

        VALUES
        (:nom, :email, :mot_de_passe)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([

            "nom" => $nom,
            "email" => $email,
            "mot_de_passe" => $mot_de_passe

        ]);

        $success = "Compte créé avec succès";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="login-container">

    <form method="POST" class="login-form">

        <h2>Inscription</h2>

        <?php if($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <?php if($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>

        <input
            type="text"
            name="nom"
            placeholder="Nom"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <input
            type="password"
            name="mot_de_passe"
            placeholder="Mot de passe"
            required
        >

        <button type="submit">
            Créer un compte
        </button>

        <a href="login.php">
            Déjà un compte ? Connexion
        </a>

    </form>

</div>

</body>
</html>