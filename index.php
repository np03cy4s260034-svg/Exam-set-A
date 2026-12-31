
<?php
require __DIR__ . '/connect.php';

$movie = $pdo->query(
    "SELECT * FROM Movie_items ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Movie Items</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Movie Items</h1>

<form id="form" method="post" action="add.php">
    <input type="text" name="movie_name"
           placeholder="Movie Name" required>

    <input type="text" name="genre"
           placeholder="Genre" required>

    <input type="number" name="release_year"
           placeholder="Release Year" required>

    <input type="number" name="rating"
           placeholder="Rating" min="0" max="10"
           step="0.1" required>

    <input type="submit" value="Submit">
</form>

<br>

<table id="exam_movie">
    <tr>
        <th>ID</th>
        <th>Movie Name</th>
        <th>Genre</th>
        <th>Release Year</th>
        <th>Rating</th>
        <th>Action</th>
    </tr>

    <?php foreach ($movie as $item): ?>
    <tr>
        <td><?= htmlspecialchars($item['id']) ?></td>

        <td><?= htmlspecialchars($item['movie_name']) ?></td>

        <td><?= htmlspecialchars($item['genre']) ?></td>

        <td><?= htmlspecialchars($item['release_year']) ?></td>

        <td><?= htmlspecialchars($item['rating']) ?></td>

        <td>
            <a href="edit.php?id=<?= urlencode($item['id']) ?>">
                Edit
            </a>

            <form method="post" action="delete.php"
                  style="display:inline"
                  onsubmit="return confirm('Delete this movie?')">

                <input type="hidden" name="id"
                       value="<?= htmlspecialchars($item['id']) ?>">

                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
