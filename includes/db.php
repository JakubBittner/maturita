<?php
// Nastavení údajů pro připojení k databázi (XAMPP default)
$servername = "localhost"; // Server, kde běží databáze
$username = "root";        // Výchozí uživatel v XAMPP
$password = "";            // Výchozí heslo v XAMPP je prázdné
$dbname = "pc_app";        // Název naší databáze, kterou jsme vytvořili

try {
    // Vytvoření připojení pomocí PDO (PHP Data Objects)
    // PDO je bezpečnější a modernější než staré mysqli
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Nastavení chybového režimu
    // Pokud nastane chyba (např. špatné heslo), vyhodí se výjimka
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Nastavení výchozího formátu dat na asociativní pole (klíč => hodnota)
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Pokud bys chtěl testovat připojení, odkomentuj řádek níže:
    // echo "Připojení k databázi bylo úspěšné!"; 
    
} catch(PDOException $e) {
    // Pokud se připojení nepovede, vypíše se chyba
    die("Chyba připojení k databázi: " . $e->getMessage());
}
?>