<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Basic Validation
    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // 2. Check if Email Exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        die("Email already registered.");
    }

    // 3. Generate Unique 10-Digit Account Number
    // Starts with '10' to look like a standard retail account
    $account_number = '10' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);

    // 4. Hash Password & Save User
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, account_number, balance) VALUES (?, ?, ?, ?, ?)");
        // Giving them a $1,000 welcome bonus to test the UI features!
        $stmt->execute([$full_name, $email, $hashed_password, $account_number, 1000.00]);

        // Redirect to login with success message
        header("Location: login.php?status=account_created");
        exit();

    } catch (PDOException $e) {
        die("Registration failed: " . $e->getMessage());
    }
}