<?php
$diameter = 10;
$bewerking = "oppervlakte";
$straal = $diameter / 2;

if ($bewerking == "omtrek") {
    $resultaat = pi() * $diameter;
} else {
    $resultaat = pi() * $straal * $straal;
}
?>

<p>De <?php echo $bewerking; ?> is: <?php echo $resultaat; ?></p>
