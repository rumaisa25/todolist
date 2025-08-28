<?php
include 'db.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "UPDATE tasks SET is_done = NOT is_done WHERE id=$id";
    $conn->query($sql);
}

header("Location: index.php");
exit();
?>
