<?php
include('connect.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="post">
    Podaj login: <input type="text" name="login"><br>
    Podaj hasło: <input type="password" name="haslo"><br>
    <input type="submit" value="Zarejestruj" name="register" class="przycisk">
    <input type="submit" value="Powrót" name="powrot" class="przycisk">
</form>
<?php
if(isset($_POST['register']))
{
    $login = $_POST['login'];
    $haslo = $_POST['haslo'];
    
        $haslo = md5($haslo);
        $query = "insert into uzytkownicy(login,haslo) values('$login','$haslo')";
        $result = mysqli_query($connection, $query);
        if($result)
        {
            header("Location:index.php");
        }
       
}

if(isset($_POST['powrot']))
{
    header("Location:index.php");
}
?>
</body>
</html>