<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

//baco de dados SQL:
$host = "localhost";
$user = "crud_todolist_user";
$pass = "tsk123";
$databank = "crud_todolist_db";

$conn = new mysqli($host, $user, $pass, $databank);
$conn->set_charset("utf8mb4");

//-----CREATE-----//
//if verifica se o server recebeu um request no method post e se é da caixa de texto "new_task"
if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["new_task"])){
    $task_title = trim($_POST["new_task"]); //limpa o título da new_task e coloca em task_title
    $task_description = trim($_POST["description"]);

    if ($task_title === "") {
        header("Location: index.php");
        exit;
    }

    $sql = "INSERT INTO tasks (title, description) VALUES ('$task_title', '$task_description')";

    $conn->query($sql);

    header("Location: index.php");
    exit;
};

//-----READ-----//
$tasks = [];
$sqlselect = "SELECT * FROM tasks ORDER BY created_at DESC";
$result = $conn->query($sqlselect);

while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

//-----UPDATE-----//
//checa edit mode
$editmode = FALSE;
if($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET["edit_mode"])){
    $editmode = TRUE;
}else{
    $editmode = FALSE;
}

//edita task
if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['new_title']) && isset($_POST['rename_id'])){
    //confere se o novo nome serve
    $new_title = trim($_POST['new_title']);
    $new_title = $conn->real_escape_string($new_title);

    if ($task_title === "") {
        header("Location: index.php?edit_mode=");
        exit;
    }

    $rename_id = intval($_POST['rename_id']);

    $sql = "UPDATE tasks SET title='$new_title' WHERE id=$rename_id";
    $conn->query($sql);

    header("Location: index.php?edit_mode=");
    exit;
}

//botão pra editar config
$renameId = null;
if (isset($_GET["rename"])) {
    $renameId = intval($_GET["rename"]);
}







//-----DELETE-----//
if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['delete_id'])){
    $id = intval($_POST["delete_id"]);

    $sqlDelete = "DELETE FROM tasks WHERE id = $id";
    $conn->query($sqlDelete);

    header("Location: index.php?edit_mode=");
    exit;
}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo list</title>
</head>
<body>
    <header>
        <!--Título de cabeçario-->
        <h1>Todo List</h1>
    </header>
    
    <main>

        <!--Botões Iniciais-->
        <section>

            <!--Botão "New"-->
            <form action="index.php" method="GET">
                <button type="submit" name="create"> + Add Task </button>
             </form>

            <!--Botão "Edit"-->
            <form action="index.php" method="GET">
                <button type="submit" name="edit_mode"> Edit Mode </button>
            </form>

            <!--New task-->
            <form action="index.php" method="POST">
                <?php if(isset($_GET["create"])): ?>
                    <br>
                    <input type="text" name="new_task" required autocomplete="off"  placeholder="New task:" >
                    <br>
                    <textarea name="description" placeholder="Task description..." rows="4" cols="40"></textarea>
                    <br>
                    <button type="submit">Add</button>
                    <button type="button" onclick="window.location='index.php'">Cancel</button>
                <?php endif; ?>
            </form>

        </section>


        <!--MOSTRA AS TASKS-->       
        <section>
            <h2>Tasks:</h2>

            <!--EDIT MODE-->
            <?php if($editmode): ?>
                <h3><strong>Edit Mode</strong></h3>
                <!--Botão Done (sai do modo de edição)-->
                <button onclick="window.location='index.php'" type="submit">Done</button>
            <?php endif; ?>

                
            <?php if (!empty($tasks)): ?>
                <ul>
                    <?php foreach ($tasks as $task): ?>
                        <li>
                            <?php if($editmode): ?>
                                <!--botão delete-->
                                <form action="index.php?edit_mode=" method="POST" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?php echo $task["id"]; ?>">  
                                    <button type="submit">Delete</button>
                                </form>
                                
                                <!--botão rename-->
                                <?php if ($renameId == $task["id"]): ?>
                                    <form action="index.php?edit_mode=1" method="POST" style="display:inline;">
                                        <input type="hidden" name="rename_id" value="<?php echo $task["id"]; ?>">
                                        <input type="text" name="new_title" value="<?php echo htmlspecialchars($task["title"]); ?>">
                                        <button type="submit">Save</button>
                                        <button type="button" onclick="window.location='index.php?edit_mode=1'">Cancel</button>
                                    </form>
                                <?php else: ?>
                                    <form action="index.php" method="GET" style="display:inline;">
                                        <input type="hidden" name="edit_mode" value="1">
                                        <input type="hidden" name="rename" value="<?php echo $task["id"]; ?>">
                                        <button type="submit">Rename</button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <span 
                                title="Description: <?php echo htmlspecialchars($task['description']); ?> 
                                Created: <?php echo $task['created_at']; ?>"
                                >
                                <?php echo htmlspecialchars($task['title']); ?>
                            </span>

                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>
                <p>Não há tarefas.</p>
            <?php endif; ?>
        </section>

    </main>


</body>
</html>