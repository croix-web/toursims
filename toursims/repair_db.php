<?php
// repair_db.php
// Simple utility to check existence of `tours` table and optionally recreate it.
// Usage: open in browser http://localhost/toursims/repair_db.php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
include_once __DIR__ . '/includes/db.php';

function tableExists($conn, $table) {
    $db = $conn->real_escape_string($conn->query("SELECT DATABASE() as db")->fetch_assoc()['db']);
    $table = $conn->real_escape_string($table);
    $sql = "SELECT COUNT(*) AS cnt FROM information_schema.tables WHERE table_schema='{$db}' AND table_name='{$table}'";
    $res = $conn->query($sql);
    return $res->fetch_assoc()['cnt'] > 0;
}

function trySelect($conn, $table) {
    try {
        $res = $conn->query("SELECT 1 FROM `" . $conn->real_escape_string($table) . "` LIMIT 1");
        return true;
    } catch (mysqli_sql_exception $e) {
        return $e->getMessage();
    }
}

$table = 'tours';
$exists = tableExists($conn, $table);
$status = [];
if ($exists) {
    $status[] = "Table `{$table}` exists in information_schema.";
    $check = trySelect($conn, $table);
    if ($check === true) {
        $status[] = "Simple SELECT succeeded — table appears healthy.";
    } else {
        $status[] = "SELECT failed: " . $check;
        $status[] = "This may indicate an InnoDB metadata issue ('doesn't exist in engine').";
    }
} else {
    $status[] = "Table `{$table}` NOT found in database.";
}

if (isset($_GET['action']) && $_GET['action'] === 'create') {
    try {
        // Attempt to drop (if partially present) and recreate the table.
        $conn->query("DROP TABLE IF EXISTS `{$table}`");
        $create = "CREATE TABLE `tours` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(255) NOT NULL,
          `description` text NOT NULL,
          `price` decimal(10,2) NOT NULL,
          `duration` varchar(50) NOT NULL,
          `location` varchar(100) NOT NULL,
          `image` varchar(255) DEFAULT NULL,
          `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $conn->query($create);
        $status[] = "Table `{$table}` successfully created.";
    } catch (mysqli_sql_exception $e) {
        $status[] = "Error creating table: " . $e->getMessage();
    }
}

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Repair DB - Toursims</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;margin:2rem;">
<h2>Repair DB: `tours` table</h2>
<?php foreach ($status as $s): ?>
    <p><?php echo htmlspecialchars($s); ?></p>
<?php endforeach; ?>

<?php if (!$exists || (isset($check) && $check !== true)): ?>
    <p>
        <a href="?action=create">Click here to DROP (if exists) and CREATE the `tours` table</a>
    </p>
    <p>If you have important data, backup your MySQL data directory or exports before proceeding.</p>
<?php else: ?>
    <p>No action required. The table is present and queryable.</p>
<?php endif; ?>

<hr>
<p>Alternative: import <code>database.sql</code> via phpMyAdmin or run:</p>
<pre>mysql -u root -p toursims &lt; "C:/xampp/htdocs/toursims/database.sql"</pre>
</body>
</html>
