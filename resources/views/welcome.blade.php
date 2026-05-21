Berikut adalah kode landing page yang sudah dirapihkan dan tanpa gambar Laravel:

```blade
@extends('layouts.app')

@section('title', 'Sistem Perpustakaan Digital - Akses Ilmu Tanpa Batas')

@section('hideNavbar')
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg-elements">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>
        <div class="floating-shape shape-4"></div>
    </div>

    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7 mx-auto text-center">
                <div class="hero-content">
                    <div class="hero-badge mb-4">
                        <span class="badge-modern">
                            <i class="fas fa-book-open me-2"></i>Platform Perpustakaan Digital #1
                        </span>
                    </div>

                    <h1 class="hero-title mb-4">
                        <span class="text-gradient">Sistem Perpustakaan</span>
                        <br>
                        <span>Digital Modern</span>
                    </h1>

                    <p class="hero-subtitle mx-auto mb-4">
                        Akses ribuan koleksi buku digital dari mana saja dan kapan saja.
                        Sistem perpustakaan terintegrasi untuk mahasiswa, dosen, dan masyarakat umum.
                    </p>

                    <div class="hero-stats mb-4">
                        <div class="stat-item">
                            <div class="stat-number">5000+</div>
                            <div class="stat-label">Koleksi Buku</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">10000+</div>
                            <div class="stat-label">Pembaca Aktif</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Kategori</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Akses</div>
                        </div>
                    </div>

                    <div class="hero-buttons">
                        @auth
                            <a href="/dashboard" class="btn btn-hero-primary">
                                <i class="fas fa-rocket"></i> Lanjut ke Dashboard
                            </a>
                        @else
                            <a href="/register" class="btn btn-hero-primary me-3">
                                <i class="fas fa-user-plus"></i> Mulai Gratis
                            </a>
                            <a href="/login" class="btn btn-hero-secondary">
                                <i class="fas fa-sign-in-alt"></i> Masuk
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <div class="scroll-mouse">
            <div class="scroll-wheel"></div>
        </div>
        <span>Scroll Down</span>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <div class="section-header">
                    <h2 class="section-title text-gradient mb-3">Fitur Unggulan Kami</h2>
                    <p class="section-subtitle">Pengalaman membaca digital yang tak tertandingi dengan teknologi terkini</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h4>Pencarian Cerdas</h4>
                    <p>Temukan buku favorit Anda dalam hitungan detik dengan sistem pencarian yang lengkap dan akurat.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h4>Peminjaman Online</h4>
                    <p>Ajukan peminjaman buku secara online tanpa perlu datang ke perpustakaan fisik.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>Akses 24/7</h4>
                    <p>Akses perpustakaan kapan saja, di mana saja melalui internet tanpa batasan waktu.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h4>Riwayat Peminjaman</h4>
                    <p>Lihat riwayat peminjaman dan pengembalian buku Anda dengan mudah dan teratur.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Ulasan & Rating</h4>
                    <p>Beri ulasan dan rating untuk buku yang telah Anda baca dan bagikan pengalaman Anda.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-print"></i>
                    </div>
                    <h4>Cetak Bukti</h4>
                    <p>Cetak bukti peminjaman dan pengembalian untuk keperluan administrasi Anda.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-counter">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="counter" data-target="5000">0</div>
                    <h5>Koleksi Buku</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-counter">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="counter" data-target="10000">0</div>
                    <h5>Pembaca Aktif</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-counter">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="counter" data-target="50">0</div>
                    <h5>Kategori Buku</h5>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-counter">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="counter" data-target="24">0</div>
                    <h5>Dukungan 24/7</h5>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-image">
                    <img src="https://placehold.co/500x400/667eea/ffffff?text=Perpustakaan+Digital" alt="Tentang Kami" class="img-fluid rounded shadow">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">
                    <h2 class="section-title text-start mb-4">Tentang Sistem Kami</h2>
                    <p class="about-description mb-4">
                        Sistem Perpustakaan Digital ini dirancang untuk memudahkan akses informasi dan pengetahuan
                        bagi seluruh civitas akademika dan masyarakat umum. Dengan teknologi modern dan antarmuka
                        yang user-friendly, kami berkomitmen untuk memberikan pengalaman terbaik dalam mengelola
                        dan mengakses koleksi perpustakaan.
                    </p>

                    <div class="about-features">
                        <div class="about-feature-item">
                            <i class="fas fa-shield-alt text-primary"></i>
                            <div>
                                <h6>Keamanan Data</h6>
                                <p>Data pribadi dan riwayat peminjaman Anda aman terlindungi dengan enkripsi terbaik</p>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <i class="fas fa-mobile-alt text-primary"></i>
                            <div>
                                <h6>Responsive Design</h6>
                                <p>Akses dari berbagai perangkat dengan tampilan yang optimal dan nyaman digunakan</p>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <i class="fas fa-sync-alt text-primary"></i>
                            <div>
                                <h6>Sinkronisasi Real-time</h6>
                                <p>Data peminjaman dan pengembalian terupdate secara otomatis dan real-time</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title text-gradient mb-3">Apa Kata Pengguna Kami</h2>
                <p class="section-subtitle">Pengalaman nyata dari ribuan pembaca yang telah bergabung</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Platform perpustakaan digital terbaik yang pernah saya gunakan. Koleksi buku lengkap dan interface sangat user-friendly. Sangat membantu proses belajar saya."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar bg-primary text-white d-flex align-items-center justify-content-center">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h6>Sarah Johnson</h6>
                            <span>Mahasiswa</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Sistem peminjaman online sangat praktis dan efisien. Tidak perlu antri, semua bisa dilakukan dari rumah. Fitur pengembalian juga mudah dipahami."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar bg-primary text-white d-flex align-items-center justify-content-center">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h6>Michael Chen</h6>
                            <span>Professional</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>"Koleksi buku sangat lengkap dari berbagai kategori. Update buku baru juga cepat. Sangat direkomendasikan untuk para pecinta buku."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar bg-primary text-white d-flex align-items-center justify-content-center">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h6>Amanda Rodriguez</h6>
                            <span>Book Lover</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="cta-content">
                    <h2 class="cta-title mb-4">Siap Memulai Petualangan Membaca Anda?</h2>
                    <p class="cta-subtitle mb-4">Bergabunglah sekarang dan dapatkan akses unlimited ke ribuan koleksi buku premium</p>

                    @auth
                        <a href="/dashboard" class="btn btn-cta-primary">
                            <i class="fas fa-arrow-right"></i> Ke Dashboard Saya
                        </a>
                    @else
                        <div class="cta-buttons">
                            <a href="/register" class="btn btn-cta-primary me-3">
                                <i class="fas fa-rocket"></i> Mulai Gratis Sekarang
                            </a>
                            <a href="/login" class="btn btn-cta-secondary">
                                <i class="fas fa-sign-in-alt"></i> Sudah Punya Akun?
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-4">
                    <h4 class="text-gradient">Perpustakaan Digital</h4>
                    <p>Membawa dunia literasi ke era digital dengan teknologi terkini dan koleksi buku yang tak tertandingi.</p>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Platform</h5>
                <ul class="footer-links">
                    <li><a href="#">Beranda</a></li>
                    <li><a href="#">Koleksi</a></li>
                    <li><a href="#">Kategori</a></li>
                    <li><a href="#">Komunitas</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-title">Dukungan</h5>
                <ul class="footer-links">
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Kontak</a></li>
                    <li><a href="#">Status</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">Newsletter</h5>
                <p>Dapatkan update terbaru tentang buku baru dan fitur platform.</p>
                <div class="newsletter-form">
                    <input type="email" class="form-control" placeholder="Email Anda">
                    <button class="btn btn-primary-custom">Subscribe</button>
                </div>
            </div>
        </div>

        <hr class="footer-divider my-4">

        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="copyright mb-0">&copy; 2024 Perpustakaan Digital. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Custom Styles for Modern Landing Page */

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
    color: white;
}

.hero-bg-elements {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.floating-shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    width: 80px;
    height: 80px;
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 60px;
    height: 60px;
    top: 20%;
    right: 10%;
    animation-delay: 2s;
}

.shape-3 {
    width: 100px;
    height: 100px;
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

.shape-4 {
    width: 40px;
    height: 40px;
    bottom: 10%;
    right: 20%;
    animation-delay: 1s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-block;
}

.badge-modern {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.2;
}

.text-gradient {
    background: linear-gradient(45deg, #fff, #e0e7ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.6;
    max-width: 600px;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
}

.btn-hero-primary {
    background: linear-gradient(45deg, #ff6b6b, #ee5a24);
    border: none;
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
    color: white;
}

.btn-hero-secondary {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-hero-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
    color: white;
}

.scroll-indicator {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    color: white;
    z-index: 2;
}

.scroll-mouse {
    width: 24px;
    height: 36px;
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    margin: 0 auto 10px;
    position: relative;
}

.scroll-wheel {
    width: 4px;
    height: 8px;
    background: white;
    border-radius: 2px;
    position: absolute;
    top: 6px;
    left: 50%;
    transform: translateX(-50%);
    animation: scroll 2s infinite;
}

@keyframes scroll {
    0% { opacity: 0; transform: translateX(-50%) translateY(0); }
    50% { opacity: 1; transform: translateX(-50%) translateY(8px); }
    100% { opacity: 0; transform: translateX(-50%) translateY(16px); }
}

/* Features Section */
.features-section {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 80px 0;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #333;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #6c757d;
}

.feature-card {
    background: white;
    border-radius: 20px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 32px;
    margin: 0 auto 20px;
    position: relative;
    z-index: 2;
}

.feature-card h4 {
    margin-bottom: 15px;
    font-weight: 600;
    color: #333;
}

.feature-card p {
    color: #6c757d;
    line-height: 1.6;
}

.feature-glow {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
    border-radius: 20px;
    z-index: 1;
}

/* Stats Section */
.stats-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
}

.stat-counter {
    padding: 30px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.stat-icon {
    font-size: 48px;
    opacity: 0.8;
}

.counter {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.stat-counter h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 500;
}

/* About Section */
.about-section {
    padding: 80px 0;
    background: white;
}

.about-image img {
    width: 100%;
    object-fit: cover;
}

.about-content {
    padding-left: 2rem;
}

.about-description {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #6c757d;
}

.about-features {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.about-feature-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.about-feature-item i {
    font-size: 1.5rem;
    margin-top: 0.25rem;
}

.about-feature-item h6 {
    margin-bottom: 0.25rem;
    font-weight: 600;
    color: #333;
}

.about-feature-item p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Testimonials Section */
.testimonials-section {
    background: #f8f9fa;
    padding: 80px 0;
}

.testimonial-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.testimonial-content p {
    font-style: italic;
    color: #6c757d;
    margin-bottom: 20px;
    line-height: 1.6;
}

.rating {
    color: #ffc107;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 20px;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(45deg, #667eea, #764ba2);
}

.author-info h6 {
    margin: 0 0 5px 0;
    font-weight: 600;
    color: #333;
}

.author-info span {
    color: #6c757d;
    font-size: 14px;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
    padding: 80px 0;
}

.cta-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 30px;
    padding: 60px 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
}

.cta-subtitle {
    font-size: 1.2rem;
    color: #6c757d;
}

.btn-cta-primary {
    background: linear-gradient(45deg, #ff6b6b, #ee5a24);
    border: none;
    color: white;
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
}

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
    color: white;
}

.btn-cta-secondary {
    background: rgba(0, 0, 0, 0.05);
    border: 2px solid #ddd;
    color: #333;
    padding: 15px 35px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.btn-cta-secondary:hover {
    background: rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
    color: #333;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

/* Footer */
.footer-section {
    background: #2d3748;
    color: white;
}

.footer-brand h4 {
    margin-bottom: 15px;
}

.footer-brand p {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-link {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-3px);
    color: white;
}

.footer-title {
    color: white;
    margin-bottom: 20px;
    font-weight: 600;
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 10px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: white;
}

.newsletter-form {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.newsletter-form .form-control {
    flex: 1;
    border-radius: 25px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.1);
    color: white;
    padding: 10px 20px;
}

.newsletter-form .form-control::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.newsletter-form .btn {
    border-radius: 25px;
    padding: 10px 25px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    color: white;
}

.footer-divider {
    border-color: rgba(255, 255, 255, 0.1);
}

.copyright {
    color: rgba(255, 255, 255, 0.6);
}

.footer-bottom-links {
    display: flex;
    gap: 20px;
    justify-content: flex-end;
}

.footer-bottom-links a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.footer-bottom-links a:hover {
    color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }

    .hero-subtitle {
        font-size: 1rem;
    }

    .hero-stats {
        gap: 20px;
    }

    .stat-number {
        font-size: 1.5rem;
    }

    .hero-buttons {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .hero-buttons .me-3 {
        margin-right: 0 !important;
    }

    .btn-hero-primary, .btn-hero-secondary {
        width: 80%;
        justify-content: center;
    }

    .section-title {
        font-size: 1.75rem;
    }

    .about-content {
        padding-left: 0;
        margin-top: 2rem;
    }

    .cta-title {
        font-size: 1.75rem;
    }

    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }

    .btn-cta-primary, .btn-cta-secondary {
        width: 80%;
        justify-content: center;
    }

    .footer