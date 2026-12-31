<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $stmt = $pdo->prepare(
        "INSERT INTO exam_movies (title, rating) VALUES (?, ?)"
    );

    $stmt->execute([
        $_POST["title"],
        $_POST["rating"]
    ]);

    header("Location: index.php");
    exit;
}
?>