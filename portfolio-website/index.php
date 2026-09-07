<?php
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
<?php include 'header.php'; ?>

<!-- HOME SECTION -->
<div id="home">
    <section class="hero-section">
        <div class="container hero-container">
            <div class="hero-content reveal-left">
                <br>
                <!-- Badge dengan Lampu Hijau Kedip (Status Online) -->
                <span class="badge">
                    <span class="pulse-dot"></span> Selalu Ada
                </span>
                
                <h1>Halo, Saya <span class="highlight">Akbar Aldyon Hidayat</span></h1>
                
                <!-- Ditambahkan class "hero-subtitle" untuk efek Glow Text -->
                <h2 class="hero-subtitle">Software & Game Developer</h2>
                <p>Saya berfokus pada pengembangan perangkat lunak, aplikasi web interaktif, dan pengembangan game. Berpengalaman dalam membangun solusi digital yang responsif, efisien, dan ramah pengguna.</p>
                
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">Lihat Project <i class="fas fa-arrow-right"></i></a>
                    <a href="#contact" class="btn btn-secondary">Hubungi Saya</a>
                    <a href="assets/cv.pdf" download class="btn btn-outline-light"><i class="fas fa-download"></i> Download CV</a>
                </div>

                <!-- Social Links -->
                <div class="hero-socials" style="margin-top: 20px; display: flex; gap: 15px;">
                    <a href="https://github.com/akbaraldyon" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- BAGIAN HERO IMAGE + FLOATING BADGES -->
            <div class="hero-image reveal-right">
                <div class="avatar-wrapper">
                    <div class="avatar-box">
                        <img src="asset/ujicoba.jpg?v=1" alt="Foto Profil" class="hero-profile-img">
                    </div>
                    <!-- Badge Melayang -->
                    <div class="floating-badge badge-top">web</div>
                    <div class="floating-badge badge-bottom"> Dev</div>
                </div>
            </div>
        </div>

        <!-- Tombol Scroll Down Membal -->
        <a href="#about" class="scroll-down-btn" title="Scroll ke Bawah">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <section class="quick-stats reveal">
        <div class="container stats-grid">
            <div class="stat-card">
                <h3>PPLG</h3>
                <p>Pengembangan Perangkat Lunak & Gim</p>
            </div>
            <div class="stat-card">
                <h3>Multi-Platform</h3>
                <p>Web, Desktop & Game Engine</p>
            </div>
            <div class="stat-card">
                <h3>Clean Code</h3>
                <p>Kode Terstruktur & Termodulasi</p>
            </div>
        </div>
    </section>
</div>

<!-- ABOUT SECTION -->
<div id="about">
    <section class="page-header reveal">
        <div class="container">
            <br>
            <h1>Tentang <span class="highlight">Saya</span></h1>
            <p>Mengenal lebih dekat latar belakang, minat, dan dedikasi saya di dunia pemrograman.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container about-grid">
            <div class="about-text reveal-left">
                <h2>Pengembang Perangkat Lunak & Gim</h2>
                <p>Saya adalah seorang pengembang yang memiliki passion tinggi dalam dunia logika, pemrograman, dan rekayasa perangkat lunak. Spesialisasi saya mencakup pengembangan aplikasi web dinamis serta konsep dasar pemrograman gim.</p>
                <p>Saya selalu antusias mempelajari teknologi baru, memecahkan permasalahan algoritma, serta membangun antarmuka pengguna yang bersih dan intuitif.</p>

                <div class="about-details">
                    <div class="detail-item">
                        <i class="fas fa-graduation-cap"></i>
                        <div>
                            <h4>Jurusan</h4>
                            <p>Pengembangan Perangkat Lunak dan Gim (PPLG)</p>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-laptop-code"></i>
                        <div>
                            <h4>Fokus Utama</h4>
                            <p>Web Development (PHP/SQL), C#, & Game Logic</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-card-box reveal-right">
                <div class="info-card">
                    <h3>Minat & Soft Skills</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Problem Solving & Debugging</li>
                        <li><i class="fas fa-check-circle"></i> Struktur Data & Manajemen Basis Data</li>
                        <li><i class="fas fa-check-circle"></i> Kerjasama Tim & Komunikasi</li>
                        <li><i class="fas fa-check-circle"></i> Desain UI/UX Responsive</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- SKILLS SECTION -->
<div id="skills">
    <section class="page-header reveal">
        <div class="container">
            <br>
            <h1>Keahlian <span class="highlight">Teknis</span></h1>
            <p>Teknologi dan tools yang saya gunakan dalam mengembangkan proyek digital.</p>
        </div>
    </section>

    <section class="skills-section">
        <div class="container">
            <div class="skills-grid">
                <div class="skill-category reveal-left">
                    <div class="category-header">
                        <i class="fas fa-code"></i>
                        <h3>Programming Languages</h3>
                    </div>
                    <div class="skill-list">
                        <div class="skill-item">
                            <div class="skill-info"><span>PHP</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="80%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>HTML & CSS</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="90%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>JavaScript</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="75%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>C#</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="70%" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="skill-category reveal">
                    <div class="category-header">
                        <i class="fas fa-database"></i>
                        <h3>Database & Backend</h3>
                    </div>
                    <div class="skill-list">
                        <div class="skill-item">
                            <div class="skill-info"><span>MySQL / SQL</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="80%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>PHP Native & OOP</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="75%" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="skill-category reveal-right">
                    <div class="category-header">
                        <i class="fas fa-tools"></i>
                        <h3>Tools & Workflow</h3>
                    </div>
                    <div class="skill-list">
                        <div class="skill-item">
                            <div class="skill-info"><span>VS Code</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="90%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>Git / GitHub</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="75%" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info"><span>XAMPP / Laragon</span><span class="skill-percent">0%</span></div>
                            <div class="progress-bar">
                                <div class="progress" data-width="85%" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- PROJECTS SECTION -->
<div id="projects">
    <section class="page-header reveal">
        <div class="container">
            <br>
            <h1>Proyek <span class="highlight">Saya</span></h1>
            <p>Kumpulan karya dan eksperimen yang telah saya kembangkan.</p>
        </div>
    </section>

    <section class="projects-section">
        <div class="container">
            <div class="projects-grid">

                <div class="project-card reveal-left">
                    <div class="project-img-placeholder">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="project-content">
                        <h3>Sistem Informasi Web Dinamis</h3>
                        <p>Aplikasi pengelolaan data berbasis web menggunakan PHP Native dan MySQL dengan fitur CRUD lengkap dan otentikasi login pengguna.</p>
                        <div class="tech-stack">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>CSS3</span>
                            <span>JS</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="btn-sm"><i class="fab fa-github"></i> Source Code</a>
                            <a href="#" class="btn-sm btn-outline"><i class="fas fa-external-link-alt"></i> Demo</a>
                        </div>
                    </div>
                </div>

                <div class="project-card reveal">
                    <div class="project-img-placeholder">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="project-content">
                        <h3>Simulasi Game & Algoritma C#</h3>
                        <p>Program simulasi logikal dan minigame berbasis objek (OOP) yang dibuat dengan bahasa C# untuk melatih penanganan logika kompleks.</p>
                        <div class="tech-stack">
                            <span>C#</span>
                            <span>.NET</span>
                            <span>OOP</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="btn-sm"><i class="fab fa-github"></i> Source Code</a>
                        </div>
                    </div>
                </div>

                <div class="project-card reveal-right">
                    <div class="project-img-placeholder">
                        <i class="fas fa-solar-panel"></i>
                    </div>
                    <div class="project-content">
                        <h3>Aplikasi Simulasi Energetika</h3>
                        <p>Proyek pemodelan dan analisis simulasi tata letak sel surya terintegrasi dengan pemrosesan data dan visualisasi interaktif.</p>
                        <div class="tech-stack">
                            <span>Energy3D</span>
                            <span>Data Analysis</span>
                        </div>
                        <div class="project-links">
                            <a href="#" class="btn-sm"><i class="fab fa-github"></i> Detail Proyek</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<!-- CONTACT SECTION -->
<div id="contact">
    <section class="page-header reveal">
        <div class="container">
            <br>
            <h1>Hubungi <span class="highlight">Saya</span></h1>
            <p>Ada pertanyaan, penawaran proyek, atau sekadar ingin berdiskusi? Kirimkan pesan Anda!</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container contact-grid">
            <div class="contact-info reveal-left">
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

            <div class="contact-form-box reveal-right">
                <?php if ($message_sent): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Terima kasih! Pesan Anda telah berhasil terkirim.
                    </div>
                <?php elseif (!empty($error_message)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form action="index.php#contact" method="POST" id="contactForm" class="contact-form">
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
</div>

<?php include 'footer.php'; ?>