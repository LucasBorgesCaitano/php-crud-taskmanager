<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Banco de dados
$host = "localhost";
$user = "crud_todolist_user";
$pass = "tsk123";
$databank = "crud_todolist_db";

$conn = new mysqli($host, $user, $pass, $databank);
$conn->set_charset("utf8mb4");
?>