<?php

include "header.php"
?>

<?php
$totaal = 0;
$render = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $pizza = $_POST['pizza'] ?? '';
    $pizzaNaam = '';
    $pizzaPrijs = 0;
 
 
    if ($pizza === 'spianata') {
        $pizzaNaam = 'Spianata Piccante';
        $pizzaPrijs = 12.50;
    }
    if ($pizza === 'seppi') {
        $pizzaNaam = 'Seppi';
        $pizzaPrijs = 11.50;
    }
    if ($pizza === 'tirato') {
        $pizzaNaam = 'Tirato';
        $pizzaPrijs = 10.50;
    }
 
    $totaal += $pizzaPrijs;
 
    $extras = [];
    if (isset($_POST['olijven'])) {
        $totaal += 2.50;
        $extras[] = 'Olijven: €2,50';
    }
    if (isset($_POST['kaas'])) {
        $totaal += 1.50;
        $extras[] = 'Kaas: €1,50';
    }
 
   
    $bezorgingTekst = 'Afhalen';
    if (isset($_POST['bezorging'])) {
        $totaal += 3.50;
        $bezorgingTekst = 'Bezorging: €3,50';
    }
 
    if (!empty($extras)) {
        $extrasLijst = implode(', ', $extras);
    } else {
        $extrasLijst = 'Geen';
    }
 
 
    $render = 'Pizza ' . $pizzaNaam . ' : €' . number_format($pizzaPrijs, 2, ',', '.') . '<br>' .
        'Extra ' . $extrasLijst . '<br>' .
        '' . $bezorgingTekst . '<br><br>' .
        'Totaalprijs: €' . number_format($totaal, 2, ',', '.');
}
?>
<!doctype html>
<html lang="nl">
 
<head>
    <meta charset="utf-8">
    <title>Pizzeria</title>
    <link rel="stylesheet" href="../css/styleA2.css">
</head>
 
<body>
    <h2>Pizzeria Circulare Delicioso</h2>
    <form method="post">
 
        <div class="fotogroep">
            <div>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS4r8rsj0LqV5-N_7HB_0kxtt84HdOjBNluu_bE8LFjQA&s=10" width="250"><br>
                <label><input type="radio" name="pizza" value="spianata" required>Spianata Piccante - € 12,50</label>
            </div>
            <div>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-3qId1oMWX-LfYnNJNjW68i6HIihBbHK3xAd8h3Fqyw&s=10" width="250"><br>
                <label><input type="radio" name="pizza" value="seppi">Seppi - € 11,50</label>
            </div>
            <div>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbmv_w1_JGNU_60FNhMHgF-38fyDj7Vzz6CrBMlsZokw&s=10" width="250"><br>
                <label><input type="radio" name="pizza" value="tirato">Tirato - € 10,50</label>
            </div>
        </div>
 
        <h2>Extra's</h2>
        <div class="fotogroep">
            <div>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTT2Fire_3jp3GegZhBZDHSBb9pI4xm6MkKaAbgJaJ04w&s=10" width="250"><br>
                <label><input type="checkbox" name="olijven">Olijven - € 2,50</label>
            </div>
            <div>
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQiaHdV5JOfZLLRtEJHprxa2f-WvKXAbCcVqJDSpx7b1A&s=10" width="250"><br>
                <label><input type="checkbox" name="kaas">Kaas - € 1,50</label>
            </div>
        </div>
 
        <br>
        <label><input type="checkbox" name="bezorging">Bezorging - € 3,50</label>
        <br><br>
 
        <button type="submit">Bereken totaal</button>
    </form>
 
    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <p id="resultaat"><strong><?= $render ?></strong></p>
    <?php endif; ?>
</body>
 
</html>
 
 


<?php

include "footer.php"
?>