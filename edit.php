<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// READ - Get specific task
$sql = "SELECT * FROM tasks WHERE id=$id";
$result = $conn->query($sql);
$task = $result->fetch_assoc();

if (!$task) {
    header("Location: index.php");
    exit;
}

// UPDATE - Update task
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['p-name'];
    $taskname = $_POST['task-name'];
    $taskdesc = $_POST['task-desc'];
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $sdate = $_POST['sdate'];
    $ddate = $_POST['ddate'];
    $etime = $_POST['etime'];
    $status = $_POST['status'];

    $sql = "UPDATE tasks SET 
            name='$name', 
            taskname='$taskname', 
            taskdesc='$taskdesc', 
            category='$category', 
            priority='$priority', 
            sdate='$sdate', 
            ddate='$ddate', 
            etime='$etime', 
            status='$status' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $message = "Task updated successfully!";
        $message_type = "success";
        // Refresh task data
        $result = $conn->query("SELECT * FROM tasks WHERE id=$id");
        $task = $result->fetch_assoc();
    } else {
        $message = "Error updating task: " . $conn->error;
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Task - TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px 0;
        }
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: auto;
        }
        .btn-custom {
            background-color: #A218FF;
            border-color: #A218FF;
        }
        .btn-custom:hover {
            background-color: #8b0dcc;
            border-color: #8b0dcc;
        }
        h1 {
            color: #A218FF;
            margin-bottom: 30px;
            font-weight: bold;
            text-align: center;
        }
        label {
            font-weight: 600;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-edit"></i> Edit Task</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <label>Name</label>
                    <input type="text" class="form-control" id="p-name" name="p-name" value="<?php echo htmlspecialchars($task['name']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label>Task Name</label>
                    <input type="text" class="form-control" id="task-name" name="task-name" value="<?php echo htmlspecialchars($task['taskname']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Task Description</label>
                    <textarea class="form-control" id="task-desc" name="task-desc" rows="3" required><?php echo htmlspecialchars($task['taskdesc']); ?></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label>Category</label>
                    <div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" value="Personal" id="Personal" <?php if($task['category'] == 'Personal') echo 'checked'; ?> required>
                            <label class="form-check-label" for="Personal">Personal</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" value="Office" id="Office" <?php if($task['category'] == 'Office') echo 'checked'; ?>>
                            <label class="form-check-label" for="Office">Office</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label>Priority</label>
                    <div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priority" value="high" id="high" <?php if($task['priority'] == 'high') echo 'checked'; ?> required>
                            <label class="form-check-label" for="high">High</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priority" value="medium" id="medium" <?php if($task['priority'] == 'medium') echo 'checked'; ?>>
                            <label class="form-check-label" for="medium">Medium</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priority" value="low" id="low" <?php if($task['priority'] == 'low') echo 'checked'; ?>>
                            <label class="form-check-label" for="low">Low</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <label>Start Date</label>
                    <input type="date" class="form-control" id="sdate" name="sdate" value="<?php echo $task['sdate']; ?>" required>
                </div>
                <div class="col-md-3">
                    <label>Deadline Date</label>
                    <input type="date" class="form-control" id="ddate" name="ddate" value="<?php echo $task['ddate']; ?>" required>
                </div>
                <div class="col-md-3">
                    <label>Estimated Time</label>
                    <input type="time" class="form-control" id="etime" name="etime" value="<?php echo $task['etime']; ?>" required>
                </div>
                <div class="col-md-3">
                    <label>Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="Not Started" <?php if($task['status'] == 'Not Started') echo 'selected'; ?>>Not Started</option>
                        <option value="In Progress" <?php if($task['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                        <option value="Completed" <?php if($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-custom text-white"><i class="fas fa-save"></i> Update Task</button>
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Tasks</a>
            </div>
        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
