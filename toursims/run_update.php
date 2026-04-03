<?php
include_once 'includes/db.php';

$sql = "ALTER TABLE `users` ADD `phone` VARCHAR(20) NULL AFTER `email`";
if ($conn->query($sql) === TRUE) {
    echo "Database updated successfully: Added phone column.";
} else {
    // Check if column already exists (error code 1060)
    if ($conn->errno == 1060) {
        echo "Column 'phone' already exists.";
    } else {
        echo "Error updating database: " . $conn->error;
    }
}
?>
