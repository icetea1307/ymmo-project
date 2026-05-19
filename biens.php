<?php

require_once "config/database.php";

$search = "";

if(isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    $sql = "SELECT * FROM biens
            WHERE titre LIKE :search
            OR ville LIKE :search
            ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "search" => "%" . $search . "%"
    ]);

} else {

    $sql = "SELECT * FROM biens ORDER BY created_at DESC";

    $stmt = $pdo->query($sql);
}

$biens = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biens immobiliers</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<header>

    <nav>

        <h1 class="logo">YMMO</h1>

        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="biens.php">Biens</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
        </ul>

    </nav>

</header>

<section class="properties-page">

    <h2>Nos biens immobiliers</h2>

    <!-- SEARCH -->

    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            class="search-input"
            placeholder="Rechercher une ville ou un bien..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">
            Rechercher
        </button>

    </form>

    <?php if(count($biens) > 0): ?>

        <div class="cards">

            <?php foreach($biens as $bien): ?>

                <div class="card">

                    <img
                        src="<?= htmlspecialchars($bien['image']) ?>"
                        alt="Bien immobilier"
                    >

                    <div class="card-content">

                        <h3>
                            <?= htmlspecialchars($bien['titre']) ?>
                        </h3>

                        <p>
                            📍 <?= htmlspecialchars($bien['ville']) ?>
                        </p>

                        <p>
                            📐 <?= htmlspecialchars($bien['surface']) ?> m²
                        </p>

                        <span>
                            <?= number_format($bien['prix'], 0, ',', ' ') ?> €
                        </span>

                        <p class="description">
                            <?= htmlspecialchars($bien['description']) ?>
                        </p>

                        <div class="card-buttons">

                            <a href="edit_bien.php?id=<?= $bien['id'] ?>">
                                <button class="edit-btn">
                                    Modifier
                                </button>
                            </a>

                            <a
                                href="delete_bien.php?id=<?= $bien['id'] ?>"
                                onclick="return confirm('Supprimer ce bien ?')"
                            >
                                <button class="delete-btn">
                                    Supprimer
                                </button>
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-results">

            <h3>Aucun bien trouvé 😢</h3>

            <p>
                Essayez une autre recherche.
            </p>

        </div>

    <?php endif; ?>

</section>

</body>
</html>