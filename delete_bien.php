<?php

session_start();

require_once "config/database.php";

if (!isset($_GET["id"])) {

    header("Location: biens.php");
    exit;
}

$id = $_GET["id"];

$sql = "DELETE FROM biens WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "id" => $id
]);

header("Location: biens.php");
exit;