<?php
require "connect.php";

$movies = $pdo->query("SELECT * FROM exam_movies")
              ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Movie Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>My Movies</h1>

<form action="add.php" method="POST">

    <input type="text" name="title" placeholder="Movie title">

    <input type="number" name="rating" placeholder="Rating">

    <button type="submit">Add Movie</button>

</form>

<div class="container">

    <?php foreach ($movies as $movie) { ?>

        <div class="card">

            <p>Movie ID:
                <?php echo htmlspecialchars($movie['movieID']); ?>
            </p>

            <p>Title:
                <?php echo htmlspecialchars($movie['title']); ?>
            </p>

            <p>Rating:
                <?php echo htmlspecialchars($movie['rating']); ?>
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>