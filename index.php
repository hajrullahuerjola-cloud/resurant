
<?php

require "db.php";

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY id ASC"
)->fetchAll();

$stmt = $conn->prepare(
    "SELECT * FROM menu_items
     WHERE category_id = ?
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="sq">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bella Restaurant | Menu</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>

    <div class="logo">
        BELLA <span>RESTAURANT</span>
    </div>

    <nav>
        <a href="#home">Home</a>
        <a href="#menu">Menu</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="login.php" class="admin-link">Admin</a>

</header>

<section class="hero" id="home">

    <div class="hero-content">

        <p class="small-title">WELCOME TO BELLA RESTAURANT</p>

        <h1>Good Food.<br>
            <span>Great Moments.</span>
        </h1>

        <p>
            Shijo ushqimin më të mirë në një ambient
            të veçantë dhe elegant.
        </p>

        <a href="#menu" class="hero-btn">EXPLORE MENU</a>

    </div>

</section>

<section class="menu-section" id="menu">

    <div class="section-title">

        <p>OUR SPECIALTIES</p>

        <h2>Our <span>Menu</span></h2>

        <div class="line"></div>

    </div>

    <?php foreach ($categories as $category): ?>

        <div class="category">

            <h3>
                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
            </h3>

            <div class="menu-items">

                <?php

                $stmt->execute([$category['id']]);

                $items = $stmt->fetchAll();

                ?>

                <?php if (count($items) > 0): ?>

                    <?php foreach ($items as $item): ?>

                        <div class="menu-card">

                            <div class="item-info">

                                <h4>
                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h4>

                                <p>
                                    <?= htmlspecialchars($item['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                            <div class="price">
                                €<?= number_format((float)$item['price'], 2) ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="empty">
                        Nuk ka artikuj në këtë kategori.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; ?>

</section>

<section class="about" id="about">

    <p>ABOUT US</p>

    <h2>Welcome to Bella Restaurant</h2>

    <p>
        Ne besojmë se ushqimi i mirë krijon momente
        të paharrueshme. Ju mirëpresim në restorantin tonë!
    </p>

</section>

<footer id="contact">

    <h2>BELLA <span>RESTAURANT</span></h2>

    <p>Fresh Food • Quality Service • Great Moments</p>

    <p>© <?= date("Y") ?> Bella Restaurant. All rights reserved.</p>

</footer>

</body>
</html>
