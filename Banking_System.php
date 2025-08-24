<?php

class BankAccount {
    private $accountNumber;
    private $accountHolderName;
    private $balance;
    private $accountType;
    private $transactionHistory;

    // Constructor to initialize the bank account
    public function __construct($accountNumber, $accountHolderName, $initialBalance, $accountType) {
        $this->accountNumber = $accountNumber;
        $this->accountHolderName = $accountHolderName;
        $this->balance = $initialBalance;
        $this->accountType = $accountType;
        $this->transactionHistory = [];
    }

    // Deposit method to add funds to the account
    public function deposit($amount) {
        if ($amount <= 0) {
            return "Deposit amount must be greater than zero.";
        }
        $this->balance += $amount;
        $this->addTransaction("Deposit", $amount, $this->balance, true);
        return "Deposit of $$amount successful. New balance: $$this->balance";
    }

    // Withdraw method to take funds out of the account
    public function withdraw($amount) {
        if ($amount <= 0) {
            return "Withdrawal amount must be greater than zero.";
        }
        if ($amount > $this->balance) {
            return "Insufficient funds for withdrawal.";
        }
        $this->balance -= $amount;
        $this->addTransaction("Withdrawal", $amount, $this->balance, true);
        return "Withdrawal of $$amount successful. New balance: $$this->balance";
    }

    // Method to check the current balance
    public function checkBalance() {
        return "Current balance: $$this->balance";
    }

    // Method to get account information
    public function getAccountInfo() {
        return [
            'Account Number' => $this->accountNumber,
            'Account Holder' => $this->accountHolderName,
            'Account Type' => $this->accountType,
            'Current Balance' => $this->balance
        ];
    }

    // Method to get transaction history
    public function getTransactionHistory() {
        if (empty($this->transactionHistory)) {
            return "No transactions yet.";
        }
        $history = [];
        foreach ($this->transactionHistory as $index => $transaction) {
            $history[] = ($index + 1) . ". " . $transaction['type'] . ": " . ($transaction['type'] == 'Deposit' ? '+' : '-') . "$" . $transaction['amount'] . " (Balance: $" . $transaction['balance_after'] . ")";
        }
        return $history;
    }

    // Private method to add transaction to history
    private function addTransaction($type, $amount, $balance_after, $success) {
        $this->transactionHistory[] = [
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $balance_after,
            'timestamp' => date("Y-m-d H:i:s"),
            'success' => $success
        ];
    }
}

// Test Scenario with the provided data

// Account 1
$account1 = new BankAccount("ACC001", "Alice Johnson", 1500.75, "Savings");

// Account 2
$account2 = new BankAccount("ACC002", "Bob Wilson", 800.00, "Checking");

// Test Deposits and Withdrawals for Account 1
$depositResult1 = $account1->deposit(200.50);
$depositResult2 = $account1->deposit(150.00);
$depositResult3 = $account1->deposit(75.25);

$withdrawResult1 = $account1->withdraw(100.00);
$withdrawResult2 = $account1->withdraw(50.00);
$withdrawResult3 = $account1->withdraw(300.00);

// Account 1 Balance Check
$checkBalance1 = $account1->checkBalance();
$accountInfo1 = $account1->getAccountInfo();
$transactionHistory1 = $account1->getTransactionHistory();

// Account 2 Balance Check (optional test)
$checkBalance2 = $account2->checkBalance();
$accountInfo2 = $account2->getAccountInfo();
$transactionHistory2 = $account2->getTransactionHistory();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Banking System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Bank Account Information</h1>

        <h3>Account Info (Alice Johnson)</h3>
        <table>
            <tr><th>Account Number</th><td><?php echo $accountInfo1['Account Number']; ?></td></tr>
            <tr><th>Account Holder</th><td><?php echo $accountInfo1['Account Holder']; ?></td></tr>
            <tr><th>Account Type</th><td><?php echo $accountInfo1['Account Type']; ?></td></tr>
            <tr><th>Balance</th><td><?php echo "$" . number_format($accountInfo1['Current Balance'], 2); ?></td></tr>
        </table>

        <h3>Transaction History (Alice Johnson)</h3>
        <ul>
            <?php
            foreach ($transactionHistory1 as $transaction) {
                echo "<li>{$transaction}</li>";
            }
            ?>
        </ul>

        <h3>Test Results</h3>
        <p><strong>Deposit Results:</strong></p>
        <ul>
            <li><?php echo $depositResult1; ?></li>
            <li><?php echo $depositResult2; ?></li>
