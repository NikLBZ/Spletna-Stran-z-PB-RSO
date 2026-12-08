<?php
$message = '';
$registered = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || strlen($username) > 50) {
        $message = 'Uporabniško ime mora vsebovati od 1 do 50 znakov.';
    } elseif ($password === '') {
        $message = 'Geslo je obvezno.';
    } elseif ($password !== $confirmPassword) {
        $message = 'Gesli se ne ujemata.';
    } else {
        require __DIR__ . '/db.php';

        $query = $pdo->prepare('SELECT id FROM users WHERE Username = :username');
        $query->execute(['username' => $username]);

        if ($query->fetch()) {
            $message = 'To uporabniško ime je že zasedeno.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $query = $pdo->prepare(
                'INSERT INTO users (Username, Password) VALUES (:username, :password)'
            );
            $query->execute([
                'username' => $username,
                'password' => $passwordHash,
            ]);
            $registered = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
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
        <h1 class="GlavniN">Registracija</h1>
        <div class="login-form">
            <?php if ($registered): ?>
                <p class="form-message" role="status">
                    Registracija je uspela. Zdaj se lahko <a href="podstran2.html">prijaviš</a>.
                </p>
            <?php else: ?>
                <?php if ($message !== ''): ?>
                    <p class="form-message" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <form action="register.php" method="post">
                    <label for="username">Uporabniško ime</label>
                    <input type="text" id="username" name="username" maxlength="50" autocomplete="username" required>

                    <label for="password">Geslo</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" required>

                    <label for="confirm_password">Ponovi geslo</label>
                    <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>

                    <button type="submit">Ustvari račun</button>
                </form>
                <p class="form-link">Že imaš račun? <a href="podstran2.html">Prijavi se</a>.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="noga">
        <p>Nik Božič 2026 - Zvezde</p>
    </footer>
</body>
</html>
