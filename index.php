<?php
date_default_timezone_set("Asia/Manila");
$updatedDateTime = date("h:i A | F d, Y");

$internationalFlights = [
    ["PR 182", "Philippine Airlines", "MNL", "NRT", "Asia/Manila", "Asia/Tokyo", "2026-03-11 07:00", 260, "pal.jpg"],
    ["SQ 915", "Singapore Airlines", "MNL", "SIN", "Asia/Manila", "Asia/Singapore", "2026-03-11 10:00", 210, "singapore.webp"],
    ["JL 078", "Japan Airlines", "MNL", "HND", "Asia/Manila", "Asia/Tokyo", "2026-03-11 13:00", 270, "japan.jpg"],
    ["CX 902", "Cathay Pacific", "MNL", "HKG", "Asia/Manila", "Asia/Hong_Kong", "2026-03-11 16:00", 150, "cathay.webp"],
    ["EK 337", "Emirates", "MNL", "DXB", "Asia/Manila", "Asia/Dubai", "2026-03-11 23:00", 540, "emirates.jpg"]
];

$domesticFlights = [
    ["PR 101", "Philippine Airlines", "MNL", "CEB", "Asia/Manila", "2026-02-10 08:00", 75, "pal.jpg"],
    ["5J 234", "Cebu Pacific", "MNL", "DVO", "Asia/Manila", "2026-01-10 09:30", 120, "cebu.jpg"],
    ["Z2 889", "AirAsia", "MNL", "ILO", "Asia/Manila", "2026-03-10 11:00", 60, "airasia.webp"],
    ["PR 402", "Philippine Airlines", "CEB", "PPS", "Asia/Manila", "2026-03-10 13:00", 90, "pal.jpg"],
    ["5J 510", "Cebu Pacific", "MNL", "TAC", "Asia/Manila", "2026-03-10 15:30", 70, "cebu.jpg"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Flight Schedule Board</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>FLIGHT SCHEDULE BOARD</h1>
    <span><?php echo $updatedDateTime; ?></span>
</header>

<main>

<section>
<h2>International Flights</h2>
<div class="grid">
<?php foreach ($internationalFlights as $f):

    $dep = new DateTime($f[6], new DateTimeZone($f[4]));
    $arr = clone $dep;
    $arr->setTimezone(new DateTimeZone($f[5]));
    $arr->modify("+{$f[7]} minutes");
    $duration = $dep->diff($arr);
?>
<div class="card">
    <img src="images/<?php echo $f[8]; ?>" alt="<?php echo $f[1]; ?>">

    <h3><?php echo $f[1]; ?></h3>
    <p class="flight"><?php echo $f[0]; ?></p>
    <p><?php echo $f[2]; ?> → <?php echo $f[3]; ?></p>
    <p>Departure: <?php echo $dep->format("M d, Y h:i A"); ?> (<?php echo $f[4]; ?>)</p>
    <p>Arrival: <?php echo $arr->format("M d, Y h:i A"); ?> (<?php echo $f[5]; ?>)</p>
    <p>Duration: <?php echo $duration->h . "h " . $duration->i . "m"; ?></p>
    <span class="badge boarding">Boarding</span>
</div>
<?php endforeach; ?>
</div>
</section>

<section>
<h2>Domestic Flights (Philippines)</h2>
<div class="grid">
<?php foreach ($domesticFlights as $f):

    $dep = new DateTime($f[5], new DateTimeZone($f[4]));
    $arr = clone $dep;
    $arr->modify("+{$f[6]} minutes");
    $duration = $dep->diff($arr);
?>
<div class="card">
    <img src="images/<?php echo $f[7]; ?>" alt="<?php echo $f[1]; ?>">

    <h3><?php echo $f[1]; ?></h3>
    <p class="flight"><?php echo $f[0]; ?></p>
    <p><?php echo $f[2]; ?> → <?php echo $f[3]; ?></p>
    <p>Departure: <?php echo $dep->format("M d, Y h:i A"); ?></p>
    <p>Arrival: <?php echo $arr->format("h:i A"); ?></p>
    <p>Duration: <?php echo $duration->h . "h " . $duration->i . "m"; ?></p>
    <span class="badge ontime">On Time</span>
</div>
<?php endforeach; ?>
</div>
</section>

</main>

<footer>
<?php
date_default_timezone_set("Asia/Manila");
$timePH = date("h:i A");

date_default_timezone_set("America/New_York");
$timeUS = date("h:i A");

date_default_timezone_set("Europe/London");
$timeUK = date("h:i A");
?>
<p>
Philippines: <?php echo $timePH; ?> |
USA: <?php echo $timeUS; ?> |
UK: <?php echo $timeUK; ?>
</p>

<p class="creator">Created by: Paul Christian Pineda</p>
</footer>

</body>
</html>

