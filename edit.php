<?php
require_once 'config.php';
$errors = [];
$source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
$data = $record ?: [];

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['registration_number'] = trim($_POST['registration_number'] ?? '');
    if ($data['registration_number'] === '') {
        $errors[] = 'Registration Number is required.';
    } elseif (mb_strlen($data['registration_number']) > 30) {
        $errors[] = 'Registration Number must be at most 30 characters.';
    }
    $data['participant_name'] = trim($_POST['participant_name'] ?? '');
    if ($data['participant_name'] === '') {
        $errors[] = 'Participant Name is required.';
    } elseif (mb_strlen($data['participant_name']) > 100) {
        $errors[] = 'Participant Name must be at most 100 characters.';
    }
    $data['activity_name'] = trim($_POST['activity_name'] ?? '');
    if ($data['activity_name'] === '') {
        $errors[] = 'Activity Name is required.';
    } elseif (mb_strlen($data['activity_name']) > 100) {
        $errors[] = 'Activity Name must be at most 100 characters.';
    }
    $data['event_period'] = trim($_POST['event_period'] ?? '');
    if ($data['event_period'] === '') {
        $errors[] = 'Event Period is required.';
    } elseif (mb_strlen($data['event_period']) > 50) {
        $errors[] = 'Event Period must be at most 50 characters.';
    }
    $data['status'] = trim($_POST['status'] ?? '');
    if ($data['status'] === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($data['status'], ['Registered', 'Withdrawn'], true)) {
        $errors[] = 'Status must be one of: Registered, Withdrawn.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id = :id'
        );
        $stmt->execute($data);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Registration</title>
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
<h2>Edit Registration</h2>
<?php if (!$record): ?>
    <p class="error">Record not found.</p>
    <p><a class="cancel" href="index.php">Back</a></p>
<?php else: ?>
<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>
<form class="form" method="post" action="edit.php">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="field">
        <label for="registration_number">Registration Number</label>
        <input type="text" maxlength="30" id="registration_number" name="registration_number" required value="<?= htmlspecialchars((string)$data['registration_number'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="participant_name">Participant Name</label>
        <input type="text" maxlength="100" id="participant_name" name="participant_name" required value="<?= htmlspecialchars((string)$data['participant_name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="activity_name">Activity Name</label>
        <input type="text" maxlength="100" id="activity_name" name="activity_name" required value="<?= htmlspecialchars((string)$data['activity_name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="event_period">Event Period</label>
        <input type="text" maxlength="50" id="event_period" name="event_period" required value="<?= htmlspecialchars((string)$data['event_period'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="">-- Select --</option>
            <option value="Registered" <?= (string)$data['status'] === 'Registered' ? 'selected' : '' ?>>Registered</option>
            <option value="Withdrawn" <?= (string)$data['status'] === 'Withdrawn' ? 'selected' : '' ?>>Withdrawn</option>
        </select>
    </div>
    <button class="btn" type="submit">Save Changes</button>
    <a class="cancel" href="index.php">Cancel</a>
</form>
<?php endif; ?>
</main>
</body>
</html>
