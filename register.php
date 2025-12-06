<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html'); // Redirect to HTML form if accessed directly
    exit;
}

// Retrieve form data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$number = $_POST['number'] ?? '';

// Basic validation
if (empty($email) || empty($password) || empty($name)) {
    echo "Please fill in all required fields.";
    exit;
}

// Check if the user already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "User already exists";
} else {
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user data
    $insert_stmt = $conn->prepare("INSERT INTO users (email, password, name, address, number) VALUES (?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("sssss", $email, $hashed_password, $name, $address, $number);

    if ($insert_stmt->execute()) {
        echo "Registration successful! <a href='login.html'>Login here</a>";
    } else {
        echo "Error: " . $insert_stmt->error;
    }
    $insert_stmt->close();
}

$stmt->close();
$conn->close();
?>
