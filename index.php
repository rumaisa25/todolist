<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
</head>

<body>

<div class ="parent">
    <div class="container">
	<h2>My To-Do List</h2>
        <form action="add.php" method="POST">

           Task: <input type="text" name="task" placeholder="Enter a task" required>
            Expected Due Date: <input type="date" name="due_date">
            <button type="submit">Add</button>

        </form>

 <ul>
<?php
$result = $conn->query("SELECT * FROM tasks ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $taskClass = $row['is_done'] ? "done" : "";

    $today = date("Y-m-d");

    // check if task actually has a due date
    $hasDueDate = !empty($row['due_date']) && $row['due_date'] !== "0000-00-00";

    $dueClass = ($hasDueDate && $row['due_date'] < $today && !$row['is_done']) 
        ? "overdue" 
        : "";

    if ($hasDueDate) {
    $dueDateText = "<small>(Due: {$row['due_date']})</small>";
} else {
    $dueDateText = "<small style='visibility:hidden'>(Due: yyyy-mm-dd)</small>";
}


    echo "<li>
        <span class='$taskClass $dueClass'>{$row['task']}</span>
        $dueDateText
        <div class='task-actions'>
            <a href='update.php?id={$row['id']}' id='edit'>Update</a>
            <a href='delete.php?id={$row['id']}' id='del'>Delete</a>";
            
if (!$row['is_done']) {
    echo "<form action='toggle.php' method='POST'>
            <input type='hidden' name='id' value='{$row['id']}'>
            <button type='submit'>Mark as Completed</button>
          </form>";
} else {
    echo "<span style='color:green; margin-left:25px; margin-right:20px;'>Completed✔</span>";
}

echo "</div></li>";


   
}
?>
</ul>



    </div>
</div>

<style>

body {
    font-family: Arial, sans-serif;
    background: #ffb8d7;
    margin: 0;
    padding: 0;
    text-align: center;
}


h2 {
    margin-top: 30px;
    color: black;
    margin-bottom: 40px;
    font-family: Georgia, serif;
    font-size: 2.5rem;
}

.container { 
    max-width: 800px;   
    margin: 40px auto 30px;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

form {
    margin-bottom: 15px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
}

input[type="text"], input[type="date"] {
    padding: 10px;
    border: 2px solid #ccc;
    border-radius: 20px;
    flex: 1;
    min-width: 200px;
}

button {
    padding: 10px 16px;
    background: #e35f98;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    white-space: nowrap;
}

button:hover {
    background: #ffb8d7;
}

/* Action buttons */
#del {
    color: white;
    background: red;
    padding: 9px;
    border-radius: 5px;
    text-decoration: none;
}

#del:hover { background: #ed6161; }

#edit {
    color: white;
    background: #595454;
    padding: 9px;
    border-radius: 5px;
    text-decoration: none;
}

#edit:hover { background: grey; }

/* Tasks list */
ul {
    list-style: none;
    padding: 0;
    margin: 0 auto;
    max-width: 100%;
    width: 100%;
}

ul li {
    display: flex;
    flex-wrap: wrap; /* allow wrapping on small screens */
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    margin: 10px auto;
    border-radius: 8px;
    background: #f9f9f9;
    border-bottom: 1px solid #ddd;
    box-sizing: border-box;
}


.done { text-decoration: line-through; color: gray; }
.overdue { color: red; font-weight: bold; }

.task-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.task-actions form { display: inline; margin: 0; }

.task-actions button {
    color: #1e7e34; /* green */
    background: none;
}
.task-actions button:hover { color: #28a745; }

/* Responsive */
@media (max-width: 768px) {
    h2 { font-size: 2rem; }

    form {
        flex-direction: column;
        align-items: stretch;
    }

    input[type="text"], input[type="date"] {
        width: 100%;
    }

    li {
        flex-direction: column;
        align-items: flex-start;
    }

    .task-actions {
        width: 100%;
        justify-content: flex-start;
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    h2 { font-size: 1.5rem; }
    button, #del, #edit {
        width: 100%;
        text-align: center;
    }
}

</style>

</body>

</html>