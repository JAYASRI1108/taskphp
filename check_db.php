<?php
include 'config.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h2>Database check - taskflow_db</h2>";

// Check connection
if (!$conn) {
    echo "<p style='color:red;'>No DB connection.</p>";
    exit;
}

// Check if tasks table exists
$tbl = $conn->query("SHOW TABLES LIKE 'tasks'");
if (!$tbl || $tbl->num_rows === 0) {
    echo "<p style='color:red;'>Table `tasks` does not exist. Run <a href='create_db.php'>create_db.php</a>.</p>";
    exit;
}

// Show row count
$res = $conn->query("SELECT COUNT(*) as cnt FROM tasks");
$cnt = 0;
if ($res) {
    $row = $res->fetch_assoc();
    $cnt = $row['cnt'];
}

echo "<p>Total rows in `tasks`: <strong>$cnt</strong></p>";

// Show latest 50 rows
$res = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC LIMIT 50");
if ($res && $res->num_rows > 0) {
    echo "<table border=1 cellpadding=6 cellspacing=0 style='border-collapse:collapse;'>";
    echo "<tr>";
    // print headers
    $fields = $res->fetch_fields();
    foreach ($fields as $f) echo "<th>" . htmlspecialchars($f->name) . "</th>";
    echo "</tr>";

    $res->data_seek(0);
    while ($r = $res->fetch_assoc()) {
        echo "<tr>";
        foreach ($r as $c) echo "<td>" . htmlspecialchars($c) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No rows found in `tasks`.</p>";
}

// Show recent DB error log if exists
$logfile = __DIR__ . '/db_errors.log';
if (file_exists($logfile)) {
    echo "<h3>DB error log (last 1000 chars)</h3>";
    $content = file_get_contents($logfile);
    echo "<pre style='max-width:900px;white-space:pre-wrap;background:#f8f8f8;padding:10px;border:1px solid #ddd;'>" . htmlspecialchars(mb_substr($content, -1000)) . "</pre>";
}

?>