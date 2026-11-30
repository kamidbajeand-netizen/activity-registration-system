<?php
require_once 'config.php';
$source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Registration</title>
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
<h2>Delete Registration</h2>
<?php if (!$record): ?>
    <p class="error">Record not found.</p>
    <p><a class="cancel" href="index.php">Back</a></p>
<?php else: ?>
    <p>Are you sure you want to delete this record?</p>
    <div class="table-wrap">
    <table class="detail">
        <tr><th>Participant Name</th><td><?= htmlspecialchars((string)$record['participant_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><th>Activity Name</th><td><?= htmlspecialchars((string)$record['activity_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    </table>
    </div>
    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <button class="btn danger" type="submit">Confirm Delete</button>
        <a class="cancel" href="index.php">Cancel</a>
    </form>
<?php endif; ?>
</main>
</body>
</html>
