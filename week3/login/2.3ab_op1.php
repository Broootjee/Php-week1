
<?php include "checklogin.php"; ?>

<form method="post">
    Email: <input type="email" name="email"><br>
    Wachtwoord: <input type="password" name="wachtwoord"><br>
    <button type="submit">Inloggen</button>
</form>

<?php
if ($_POST) {
    if (checklogin($_POST['email'], $_POST['wachtwoord'])) {
        echo "Ingelogd!";
    } else {
        echo "Onjuiste gegevens.";
    }
}
?>
