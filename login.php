<?php
session_start();
require_once 'includes/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Vyplňte prosím email a heslo.";
    } else {
        // Najdeme uživatele podle emailu
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // --- OVĚŘENÍ SOLENÉHO HASHU ---
        // password_verify vezme zadané heslo, vytáhne sůl z hashe v DB a porovná je
        if ($user && password_verify($password, $user['password'])) {
            // Heslo je správné -> přihlásíme uživatele
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // 'admin' nebo 'user'

            header("Location: index.php"); // Přesměrování na domovskou stránku
            exit;
        } else {
            $error = "Nesprávný email nebo heslo.";
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-form">
        <h2>Přihlášení</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Heslo</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="cta-button" style="width: 100%; border: none; cursor: pointer;">Přihlásit se</button>
        </form>

        <div class="auth-footer">
            Ještě nemáš účet? <a href="register.php">Zaregistrovat se</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>