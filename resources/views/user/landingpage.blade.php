<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library UI</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f4f7fb;
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 20px 60px;
    background: #0c3b6f;
    color: white;
    align-items: center;
}

.navbar nav a {
    margin: 0 15px;
    color: white;
    text-decoration: none;
}

.btn-sign {
    background: orange;
    border: none;
    padding: 8px 15px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

/* HERO */
.hero {
    display: flex;
    justify-content: space-between;
    padding: 60px;
    background: #f5efe6;
    align-items: center;
}

.hero-text h1 {
    font-size: 40px;
    margin-bottom: 10px;
}

.hero-text p {
    margin-bottom: 20px;
    color: #555;
}



.btn-main {
    background: #ff6b00;
    border: none;
    padding: 10px 20px;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

.hero-img img {
    width: 300px;
}

/* SEARCH */
.search-box {
    text-align: center;
    margin: 30px;
}

.search-box input {
    padding: 10px;
    width: 300px;
    border: 1px solid #ccc;
}

.search-box button {
    padding: 10px 20px;
    background: #ff6b00;
    color: white;
    border: none;
    cursor: pointer;
}

/* TYPES */
.types {
    text-align: center;
    padding: 40px;
}

.types h2 {
    margin-bottom: 20px;
}

.type-list {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.type {
    background: #0c3b6f;
    color: white;
    padding: 20px;
    border-radius: 50%;
    width: 90px;
    height: 90px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-size: 14px;
}

/* DEAL */
.deal {
    display: flex;
    justify-content: space-between;
    padding: 50px;
    background: #f5efe6;
    align-items: center;
}

.deal-text h2 {
    margin-bottom: 10px;
}

.deal img {
    width: 200px;
}

/* BOOK GRID */
.books {
    padding: 50px;
}

.books h2 {
    margin-bottom: 20px;
}

.book-grid {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.book-card {
    background: white;
    padding: 15px;
    border-radius: 10px;
    width: 160px;
    text-align: center;
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
}

.book-card img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 10px;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 20px;
    background: #0c3b6f;
    color: white;
    margin-top: 40px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .hero {
        flex-direction: column;
        text-align: center;
    }

    .deal {
        flex-direction: column;
        text-align: center;
    }

    .navbar {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">🏛️literature</div>
    <nav>
        <a href="#home">Home</a>
        <a href="#books">Books</a>
        <a href="#categories">categories</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-sign">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn-sign">Sign In</a>
        @endauth
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1 class="hero-subtitle">Wawasan Tanpa Batas</h1>
        <p><strong>2024 Reading Challenge</strong><br>
        Mulai kebiasaan membaca yang lebih baik tahun ini. 
        Temukan buku favoritmu dan tingkatkan wawasan setiap hari.</p>
        <button class="btn-main">Learn More</button>
    </div>
    <div class="hero-img">
       <img src="{{ asset('assets/hero.png') }}" alt="Hero Image">
    </div>
</section>


<!-- BOOK TYPES -->
<section class="types">
    <h2>Book Types</h2>
    <div class="type-list">
        <div class="type">📘<span>Children</span></div>
        <div class="type">📖<span>History</span></div>
        <div class="type">📚<span>Fiction</span></div>
        <div class="type">👻<span>Thriller</span></div>
        <div class="type">❤️<span>Romance</span></div>
        <div class="type">⭐<span>Comics</span></div>
    </div>
</section>

<!-- DEAL -->
<section class="deal">
    <div class="deal-text">
        <h2>Deals on Great Reads</h2>
        <p>“Dapatkan berbagai buku terbaik dengan penawaran menarik untuk menemani waktu bacamu.”</p>
        
    </div>
    <div>
        <img src="{{ asset('assets/discount.png') }}">
    </div>
</section>

<!-- BOOKS -->
<section class="books">
    <h2>New Releases</h2>
    <div class="book-grid">

        <div class="book-card">
          <img src="{{ asset('assets/book1.jpg') }}">
            <h4>Harry Potter</h4>
            <p>⭐⭐⭐⭐</p>
        </div>

        <div class="book-card">
           <img src="{{ asset('assets/fireborn.jpg') }}">
            <h4>Fireborn</h4>
            <p>⭐⭐⭐⭐</p>
        </div>

        <div class="book-card">
          <img src="{{ asset('assets/bulantreliye.jpg') }}">
            <h4>Bulan</h4>
            <p>⭐⭐⭐⭐</p>
        </div>
<div class="book-card">
          <img src="{{ asset('assets/leo.jpg') }}">
            <h4>Leo</h4>
            <p>⭐⭐⭐⭐</p>
        </div>
<div class="book-card">
          <img src="{{ asset('assets/bumitreliye.jpg') }}">
            <h4>Bumi</h4>
            <p>⭐⭐⭐⭐</p>
        </div>
<div class="book-card">
          <img src="{{ asset('assets/loversbythesea.jpg') }}">
            <h4>Lovers By Thesea</h4>
            <p>⭐⭐⭐⭐</p>
        </div>
<div class="book-card">
          <img src="{{ asset('assets/thesecretgarden.jpg') }}">
            <h4>The Secret Garden</h4>
            <p>⭐⭐⭐⭐</p>
        </div>

    </div>
</section>

<!-- FOOTER -->
 <style>
/* FOOTER */
.footer {
    background: #0c3b6f;
    color: white;
    padding: 40px 60px 20px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 40px;
    text-align: left;
    max-width: 1200px;
    margin: auto;
}

.footer-col {
    flex: 1;
    min-width: 220px;
}

.footer-col h3,
.footer-col h4 {
    margin-bottom: 15px;
}

.footer-col p {
    margin-bottom: 10px;
    font-size: 14px;
    line-height: 1.6;
}

.footer-col a {
    display: block;
    color: #ddd;
    text-decoration: none;
    margin-bottom: 8px;
    font-size: 14px;
}

.footer-col a:hover {
    color: #ff6b00;
}

.footer-col input {
    padding: 10px;
    width: 100%;
    border-radius: 5px;
    border: none;
    margin-bottom: 10px;
}

.footer-col button {
    padding: 10px;
    width: 100%;
    background: #ff6b00;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 5px;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    border-top: 1px solid rgba(255,255,255,0.2);
    padding-top: 15px;
    font-size: 13px;
}
</style>
<footer>
   <footer class="footer">
    <div class="footer-container">

        <!-- ABOUT -->
        <div class="footer-col">
            <h3>🏛️literature</h3>
            <p>Platform perpustakaan digital untuk membaca dan belajar tanpa batas.</p>
        </div>

        <!-- CONTACT -->
        <div class="footer-col">
            <h4>Contact Us</h4>
            <p>📍 Jl. Contoh No.123, Indonesia</p>
            <p>📞 +62 812 3456 7890 (WhatsApp)</p>
            <p>✉️ email@perpus.com</p>
        </div>

        <!-- MENU -->
        <div class="footer-col">
            <h4>Menu</h4>
            <a href="#">Home</a>
            <a href="#">Books</a>
            <a href="#">Categories</a>
            <a href="{{ route('login') }}">Login</a>
        </div>

        <!-- SUBSCRIBE -->
        <div class="footer-col">
            <h4>Subscribe</h4>
            <input type="email" placeholder="Email kamu">
            <button>Subscribe</button>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Libra Library | All Rights Reserved</p>
    </div>
</footer>
</footer>

</body>
</html>