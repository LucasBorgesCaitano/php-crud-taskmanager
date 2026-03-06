<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Banco de dados
$host = "localhost";
$user = "crud_todolist_user";
$pass = "tsk123";
$databank = "crud_todolist_db";

$conn = new mysqli($host, $user, $pass, $databank);
$conn->set_charset("utf8mb4");

// --------------------
// CONFIGURAÇÕES
// --------------------
$allowed_priorities = ['low', 'medium', 'high'];

// --------------------
// EDIT MODE
// --------------------
$editmode = isset($_GET["edit_mode"]);
$renameId = isset($_GET["rename"]) ? intval($_GET["rename"]) : null;

// --------------------
// CREATE
// --------------------
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["new_task"])) {
    $task_title = trim($_POST["new_task"]);
    $task_description = trim($_POST["description"] ?? "");
    $task_priority = $_POST["priority"] ?? "low";

    if ($task_title === "") {
        header("Location: index.php");
        exit;
    }

    if (!in_array($task_priority, $allowed_priorities, true)) {
        $task_priority = "low";
    }

    $stmt = $conn->prepare("INSERT INTO tasks (title, description, priority) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $task_title, $task_description, $task_priority);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

// --------------------
// UPDATE - RENAME
// --------------------
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['new_title']) && isset($_POST['rename_id'])) {
    $new_title = trim($_POST['new_title']);
    $rename_id = intval($_POST['rename_id']);

    if ($new_title === "") {
        header("Location: index.php?edit_mode=1");
        exit;
    }

    $stmt = $conn->prepare("UPDATE tasks SET title = ? WHERE id = ?");
    $stmt->bind_param("si", $new_title, $rename_id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?edit_mode=1");
    exit;
}

// --------------------
// COMPLETE
// --------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["complete_id"])) {
    $id = intval($_POST["complete_id"]);

    $stmt = $conn->prepare("UPDATE tasks SET completed = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

// --------------------
// DELETE
// --------------------
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['delete_id'])) {
    $id = intval($_POST["delete_id"]);

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?edit_mode=1");
    exit;
}

// --------------------
// READ
// --------------------
$tasks = [];

$stmt = $conn->prepare("SELECT id, title, description, priority, completed, created_at FROM tasks ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
</head>
<body>
    <header>
        <h1>Todo List</h1>
    </header>

    <main>
        <section>
            <!-- Botão Add Task -->
            <form action="index.php" method="GET">
                <button type="submit" name="create">+ Add Task</button>
            </form>

            <!-- Botão Edit Mode -->
            <form action="index.php" method="GET">
                <button type="submit" name="edit_mode" value="1">Edit Mode</button>
            </form>

            <!-- Form de nova task -->
            <form action="index.php" method="POST">
                <?php if (isset($_GET["create"])): ?>
                    <br>
                    <input type="text" name="new_task" required autocomplete="off" placeholder="New task:">
                    <br>
                    <textarea name="description" placeholder="Task description..." rows="4" cols="40"></textarea>
                    <br>
                    <select name="priority">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                    <br><br>
                    <button type="submit">Add</button>
                    <button type="button" onclick="window.location='index.php'">Cancel</button>
                <?php endif; ?>
            </form>
        </section>

        <section>
            <h2>Tasks:</h2>

            <?php if ($editmode): ?>
                <h3><strong>Edit Mode</strong></h3>
                <button onclick="window.location='index.php'" type="button">Done</button>
            <?php endif; ?>

            <?php if (!empty($tasks)): ?>
                <?php $priorities = ['high', 'medium', 'low']; ?>

                <?php foreach ($priorities as $priority): ?>
                    <h4><?php echo ucfirst($priority); ?> Priority</h4>
                    <ul>
                        <?php foreach ($tasks as $task): ?>
                            <?php if ($task['priority'] === $priority && (int)$task['completed'] === 0): ?>
                                <li>
                                    <?php if ($editmode): ?>

                                        <!-- botão delete -->
                                        <form action="index.php?edit_mode=1" method="POST" style="display:inline;">
                                            <input type="hidden" name="delete_id" value="<?php echo (int)$task['id']; ?>">
                                            <button type="submit">Delete</button>
                                        </form>

                                        <!-- botão rename -->
                                        <?php if ($renameId === (int)$task['id']): ?>
                                            <form action="index.php?edit_mode=1" method="POST" style="display:inline;">
                                                <input type="hidden" name="rename_id" value="<?php echo (int)$task['id']; ?>">
                                                <input type="text" name="new_title" value="<?php echo htmlspecialchars($task['title']); ?>">
                                                <button type="submit">Save</button>
                                                <button type="button" onclick="window.location='index.php?edit_mode=1'">Cancel</button>
                                            </form>
                                        <?php else: ?>
                                            <form action="index.php" method="GET" style="display:inline;">
                                                <input type="hidden" name="edit_mode" value="1">
                                                <input type="hidden" name="rename" value="<?php echo (int)$task['id']; ?>">
                                                <button type="submit">Rename</button>
                                            </form>
                                        <?php endif; ?>

                                    <?php endif; ?>

                                    <?php
                                    $tooltip =
                                        "Description: " . htmlspecialchars($task['description']) . "\n\n" .
                                        "Priority: " . htmlspecialchars($task['priority']) . "\n" .
                                        "Created: " . htmlspecialchars($task['created_at']);
                                    ?>

                                    <span title="<?php echo $tooltip; ?>">
                                        <?php echo htmlspecialchars($task['title']); ?>
                                    </span>

                                    <!-- botão completar -->
                                    <form action="index.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="complete_id" value="<?php echo (int)$task['id']; ?>">
                                        <button type="submit">✔</button>
                                    </form>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>

                <!-- COMPLETED -->
                <h3>Completed</h3>
                <ul>
                    <?php $hasCompleted = false; ?>

                    <?php foreach ($tasks as $task): ?>
                        <?php if ((int)$task['completed'] === 1): ?>
                            <?php $hasCompleted = true; ?>
                            <li>
                                <?php
                                $tooltip =
                                    "Description: " . htmlspecialchars($task['description']) . "\n\n" .
                                    "Priority: " . htmlspecialchars($task['priority']) . "\n" .
                                    "Created: " . htmlspecialchars($task['created_at']);
                                ?>

                                <span title="<?php echo $tooltip; ?>">
                                    <?php echo htmlspecialchars($task['title']); ?>
                                </span>

                                <?php if ($editmode): ?>
                                    <form action="index.php?edit_mode=1" method="POST" style="display:inline;">
                                        <input type="hidden" name="delete_id" value="<?php echo (int)$task['id']; ?>">
                                        <button type="submit">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if (!$hasCompleted): ?>
                        <p>No completed tasks yet.</p>
                    <?php endif; ?>
                </ul>

            <?php else: ?>
                <p>Empty.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>