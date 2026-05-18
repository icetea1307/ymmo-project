<?php

session_start();

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $mot_de_passe = $_POST["mot_de_passe"];

    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "email" => $email
    ]);

    $user = $stmt->fetch();

    if ($user && password_verify($mot_de_passe, $user["mot_de_passe"])) {

        $_SESSION["user"] = $user;

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Email ou mot de passe incorrect";

    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="login-container">

    <form method="POST" class="login-form">

        <h2>Connexion</h2>

        <?php if($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

        <button type="submit">Se connecter</button>

    </form>

</div>

</body>
</html>