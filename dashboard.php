<?php

session_start();

if (!isset($_SESSION["user"])) {

    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - YMMO</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>YMMO</h2>

        <ul>

            <li>
                <a href="dashboard.php">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="biens.php">
                    Voir les biens
                </a>
            </li>

            <li>
                <a href="add_bien.php">
                    Ajouter un bien
                </a>
            </li>

            <li>
                <a href="logout.php">
                    Déconnexion
                </a>
            </li>

        </ul>

    </aside>

    <main class="dashboard-content">

        <h1>
            Bienvenue <?= htmlspecialchars($user["nom"]) ?> 👋
        </h1>

        <p>
            Gestion de la plateforme immobilière YMMO.
        </p>

        <div class="stats">

            <div class="stat-card">

                <h3>145</h3>

                <p>Biens disponibles</p>

            </div>

            <div class="stat-card">

                <h3>32</h3>

                <p>Ventes ce mois</p>

            </div>

            <div class="stat-card">

                <h3>12</h3>

                <p>Agences</p>

            </div>

        </div>

        <div style="margin-top:50px;">

            <a href="biens.php">
                <button>
                    Voir les biens
                </button>
            </a>

            <a href="add_bien.php">
                <button>
                    Ajouter un bien
                </button>
            </a>

        </div>

    </main>

</div>

</body>
</html>