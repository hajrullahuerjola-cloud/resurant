
<?php

require "auth.php";
require "db.php";

$items = $conn->query(
    "SELECT menu_items.*, categories.name AS category_name
     FROM menu_items
     INNER JOIN categories
     ON menu_items.category_id = categories.id
     ORDER BY menu_items.id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="sq">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Bella Restaurant</title>

    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

<div class="admin-header">

    <h1>BELLA <span>ADMIN</span></h1>

    <form action="logout.php" method="POST">
        <?= csrf_field() ?>
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>

</div>

<div class="dashboard">

    <h2>Dashboard</h2>

    <p>
        Mirë se erdhe,
        <?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?>!
    </p>

    <div class="admin-actions">

        <a href="add-item.php" class="add-btn">
            + Add New Item
        </a>

        <a href="categories.php" class="category-btn">
            Manage Categories
        </a>

        <a href="index.php" class="view-btn">
            View Website
        </a>

    </div>

    <h3>Menu Items</h3>

    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($items as $item): ?>

                    <tr>

                        <td><?= (int)$item['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['category_name'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            €<?= number_format((float)$item['price'], 2) ?>
                        </td>

                        <td>

                            <a class="edit-btn"
                               href="edit-item.php?id=<?= (int)$item['id'] ?>">
                                Edit
                            </a>

                            <form action="delete-item.php"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('A je i sigurt që dëshiron ta fshish këtë artikull?');">

                                <?= csrf_field() ?>

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int)$item['id'] ?>">

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
