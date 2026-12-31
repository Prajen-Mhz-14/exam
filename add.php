<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $stmt = $pdo->prepare(
        "INSERT INTO exam_books (title, pages)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $_POST["title"],
        $_POST["pages"]
    ]);

    header("Location: index.php");
    exit;
}
?>