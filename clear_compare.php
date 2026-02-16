<?php
session_start();
// Smazání výběru
unset($_SESSION['compare_ids']);
header("Location: procesory.php");
exit;
?>