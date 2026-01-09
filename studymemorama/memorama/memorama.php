<?php
session_start();
include("../config/database.php");

$result = $conn->query("SELECT * FROM conceptos");
$cartas = [];

while ($row = $result->fetch_assoc()) {
    $cartas[] = $row['palabra'];
    $cartas[] = $row['concepto'];
}

shuffle($cartas);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script>
let first = null;

function flip(card) {
    if (!first) {
        first = card;
        card.classList.add("open");
    } else {
        card.classList.add("open");
        if (first.dataset.value !== card.dataset.value) {
            setTimeout(() => {
                first.classList.remove("open");
                card.classList.remove("open");
                first = null;
            }, 800);
        } else {
            first = null;
        }
    }
}
</script>
</head>

<body>
<h2>Memorama de Conceptos</h2>
<div class="grid">
<?php foreach ($cartas as $c): ?>
    <div class="card" data-value="<?= md5($c) ?>" onclick="flip(this)">
        <span><?= $c ?></span>
    </div>
<?php endforeach; ?>
</div>
</body>
</html>

