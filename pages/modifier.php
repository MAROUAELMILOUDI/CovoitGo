<?php
session_start();
require_once __DIR__ . '/../config/config.php';
if (($_SESSION['role'] ?? '') !== 'conducteur') {
    header('Location: connexion.php');
    exit;
}
$id = (int)$_SESSION['users_id'];
$trip_id = (int)($_GET['id'] ?? 0);

if (isset($_POST['modifier'])) {
    $dep = $conn->real_escape_string($_POST['departure_city']);
    $arr = $conn->real_escape_string($_POST['arrival_city']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $price = (float)$_POST['price'];
    $seats = (int)$_POST['available_seats'];

    $conn->query("UPDATE trips SET departure_city = '$dep', arrival_city = '$arr', date = '$date',
        time = '$time', price = $price, available_seats = $seats
        WHERE id = $trip_id AND driver_id = $id");
    header('Location: conducteur.php');
    exit;
}

$t = $conn->query("SELECT * FROM trips WHERE id = $trip_id AND driver_id = $id")->fetch_assoc();
if (!$t) {
    header('Location: conducteur.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier le trajet</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Trebuchet MS', sans-serif; background: #fff0f6; color: #4a1030; }
header { background: #4a1030; color: white; padding: 18px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; }
header a { background: white; color: #4a1030; text-decoration: none; padding: 10px 18px; border-radius: 25px; font-weight: bold; }
main { max-width: 850px; margin: auto; padding: 30px 20px; }
h2 { margin-bottom: 18px; }
.card { background: white; padding: 22px; border: 1px solid #f5b6d2; border-radius: 18px; box-shadow: 4px 4px 0 #e83e8c; margin-bottom: 25px; line-height: 1.8; }
form { display: grid; gap: 14px; }
label { display: grid; gap: 6px; font-weight: bold; }
input { width: 100%; padding: 12px; border: 1px solid #f5b6d2; border-radius: 10px; font: inherit; }
button, .btn { background: #e83e8c; color: white; border: none; padding: 11px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; }
.sec { background: white; color: #e83e8c; border: 1px solid #e83e8c; }
</style>
</head>
<body>

<header>
    <h1>🌸 CovoitGo</h1>
    <a href="connexion.php">Déconnexion</a>
</header>

<main>
    <div class="card">
        <h2>Modifier le trajet</h2>
        <form method="post">
            <label>Ville de départ <input type="text" name="departure_city" maxlength="10" value="<?= $t['departure_city'] ?>" required></label>
            <label>Ville d'arrivée <input type="text" name="arrival_city" maxlength="10" value="<?= $t['arrival_city'] ?>" required></label>
            <label>Date <input type="date" name="date" value="<?= $t['date'] ?>" required></label>
            <label>Heure <input type="time" name="time" value="<?= $t['time'] ?>" required></label>
            <label>Prix (DH) <input type="number" name="price" min="0" step="0.01" value="<?= $t['price'] ?>" required></label>
            <label>Places disponibles <input type="number" name="available_seats" min="0" max="8" value="<?= $t['available_seats'] ?>" required></label>
            <button type="submit" name="modifier">Enregistrer</button>
        </form>
    </div>
</main>
</body>
</html>