<?php
session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['users_id'])) {
    header('Location: connexion.php');
    exit;
}
$user_id = (int)$_SESSION['users_id'];
$trip_id = (int)($_GET['id'] ?? 0);
$trip = $conn->query("SELECT * FROM trips WHERE id = $trip_id")->fetch_assoc();
if (!$trip) {
    header('Location: passager.php');
    exit;
}
$message = '';

if (isset($_POST['reserver'])) {
    $seats = (int)$_POST['places'];
    if ($seats >= 1 && $seats <= $trip['available_seats']) {
        $conn->query("INSERT INTO reservations(user_id, trip_id, seats) VALUES ($user_id, $trip_id, $seats)");
        header('Location: reservations.php');
        exit;
    }
    $message = "Nombre de places non disponible";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réserver - CovoitGo</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Trebuchet MS', sans-serif; background: #fff0f6; color: #4a1030; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
.card { background: white; width: 100%; max-width: 380px; padding: 30px; border: 1px solid #f5b6d2; border-radius: 18px; box-shadow: 4px 4px 0 #e83e8c; }
h1, p { text-align: center; }
h1 { margin-bottom: 20px; }
.trajet { line-height: 1.8; margin-bottom: 20px; text-align: center; }
form { display: grid; gap: 15px; }
label { display: grid; gap: 7px; font-weight: bold; }
input { width: 100%; padding: 13px; border: 1px solid #f5b6d2; border-radius: 10px; font: inherit; }
button { background: #e83e8c; color: white; border: none; padding: 12px; border-radius: 25px; font-weight: bold; cursor: pointer; }
.retour { margin-top: 18px; }
a { color: #e83e8c; }
</style>
</head>
<body>

<div class="card">
    <h1>🌸 Réservation</h1>

    <div class="trajet">
        <h3><?= $trip['departure_city'] ?> → <?= $trip['arrival_city'] ?></h3>
        <p>📅 <?= $trip['date'] ?> | 🕒 <?= $trip['time'] ?></p>
        <p>💰 <?= $trip['price'] ?> DH par place | 💺 <?= $trip['available_seats'] ?> places</p>
    </div>

    <p><?= $message ?></p>

    <form method="post">
        <label>Nombre de places
            <input type="number" name="places" min="1" max="<?= $trip['available_seats'] ?>" value="1" required>
        </label>
        <button type="submit" name="reserver">Confirmer la réservation</button>
    </form>

    <p class="retour"><a href="passager.php">Retour aux trajets</a></p>
</div>

</body>
</html>