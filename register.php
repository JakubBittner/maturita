<?php
session_start();
require_once 'includes/db.php'; // Načtení databáze

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validace
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Vyplňte prosím všechna pole.";
    } elseif ($password !== $password_confirm) {
        $error = "Hesla se neshodují.";
    } elseif (strlen($password) < 6) {
        $error = "Heslo musí mít alespoň 6 znaků.";
    } else {
        // Kontrola, zda email už neexistuje
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Tento email je již registrován.";
        } else {
            // --- ZDE JE SOLENÝ HASH ---
            // password_hash automaticky vytvoří bezpečnou sůl a spojí ji s hashem
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Vložení do DB
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Registrace úspěšná! Nyní se můžete přihlásit.";
            } else {
                $error = "Něco se pokazilo, zkuste to prosím znovu.";
            }
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-form">
        <h2>Vytvořit účet</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Uživatelské jméno</label>
                <input type="text" name="username" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Heslo</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Potvrzení hesla</label>
                <input type="password" name="password_confirm" required>
            </div>
            
            <button type="submit" class="cta-button" style="width: 100%; border: none; cursor: pointer;">Registrovat se</button>
        </form>

        <div class="auth-footer">
            Už máš účet? <a href="login.php">Přihlásit se</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>