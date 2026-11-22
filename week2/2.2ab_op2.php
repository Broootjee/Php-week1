<form>
    <input name="namen">
    <button>Verstuur</button>
</form>

<?php
if ($_GET) {
    foreach (explode(" ", $_GET['namen']) as $naam) {
        echo $naam . "<br>";
    }
}
?>
