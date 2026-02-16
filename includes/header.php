<?php
// Session musíme nastartovat VŽDY na začátku každé stránky,
// ale jen pokud ještě nebyla nastartována
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Wise</title>
    <link rel="icon" type="image/svg" href="images/favicon.svg">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">PC<span>Wise</span></a>
    
    <ul class="nav-links">
        <li><a href="index.php">Domů</a></li>
        <li><a href="procesory.php">Procesory</a></li>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="#" style="color: #ff6b6b;">Administrace</a></li>
        <?php endif; ?>
    </ul>

    <div class="auth-buttons">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span style="margin-right: 15px; color: var(--text-color);">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a href="logout.php" class="btn-auth" style="border: 1px solid var(--text-muted); color: var(--text-muted);">Odhlásit</a>
        <?php else: ?>
            <a href="login.php" class="btn-auth btn-login">Přihlásit</a>
            <a href="register.php" class="btn-auth btn-register">Registrovat</a>
        <?php endif; ?>
    </div>
</nav>