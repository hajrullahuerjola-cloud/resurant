
<?php
require "db.php";
require "csrf.php";

$count = $conn->query("SELECT COUNT(*) FROM admins")->fetchColumn();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $count == 0) {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($password) < 8) {
        $message = "Plotëso emrin dhe përdor së paku 8 karaktere për fjalëkalimin!";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO admins (username, password_hash)
             VALUES (?, ?)"
        );

        $stmt->execute([$username, $hash]);

        $message = "Administratori u krijua me sukses! Fshije setup-admin.php.";
        $count = 1;
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Krijo Administratorin</title>
</head>
<body>

<h2>Krijimi i administratorit</h2>

<p><?= htmlspecialchars($message) ?></p>

<?php if ($count == 0): ?>

<form method="POST">
    <?= csrf_field() ?>

    <input type="text" name="username"
           placeholder="Username" required>

    <br><br>

    <input type="password" name="password"
           placeholder="Fjalëkalimi" required minlength="8">

    <br><br>

    <button type="submit">Krijo Admin</button>
</form>

<?php else: ?>

<p>Administratori ekziston. Mos e përdor më këtë faqe.</p>

<?php endif; ?>

</body>
</html>
