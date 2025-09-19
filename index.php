<?php
session_start();

// Initialize messages array
if (!isset($_SESSION['guest_messages'])) {
    $_SESSION['guest_messages'] = [];
}

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_message'])) {
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);

    if ($name && $message) {
        $_SESSION['guest_messages'][] = [
            'id' => uniqid(),
            'name' => htmlspecialchars($name),
            'message' => htmlspecialchars($message),
            'timestamp' => date('M d, Y h:i A')
        ];
        $success = "Thanks for your message!";
    } else {
        $error = "Both fields are required.";
    }
}

// Handle message deletion
if (isset($_GET['delete']) && $_GET['delete']) {
    $_SESSION['guest_messages'] = array_filter($_SESSION['guest_messages'], function ($msg) {
        return $msg['id'] !== $_GET['delete'];
    });
}

// Filter messages
$filtered = $_SESSION['guest_messages'];
if (!empty($_GET['filter'])) {
    $filter = strtolower(trim($_GET['filter']));
    $filtered = array_filter($filtered, fn($msg) => stripos($msg['name'], $filter) !== false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guestbook sa Bayot!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #eef2f7; }
        .container { max-width: 720px; }
        .card { margin-bottom: 1.5rem; }
        .message-text { white-space: pre-wrap; }
    </style>
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4 text-center">📖 Guestbook</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Message Form -->
    <div class="card">
        <div class="card-header">Enter daw ug Message BOSS!</div>
        <div class="card-body">
            <form method="POST">
                <input type="text" name="name" class="form-control mb-2" placeholder="Your name" required>
                <textarea name="message" class="form-control mb-2" rows="3" placeholder="Your message" maxlength="300" required></textarea>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">Max 300 characters</small>
                    <button type="submit" name="submit_message" class="btn btn-primary">Post</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Filter Search -->
    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="filter" class="form-control" placeholder="Search by name..." value="<?php echo isset($_GET['filter']) ? htmlspecialchars($_GET['filter']) : ''; ?>">
        <button class="btn btn-outline-primary">Search</button>
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
    </form>

    <!-- Messages -->
    <div class="card">
        <div class="card-header">Messages (<?php echo count($filtered); ?>)</div>
        <div class="card-body">
            <?php if (empty($filtered)): ?>
                <p class="text-muted text-center">No messages yet.</p>
            <?php else: ?>
                <?php foreach (array_reverse($filtered) as $msg): ?>
                    <div class="border rounded p-3 mb-3 bg-white">
                        <div class="d-flex justify-content-between">
                            <strong><?php echo $msg['name']; ?></strong>
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                        </div>
                        <p class="message-text mt-2"><?php echo nl2br($msg['message']); ?></p>
                        <small class="text-muted"><?php echo $msg['timestamp']; ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
