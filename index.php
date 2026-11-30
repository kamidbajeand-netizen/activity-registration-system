<?php
require_once 'config.php';
$records = $pdo->query('SELECT * FROM registrations ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activity Registration Information System</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="t-teal">
<header class="sys-head">
    <div class="sys-wrap">
        <a class="back" href="../index.html">← Back to portfolio</a>
        <p class="case-no">Case Study 2</p>
        <h1>Activity Registration Information System</h1>
    </div>
</header>
<main class="sys-wrap">
<p><a class="btn-add" href="create.php">Add New Registration</a></p>
<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <tr>
        <th>ID</th>
        <th>Registration Number</th>
        <th>Participant Name</th>
        <th>Activity Name</th>
        <th>Event Period</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($records as $record): ?>
    <tr>
        <td><?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['registration_number'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['participant_name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['activity_name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['event_period'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="actions">
            <a href="view.php?id=<?= (int)$record['id'] ?>">View</a>
            <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a>
            <a class="del" href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
</main>
</body>
</html>
