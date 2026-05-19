<?php

require_once "config/database.php";

/* RECHERCHE */

$search = "";

if (isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    $sql = "SELECT * FROM biens

    WHERE
        titre LIKE :search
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
    <title>Biens Immobiliers</title>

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

    <!-- RECHERCHE -->

    <form method="GET" class="search-form">

        <input
            class="search-input"
            type="text"
            name="search"
            placeholder="Rechercher une ville ou un bien..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">
            Rechercher
        </button>

    </form>

    <div class="cards">

        <?php if(count($biens) > 0): ?>

            <?php foreach($biens as $bien): ?>

                <div class="card">

                    <img
                        src="<?= htmlspecialchars($bien['image']) ?>"
                        alt="Bien"
                    >

                    <div class="card-content">

                        <h3>
                            <?= htmlspecialchars($bien['titre']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($bien['ville']) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($bien['surface']) ?> m²
                        </p>

                        <span>
                            <?= number_format($bien['prix'], 0, ',', ' ') ?> €
                        </span>

                        <p style="margin-top:15px;">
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

        <?php else: ?>

            <p>
                Aucun bien trouvé.
            </p>

        <?php endif; ?>

    </div>

</section>

</body>
</html>