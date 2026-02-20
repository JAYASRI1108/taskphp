<?php
include 'config.php';

$today = new DateTime();
$todayStr = $today->format('Y-m-d');
$tomorrow = (new DateTime())->modify('+1 day')->format('Y-m-d');

$urgent = [];
$res = $conn->query("SELECT id, taskname, ddate FROM tasks WHERE ddate IS NOT NULL AND ddate != ''");
if ($res) {
  while ($r = $res->fetch_assoc()) {
    if ($r['ddate'] === $todayStr) $urgent[] = ['type' => 'today', 'taskname' => $r['taskname']];
    else if ($r['ddate'] === $tomorrow) $urgent[] = ['type' => 'tomorrow', 'taskname' => $r['taskname']];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Task Reminder</title>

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

    .reminder-box{
      max-width:800px;
      margin:auto;
      background:white;
      padding:20px;
      border-radius:8px;
      box-shadow:0 8px 15px grey;
    }

    .task{
      padding:12px;
      margin-bottom:10px;
      border-radius:5px;
    }

    .today{
      background:#ffcccc;
      border-left:5px solid red;
    }

    .tomorrow{
      background:#fff0cc;
      border-left:5px solid orange;
    }

    .safe{
      background:#e6ffcc;
      border-left:5px solid green;
    }

    .no-task{
      text-align:center;
      color:#555;
      font-size:16px;
    }

    button{
      display:block;
      margin:20px auto;
      padding:10px 20px;
      background:blue;
      color:white;
      border:none;
      border-radius:5px;
      cursor:pointer;
      font-size:15px;
    }
  </style>
</head>

<body>

  <h1>Task Reminder & Alert</h1>

  <div class="reminder-box" id="reminderBox">
    <?php if (empty($urgent)): ?>
      <p class="no-task">No urgent reminders</p>
    <?php else: ?>
      <?php foreach($urgent as $u): ?>
        <div class="task <?php echo $u['type']; ?>">
          <strong><?php echo htmlspecialchars($u['taskname']); ?></strong><br>
          <?php echo strtoupper($u['type']) === 'TODAY' ? 'Deadline is TODAY' : 'Deadline is TOMORROW'; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</body>
</html>
