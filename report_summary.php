<?php
include 'config.php';

$total = 0;
$completed = 0;
$progress = 0;
$notstarted = 0;

$res = $conn->query("SELECT status, COUNT(*) as cnt FROM tasks GROUP BY status");
if ($res) {
  while ($r = $res->fetch_assoc()) {
    $total += $r['cnt'];
    if ($r['status'] === 'Completed') $completed = $r['cnt'];
    else if ($r['status'] === 'In Progress') $progress = $r['cnt'];
    else $notstarted += $r['cnt'];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Task Status Summary</title>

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
      margin-bottom: 30px;
    }

    .summary-box{
      max-width: 500px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 8px 15px grey;
    }

    .summary-box p{
      font-size: 16px;
      margin: 12px 0;
    }

    span{
      font-weight: bold;
    }

    button{
      display: block;
      margin: 25px auto;
      padding: 10px 20px;
      background: blue;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 15px;
    }
  </style>
</head>

<body>

  <h1>Task Status Summary</h1>

  <div class="summary-box">
    <p>Total Tasks : <span id="total"><?php echo $total; ?></span></p>
    <p>Completed Tasks : <span id="completed"><?php echo $completed; ?></span></p>
    <p>In Progress Tasks : <span id="progress"><?php echo $progress; ?></span></p>
    <p>Not Started Tasks : <span id="notstarted"><?php echo $notstarted; ?></span></p>
  </div>

</body>
</html>
