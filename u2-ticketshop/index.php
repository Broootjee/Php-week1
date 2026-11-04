<?php
include "includes/header.php"
?>
<form method="post" action="bestelling.php">

<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRS7jDKQpsFRp57TvOQEabbJv7pvF0L3VadBbGjSUTZw&s=10" width="100px" height="100px">
<br><br>
<h1>U2 Kaartenverkoop</h1>
<br>

Naam:<input type="text" name="naam" >
<br><br>
E-mail:<input type="text" name="email">
<br><br>
Aantal :<input type="text" name="aantal">

<br><br>
<button type="submit">Plaats bestelling</button>
</form>
<?php

include "includes/footer.php"

?>