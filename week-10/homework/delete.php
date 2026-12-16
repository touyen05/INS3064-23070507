
<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    die('Contact not found. <a href="index.php">Go back</a>');
}

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
$stmt->execute(['id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    http_response_code(404);
    die('Contact not found. <a href="index.php">Go back</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $id]);

    setFlash('Contact deleted successfully!');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header><h1>Delete Contact</h1></header>

    <div class="card form-card">
        <h2>Are you sure you want to delete this contact?</h2>
        <p><strong>Name:</strong> <?= e($contact['name']) ?></p>
        <p><strong>Email:</strong> <?= e($contact['email']) ?></p>
        <p><strong>Phone:</strong> <?= e($contact['phone']) ?></p>

        <form method="POST" class="form-actions">
            <a href="index.php" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-danger">
                Yes, Delete
            </button>
        </form>
    </div>
</div>
</body>
</html>
