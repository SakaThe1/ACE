<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Name, email and message are required.']);
        exit;
    }

    $sql = "INSERT INTO contacts (name, email, phone, message) VALUES (
        '".mysqli_real_escape_string($conn, $name)."',
        '".mysqli_real_escape_string($conn, $email)."',
        '".mysqli_real_escape_string($conn, $phone)."',
        '".mysqli_real_escape_string($conn, $message)."'
    )";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message.']);
    }
}
?>