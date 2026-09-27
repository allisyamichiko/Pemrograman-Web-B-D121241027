<?php

declare(strict_types=1);

session_start();

require_once 'Transaction.php';

if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 0.0;
}

if (!isset($_SESSION['transactions'])) {
    $_SESSION['transactions'] = [];
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($csrfToken) ||
        !hash_equals($_SESSION['csrf_token'], $csrfToken)
    ) {
        $message = 'Token CSRF tidak valid.';
        $messageType = 'error';
    } else {
        $type = $_POST['type'] ?? '';
        $amountInput = $_POST['amount'] ?? '';

        if (!is_string($amountInput) || !is_numeric($amountInput)) {
            $message = 'Jumlah transaksi harus berupa angka desimal.';
            $messageType = 'error';
        } elseif ((float) $amountInput <= 0) {
            $message = 'Jumlah transaksi harus lebih besar dari 0.';
            $messageType = 'error';
        } else {
            $amount = (float) $amountInput;

            try {
                $transactionType = match ($type) {
                    'deposit' => 'deposit',
                    'withdraw' => 'withdraw',
                    default => throw new InvalidArgumentException(
                        'Jenis transaksi tidak valid.'
                    )
                };

                $transaction = new Transaction(
                    bin2hex(random_bytes(8)),
                    $transactionType,
                    $amount
                );

                $_SESSION['balance'] = $transaction->process(
                    (float) $_SESSION['balance']
                );

                $_SESSION['transactions'][] = [
                    'id' => $transaction->getId(),
                    'type' => $transaction->getType(),
                    'amount' => $transaction->getAmount(),
                    'balance' => $_SESSION['balance']
                ];

                if ($transactionType === 'deposit') {
                    $message = 'Deposit berhasil diproses.';
                } else {
                    $message = 'Penarikan berhasil diproses.';
                }

                $messageType = 'success';

            } catch (RuntimeException | InvalidArgumentException $e) {
                $message = $e->getMessage();
                $messageType = 'error';
            }
        }
    }
}

?>

<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Keuangan</title>

```
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        color: #222;
        margin: 0;
        padding: 30px;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
    }

    h1,
    h2 {
        margin-top: 0;
    }

    .balance {
        background: #eef5ff;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .balance strong {
        font-size: 24px;
    }

    form {
        margin-bottom: 30px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
    }

    select,
    input,
    button {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
    }

    button {
        background: #333;
        color: #ffffff;
        cursor: pointer;
    }

    button:hover {
        background: #555;
    }

    .message {
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .success {
        background: #e8f7e8;
        color: #176b17;
    }

    .error {
        background: #fdeaea;
        color: #a00000;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #f0f0f0;
    }
</style>
```

</head>

<body>

<div class="container">

```
<h1>Sistem Manajemen Keuangan</h1>

<div class="balance">
    <p>Saldo Saat Ini</p>

    <strong>
        Rp <?= htmlspecialchars(
            number_format(
                (float) $_SESSION['balance'],
                2,
                ',',
                '.'
            ),
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </strong>
</div>

<?php if ($message !== ''): ?>

    <div class="message <?= htmlspecialchars(
        $messageType,
        ENT_QUOTES,
        'UTF-8'
    ) ?>">
        <?= htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </div>

<?php endif; ?>

<h2>Tambah Transaksi</h2>

<form method="POST" action="">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(
            $_SESSION['SALAH'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

    <label for="type">Jenis Transaksi</label>

    <select id="type" name="type" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="deposit">Deposit</option>
        <option value="withdraw">Penarikan</option>
    </select>

    <label for="amount">Jumlah</label>

    <input
        type="number"
        id="amount"
        name="amount"
        min="0.01"
        step="0.01"
        placeholder="Masukkan jumlah"
        required
    >

    <button type="submit">
        Proses Transaksi
    </button>

</form>

<h2>Riwayat Transaksi</h2>

<?php if (empty($_SESSION['transactions'])): ?>

    <p>Belum ada transaksi.</p>

<?php else: ?>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Saldo Setelah Transaksi</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($_SESSION['transactions'] as $transaction): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars(
                            (string) $transaction['id'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            (string) $transaction['type'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        Rp <?= htmlspecialchars(
                            number_format(
                                (float) $transaction['amount'],
                                2,
                                ',',
                                '.'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        Rp <?= htmlspecialchars(
                            number_format(
                                (float) $transaction['balance'],
                                2,
                                ',',
                                '.'
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>

</div>

</body>
</html>