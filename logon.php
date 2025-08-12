<?php
require('connect.php');
session_start();

if(isset($_POST['przycisk']))
{
    $login = $_POST['login'];
    $haslo = md5($_POST['haslo']);
    

    $query = "select * from uzytkownicy where login='$login' and haslo='$haslo' ";
    $result = mysqli_query($connection, $query);
    if($result)
    {  
       while($row=mysqli_fetch_assoc($result)) 
       {
           $_SESSION['id']=$row['id_uzyt'];
           $_SESSION['log']=$row['login'];
       }
       header("Location:zalogowany.php");
    }
}


?>
