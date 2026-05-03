<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $provider = $_POST['provider'];
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $description = "Airtime Purchase: $provider ($phone)";

    try {
        $pdo->beginTransaction();

        // Check Balance
        $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user['balance'] < $amount) {
            throw new Exception("Insufficient funds for this purchase.");
        }

        // Deduct
        $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        $stmt->execute([$amount, $user_id]);

        // Log Transaction
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
        $stmt->execute([$user_id, $amount, $description]);

        $pdo->commit();
        header("Location: dashboard.php?status=topup_success");

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Purchase Failed: " . $e->getMessage());
    }
}