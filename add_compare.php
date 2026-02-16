<?php
session_start();

// Pokud není ID, pryč
if (!isset($_GET['id'])) {
    header("Location: procesory.php");
    exit;
}

$id = intval($_GET['id']);

// Inicializace pole v session
if (!isset($_SESSION['compare_ids'])) {
    $_SESSION['compare_ids'] = [];
}

// Přidání ID (pokud tam ještě není)
if (!in_array($id, $_SESSION['compare_ids'])) {
    // Pokud už jsou vybrané 2, ten první vyhodíme (FIFO)
    if (count($_SESSION['compare_ids']) >= 2) {
        array_shift($_SESSION['compare_ids']);
    }
    $_SESSION['compare_ids'][] = $id;
}

// Okamžitý návrat
header("Location: procesory.php");
exit;
?>