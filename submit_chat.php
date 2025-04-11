<?php
// submit_chat.php

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "petmate";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare statement for inserting data
$stmt = $conn->prepare("INSERT INTO chat_messages (sender_name, location, contact_number, message, created_at) VALUES (?, ?, ?, ?, NOW())");

// Bind parameters
$stmt->bind_param("ssss", $sender_name, $location, $contact_number, $message);

// Retrieve data from POST request
$sender_name = $_POST['sender_name'] ?? '';
$location = $_POST['location'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';
$message = $_POST['msg'] ?? '';

// Execute the query
if ($stmt->execute()) {
    echo "Message sent successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
