<?php
session_start();
require_once __DIR__ . '/../config/config.php';
$message = '';

if (isset($_POST['inscrire'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['telephone']);
    $pw = $_POST['password'];
    $role = $_POST['role'];

    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $tel === ''
        || strlen($pw) < 8 || !in_array($role, ['conducteur', 'passager'])) {
        $message = "Données invalides";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->fetch_assoc()) {
            $message = "Cet email existe déjà";
        } else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users(name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nom, $email, $tel, $hash, $role);
            $stmt->execute();
            header('Location: connexion.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - CovoitGo</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Trebuchet MS', sans-serif; background: #fff0f6; color: #4a1030; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
.card { background: white; width: 100%; max-width: 380px; padding: 30px; border: 1px solid #f5b6d2; border-radius: 18px; box-shadow: 4px 4px 0 #e83e8c; }
h1, p { text-align: center; }
h1 { margin-bottom: 20px; }
form { display: grid; gap: 15px; }
label { display: grid; gap: 7px; font-weight: bold; }
input, select { width: 100%; padding: 13px; border: 1px solid #f5b6d2; border-radius: 10px; font: inherit; background: white; }
input:focus, select:focus { outline: 2px solid #e83e8c; }
button { background: #e83e8c; color: white; border: none; padding: 12px; border-radius: 25px; font-weight: bold; cursor: pointer; }
button:hover { opacity: .85; }
p { margin-top: 18px; }
a { color: #e83e8c; }
</style>
</head>
<body>

<div class="card">
    <h1>🌸 Inscription</h1>
    <p><?= $message ?></p>
    <form method="POST">
        <label>Nom complet
            <input type="text" name="nom" required>
        </label>

        <label>Email
            <input type="email" name="email" placeholder="exemple@mail.com" required>
        </label>

        <label>Téléphone
            <input type="tel" name="telephone" placeholder="06XXXXXXXX" required>
        </label>

        <label>Mot de passe
            <input type="password" name="password" minlength="8" required>
        </label>

        <label>Rôle
            <select name="role" required>
                <option value="">Choisir un rôle</option>
                <option value="conducteur">Conducteur</option>
                <option value="passager">Passager</option>
            </select>
        </label>

        <button type="submit" name="inscrire">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</div>

</body>
</html>