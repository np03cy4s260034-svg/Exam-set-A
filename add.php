
<?php
require 'auth_check.php';
require 'connect.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO MainTable (MainTitle) VALUES (:title)'
        );

        $stmt->execute(['title' => $title]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add New Resource</h1>

<?php foreach ($errors as $error): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">

    <label for="title">Title</label>

    <input
        type="text"
        id="title"
        name="title"
        value="<?= htmlspecialchars($title) ?>"
        required
    >

    <br><br>

    <label for="file">
        Image (JPG, PNG or WEBP, maximum 2 MB)
    </label>

    <input
        type="file"
        id="file"
        name="file"
        accept="image/jpeg,image/png,image/webp"
    >

    <br><br>

    <button type="submit">Submit</button>

</form>

<p><a href="index.php">Back to Home</a></p>

</body>
</html>
