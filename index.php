<?php
require('connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projekt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="top">
    <a href="index.php?strona=logowanie" class="a">Zaloguj/Zarejestruj</a>    |    <a href="index.php?strona=artykuly" class="a">Wyświetl artykuły</a>  
    </div>
    <?php
    if(isset($_GET['strona']))
    {
    $strona = $_GET['strona'];
    if($strona == "logowanie")
    {
        ?>
        <div class="main">
        <form method="post" action="logon.php">
        Login: <input type="text" name="login" required><br>
        Hasło: <input type="password" name="haslo" required><br>
        <input type="submit" value="Zaloguj" class="przycisk" name="przycisk">
        </form>
        <div class="rej">
        Nie masz konta? <a href="register.php">Zarejestruj się!</a>
        </div>
        </div>  
        <?php
    }
    }

    if(isset($_GET['strona']))
    {
    $strona = $_GET['strona'];
    if($strona == "artykuly")
    {
        include("artykuly.php");
    }
    }
    ?>

</body>
</html>