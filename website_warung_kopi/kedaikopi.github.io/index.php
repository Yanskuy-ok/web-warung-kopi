<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>my portofolio</title>
    <link rel="stylesheet" href="main2.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet" />

      <style>
        :root {
        --primary: #b6895b;
        --bg: #010101;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        border: none;
        outline: none;
        scroll-behavior: smooth;
      }

      body {
        background-color: var(--bg);
        font-family: "Poppins", sans-serif;
      }

      /* ---------------- NAVBAR ---------------- */
      .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: rgba(1, 1, 1, 0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 1rem 7%;
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 9999;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
      }

      .navbar .navbar-logo {
        color: #fff;
        font-size: 2rem;
        font-weight: 700;
        font-style: italic;
      }

      .navbar .navbar-logo span {
        color: var(--primary);
      }

      .navbar .navbar-extra a {
        color: #fff;
        margin: 0 0.5rem;
      }

      .navbar .navbar-extra a:hover {
        color: var(--primary);
      }

      .navbar-extra #hamburger-menu {
        display: inline-block;
      }

      /* Navbar menu (default: hidden for mobile) */
      .navbar .navbar-nav {
        position: absolute;
        top: 100%;
        right: -100%;
        background-color: #fff;
        width: 18rem;
        height: 100vh;
        transition: 0.5s;
      }

      .navbar .navbar-nav.active {
        right: 0;
      }

      .navbar .navbar-nav a {
        color: var(--bg);
        display: block;
        margin: 1.2rem;
        padding: 0.5rem;
        font-size: 1.6rem;
      }

      .navbar .navbar-nav a:hover {
        color: var(--primary);
      }

      .navbar .navbar-nav a::after {
        content: "";
        display: block;
        padding-bottom: 0.3rem;
        border-bottom: 0.1rem solid var(--primary);
        transform: scaleX(0);
        transition: 0.2s ease-in-out;
        transform-origin: left;
      }

      .navbar .navbar-nav a:hover::after {
        transform: scaleX(0.5);
      }

      /* ---------------- SEARCH ---------------- */
      .navbar .search-form {
        position: absolute;
        top: 100%;
        right: 7%;
        background-color: #fff;
        display: flex;
        align-items: center;
        width: 50rem;
        height: 5rem;
        transform: scaleY(0);
        transform-origin: top;
        transition: 0.3s;
      }

      .navbar .search-form.active {
        transform: scaleY(1);
      }

      .navbar .search-form input {
        height: 100%;
        width: 100%;
        font-size: 1.6rem;
        color: var(--bg);
        padding: 1rem;
      }

      .navbar .search-form label {
        cursor: pointer;
        font-size: 2rem;
        margin-right: 1.5rem;
        color: var(--bg);
      }

      /* ---------------- HERO ---------------- */
      .hero {
        background-image: url("img/cafe.jpeg");
        min-height: 100vh;
        display: flex;
        align-items: center;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        position: relative;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      }

      .hero::after {
        content: "";
        position: absolute;
        width: 100%;
        height: 30%;
        bottom: 0;
        background: linear-gradient(
          0deg,
          rgba(1, 1, 3, 1) 8%,
          rgba(255, 255, 255, 0) 50%
        );
      }

      .hero .content-1 {
        padding: 1rem 7%;
        max-width: 60%;
        position: relative;
        z-index: 2;
      }

      .hero .content-1 h1 {
        color: #fff;
        font-size: 3rem;
      }

      .hero .content-1 p {
        color: #fff;
        font-weight: 200;
        margin-top: 1rem;
        font-size: 1.2rem;
      }

      .hero .content-1 .h1 {
        color: var(--primary);
      }

      .hero .content-1 #cta {
        margin-top: 1.5rem;
        display: inline-block;
        padding: 1rem 2rem;
        font-size: 1.4rem;
        color: #fff;
        background-color: var(--primary);
        border-radius: 0.5rem;
        box-shadow: 1px 1px 3px rgba(1, 1, 3, 0.5);
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      }

      /* ---------------- ABOUT, MENU, CONTACT, PRODUCT ---------------- */
      .about,
      .menu,
      .contact,
      .product {
        padding: 5rem 7% 2rem;
      }

      .about h2,
      .menu h2,
      .contact h2,
      .product h2 {
        color: #fff;
        text-align: center;
        font-size: 2.6rem;
        margin-bottom: 3rem;
      }

      .about span,
      .menu span,
      .contact span,
      .product span {
        color: var(--primary);
      }

      .about .row {
        display: flex;
        gap: 2rem;
        align-items: center;
      }

      .about .row .content-1 {
        flex: 1 1 45%;
      }

      .about .row .content-1 img {
        width: 100%;
        border-radius: 0.5rem;
        object-fit: cover;
      }

      .about .row .content-2 {
        flex: 1 1 55%;
        color: #fff;
      }

      .about .row .content-2 h3 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
      }

      .about .row .content-2 p,
      .menu p,
      .contact p {
        margin-bottom: 0.8rem;
        font-size: 1.3rem;
        font-weight: 200;
        line-height: 1.6;
      }

      /* ---------------- MENU ---------------- */
      .menu h2,
      .contact h2,
      .product h2 {
        margin-bottom: 1rem;
      }

      .menu p,
      .contact p,
      .product p {
        text-align: center;
        color: #fff;
      }

      .menu .row {
        display: flex;
        flex-wrap: wrap;
        margin-top: 5rem;
        justify-content: center;
      }

      .menu .row .card {
        text-align: center;
        margin: 1rem;
        flex: 0 0 22%;
        align-items: center;
        justify-content: center;
        padding-top: 1.5rem;
      }

      .menu .row .card img {
        width: 50%;
        border-radius: 50%;
        object-fit: cover;
      }

      .menu .row .card .card-title {
        margin: 1rem auto 0.5rem;
        color: var(--primary);
      }

      .card-price {
        color: #ffffffff;
        font-weight: 200;
      }

      /* ---------------- PRODUCT ---------------- */
      .product .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
        gap: 2rem;
        margin-top: 3rem;
        justify-items: center;
      }

      .product .row .card {
        background-color: #222;
        padding: 2rem 1rem;
        text-align: center;
        border-radius: 0.5rem;
        color: #fff;
      }

      .product .row .card .container .product-icons {
        color: black;
        width: 40px;
        height: 40px;
        margin: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.08);
        border-radius: 8px;
        transition: background 0.12s ease, transform 0.12s ease;
      }

      .product .row .card .container .product-icons i {
        width: 20px;
        height: 20px;
      }

      .product .row .card .container .product-icons:hover {
        background: rgba(255,255,255,0.14);
        transform: translateY(-2px);
        cursor: pointer;
      }

      .product .row .card .product-icons a:hover {
        background-color: var(--primary);
        border-color: var(--primary);
        color: #fff;
      }

      .product .row .card img {
        width: 50%;
        border-radius: 0.5rem;
        object-fit: cover;
        margin-bottom: 1rem;
      }

      .product .row .card .product-name {
        color: #fff;
        margin-bottom: 0.5rem;
        font-size: 2rem;
        font-weight: bold;
      }

      .product .row .card .product-desc {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 1rem;
      }

      /* .product .row .product-card .product-content .product-stars .star-full {
        fill: var(--primary);
      } */

      .product .row .card .container {
        background-color: var(--primary);
        padding: 0.6rem 1rem;
        margin: 1rem auto ;
        border-radius: 0.6rem;
        border-color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        max-width: 260px;
      }

      .product .row .card .container .product-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: black;
        margin: 0;
      }

      /* ---------------- CONTACT ---------------- */
      .contact .row {
        display: flex;
        margin-top: 2rem;
        background-color: #222;
      }

      .contact .row .map {
        flex: 1 1 45rem;
        width: 100%;
        object-fit: cover;
      }

      .contact .row form {
        flex: 1 1 45rem;
        padding: 5rem 2rem;
        text-align: center;
      }

      .contact .row form .input-group {
        display: flex;
        align-items: center;
        margin-top: 2rem;
        background-color: var(--bg);
        border: 1px solid #eee;
        padding-left: 2rem;
        color: #fff;
      }

      .contact .row form .input-group input {
        width: 100%;
        padding: 2rem;
        font-size: 1.7rem;
        background: none;
        color: #fff;
      }

      .contact .row form .btn {
        margin-top: 3rem;
        display: inline-block;
        padding: 1rem 3rem;
        font-size: 1.7rem;
        color: #fff;
        background-color: var(--primary);
        cursor: pointer;
      }

      /* ---------------- FOOTER ---------------- */
      footer {
        background-color: var(--primary);
        text-align: center;
        padding: 1rem;
        margin-top: 3rem;
      }

      footer .icons a {
        color: #fff;
        padding: 1rem 0;
        margin: 0 1.5rem;
      }

      footer .icons a:hover,
      footer .links a:hover {
        color: var(--bg);
      }

      footer .links {
        gap: 1.5rem;
      }

      footer .links a {
        color: #fff;
        padding: 0.7rem 1rem;
      }

      footer .credit {
        font-size: 1rem;
      }

      footer .credit a {
        color: var(--bg);
        font-weight: 700;
      }

      /* ---------------- MEDIA QUERIES ---------------- */

      /* Mobile */
      @media (max-width: 480px) {
        html {
          font-size: 55%;
        }

        .hero .content-1 {
          max-width: 100%;
          text-align: center;
        }

        .hero .content-1 h1 {
          font-size: 2.4rem;
        }

        .hero .content-1 p {
          font-size: 1.2rem;
        }

        .hero .content-1 #cta {
          font-size: 1.2rem;
          padding: 0.8rem 1.5rem;
        }

        .navbar .navbar-nav {
          width: 70%;
        }

        .about .row {
          flex-direction: column;
          gap: 1.2rem;
        }

        .about .row .content-1 img {
          max-height: 220px;
        }

        .about .row .content-2 {
          text-align: center;
          padding: 0 1rem;
        }

        .menu .row .card {
          flex: 0 0 90%;
        }
      }

      /* Tablet */
      @media (max-width: 768px) {
        html {
          font-size: 60%;
        }

        .hero .content-1 {
          max-width: 85%;
        }

        .navbar .navbar-nav a {
          font-size: 1.4rem;
        }

        .about .row {
          flex-direction: column;
          gap: 1.5rem;
        }

        .about .row .content-1 img {
          max-height: 300px;
        }

        .about .row .content-2 {
          text-align: center;
        }

        .menu .row .card {
          flex: 0 0 45%;
        }

        .contact .row {
          flex-wrap: wrap;
        }

        .contact .row .map {
          height: 38rem;
        }

        .contact .row form {
          padding-top: 0;
        }

        .navbar .search-form {
          width: 90%;
          right: 2rem;
        }
      }

      /* Small Laptop */
      @media (max-width: 1200px) {
        html {
          font-size: 68%;
        }

        .hero .content-1 {
          max-width: 70%;
        }

        .about .row .content-1 img {
          max-width: 350px;
        }
      }

      /* Laptop & Desktop */
      @media (min-width: 1024px) {
        html {
          font-size: 75%;
        }

        .hero .content-1 h1 {
          font-size: 4rem;
        }

        .navbar .navbar-nav {
          position: static;
          background: none;
          width: auto;
          height: auto;
          display: flex;
          align-items: center;
        }

        .navbar .navbar-nav a {
          color: #fff;
          margin: 0 1rem;
          font-size: 1.4rem;
          display: inline-block;
        }

        .navbar-extra #hamburger-menu {
          display: none;
        }

        .navbar .navbar-nav a::after {
          transform-origin: center;
        }

        .navbar .navbar-nav a:hover::after {
          transform: scaleX(1);
        }
      }

      /* --- Shopping Cart Sidebar --- */
      .cart-sidebar {
        position: fixed;
        top: 0;
        right: -400px;
        width: 350px;
        height: 100vh;
        background: #fff;
        color: var(--bg);
        box-shadow: -2px 0 8px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        display: flex;
        flex-direction: column;
        transition: right 0.4s cubic-bezier(0.77, 0, 0.18, 1);
      }

      .cart-sidebar.active {
        right: 0;
      }

      .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid #eee;
        background: var(--primary);
        color: #fff;
      }

      .close-cart {
        background: none;
        border: none;
        font-size: 2rem;
        color: #fff;
        cursor: pointer;
      }

      .cart-content {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
      }

      .empty-cart {
        text-align: center;
        color: #888;
        margin-top: 2rem;
      }

      .cart-footer {
        padding: 1.2rem 1.5rem;
        border-top: 1px solid #eee;
        background: #fafafa;
        text-align: center;
      }

      /* --- Responsive Shopping Cart Sidebar --- */

      /* Default (desktop) already set: width: 350px; */

      @media (max-width: 1024px) {
        .cart-sidebar {
          width: 300px;
          right: -320px;
        }
        .cart-sidebar.active {
          right: 0;
        }
      }

      @media (max-width: 768px) {
        .cart-sidebar {
          width: 90vw;
          max-width: 350px;
          right: -100vw;
        }
        .cart-sidebar.active {
          right: 0;
        }
      }

      @media (max-width: 480px) {
        .cart-sidebar {
          width: 100vw;
          max-width: 100vw;
          right: -100vw;
          border-radius: 0;
          padding: 0;
        }
        .cart-sidebar.active {
          right: 0;
        }
        .cart-header,
        .cart-footer {
          padding: 1rem;
        }
        .cart-content {
          padding: 1rem;
        }
      }

      /* ---------------- Product Modal Popup ---------------- */
      .product-modal {
        display: none;
        position: fixed;
        z-index: 20000;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
      }
      .product-modal.active {
        display: block;
      }
      .product-modal .modal-overlay {
        position: absolute;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        cursor: pointer;
      }
      .product-modal .modal-content {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        color: var(--bg);
        border-radius: 10px;
        max-width: 90vw;
        width: 400px;
        padding: 2rem 1.5rem 1.5rem 1.5rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
        z-index: 2;
        text-align: center;
      }
      .product-modal .modal-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: none;
        border: none;
        font-size: 2rem;
        color: #888;
        cursor: pointer;
      }
      .product-modal img {
        width: 70%;
        max-width: 220px;
        border-radius: 8px;
        margin-bottom: 1rem;
      }
      .product-modal h2 {
        margin: 0.5rem 0 0.5rem 0;
        font-size: 1.5rem;
        color: var(--primary);
      }
      .product-modal p {
        font-size: 1.1rem;
        margin-bottom: 1rem;
      }
      .product-modal .modal-price {
        font-size: 1.3rem;
        font-weight: bold;
        margin-bottom: 1.2rem;
        color: var(--primary);
      }

      /* Modal actions styling */
      .product-modal .modal-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
      }

      .product-modal .cart-btn {
        background: var(--primary);
        color: #fff;
        border: none;
        padding: 0 1.2rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 1.4rem;
        cursor: pointer;
        transition: background 0.2s;
      }

      .product-modal .cart-btn:hover {
        background: #8d6a43;
      }

      @media (max-width: 480px) {
        .product-modal .modal-content {
          width: 95vw;
          padding: 1.2rem 0.5rem 1.2rem 0.5rem;
        }
        .product-modal img {
          width: 90%;
          max-width: 95vw;
        }
      }

      </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <a href="#" class="navbar-logo">Secangkir<span>Kopi</span></a>
      <div class="navbar-nav">
        <a href="#home">Home</a>
        <a href="#about">Tentang</a>
        <a href="#menu">Menu</a>
        <a href="#product">Produk</a>
        <a href="#contact">Kontak</a>
      </div>
      <div class="navbar-extra">
        <a href="#" id="search-button"><i data-feather="search"></i></a>
        <a href="#" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
      </div>
      <!-- Search Form -->
      <div class="search-form">
        <input type="search" id="search-box" placeholder="Cari di sini..." />
        <label for="search-box"><i data-feather="search"></i></label>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
      <div class="content-1">
        <h1>Luangkan waktumu sebentar</h1>
        <h1 class="h1">untuk kopi yang nikmat</h1>
        <a href="#" id="cta">Beli sekarang</a>
      </div>
    </section>

    <!-- About Section -->
    <!-- About Section (Updated Text) -->
    <?php
include "config/database.php";

$data = mysqli_query($conn, "SELECT * FROM tentang_kami LIMIT 1");
$t = mysqli_fetch_assoc($data);
?>

<section id="about" class="about">
  <h2><?= htmlspecialchars($t['judul']); ?></h2>

  <div class="row">
    <div class="content-1">
        <img src="img/a_cup_of_coffee.jpg" alt="Tentang Kami">
    </div>

    <div class="content-2">
      <h3><?= htmlspecialchars($t['subjudul']); ?></h3>

      <p><?= nl2br(htmlspecialchars($t['paragraf1'])); ?></p>
      <p><?= nl2br(htmlspecialchars($t['paragraf2'])); ?></p>
      <p><?= nl2br(htmlspecialchars($t['paragraf3'])); ?></p>
    </div>
  </div>
</section>

    <!-- Menu Section -->
    <section id="menu" class="menu">
      <h2>Menu Kami</h2>
      <p>
        Silahkan pilih menu kopi favoritmu dari berbagai pilihan yang kami
        sediakan.
      </p>

      <!-- Added list -->

      <div class="row">
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
        <div class="card">
          <img src="img/menu_coffee.jpg" alt="menu_coffee" />
          <h3 class="card-title">Espresso</h3>
          <h3 class="card-price">IDR 15K</h3>
        </div>
      </div>
    </section>


    <!-- Product section start-->
    <section class="product" id="product">
      <h2>Produk <span>Kami</span></h2>
      <p>
        Berikut adalah beberapa produk kopi kemasan yang bisa Anda beli dan
        nikmati di rumah.
      </p>

      <?php
        include "config/database.php";
        $data = mysqli_query($conn, "SELECT * FROM produk");
      ?>

      <div class="row">
        <?php while($p = mysqli_fetch_assoc($data)): ?>
          <div class="card">
            <img src="img/products/<?= $p['foto']; ?>">
            <h3 class="product-name"><?= $p['namaproduk']; ?></h3>
            <p class="product-desc"><?= $p['deskripsi']; ?></p>

            <div class="container">
              <h3 class="product-price">IDR <?= number_format($p['hargaproduk']); ?></h3>

              <a href="#" class="product-icons" 
                 data-id="<?= $p['idproduk']; ?>"
                 data-name="<?= $p['namaproduk']; ?>"
                 data-price="<?= $p['hargaproduk']; ?>"
                 data-photo="<?= $p['foto']; ?>"
                 title="Add to Cart">
                <i data-feather="shopping-cart"></i>
              </a>
            </div>

          </div>
        <?php endwhile; ?>
      </div>
    </section>
    <!-- product section end -->


    <!-- Contact Section -->
    <section id="contact" class="contact">
      <h2>Kontak <span>Kami</span></h2>
      <p>
        Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan, saran,
        atau ingin memesan kopi spesial. Kami selalu siap membantu Anda!
      </p>
      <div class="row">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253292.4318959408!2d112.54752445572855!3d-7.275589546516015!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbf8381ac47f%3A0x3027a76e352be40!2sSurabaya%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1758859168946!5m2!1sid!2sid"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="map"></iframe>
        <form action="">
          <div class="input-group">
            <i data-feather="user"></i>
            <input type="text" placeholder="Nama" />
          </div>
          <div class="input-group">
            <i data-feather="mail"></i>
            <input type="text" placeholder="Email" />
          </div>
          <div class="input-group">
            <i data-feather="phone"></i>
            <input type="text" placeholder="Nomer" />
          </div>
          <button type="submit" class="btn">Kirim Pesan</button>
        </form>
      </div>
    </section>

    <!-- Footer -->
    <footer>
      <div class="icons">
        <a href="#"><i data-feather="instagram"></i></a>
        <a href="#"><i data-feather="facebook"></i></a>
        <a href="#"><i data-feather="twitter"></i></a>
      </div>
      <div class="links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#menu">Menu</a>
        <a href="#contact">Contact</a>
      </div>
      <div class="credit">
        <p>Created by <a href="">mullasadra</a>. | &copy; 2025.</p>
      </div>
    </footer>

    <!-- Shopping Cart Sidebar -->
    <div class="cart-sidebar" id="cart-sidebar">
      <div class="cart-header">
        <h3>Shopping Cart</h3>
        <button class="close-cart" id="close-cart">&times;</button>
      </div>
      <div class="cart-content" id="cart-content">
        <p class="empty-cart">Your cart is empty.</p>
        <!-- Cart items will go here -->
      </div>
      <div class="cart-footer">
        <button
          style="
            padding: 5px;
            background-color: var(--primary);
            border-radius: 5px;
            color: white;
            border: none;
          "
          onmouseover="this.style.backgroundColor='#8d6a43'"
          onmouseout="this.style.backgroundColor='var(--primary)';"
          id="checkout-btn">
          Checkout
        </button>
      </div>
    </div>

    <!-- Product Modal Popup -->
    <div class="product-modal" id="product-modal">
      <div class="modal-overlay" id="modal-overlay"></div>
      <div class="modal-content" id="modal-content">
        <button class="modal-close" id="modal-close">&times;</button>
        <img id="modal-img" src="" alt="Product Image" />
        <h2 id="modal-title"></h2>
        <p id="modal-desc"></p>
        <div class="modal-price" id="modal-price"></div>
        <div class="modal-actions">
          <button class="btn cart-btn" id="modal-cart" title="Add to Cart">
            <i data-feather="shopping-cart"></i>
          </button>
          <button
            style="
              padding: 5px;
              border-radius: 5px;
              background-color: var(--primary);
              color: white;
              border: none;
            "
            onmouseover="this.style.backgroundColor='#8d6a43'"
            onmouseout="this.style.backgroundColor='var(--primary)';"
            id="modal-buy">
            Buy Now
          </button>
        </div>
      </div>
    </div>


    <!-- feather-icons start -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
      feather.replace();
    </script>
    <!-- feather-icons end -->


    <!-- integrasi js start -->
    <script src="main.js"></script>
    <!-- integrasi js end -->

  </body>
</html>
