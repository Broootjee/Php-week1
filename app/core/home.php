	
<?php
function triggerController()
{
    if(empty($_GET['controller']))
    {
         $controller = 'home';
    }
    else {
       $controller = $_GET['controller'];
    }
   
    $path = 'app/controllers/' . $controller . '.php';
    if (!is_file($path)) {
        http_response_code(404);
        echo   '<h2>404 — Pagina niet gevonden</h2>';
        exit;
    }

   include $path;
}
	
?>

<nav aria-label="Controller-menu">
    <a href="?controller=home">Home</a>
    <a href="?controller=page2">Over de opleiding</a>
    <a href="?controller=page1">Contact</a>
</nav>

<?php
if (isset($_GET["terug"])) {
    header("Location: index.php?controller=home");
    exit;
}
?>