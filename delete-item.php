
<?php

require "auth.php";
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM menu_items WHERE id = ?"
);

$stmt->execute([$id]);

header("Location: dashboard.php");
exit;

?>
