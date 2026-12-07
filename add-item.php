
<?php

require "auth.php";
require "db.php";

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

        $error = "Ju lutem plotësoni të gjitha fushat saktë!";

    } else {

        $check = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );

        $check->execute([$category_id]);

        if (!$check->fetch()) {

            $error = "Kategoria nuk ekziston!";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO menu_items
                (category_id, name, description, price)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $category_id,
                $name,
                $description,
                $price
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
    <title>Add Item</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

<div class="form-container">

    <h2>Add New Menu Item</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <?= csrf_field() ?>

        <label>Item Name</label>

        <input type="text" name="name"
               placeholder="Enter item name"
               maxlength="150" required>

        <label>Description</label>

        <textarea name="description"
                  placeholder="Enter description"></textarea>

        <label>Price (€)</label>

        <input type="number" name="price"
               placeholder="Enter price"
               min="0" max="999999.99"
               step="0.01" required>

        <label>Category</label>

        <select name="category_id" required>

            <option value="">Choose Category</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= (int)$category['id'] ?>">
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Add Item</button>

    </form>

    <a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
