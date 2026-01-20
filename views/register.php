<?php
$error = '';
$success = '';

// Behandel het registratieformulier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Alle velden zijn verplicht';
    } elseif ($password !== $confirm_password) {
        $error = 'Wachtwoorden komen niet overeen';
    } elseif (strlen($password) < 6) {
        $error = 'Wachtwoord moet minimaal 6 karakters lang zijn';
    } elseif (User::emailExists($email)) {
        $error = 'Dit e-mailadres is al in gebruik';
    } else {
        $user = new User($name, $email, $password);
        if ($user->save()) {
            $success = 'Account succesvol aangemaakt! Je kunt nu inloggen.';
        } else {
            $error = 'Er is een fout opgetreden bij het aanmaken van je account.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren - Waar is dat feestje?</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎉 Waar is dat feestje?</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=login">Inloggen</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="card" style="max-width: 400px; margin: 50px auto;">
            <h2 class="text-center">Registreren</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <div class="text-center">
                    <a href="index.php?page=login" class="btn">Inloggen</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Naam</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">E-mailadres</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">Wachtwoord</label>
                        <input type="password" id="password" name="password" required minlength="6">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Bevestig wachtwoord</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-success" style="width: 100%;">Registreren</button>
                </form>

                <div class="text-center mt-20">
                    <p>Al een account? <a href="index.php?page=login">Log hier in</a></p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
