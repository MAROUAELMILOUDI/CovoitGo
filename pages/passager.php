<?php
session_start();
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['users_id'])) {
    header('Location: connexion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accueil - CovoitGo</title>
<style>

* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Trebuchet MS', sans-serif; background: #fff0f6; color: #4a1030; }
header { background: #4a1030; color: white; padding: 18px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; }
nav { display: flex; flex-wrap: wrap; gap: 8px; }
nav a, .btn { background: white; color: #4a1030; text-decoration: none; padding: 10px 18px; border-radius: 25px; font-weight: bold; }
.btn { background: #e83e8c; color: white; display: inline-block; margin-top: 12px; }
main { max-width: 850px; margin: auto; padding: 30px 20px; }
h2 { margin-bottom: 18px; }
.card { background: white; padding: 22px; border: 1px solid #f5b6d2; border-radius: 18px; box-shadow: 4px 4px 0 #e83e8c; margin-bottom: 22px; line-height: 1.7; }
</style>
</head>
<body>

<header>
    <h1>🌸 CovoitGo</h1>
    <nav>
        <a href="reservations.php">Mes réservations</a>
        <a href="connexion.php">Déconnexion</a>
    </nav>
</header>

<main>
    <?php
    $id = $_SESSION['users_id'];
    $name = $conn->query("SELECT name FROM users WHERE id = $id")->fetch_column();
    echo "<div class='card'>
            <h2>Bienvenue, $name 👋</h2>
            <p>Vous êtes connectée en tant que passagère</p>
        </div>";
    ?>

    <h2>🚗 Trajets disponibles</h2>
    <?php
    $trips = $conn->query("SELECT * FROM trips WHERE available_seats > 0 AND date >= CURDATE()");

    foreach ($trips as $t) {
        echo "<div class='card'>
            <h3>{$t['departure_city']} → {$t['arrival_city']}</h3>
            <p>📅 {$t['date']} | 🕒 {$t['time']}</p>
            <p>💰 {$t['price']} DH | 💺 {$t['available_seats']} places left</p>
            <a class='btn' href='reserver.php?id={$t['id']}'>Réserver</a>
        </div>";
    }
    ?>
</main>

</body>
</html>