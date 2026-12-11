<?php
    $sporten = ["Voetbal", "Volleybal", "Dansen", "Hockey"];

    if (!empty($_GET["nieuwe_sport1"])) {
        $sporten[] = $_GET["nieuwe_sport1"];
    }


?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Opdracht 1 </h1>
    <?php
        foreach ($sporten as $sport) {    
            echo $sport . " "; 

            if ($sport == "Voetbal") {
                echo "Dit is een populaire sport" . "<br>";
            } else {
                echo "ook een leuke sport." . "<br>";
            }

        }
    ?>

    <h1>Opdracht 2 </h1>
   
    <form>
        <input name="nieuwe_sport1">
        <button>Voeg toe</button>
    </form> 
</body>
</html>

