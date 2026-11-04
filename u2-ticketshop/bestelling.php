<?php
include "includes/functies.php";

$naam = $_POST["naam"];
$email = $_POST["email"];
$aantal =$_POST["aantal"];
$prijs = 85;
$totaal = berkenenTotaal($aantal, $prijs);

$totaal = $aantal * $prijs
?>


<h2>Bestelling geplaatst</h2>
<p>E-mail: <?php echo $email ?></P>
<p>Naam: <?php echo $naam ?></P>
<p>prijs: <?php echo $totaal ?></p>
<h3><b>Bedankt voor uw bestelling</b></h3>