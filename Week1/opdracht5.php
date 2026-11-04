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
    <input type="number" name="getal2"><br>

    Je keergetal
    <input type="number" name="getal3">

    <button type="submit">Controleer</button>
</form>
</body>
</html>
<?php
if (isset($_POST['getal1'], $_POST['getal2'], $_POST['getal3'])) {
    $getal1 = (float) $_POST['getal1'];
    $getal2 = (float) $_POST['getal2'];
    $getal3 = (float) $_POST['getal3'];
    if ($getal2 == 0) {
        echo 'Vul een getal in dat niet nul is.';
      } 
    else {
        $uitkomst1 = $getal2 + $getal3;
        $uitkomst = $getal1 * $uitkomst1;
        echo 'Dit is je uitkomst: ' . $uitkomst;
    }
}