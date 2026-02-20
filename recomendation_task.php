<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Task Priority Recommendation Module</title>

<style>
*{
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body{
  background:#f2f2f2;
  padding:20px;
}

h1{
  text-align:center;
  margin-bottom:25px;
}

.box{
  max-width:700px;
  margin:auto;
  background:white;
  padding:25px;
  border-radius:8px;
  box-shadow:0 8px 15px grey;
}

.recommend{
  background:#e6f0ff;
  padding:15px;
  border-left:5px solid blue;
  margin-top:15px;
}

strong{
  font-size:16px;
}

button{
  display:block;
  margin:20px auto;
  padding:10px 20px;
  background:green;
  color:white;
  border:none;
  border-radius:5px;
  cursor:pointer;
  font-size:15px;
}

.no-task{
  text-align:center;
  color:#555;
}

h2{
  margin-top:0;
  color:#333;
}

table{
  width:100%;
  border-collapse:collapse;
  margin-top:10px;
}

table th, table td{
  border:1px solid #ddd;
  padding:10px;
  text-align:left;
}

table th{
  background:#007bff;
  color:white;
  font-weight:bold;
}

table tr:hover{
  background:#f5f5f5;
}
</style>
</head>

<body>

<h1>Task Priority Recommendation Module</h1>

<?php
include 'config.php';

// Fetch high priority Personal tasks (Not Started or In Progress)
$personal_tasks = [];
$sql_personal = "SELECT id, taskname, taskdesc, priority, status, ddate FROM tasks 
                 WHERE category = 'Personal' AND priority = 'high' 
                 AND status IN ('Not Started', 'In Progress') 
                 ORDER BY status ASC, ddate ASC";
$result_personal = $conn->query($sql_personal);
if ($result_personal) {
    while ($row = $result_personal->fetch_assoc()) {
        $personal_tasks[] = $row;
    }
} else {
    $log = date('Y-m-d H:i:s') . " | PERSONAL TASKS QUERY ERROR: " . $conn->error . PHP_EOL;
    @file_put_contents(__DIR__ . '/db_errors.log', $log, FILE_APPEND | LOCK_EX);
}

// Fetch high priority Office tasks (Not Started or In Progress)
$office_tasks = [];
$sql_office = "SELECT id, taskname, taskdesc, priority, status, ddate FROM tasks 
               WHERE category = 'Office' AND priority = 'high' 
               AND status IN ('Not Started', 'In Progress') 
               ORDER BY status ASC, ddate ASC";
$result_office = $conn->query($sql_office);
if ($result_office) {
    while ($row = $result_office->fetch_assoc()) {
        $office_tasks[] = $row;
    }
} else {
    $log = date('Y-m-d H:i:s') . " | OFFICE TASKS QUERY ERROR: " . $conn->error . PHP_EOL;
    @file_put_contents(__DIR__ . '/db_errors.log', $log, FILE_APPEND | LOCK_EX);
}
?>

<div class="box">
  <h2>Personal - High Priority Tasks</h2>
  <?php if (empty($personal_tasks)): ?>
    <div class="no-task">No high priority personal tasks in progress.</div>
  <?php else: ?>
    <table>
      <tr>
        <th>Task Name</th>
        <th>Status</th>
        <th>Deadline</th>
      </tr>
      <?php foreach($personal_tasks as $task): ?>
      <tr>
        <td><?php echo htmlspecialchars($task['taskname']); ?></td>
        <td><?php echo htmlspecialchars($task['status']); ?></td>
        <td><?php echo htmlspecialchars($task['ddate'] ?: 'N/A'); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<br>
<br>

<div class="box">
  <h2>Office - High Priority Tasks</h2>
  <?php if (empty($office_tasks)): ?>
    <div class="no-task">No high priority office tasks in progress.</div>
  <?php else: ?>
    <table>
      <tr>
        <th>Task Name</th>
        <th>Status</th>
        <th>Deadline</th>
      </tr>
      <?php foreach($office_tasks as $task): ?>
      <tr>
        <td><?php echo htmlspecialchars($task['taskname']); ?></td>
        <td><?php echo htmlspecialchars($task['status']); ?></td>
        <td><?php echo htmlspecialchars($task['ddate'] ?: 'N/A'); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

</body>
</html>
