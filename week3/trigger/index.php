<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>basic url triggering</title>
    <style>
        body {
            font-family:verdana;
            margin:0; 
            padding:0;
        }
        #header {
            background-color: lightblue;
            text-align: center;
        }
        #nav {
            /* border:1px solid navy; */
        }
        #nav a {
            border:1px solid navy;
        }
        #content {
            background-color: white;
            padding: 10px;
        }
        #footer {
            background-color: navy;
            color: white;
            text-align:right;
            padding: 5px;
        }
    </style>
</head>
<body>

    <div id="header">
        <h1>header</h1>
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>basic url triggering</title>
    <style>
        body {
            font-family:verdana;
            margin:0; 
            padding:0;
        }
        #header {
            background-color: lightblue;
            text-align: center;
        }
        #nav {
            /* border:1px solid navy; */
        }
        #nav a {
            border:1px solid navy;
        }
        #content {
            background-color: white;
            padding: 10px;
        }
        #footer {
            background-color: navy;
            color: white;
            text-align:right;
            padding: 5px;
        }
    </style>
</head>
<body>

    <div>
        <ul>
            <li><a href="index.php?pag=homepje">Home</a></li>
            <li><a href="index.php?pag=aboutje">Over ons</a></li>
            <li><a href="index.php?pag=contactje">Contact</a></li>
        </ul>
    </div>
    

    <div id="content">
        <?php
        $pag = $_GET['pag'] ?? 'homepje';

        if ($pag == 'homepje') {
            include "controller/home.php";
        } elseif ($pag == 'aboutje') {
            include "controller/about.php";
        } elseif ($pag == 'contactje') {
            include "controller/contact.php";
        } else {
            echo "niet gevonden";
        }
        ?> 
    </div>
    
    <div id="content">
        
 </div>

    <div id="footer">
        footer
    </div>
    
</body>
</html>