<?php
session_start();
include("connect.php");

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $message = htmlspecialchars(trim($_POST["message"]));
    $time = htmlspecialchars(trim($_POST["time"]));

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO reminders (`reminder-msg`, `reminder-time`) VALUES (?, ?)");

    // Check if the statement was prepared successfully
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ss", $message, $time);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Reminder added successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Fetch and display reminders
$result = $conn->query("SELECT `reminder-msg` AS message, `reminder-time` AS time FROM reminders ORDER BY `reminder-time` ASC");

if ($result && $result->num_rows > 0) {
    echo "<h2>Reminders</h2>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['message']) . " at " . htmlspecialchars($row['time']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No reminders found.</p>";
}

// Close the connection
$conn->close();
?>




