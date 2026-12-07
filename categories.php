
<?php

require "auth.php";
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {

        $error = "Emri i kategorisë është i pavlefshëm!";

    } elseif ($action === 'add') {

        $stmt = $conn->prepare(
            "INSERT INTO categories (name) VALUES (?)"
        );

        $stmt->execute([$name]);

        header("Location: categories.php");
        exit;

    } elseif ($action === 'edit') {

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {

            $error = "Kategoria nuk është e vlefshme!";

        } else {

            $stmt = $conn->prepare(
                "UPDATE categories SET name = ? WHERE id = ?"
            );

            $stmt->execute([$name, $id]);

            header("Location: categories.php");
            exit;
        }

    } else {

        $error = "Veprim i pavlefshëm!";

    }
}

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY id ASC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="sq">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

<div class="form-container">

    <h2>Manage Categories</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <h3>Add New Category</h3>

    <form method="POST">

        <?= csrf_field() ?>

        <input type="hidden" name="action" value="add">

        <input type="text" name="name"
               placeholder="Category name"
               maxlength="100" required>

        <button type="submit">Add Category</button>

    </form>

    <hr>

    <h3>Existing Categories</h3>

    <?php foreach ($categories as $category): ?>

        <div class="category-edit">

            <form method="POST">

                <?= csrf_field() ?>

                <input type="hidden" name="action" value="edit">

                <input type="hidden" name="id"
                       value="<?= (int)$category['id'] ?>">

                <input type="text" name="name"
                       value="<?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="100" required>

                <button type="submit">Update</button>

            </form>

        </div>

    <?php endforeach; ?>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
