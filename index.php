<?php
require_once 'includes/db.php';
// Tady později bude session_start();
include 'includes/header.php';
?>

<header class="hero">
    <h1>Najdi ten nejlepší výkon</h1>
    <p>Profesionální nástroj pro porovnávání procesorů a správu PC sestav. Zaregistruj se a ukládej si svá porovnání.</p>
    <a href="porovnavac.php" class="cta-button">Začít porovnávat <i class="fas fa-arrow-right"></i></a>
</header>

<div class="container">
    <div class="features">
        <div class="card">
            <div class="icon-box"><i class="fas fa-microchip"></i></div>
            <h3>Databáze CPU</h3>
            <p>Detailní specifikace nejnovějších procesorů Intel a AMD. Frekvence, jádra, cache a benchmarky na jednom místě.</p>
        </div>

        <div class="card">
            <div class="icon-box"><i class="fas fa-balance-scale"></i></div>
            <h3>Porovnání</h3>
            <p>Vyber si dva a více komponentů a porovnej jejich výkon bok po boku v přehledných tabulkách.</p>
        </div>

        <div class="card">
            <div class="icon-box"><i class="fas fa-save"></i></div>
            <h3>Ukládání sestav</h3>
            <p>Přihlášení uživatelé si mohou ukládat svá oblíbená porovnání a vracet se k nim později.</p>
        </div>

        <div class="card">
            <div class="icon-box"><i class="fas fa-chart-line"></i></div>
            <h3>Žebříčky výkonu</h3>
            <p>Sleduj, jak si vedou procesory v testech. Najdi snadno vítěze v poměru cena/výkon díky přehledným statistikám.</p>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>