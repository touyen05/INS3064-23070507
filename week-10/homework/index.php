
<?php
require_once 'config.php';

$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'created_at';
$order = strtoupper($_GET['order'] ?? 'DESC');

$allowedSort = ['name', 'email', 'group_name', 'created_at'];
if (!in_array($sort, $allowedSort, true)) {
    $sort = 'created_at';
}
$order = $order === 'ASC' ? 'ASC' : 'DESC';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM contacts");
$countStmt->execute();
$total = $countStmt->fetchColumn();

$sql = "SELECT * FROM contacts";
$params = [];

if ($search !== '') {
    $sql .= " WHERE name LIKE :name_search
              OR email LIKE :email_search";
    $params['name_search'] = "%$search%";
    $params['email_search'] = "%$search%";
}

$sql .= " ORDER BY $sort $order, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

function sortLink($column) {
    global $sort, $order, $search;
    $next = ($sort === $column && $order === 'ASC')
        ? 'DESC' : 'ASC';

    return '?' . http_build_query([
        'search' => $search,
        'sort' => $column,
        'order' => $next
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Contact Manager</h1>
        <p>Manage your contacts easily and securely.</p>
    </header>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="flash <?= e($_SESSION['flash_type'] ?? 'success') ?>">
            <?= e($_SESSION['flash_message']) ?>
        </div>
        <?php
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        ?>
    <?php endif; ?>

    <div class="card">
        <div class="toolbar">
            <div>
                <h2>All Contacts</h2>
                <p>Total contacts: <strong><?= (int)$total ?></strong></p>
            </div>
            <a href="add.php" class="btn">+ Add New Contact</a>
        </div>

        <form method="GET" class="search-form">
            <input type="text" name="search"
                   placeholder="Search by name or email..."
                   value="<?= e($search) ?>">
            <button class="btn" type="submit">Search</button>
            <a href="index.php" class="btn btn-light">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th><a href="<?= e(sortLink('name')) ?>">Name ↕</a></th>
                    <th><a href="<?= e(sortLink('email')) ?>">Email ↕</a></th>
                    <th>Phone</th>
                    <th><a href="<?= e(sortLink('group_name')) ?>">Group ↕</a></th>
                    <th><a href="<?= e(sortLink('created_at')) ?>">Created At ↕</a></th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= e($contact['name']) ?></td>
                        <td><?= e($contact['email']) ?></td>
                        <td><?= e($contact['phone']) ?></td>
                        <td><span class="tag"><?= e($contact['group_name']) ?></span></td>
                        <td><?= e($contact['created_at']) ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= (int)$contact['id'] ?>">Edit</a>
                            <a class="delete-link"
                               href="delete.php?id=<?= (int)$contact['id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$contacts): ?>
                    <tr>
                        <td colspan="6" class="empty">No contacts found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <footer>INS3064 — Homework 10</footer>
</div>
</body>
</html>
