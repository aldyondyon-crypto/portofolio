<?php 
include 'header.php'; 

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $subjek = htmlspecialchars(trim($_POST['subjek'] ?? ''));
    $pesan = htmlspecialchars(trim($_POST['pesan'] ?? ''));

    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Simulasi proses pengiriman pesan (Bisa disambungkan ke mail() atau DB)
            $message_sent = true;
        } else {
            $error_message = 'Format email tidak valid.';
        }
    } else {
        $error_message = 'Harap isi semua kolom wajib.';
    }
}
?>

<section class="page-header">
    <div class="container">
        <h1>Hubungi <span class="highlight">Saya</span></h1>
        <p>Ada pertanyaan, penawaran proyek, atau sekadar ingin berdiskusi? Kirimkan pesan Anda!</p>
    </div>
</section>

<section class="contact-section">
    <div class="container contact-grid">
        <div class="contact-info">
            <h2>Informasi Kontak</h2>
            <p>Silakan hubungi saya melalui formulir di samping atau melalui kontak di bawah ini:</p>
            
            <div class="info-items">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>akbaraldyon@example.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Lokasi</h4>
                        <p>Indonesia</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fab fa-github"></i>
                    <div>
                        <h4>GitHub</h4>
                        <p>github.com/akbaraldyon</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-form-box">
            <?php if ($message_sent): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Terima kasih! Pesan Anda telah berhasil terkirim.
                </div>
            <?php elseif (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" id="contactForm" class="contact-form">
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama Anda">
                </div>
                <div class="form-group">
                    <label for="email">Alamat Email *</label>
                    <input type="email" id="email" name="email" required placeholder="Masukkan email Anda">
                </div>
                <div class="form-group">
                    <label for="subjek">Subjek</label>
                    <input type="text" id="subjek" name="subjek" placeholder="Subjek pesan">
                </div>
                <div class="form-group">
                    <label for="pesan">Pesan *</label>
                    <textarea id="pesan" name="pesan" rows="5" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Kirim Pesan <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
