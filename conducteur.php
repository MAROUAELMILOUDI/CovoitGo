<?php
session_start();
require_once 'config.php';
if (($_SESSION['role'] ?? '') !== 'conducteur') {
    header('Location: page.php');
    exit;
}
if(isset($_POST['publier'])){
    $driver_id = $_SESSION['users_id'];
    $dep_city = $_POST['departure_city'];
    $arr_city = $_POST['arrival_city'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $price = $_POST['price'];
    $seats = $_POST['available_seats'];
    $trip = $conn->query("INSERT INTO trips(departure_city, arrival_city, date, time, price, available_seats, driver_id) VALUES ('$dep_city', '$arr_city', '$date', '$time', '$price', '$seats', '$driver_id')");
    header('Location: conducteur.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace conducteur - CovoitGo</title>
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
button { background: #e83e8c; color: white; border: none; padding: 11px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; }
.sec { background: white; color: #e83e8c; border: 1px solid #e83e8c; }
</style>
</head>
<body>

<header>
    <h1>🌸 CovoitGo</h1>
    <a href="index.php">Déconnexion</a>
</header>

<main>
    <div class="card">
        <h2>Publier un trajet</h2>
        <form method="post">
            <label>Ville de départ <input type="text" name="departure_city" required></label>
            <label>Ville d'arrivée <input type="text" name="arrival_city" required></label>
            <label>Date <input type="date" name="date" required></label>
            <label>Heure <input type="time" name="time" required></label>
            <label>Prix (DH) <input type="number" name="price" min="0" required></label>
            <label>Places disponibles <input type="number" name="available_seats" min="1" max="8" required></label>
            <button type="submit" name="publier">Publier</button>
        </form>
    </div>

    <h2>🚗 Mes trajets</h2>
    <?php
    session_start();
    require_once 'config.php';
    $id = (int)$_SESSION['users_id'];
    $trips = $conn->query("SELECT * FROM trips WHERE driver_id = $id");
    foreach ($trips as $t) {
        echo "<div class='card'>
            <h3>{$t['departure_city']} → {$t['arrival_city']}</h3>
            <p>📅 {$t['date']} | 🕒 {$t['time']}</p>
            <p>💰 {$t['price']} DH | 💺 {$t['available_seats']} places left</p>
        </div>";
    }
    ?>

    <h2>📩 Réservations reçues</h2>
    <div class="card">
        <h3>Sara</h3>
        <p>Casa → Rabat | 1 place</p>
        <button type="button">Confirmer</button>
        <button type="button" class="sec">Refuser</button>
    </div>
</main>

</body>
</html>
