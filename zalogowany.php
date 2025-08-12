<?php
require('connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zalogowano</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({selector:'textarea'});</script>
</head>
<body>
    <div class="top">
    <?php echo "<a class='a'> Zalogowano jako: ".$_SESSION['log']."</a>"; ?><a href="zalogowany.php?strona=dodaj" class="a">Dodaj artykuł</a>    |    <a href="zalogowany.php?strona=artykuly" class="a">Wyświetl artykuły</a>    |    <a href="zalogowany.php?strona=wyloguj" class="a">Wyloguj się</a>  
    </div>
    <div class="main">
    <?php
    if(isset($_GET['strona']))
    {
    $strona = $_GET['strona'];
    if($strona == "dodaj"){
        include("dodaj.php");
    }
    }

    if(isset($_GET['strona']))
    {
    $strona = $_GET['strona'];
    if($strona == "artykuly"){
        include("artykuly.php");
    }
    }
        
    if(isset($_GET['strona']))
    {
    $strona = $_GET['strona'];
    if($strona == "wyloguj"){
        include("wyloguj.php");
    }
    }
    ?>
    </div>  

</body>
</html>