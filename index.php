<?php
require "connect.php";

$books = $pdo->query("SELECT * FROM exam_books")
             ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>My Books</h1>

<form action="add.php" method="POST">

    <input type="text" name="title" placeholder="Book title">

    <input type="number" name="pages" placeholder="Pages">

    <button type="submit">Add Book</button>

</form>

<div class="container">
    <?php foreach ($books as $book) { ?>
        <div class="card">
            <p>Book ID: <?php echo htmlspecialchars($book['bookID']); ?></p>
            <p>Title: <?php echo htmlspecialchars($book['title']); ?></p>
            <p>Pages: <?php echo htmlspecialchars($book['pages']); ?></p>
        </div>
    <?php } ?>
</div>

</body>
</html>