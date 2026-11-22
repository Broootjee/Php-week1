<form>
    Tafelgetal: <input type="number" name="tafel"><br>
    Beginwaarde: <input type="number" name="begin"><br>
    Eindwaarde: <input type="number" name="eind"><br>
    <button>Toon tafel</button>
</form>

<?php
if ($_GET) {
    $tafel = $_GET['tafel'];
    $begin = $_GET['begin'];
    $eind = $_GET['eind'];

    if ($begin <= $eind) {
        for ($i = $begin; $i <= $eind; $i++) {
            echo "$i * $tafel = " . ($i * $tafel) . "<br>";
        }
    }
}
?>
