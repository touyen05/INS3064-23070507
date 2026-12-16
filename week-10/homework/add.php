
<?php
require_once 'config.php';

$groups = ['Family', 'Friends', 'Work', 'Other', 'General'];
$name = $email = $phone = $notes = '';
$group = 'General';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $group = $_POST['group_name'] ?? 'General';
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Name is too long.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email.';
    } elseif (strlen($email) > 150) {
        $errors[] = 'Email is too long.';
    }

    if (strlen($phone) > 20) {
        $errors[] = 'Phone number is too long.';
    }

    if (!in_array($group, $groups, true)) {
        $errors[] = 'Invalid group.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM contacts WHERE email = :email"
        );
        $stmt->execute(['email' => $email]);

        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'This email already exists.';
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO contacts
                 (name, email, phone, group_name, notes)
                 VALUES (:name, :email, :phone, :group_name, :notes)"
            );
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'group_name' => $group,
                'notes' => $notes
            ]);

            setFlash('Contact added successfully!');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'This email already exists.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Unable to save contact.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header><h1>Add New Contact</h1></header>
    <div class="card form-card">
        <?php foreach ($errors as $error): ?>
            <div class="flash error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST">
            <label>Name *</label>
            <input name="name" required maxlength="100"
                   value="<?= e($name) ?>">

            <label>Email *</label>
            <input type="email" name="email" required maxlength="150"
                   value="<?= e($email) ?>">

            <label>Phone</label>
            <input name="phone" maxlength="20"
                   value="<?= e($phone) ?>">

            <label>Group</label>
            <select name="group_name">
                <?php foreach ($groups as $item): ?>
                    <option value="<?= e($item) ?>"
                        <?= $group === $item ? 'selected' : '' ?>>
                        <?= e($item) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Notes</label>
            <textarea name="notes" rows="4"><?= e($notes) ?></textarea>

            <div class="form-actions">
                <a class="btn btn-light" href="index.php">Cancel</a>
                <button class="btn" type="submit">Save Contact</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
