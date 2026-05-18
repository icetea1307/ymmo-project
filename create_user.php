<?php

require_once "config/database.php";

$nom = "Admin";

$email = "admin@ymmo.com";

$mot_de_passe = password_hash("password123", PASSWORD_DEFAULT);

$role = "admin";

$sql = "INSERT INTO users (nom, email, mot_de_passe, role)
VALUES (:nom, :email, :mot_de_passe, :role)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "nom" => $nom,
    "email" => $email,
    "mot_de_passe" => $mot_de_passe,
    "role" => $role
]);

echo "Utilisateur créé avec succès";