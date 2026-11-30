<?php
require_once 'config.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Details</title>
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
<h2>Registration Details</h2>
<?php if (!$record): ?>
    <p class="error">Record not found.</p>
    <p><a class="cancel" href="index.php">Back</a></p>
<?php else: ?>
<div class="table-wrap">
<table class="detail">
    <tr><th>ID</th><td><?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Registration Number</th><td><?= htmlspecialchars((string)$record['registration_number'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Participant Name</th><td><?= htmlspecialchars((string)$record['participant_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Activity Name</th><td><?= htmlspecialchars((string)$record['activity_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Event Period</th><td><?= htmlspecialchars((string)$record['event_period'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Status</th><td><?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></td></tr>
</table>
</div>
<p><a class="btn" href="index.php">Back</a></p>
<?php endif; ?>
</main>
</body>
</html>
