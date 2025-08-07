<?php
session_start();

// Ambil dari query string (karena tidak pakai session)
$jobdesk = $_GET['jobdesk'] ?? '';
$nama = $_GET['nama'] ?? '';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input_kode = $_POST["kode"] ?? '';

    $kode_benar = false;

    // Validasi kode berdasarkan nama dan jobdesk
    if ($jobdesk === 'Admin') {
        if ($nama === 'Widya' && $input_kode === '1') $kode_benar = true;
        if ($nama === 'Luqman' && $input_kode === '2') $kode_benar = true;
    } elseif ($jobdesk === 'Kasi/Korsub') {
        if ($nama === 'Kasi/Korsub' && $input_kode === '0') $kode_benar = true;
    }

    if ($kode_benar) {
        // Arahkan ke dashboard
        header("Location: dashboard.php?jobdesk=" . urlencode($jobdesk) . "&nama=" . urlencode($nama));
        exit;
    } else {
        $error = "Password salah. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Kode</title>
    <link rel="stylesheet" href="/sistem-pelacakan-laporan-sp/assets/style.css">
    <style>
        /* CSS khusus konfirmasi kode */
        .confirm-container {
            max-width: 400px;
            margin: 5vh auto;
            padding: 2rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        .confirm-container h2 {
            margin-bottom: 1rem;
            font-size: 1.4rem;
            color: #333;
            text-align: center;
        }
        .confirm-container form {
            display: flex;
            flex-direction: column;
        }
        .confirm-container input[type="password"] {
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }
        .confirm-container input[type="submit"] {
            background-color: #004aad;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
        }
        .confirm-container .error {
            color: red;
            font-size: 0.9rem;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="confirm-container">
        <h2>Konfirmasi Kode</h2>
        <form method="POST">
            <input type="password" name="kode" placeholder="Masukkan kode angka" required>
            <input type="submit" value="Konfirmasi">
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
