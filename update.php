<?php
include 'db.php';

if(isset($_GET['id'])){
	$id = $_GET['id'];

	if($_SERVER["REQUEST_METHOD"]=="POST"){
		$newTask = $_POST['task'];
		$newDate = $_POST['due_date'];
		$conn->query("Update tasks SET task='$newTask', due_date='$newDate' WHERE id=$id");

header("Location: index.php");
exit();
}

$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task=$result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>
</head>
<body>
<div class="container">
  <h2>Edit Task</h2>
  <form method="POST">
    <label>
      Task
      <input type="text" name="task" value="<?php echo $task['task']; ?>" required>
    </label>
    <label>
      Expected Due Date
      <input type="date" name="due_date" value="<?php echo $task['due_date']; ?>">
    </label>
    <button type="submit">Update</button>
  </form>
</div>

<style>

body {
    background: #ffb8d7;
    display: flex;
    justify-content: center;
    align-items: flex-start; /* can be center if you want vertical centering */
    min-height: 100vh;
    margin: 0;
    padding: 20px;
    font-family: Arial, sans-serif;
}


.container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    max-width: 700px;
    width: 100%;
    padding: 30px;
    margin-top: 40px;
    box-sizing: border-box;
}


h2 {
    text-align: center;
    font-family: Georgia, serif;
    font-size: 2rem;
    margin-bottom: 25px;
}


form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: center;
}

label {
    display: flex;
    flex-direction: column;
    flex: 1;
    min-width: 200px;
    font-weight: bold;
    font-size: 0.95rem;
    color: #333;
}

input {
    padding: 10px;
    margin-top: 6px;
    border: 2px solid #ccc;
    border-radius: 20px;
    font-size: 1rem;
}

button {
    background: #e35f98;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 20px;
    transition: background 0.3s ease;
}

button:hover {
    background: #ffb8d7;
}


@media (max-width: 768px) {
    h2 { font-size: 1.7rem; }
    form { flex-direction: column; align-items: stretch; }
    label { width: 100%; }
}

@media (max-width: 480px) {
    h2 { font-size: 1.4rem; }
    button { width: 100%; }
}
</style>
</body>

</html>