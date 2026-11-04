
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deeltallen berekenen</title>

</head>
<body>
    <h2>Deeltallen berekenen</h2></p>

   <form method="post"> Je tafelgetal
    <input type="number" name="getal1"><br>

    Je begingetal
    <input type="number" name="getal2">

    <button type="submit">Controleer</button>
</form>
</body>
</html>
<?php
if (isset($_POST['getal1'], $_POST['getal2'])) {
    $getal1 = (float) $_POST['getal1'];
    $getal2 = (float) $_POST['getal2'];

    if ($getal2 == 0) {
        echo 'Vul een getal in dat niet nul is.';
    } else {
        $uitkomst = $getal1 / $getal2;
        echo 'Dit is je uitkomst: ' . $uitkomst;
    }
}
?>
