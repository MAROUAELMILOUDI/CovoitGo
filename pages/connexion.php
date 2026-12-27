<?php
session_start();
require_once __DIR__ . '/../config/config.php';
$message = '';

if (isset($_POST['connect'])) {
    $email = $_POST['email'];
    $pw = $_POST['password'];

    // ? hiya blassa dyal email (katmna3 injection SQL)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);   // "s" = string
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    // kan9arno mot de passe m3a l hash li f la base
    if ($user && password_verify($pw, $user['password'])) {
        $_SESSION['users_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'conducteur') {
            header('Location: conducteur.php');
        } else {
            header('Location: passager.php');
        }
        exit;
    }
    $message = "Email ou mot de passe incorrect";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - CovoitGo</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Trebuchet MS', sans-serif; background: #fff0f6; color: #4a1030; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
.card { background: white; width: 100%; max-width: 380px; padding: 30px; border: 1px solid #f5b6d2; border-radius: 18px; box-shadow: 4px 4px 0 #e83e8c; }
h1, p { text-align: center; }
h1 { margin-bottom: 20px; }
form { display: grid; gap: 15px; }
label { display: grid; gap: 7px; font-weight: bold; }
input { padding: 13px; border: 1px solid #f5b6d2; border-radius: 10px; font: inherit; }
input:focus { outline: 2px solid #e83e8c; }
button { background: #e83e8c; color: white; border: none; padding: 12px; border-radius: 25px; font-weight: bold; cursor: pointer; }
button:hover { opacity: .85; }
p { margin-top: 18px; }
a { color: #e83e8c; }
</style>
</head>
<body>

<div class="card">
    <h1>🌸 Connexion</h1>

    <p><?= $message ?></p>

    <form method="post">
        <label>Email
            <input type="email" name="email" placeholder="exemple@mail.com" required>
        </label>

        <label>Mot de passe
            <input type="password" name="password" placeholder="Votre mot de passe" required>
        </label>

        <button type="submit" name="connect">Se connecter</button>
    </form>

    <p>Pas de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

</body>
</html>