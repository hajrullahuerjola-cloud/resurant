
<?php

require "auth.php";
require "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM menu_items WHERE id = ?"
);

$stmt->execute([$id]);

$item = $stmt->fetch();

if (!$item) {
    header("Location: dashboard.php");
    exit;
}

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY name"
)->fetchAll();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    if ($name === '' || !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price < 0 ||
        !preg_match('/^\d{1,6}(\.\d{1,2})?$/', $price) ||
        !$category_id) {

        $error = "Të dhënat nuk janë të sakta!";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );

        $check->execute([$category_id]);

        if (!$check->fetch()) {

            $error = "Kategoria nuk ekziston!";

        } else {

            $update = $conn->prepare(
                "UPDATE menu_items
                 SET name = ?, description = ?,
                 price = ?, category_id = ?
                 WHERE id = ?"
            );

            $update->execute([
                $name,
                $description,
                $price,
                $category_id,
                $id
            ]);

            header("Location: dashboard.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="sq">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

<div class="form-container">

    <h2>Edit Menu Item</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <?= csrf_field() ?>

        <label>Item Name</label>

        <input type="text" name="name"
               value="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
               maxlength="150" required>

        <label>Description</label>

        <textarea name="description"><?= htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label>Price (€)</label>

        <input type="number" name="price"
               value="<?= htmlspecialchars((string)$item['price'], ENT_QUOTES, 'UTF-8') ?>"
               min="0" max="999999.99"
               step="0.01" required>

        <label>Category</label>

        <select name="category_id" required>

            <?php foreach ($categories as $category): ?>

                <option value="<?= (int)$category['id'] ?>"
                    <?= $item['category_id'] == $category['id'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Save Changes</button>

    </form>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
