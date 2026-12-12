<?php
// Inisialisasi variabel
$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];
$nama = '';
$email = '';
$pesan = '';

if ($isPost) {
    // Ambil dan rapikan spasi berlebih dari data POST
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    // Validasi sederhana
    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }

    if ($email === '') {
        $errors[] = 'Alamat email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format alamat email tidak valid.';
    }

    if ($pesan === '') {
        $errors[] = 'Pesan tidak boleh kosong.';
    }

    // Sanitasi output untuk keamanan (mencegah XSS)
    $namaAman  = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    $emailAman = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $pesanAman = nl2br(htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respons Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <?php if (!$isPost): ?>
                <header class="card-header">
                    <h1>Akses Tidak Valid</h1>
                    <p>Halaman ini hanya dapat diakses setelah mengirim formulir buku tamu.</p>
                </header>
                <a href="index.php" class="btn-secondary">Kembali ke Formulir</a>

            <?php elseif (!empty($errors)): ?>
                <header class="card-header">
                    <h1>Pengiriman Gagal</h1>
                    <p>Mohon periksa kembali data yang Anda masukkan:</p>
                </header>
                <div class="alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a href="index.php" class="btn-secondary">Perbaiki Data</a>

            <?php else: ?>
                <header class="card-header">
                    <span class="badge-success">Berhasil Terkirim</span>
                    <h1>Terima Kasih, <?php echo $namaAman; ?>!</h1>
                    <p>Data buku tamu Anda telah diterima dan diproses oleh server.</p>
                </header>

                <div class="response-box">
                    <div class="response-item">
                        <span class="label">Nama</span>
                        <span class="value"><?php echo $namaAman; ?></span>
                    </div>
                    <div class="response-item">
                        <span class="label">Email</span>
                        <span class="value"><?php echo $emailAman; ?></span>
                    </div>
                    <div class="response-item">
                        <span class="label">Pesan</span>
                        <div class="value message-body"><?php echo $pesanAman; ?></div>
                    </div>
                </div>

                <a href="index.php" class="btn-primary">Kirim Pesan Lainnya</a>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>