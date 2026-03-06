<?php
require_once "db.php";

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
?>