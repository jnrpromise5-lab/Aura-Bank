<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $sender_id = $_SESSION['user_id'];
    $recipient_acc = $_POST['recipient_account']; // In a real app, you'd lookup user_id by account number
    $amount = $_POST['amount'];
    $description = $_POST['description'] ?? 'Transfer';

    try {
        $pdo->beginTransaction();

        // 1. Check if sender has enough balance
        $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ? FOR UPDATE");
        $stmt->execute([$sender_id]);
        $sender = $stmt->fetch();

        if ($sender['balance'] < $amount) {
            throw new Exception("Insufficient funds.");
        }

        // 2. Deduct from sender
        $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        $stmt->execute([$amount, $sender_id]);

        // 3. (Simplified) Credit the recipient
        // In a full app, you'd find the recipient_id based on the account number
        // $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE account_number = ?");
        // $stmt->execute([$amount, $recipient_acc]);

        // 4. Log the transaction
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
        $stmt->execute([$sender_id, $amount, "Sent to $recipient_acc: $description"]);

        $pdo->commit();
        header("Location: dashboard.php?status=success");

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
}