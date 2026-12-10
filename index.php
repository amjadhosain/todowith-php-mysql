<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['title']))) {
    $title = trim($_POST['title']);
    $stmt = $conn->prepare("INSERT INTO tasks (title) VALUES (?)");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP MySQL To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <h3 class="text-center mb-4">My To-Do List</h3>

    <form method="POST" class="d-flex gap-2 mb-4">
        <input type="text" name="title" class="form-control" placeholder="নতুন কাজ লিখুন..." required>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>

    <ul class="list-group">
        <?php while ($row = $result->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="<?= $row['is_done'] ? 'text-decoration-line-through text-muted' : '' ?>">
                    <?= htmlspecialchars($row['title']) ?>
                </span>
                <div>
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                        <?= $row['is_done'] ? 'Undo' : 'Done' ?>
                    </a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ডিলিট করতে চান?')">
                        Delete
                    </a>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
</div>
</body>
</html>