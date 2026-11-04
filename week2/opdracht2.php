<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leeftijd = $_POST['leeftijd'];
    $prijs = 12;
 
    if ($leeftijd <= 3) {
        echo 'Het is gratis';
    } elseif ($leeftijd >= 3 && $leeftijd <= 16) {
        echo $prijs / 2;
    } elseif ($leeftijd >= 65) {
        echo $prijs / 4 * 3;
    } else {
        echo $prijs;
    }
}
?>
 
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arrays en foreach</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <form method="post">
    <input type="number" name="leeftijd" required>
    <button type="submit">verstuur</button>
    </form>
</body>
</html>
 
 
