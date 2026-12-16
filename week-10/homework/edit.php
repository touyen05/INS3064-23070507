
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

$groups = ['Family', 'Friends', 'Work', 'Other', 'General'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact['name'] = trim($_POST['name'] ?? '');
    $contact['email'] = trim($_POST['email'] ?? '');
    $contact['phone'] = trim($_POST['phone'] ?? '');
    $contact['group_name'] = $_POST['group_name'] ?? '';
    $contact['notes'] = trim($_POST['notes'] ?? '');

    if ($contact['name'] === '' || mb_strlen($contact['name']) > 100) {
        $errors[] = 'Name is required and must be at most 100 characters.';
    }

    if (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)
        || strlen($contact['email']) > 150) {
        $errors[] = 'Invalid email address.';
    }

    if (strlen($contact['phone']) > 20) {
        $errors[] = 'Phone number is too long.';
    }

    if (!in_array($contact['group_name'], $groups, true)) {
        $errors[] = 'Invalid group.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM contacts
             WHERE email = :email AND id != :id"
        );
        $stmt->execute([
            'email' => $contact['email'],
            'id' => $id
        ]);

        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Email already belongs to another contact.';
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE contacts SET
                    name = :name,
                    email = :email,
                    phone = :phone,
                    group_name = :group_name,
                    notes = :notes
                 WHERE id = :id"
            );

            $stmt->execute([
                'name' => $contact['name'],
                'email' => $contact['email'],
                'phone' => $contact['phone'],
                'group_name' => $contact['group_name'],
                'notes' => $contact['notes'],
                'id' => $id
            ]);

            setFlash('Contact updated successfully!');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Email already exists.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Unable to update contact.';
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
    <title>Edit Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header><h1>Edit Contact</h1></header>
    <div class="card form-card">
        <?php foreach ($errors as $error): ?>
            <div class="flash error"><?= e($error) ?></div>
        <?php endforeach; ?>

        <form method="POST">
            <label>Name *</label>
            <input name="name" required maxlength="100"
                   value="<?= e($contact['name']) ?>">

            <label>Email *</label>
            <input type="email" name="email" required maxlength="150"
                   value="<?= e($contact['email']) ?>">

            <label>Phone</label>
            <input name="phone" maxlength="20"
                   value="<?= e($contact['phone']) ?>">

            <label>Group</label>
            <select name="group_name">
                <?php foreach ($groups as $item): ?>
                    <option value="<?= e($item) ?>"
                        <?= $contact['group_name'] === $item ? 'selected' : '' ?>>
                        <?= e($item) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Notes</label>
            <textarea name="notes" rows="4"><?= e($contact['notes']) ?></textarea>

            <div class="form-actions">
                <a href="index.php" class="btn btn-light">Cancel</a>
                <button class="btn">Update Contact</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
