<?php
session_start();
require __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = $pdo->prepare(
        'SELECT id, Username, Password, RightsID FROM users WHERE Username = :username'
    );
    $query->execute(['username' => $username]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user['Password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['Username'];
        $_SESSION['rights_id'] = $user['RightsID'];
        header('Location: index.php');
        exit;
    }

    $message = 'Uporabniško ime ali geslo ni pravilno.';
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navigacija">
            <a href="index.php">O zvezdah</a> |
            <a href="podstran1.php">Kontakt</a> |
            <a href="podstran2.html">Prijava</a>
        </nav>
    </header>

    <main>
        <h1 class="GlavniN">Prijava</h1>
        <div class="login-form">
            <?php if ($message !== ''): ?>
                <p class="form-message" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form action="login.php" method="post">
                <label for="username">Uporabniško ime</label>
                <input type="text" id="username" name="username" autocomplete="username" required>

                <label for="password">Geslo</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>

                <button type="submit">Prijava</button>
            </form>
            <p class="form-link">Še nimaš računa? <a href="register.php">Registriraj se</a>.</p>
        </div>
    </main>

   
</body>
</html>
