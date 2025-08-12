<?php
require('connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodawanie!</title>
</head>
<body>
    <form method="post">
        Tytuł artykułu: <input type="text" name="tytul" max="250" required><br>
        Treść artykułu: <textarea name="tresc" max="250"></textarea><br>
        <input type="submit" value="Dodaj artykuł" name="przycisk" class="przycisk">
    </form>
    <?php
    if(isset($_POST['przycisk']))
    {
        $data = date("Y-m-d H:i:s");
        $tytul = $_POST['tytul'];
        $tresc = $_POST['tresc'];
        $id = $_SESSION['id'];

        $query = "insert into artykuly(id_uzyt,tytul,tresc,data) values('$id','$tytul','$tresc','$data')";
        $result = mysqli_query($connection, $query);
        if($result)
        {
            header("Location:zalogowany.php");
        }
    }


    ?>
</body>
</html>