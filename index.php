<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Form Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <header class="card-header">
                <h1>Buku Tamu</h1>
                <p>Silakan tinggalkan pesan atau masukan Anda melalui formulir di bawah ini.</p>
            </header>

            <form action="proses.php" method="post" class="guest-form">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Contoh: Budi Santoso"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Contoh: budi@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea
                        id="pesan"
                        name="pesan"
                        rows="5"
                        placeholder="Tulis pesan Anda di sini..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="btn-primary">Kirim Pesan</button>
            </form>
        </section>
    </main>
</body>
</html>