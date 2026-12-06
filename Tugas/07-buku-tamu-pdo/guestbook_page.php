
<?php

session_start();

require_once __DIR__ . '/GuestBook.php';

// Konfigurasi database
$host = 'localhost';
$dbname = 'elibrary_db';
$username = 'chiko';
$password = '127721';

$successMessage = '';
$errorMessage = '';

// Membuat koneksi PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    $guestBook = new GuestBook($pdo);

} catch (PDOException $e) {
    die("Koneksi database gagal. Periksa konfigurasi database.");
}

// Membuat CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $errorMessage = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } elseif ($nama === '') {
        $errorMessage = 'Nama wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Format email tidak valid.';
    } elseif (strlen($pesan) < 5) {
        $errorMessage = 'Pesan minimal harus terdiri dari 5 karakter.';
    } else {
        try {
            $guestBook->addMessage($nama, $email, $pesan);

            $_SESSION['success_message'] = 'Pesan berhasil dikirim!';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;

        } catch (PDOException $e) {
            $errorMessage = 'Pesan gagal disimpan. Silakan coba kembali.';
        }
    }
}

// Mengambil notifikasi
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Mengambil seluruh pesan
try {
    $messages = $guestBook->getAllMessages();
} catch (PDOException $e) {
    die('Gagal mengambil data buku tamu.');
}

// Fungsi sanitasi output
function escapeHTML($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1, h2 {
            color: #234b78;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            margin-top: 15px;
            padding: 11px 20px;
            background: #234b78;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #183758;
        }

        .message {
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #234b78;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .empty {
            text-align: center;
            color: #777;
        }

        @media (max-width: 600px) {
            .container {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Buku Tamu Digital</h1>

    <p style="text-align:center;">
        Silakan tinggalkan pesan dan kesan Anda.
    </p>

    <?php if ($successMessage): ?>
        <div class="message success">
            <?= escapeHTML($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="message error">
            <?= escapeHTML($errorMessage) ?>
        </div>
    <?php endif; ?>

    <h2>Formulir Buku Tamu</h2>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= escapeHTML($_SESSION['csrf_token']) ?>"
        >

        <label for="nama">Nama</label>
        <input
            type="text"
            id="nama"
            name="nama"
            maxlength="100"
            value="<?= escapeHTML($_POST['nama'] ?? '') ?>"
            required
        >

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            maxlength="150"
            value="<?= escapeHTML($_POST['email'] ?? '') ?>"
            required
        >

        <label for="pesan">Pesan</label>
        <textarea
            id="pesan"
            name="pesan"
            minlength="5"
            required
        ><?= escapeHTML($_POST['pesan'] ?? '') ?></textarea>

        <button type="submit">Kirim Pesan</button>

    </form>

    <hr style="margin:30px 0;">

    <h2>Daftar Pesan Pengunjung</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Pesan</th>
                <th>Tanggal Kirim</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($messages) > 0): ?>

            <?php foreach ($messages as $index => $message): ?>

                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= escapeHTML($message['nama']) ?></td>
                    <td><?= escapeHTML($message['email']) ?></td>
                    <td><?= nl2br(escapeHTML($message['pesan'])) ?></td>
                    <td><?= escapeHTML($message['tanggal_kirim']) ?></td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" class="empty">
                    Belum ada pesan pengunjung.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
