<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>Deeltallen berekenen</title>
</head>
<body>
    <h2>Deeltallen berekenen</h2>

    <form method="post"> 
        <label>Je tafelgetal:</label><br>
        <input type="number" name="getal1" value="
        <?php echo ($_POST['getal1']) ? ($_POST['getal1']) : ''; ?><br>

        <label>Je begingetal:</label><br>
        <input type="number" name="getal2" value="
        <?php echo ($_POST['getal2']) ? ($_POST['getal2']) : ''; ?>
        <br>

        <label>Je keergetal:</label><br>
        <input type="number" name="getal3" value="
        <?php echo ($_POST['getal3']) ? ($_POST['getal3']) : ''; ?>
        <br>

        <button type="submit">Controleer</button>
    </form>

    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['getal1'], $_POST['getal2'], $_POST['getal3'])) {
        $getal1 = (float) $_POST['getal1'];
        $getal2 = (float) $_POST['getal2'];
        $getal3 = (float) $_POST['getal3'];

        
        if ($getal2 == 0) {
            echo '<strong>Vul een begingetal in dat niet nul is.</strong>';
        } else {
            $uitkomst1 = $getal2 * $getal3;
            $uitkomst = $getal1 * $uitkomst1;
            echo '<strong>Dit is je uitkomst:</strong> ' . $uitkomst;
        }
    }
    ?>
</body>
</html>
