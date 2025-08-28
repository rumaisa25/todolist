<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST")
{
	$task = $_POST['task'];
	$due_date = $_POST['due_date'];

	$sql = "INSERT INTO tasks (task, due_date) VALUES ('$task', '$due_date')";
	$conn->query($sql);
}

header("Location: index.php");
exit();
?>