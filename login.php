
<?php

require "db.php";
require "csrf.php";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT * FROM admins WHERE username = ?"
    );

    $stmt->execute([$username]);

    $admin = $stmt->fetch();

    if ($admin && password_verify(
        $password,
        $admin['password_hash']
    )) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Username ose fjalëkalimi është gabim!";
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Bella Restaurant</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<div class="login-container">

    <h1>BELLA <span>RESTAURANT</span></h1>

    <h2>Admin Login</h2>

    <p>Kyçu në panelin e administratorit</p>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <?= csrf_field() ?>

        <input type="text" name="username"
               placeholder="Username" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">LOGIN</button>

    </form>

    <a href="index.php">Kthehu te menuja</a>

</div>

</body>
</html>
