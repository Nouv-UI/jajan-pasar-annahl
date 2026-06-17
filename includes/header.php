<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Jajan Pasar An-NaHL</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

</head>

<body>

<header class="main-header">

<div class="container">

<nav class="navbar navbar-expand-lg annahl-navbar">

<a class="navbar-brand d-flex align-items-center gap-3" href="index.php">

<img
src="assets/img/gambar_logomark.png"
alt="An-NaHL"
class="logo-annahl">

<span class="brand-text">
An-NaHL
</span>

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarMain">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbarMain">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="index.php">Beranda</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Produk</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Tentang</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Kontak</a>
</li>

<li class="nav-item ms-lg-3">

<a href="#"
class="btn btn-outline-annahl">

Masuk

</a>

</li>

</ul>

</div>

</nav>

</div>

</header>