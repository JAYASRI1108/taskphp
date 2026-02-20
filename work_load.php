<?php
include 'config.php';

// CREATE - Add new task from form (prepared statement)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
  $name = $_POST['p-name'] ?? '';
  $taskname = $_POST['task-name'] ?? '';
  $taskdesc = $_POST['task-desc'] ?? '';
  $category = $_POST['category'] ?? '';
  $priority = $_POST['priority'] ?? 'low';
  $sdate = $_POST['sdate'] ?? '';
  $ddate = $_POST['ddate'] ?? '';
  $etime = $_POST['etime'] ?? '';
  $status = $_POST['status'] ?? 'Not Started';

  $stmt = $conn->prepare("INSERT INTO tasks (name, taskname, taskdesc, category, priority, sdate, ddate, etime, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  if ($stmt) {
    $stmt->bind_param('sssssssss', $name, $taskname, $taskdesc, $category, $priority, $sdate, $ddate, $etime, $status);
    if ($stmt->execute()) {
      $message = 'Task added successfully.';
      $message_type = 'success';
      $stmt->close();
    } else {
      $message = 'Error adding task: ' . $stmt->error;
      $message_type = 'danger';
      $log = date('Y-m-d H:i:s') . " | STMT EXEC ERROR: " . $stmt->error . " | PARAMS: " . json_encode(compact('name','taskname','taskdesc','category','priority','sdate','ddate','etime','status')) . PHP_EOL;
      @file_put_contents(__DIR__ . '/db_errors.log', $log, FILE_APPEND | LOCK_EX);
    }
  } else {
    $message = 'Database error: could not prepare statement.';
    $message_type = 'danger';
    $log = date('Y-m-d H:i:s') . " | PREPARE ERROR: " . $conn->error . PHP_EOL;
    @file_put_contents(__DIR__ . '/db_errors.log', $log, FILE_APPEND | LOCK_EX);
  }
}

// DELETE
// DELETE via POST (preferred)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = intval($_POST['id'] ?? 0);
  if ($id > 0) {
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header('Location: work_load.php');
    exit;
  }
}

// Backwards-compatible GET delete
if (isset($_GET['delete_id'])) {
  $id = intval($_GET['delete_id']);
  if ($id > 0) {
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header('Location: work_load.php');
    exit;
  }
}

// READ
$tasks = [];
$res = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
if ($res) {
  while ($r = $res->fetch_assoc()) $tasks[] = $r;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Module 1 – Workload Management</title>

<style>
*{
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body{
  background: #f2f2f2;
  padding: 20px;
}

h1{
  text-align: center;
}

form{
  background: white;
  max-width: 900px;
  margin: auto;
  padding: 20px;
  border-radius: 8px;
  
  margin-bottom: 30px;
}

label{
  font-weight: bold;
}

input[type="text"],
input[type="date"],
input[type="time"],
textarea,
select{
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border-radius: 5px;
  border: 1px solid grey;
}

textarea{
  resize: none;
  height: 70px;
}

input[type="radio"]{
  width: auto;
}

button{
  background: blue;
  color: white;
  padding: 10px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-top: 10px;
}

table{
  width: 100%;
  border-collapse: collapse;
}

th, td{
  border: 1px solid black;
  padding: 8px;
  text-align: center;
}

th{
  background: grey;
  color: white;
}
/* Action buttons styling */
.action-btn{background:#007bff;color:#fff;padding:6px 10px;border-radius:4px;border:none;cursor:pointer;text-decoration:none;display:inline-block}
.action-btn:hover{opacity:0.95}

.action-btn:focus{outline:none}
.action-btn.edit{background:#28a745}
.actions { display: flex; gap: 8px; justify-content: center; align-items: center; }
</style>
</head>

<body>

<h1>Work Load Management Module</h1>

<form method="post" action="work_load.php">
  <input type="hidden" name="action" value="add">

  <label>Name</label>
  <input type="text" id="p-name" name="p-name" required>

  <label>Task Name</label>
  <input type="text" id="task-name" name="task-name" required>

  <label>Task Description</label>
  <textarea id="task-desc" name="task-desc"></textarea>

  <label>Category</label><br>
  <input type="radio" name="category" value="Personal"> Personal
  <input type="radio" name="category" value="Office"> Office

  <br><br>
  <label>Priority</label><br>
  <input type="radio" name="priority" value="high"> High
  <input type="radio" name="priority" value="medium"> Medium
  <input type="radio" name="priority" value="low"> Low

  <br><br>
  <label>Start Date</label>
  <input type="date" id="sdate" name="sdate">

  <label>Deadline Date</label>
  <input type="date" id="ddate" name="ddate">

  <label>Estimated Time</label>
  <input type="time" id="etime" name="etime">

  <label>Status</label>
  <select id="status" name="status">
    <option>Not Started</option>
    <option>In Progress</option>
    <option>Completed</option>
  </select>

  <button type="submit">Submit</button>
</form>

<table id="taskTable">
<tr>
  <th>Name</th>
  <th>Task</th>
  <th>Description</th>
  <th>Category</th>
  <th>Priority</th>
  <th>Start Date</th>
  <th>Deadline</th>
  <th>Estimated Time</th>
  <th>Status</th>
  <th>Action</th>
</tr>
<?php foreach($tasks as $t): ?>
<tr>
  <td><?php echo htmlspecialchars($t['name']); ?></td>
  <td><?php echo htmlspecialchars($t['taskname']); ?></td>
  <td><?php echo htmlspecialchars($t['taskdesc']); ?></td>
  <td><?php echo htmlspecialchars($t['category']); ?></td>
  <td><?php echo htmlspecialchars($t['priority']); ?></td>
  <td><?php echo htmlspecialchars($t['sdate']); ?></td>
  <td><?php echo htmlspecialchars($t['ddate']); ?></td>
  <td><?php echo htmlspecialchars($t['etime']); ?></td>
  <td><?php echo htmlspecialchars($t['status']); ?></td>
  <td>
    <div class="actions">
      <form method="post" action="work_load.php" style="margin:0;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
        <button type="submit" class="action-btn delete" onclick="return confirm('Delete this task?')">Delete</button>
      </form>
      <a href="edit.php?id=<?php echo $t['id']; ?>" class="action-btn edit">Edit</a>
    </div>
  </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
