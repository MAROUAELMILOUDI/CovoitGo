<?php
session_start();
require_once __DIR__ . '/../config/config.php';
if (($_SESSION['role'] ?? '') !== 'conducteur') {
    header('Location: connexion.php');
    exit;
}
$id = (int)$_SESSION['users_id'];

if (isset($_POST['publier'])) {
    $dep = $conn->real_escape_string($_POST['departure_city']);
    $arr = $conn->real_escape_string($_POST['arrival_city']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $price = (float)$_POST['price'];
    $seats = (int)$_POST['available_seats'];

    $conn->query("INSERT INTO trips(departure_city, arrival_city, date, time, price, available_seats, driver_id)
        VALUES ('$dep', '$arr', '$date', '$time', $price, $seats, $id)");
    header('Location: conducteur.php');
    exit;
}

if (isset($_POST['supprimer'])) {
    $trip_id = (int)$_POST['trip_id'];
    $trip = $conn->query("SELECT id FROM trips WHERE id = $trip_id AND driver_id = $id")->fetch_assoc();
    if ($trip) {
        $conn->query("DELETE FROM reviews WHERE reservation_id IN (SELECT id FROM reservations WHERE trip_id = $trip_id)");
        $conn->query("DELETE FROM reservations WHERE trip_id = $trip_id");
        $conn->query("DELETE FROM trips WHERE id = $trip_id");
    }
    header('Location: conducteur.php');
    exit;
}

if (isset($_POST['confirmer']) || isset($_POST['annuler'])) {
    $res_id = (int)$_POST['res_id'];
    $r = $conn->query("SELECT r.trip_id, r.seats, r.status, t.available_seats
        FROM reservations r
        INNER JOIN trips t ON t.id = r.trip_id
        WHERE r.id = $res_id AND t.driver_id = $id")->fetch_assoc();

    if ($r) {
        $trip_id = $r['trip_id'];
        $seats = $r['seats'];

        if (isset($_POST['confirmer']) && $r['status'] === 'en_attente' && $seats <= $r['available_seats']) {
            $conn->query("UPDATE reservations SET status = 'confirmée' WHERE id = $res_id");
            $conn->query("UPDATE trips SET available_seats = available_seats - $seats WHERE id = $trip_id");
        }

        if (isset($_POST['annuler']) && ($r['status'] === 'en_attente' || $r['status'] === 'confirmée')) {
            if ($r['status'] === 'confirmée') {
                $conn->query("UPDATE trips SET available_seats = available_seats + $seats WHERE id = $trip_id");
            }
            $conn->query("UPDATE reservations SET status = 'annulée' WHERE id = $res_id");
        }
    }
    header('Location: conducteur.php');
    exit;
}

$trips = $conn->query("SELECT * FROM trips WHERE driver_id = $id");
$reservations = $conn->query("SELECT r.id, u.name, u.phone, r.seats, r.status, t.departure_city, t.arrival_city
    FROM reservations r
    INNER JOIN trips t ON t.id = r.trip_id
    INNER JOIN users u ON u.id = r.user_id
    WHERE t.driver_id = $id");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace conducteur</title>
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
        <h2>Publier un trajet</h2>
        <form method="post">
            <label>Ville de départ <input type="text" name="departure_city" maxlength="10" required></label>
            <label>Ville d'arrivée <input type="text" name="arrival_city" maxlength="10" required></label>
            <label>Date <input type="date" name="date" required></label>
            <label>Heure <input type="time" name="time" required></label>
            <label>Prix (DH) <input type="number" name="price" min="0" required></label>
            <label>Places disponibles <input type="number" name="available_seats" min="1" max="8" required></label>
            <button type="submit" name="publier">Publier</button>
        </form>
    </div>

    <h2>🚗 Mes trajets</h2>
    <?php foreach ($trips as $t) { ?>
        <div class="card">
            <h3><?= $t['departure_city'] ?> → <?= $t['arrival_city'] ?></h3>
            <p>📅 <?= $t['date'] ?> | 🕒 <?= $t['time'] ?></p>
            <p>💰 <?= $t['price'] ?> DH | 💺 <?= $t['available_seats'] ?> places</p>
            <form method="post">
                <input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
                <a class="btn" href="modifier.php?id=<?= $t['id'] ?>">Modifier</a>
                <button name="supprimer">Supprimer</button>
            </form>
        </div>
    <?php } ?>

    <h2>📩 Réservations de mes trajets</h2>
    <?php foreach ($reservations as $r) { ?>
        <div class="card">
            <h3><?= $r['name'] ?></h3>
            <p>📞 <?= $r['phone'] ?></p>
            <p><?= $r['departure_city'] ?> → <?= $r['arrival_city'] ?></p>
            <p>💺 <?= $r['seats'] ?> | Statut : <?= $r['status'] ?></p>
            <form method="post">
                <input type="hidden" name="res_id" value="<?= $r['id'] ?>">
                <?php if ($r['status'] === 'en_attente') { ?>
                    <button name="confirmer">Confirmer</button>
                <?php } ?>
                <?php if ($r['status'] === 'en_attente' || $r['status'] === 'confirmée') { ?>
                    <button class="sec" name="annuler">Annuler</button>
                <?php } ?>
            </form>
        </div>
    <?php } ?>
</main>
</body>
</html>